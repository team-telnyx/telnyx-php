"""Restore executable PHPStan state only from the protected staging seed job."""
import hashlib
import json
import shutil
import subprocess
import tempfile
import zipfile
from pathlib import Path

REPO = 'team-telnyx/telnyx-php-staging'
WORKFLOW = '.github/workflows/phpstan-seed.yml'


def trusted(run):
    return (run['head_branch'] == 'main' and run['event'] in ('push', 'schedule')
            and run['conclusion'] == 'success' and run['path'] == WORKFLOW
            and run['head_repository']['full_name'] == REPO)


def install(archive, digest, target):
    with archive.open('rb') as stream:
        sha = hashlib.sha256()
        for chunk in iter(lambda: stream.read(1024 * 1024), b''):
            sha.update(chunk)
        if 'sha256:' + sha.hexdigest() != digest:
            raise ValueError('artifact digest mismatch')
    with zipfile.ZipFile(archive) as z:
        if z.namelist() != [target.name] or not 0 < z.getinfo(target.name).file_size <= 512 << 20:
            raise ValueError('unexpected cache payload')
        target.parent.mkdir(parents=True, exist_ok=True)
        with z.open(target.name) as src, tempfile.NamedTemporaryFile(dir=target.parent, delete=False) as out:
            shutil.copyfileobj(src, out)
        Path(out.name).replace(target)


def api(path, output=subprocess.PIPE):
    return subprocess.run(['gh', 'api', f'repos/{REPO}/actions/{path}'],
                          check=True, stdout=output, timeout=60).stdout


def restore(name):
    runs = json.loads(api('workflows/phpstan-seed.yml/runs?branch=main&status=success&per_page=5'))
    run = next(r for r in runs['workflow_runs'] if trusted(r))
    artifacts = json.loads(api(f"runs/{run['id']}/artifacts"))['artifacts']
    item, = [a for a in artifacts if not a['expired'] and a['name'] == name]
    with tempfile.TemporaryDirectory() as folder:
        archive = Path(folder) / 'seed.zip'
        with archive.open('wb') as out:
            api(f"artifacts/{item['id']}/zip", out)
        install(archive, item['digest'], Path('/tmp/phpstan/resultCache.php'))
    print(f"Verified PHPStan seed from run {run['id']}; PHPStan will validate dependencies")


if __name__ == '__main__':
    import os
    try:
        restore(os.environ['SEED_NAME'])
    except Exception as exc:
        print(f'::notice::No usable PHPStan seed ({type(exc).__name__}); running full lint')
