import unittest
from pathlib import Path


class Trial(unittest.TestCase):
    def test_requires_cache_evidence(self):
        from phpstan_trial import validate_cache
        for warm in (True, False):
            with self.assertRaises(RuntimeError):
                validate_cache('', warm)
        with self.assertRaises(RuntimeError):
            validate_cache('Result cache is saved.', True)

    def test_isolation(self):
        path = Path(__file__).resolve().parents[1] / 'workflows/phpstan-trial.yml'
        self.assertTrue(path.is_file())
        workflow = path.read_text()
        self.assertIn("if: github.event.pull_request.draft && github.event.pull_request.head.repo.full_name == github.repository && github.head_ref == 'ci/perf-php'", workflow)
        self.assertIn('permissions: {contents: read}', workflow)
        self.assertIn('persist-credentials: false', workflow)
        self.assertNotIn('secrets.', workflow)
        self.assertNotIn('actions/cache', workflow)
        self.assertIn('python3 -B .github/scripts/phpstan_trial.py', workflow)
