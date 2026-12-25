import hashlib
import tempfile
import unittest
import zipfile
from pathlib import Path

import phpstan_cache as cache


class CacheTests(unittest.TestCase):
    def test_only_successful_main(self):
        run = dict(head_branch='main', event='push', conclusion='success',
                   head_repository={'full_name': cache.REPO}, path=cache.WORKFLOW)
        self.assertTrue(cache.trusted(run))
        for field, value in [('event', 'pull_request'), ('head_branch', 'topic'),
                             ('conclusion', 'failure'), ('path', 'ci.yml'),
                             ('head_repository', {'full_name': 'fork/sdk'})]:
            with self.subTest(field=field):
                self.assertFalse(cache.trusted({**run, field: value}))

    def test_integrity_before_install(self):
        with tempfile.TemporaryDirectory() as d:
            archive = Path(d) / 'seed.zip'
            target = Path(d) / 'phpstan/resultCache.php'
            with zipfile.ZipFile(archive, 'w') as z:
                z.writestr(target.name, b'payload')
            digest = 'sha256:' + hashlib.sha256(archive.read_bytes()).hexdigest()
            with self.assertRaises(ValueError):
                cache.install(archive, digest + 'a', target)
            self.assertFalse(target.exists())
            cache.install(archive, digest, target)
            self.assertEqual(target.read_bytes(), b'payload')


if __name__ == '__main__':
    unittest.main()
