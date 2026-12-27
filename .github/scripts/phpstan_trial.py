"""Disposable full-scope PHPStan comparison. No shared cache or uploaded reports."""
import json
import os
from pathlib import Path
import subprocess
import tempfile
import time


def validate_cache(log, warm):
    marker = 'Result cache restored.' if warm else 'Result cache not used because the cache file does not exist.'
    if marker not in log or 'Result cache is saved.' not in log:
        raise RuntimeError('Missing expected PHPStan cache evidence')


def scan(stage, directory, warm, expected_exit=0):
    directory.mkdir(exist_ok=True)
    start = time.monotonic()
    run = subprocess.run(
        ['vendor/bin/phpstan', 'analyse', '--memory-limit=12G', '--no-progress', '--error-format=json', '-vv'],
        env=dict(os.environ, TMPDIR=str(directory)), capture_output=True, text=True, timeout=900,
    )
    print(f'{stage} seconds={time.monotonic()-start:.2f} exit={run.returncode}', flush=True)
    if run.returncode != expected_exit:
        raise RuntimeError(f'Unexpected status for {stage}')
    validate_cache(run.stderr, warm)
    report = json.loads(run.stdout)
    if report['totals'] != {'errors': 0, 'file_errors': expected_exit}:
        raise RuntimeError('Unexpected findings count')
    return report


def main():
    with tempfile.TemporaryDirectory() as tmp:
        cache = Path(tmp) / 'reuse'
        cold = scan('cold', cache, False)
        if scan('warm', cache, True) != cold:
            raise RuntimeError('Warm mismatch')
        with tempfile.NamedTemporaryFile(dir='tests', suffix='.php', mode='w') as probe:
            probe.write('<?php function perf27Probe(): int { return "bad"; }')
            probe.flush()
            changed = scan('changed-warm', cache, True, 1)
            if changed['files'][probe.name]['messages'][0]['identifier'] != 'return.type':
                raise RuntimeError('Missing probe finding')
            if scan('changed-cold', Path(tmp) / 'fresh', False, 1) != changed:
                raise RuntimeError('Changed diagnostic mismatch')
        if scan('clean', cache, True) != cold:
            raise RuntimeError('Stale finding after removal')
        print('Cache evidence and full diagnostic parity verified')


if __name__ == '__main__':
    main()
