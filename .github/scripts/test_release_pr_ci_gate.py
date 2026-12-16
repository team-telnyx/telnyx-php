#!/usr/bin/env python3
"""Static contracts for DOT-2061 PHP phase 2."""
import unittest
from pathlib import Path
ROOT = Path(__file__).resolve().parents[2]

class PHPReleasePRGateTests(unittest.TestCase):
    def test_classifier_owns_every_full_ci_job(self):
        ci=(ROOT/'.github/workflows/ci.yml').read_text()
        self.assertIn('name: classify production CI',ci)
        self.assertIn('classify_production_ci.py --event-path',ci)
        self.assertNotIn('>> "$GITHUB_OUTPUT"',ci)
        self.assertEqual(ci.count('needs: classify-production-ci'),2)
        self.assertEqual(ci.count("if: needs.classify-production-ci.outputs.run_full == 'true'"),2)
        for test in ('test_release_pr_auto_merge.py','test_release_pr_ci_gate.py','test_classify_production_ci.py','test_validate_next_provenance.py','test_verify_packagist_release.py'):
            self.assertIn(test,ci)

    def test_next_readiness_is_lightweight_and_fail_closed(self):
        w=(ROOT/'.github/workflows/next-readiness.yml').read_text()
        self.assertIn('branches: [next]',w)
        self.assertIn('name: next-readiness',w)
        self.assertIn('validate_next_provenance.py',w)
        self.assertIn('--expected-next',w)
        self.assertIn('MERGE_TOKEN: ${{ secrets.SDK_WRITE_TOKEN }}',w)
        self.assertIn('persist-credentials: false',w)
        self.assertNotIn('./scripts/lint',w)
        self.assertNotIn('./scripts/test',w)

    def test_release_workflow_verifies_exact_packagist_version(self):
        w=(ROOT/'.github/workflows/release-please.yml').read_text()
        self.assertIn('name: Verify Packagist release availability',w)
        self.assertIn('verify_packagist_release.py',w)
        self.assertIn('--version "$VERSION"',w)
        self.assertIn('--release-sha "$RELEASE_SHA"',w)
        self.assertNotIn('release-pr-auto-merge.yml',w)

    def test_release_sync_preserves_generated_composer_state(self):
        w=(ROOT/'.github/workflows/release-please.yml').read_text()
        release_files = 'RELEASE_FILES=("CHANGELOG.md" "src/Version.php" ".release-please-manifest.json")'
        reconcile_loop = 'for f in CHANGELOG.md src/Version.php .release-please-manifest.json; do'
        self.assertIn(release_files, w)
        self.assertGreaterEqual(w.count(reconcile_loop), 2)
        self.assertNotIn('RELEASE_FILES=("CHANGELOG.md" "composer.json"', w)
        self.assertNotIn('for f in CHANGELOG.md composer.json', w)
        self.assertIn('git diff --quiet origin/next -- composer.json composer.lock', w)

        from release_pr_auto_merge import GateConfig
        self.assertNotIn('composer.json', GateConfig.for_repository('team-telnyx/telnyx-php').release_files)

    def test_readiness_remains_trusted_dry_run(self):
        w=(ROOT/'.github/workflows/release-pr-readiness.yml').read_text()
        self.assertIn('pull_request_target:',w)
        self.assertIn("default_branch || 'master'",w)
        self.assertIn('persist-credentials: false',w)
        self.assertIn('--expected-head',w)
        self.assertIn('--dry-run',w)
        self.assertNotIn('--merge',w)


class ControlTests(unittest.TestCase):
    def test_control_dispatch(self):
        import json
        import os
        import textwrap
        from unittest.mock import patch

        workflow = (ROOT / ".github/workflows/release-pr-readiness.yml").read_text()
        self.assertIn("  bootstrap-401:", workflow)
        script = textwrap.dedent(workflow.split("shell: python\n        run: |\n")[1])
        repo = dict(full_name="team-telnyx/telnyx-php")
        sha = "8480c0e76f55e61dd8ec303dd57f2ddb63f29a1f"
        base = "a55fc2c18549d8bf7dc8251f421088f797a4418d"
        env = dict(GITHUB_REPOSITORY=repo["full_name"], GITHUB_EVENT_NAME="workflow_dispatch",
                   GITHUB_REF="refs/heads/ci/readiness-control", GITHUB_REF_PROTECTED="true",
                   INPUT_PR_NUMBER="401", INPUT_EXPECTED_HEAD=sha, GITHUB_RUN_ID="123")
        pr = dict(number=401, state="open", head=dict(ref="ci/trusted-readiness", sha=sha, repo=repo),
                  base=dict(ref="master", sha=base, repo=repo))
        run = dict(id=49780453710, workflow_id=188107735, path=".github/workflows/ci.yml",
                   event="pull_request", status="completed", conclusion="success", repository=repo,
                   head_sha=sha, head_branch=pr["head"]["ref"], head_repository=repo, pull_requests=[pr])
        jobs = [dict(name=name, conclusion="success") for name in ("lint", "test")]

        def check(error=None, *, inputs=env, ci=run, rows=jobs, pulls=None):
            pages = [[pr]] if pulls is None else pulls
            root = "repos/team-telnyx/telnyx-php"
            run_path = f"{root}/actions/runs/49780453710"
            reads = iter([
                (["gh", "api", run_path], ci),
                (["gh", "api", f"{run_path}/jobs?per_page=100"], dict(jobs=rows)),
                (["gh", "api", "--paginate", "--slurp", f"{root}/pulls?state=open&per_page=100"], pages),
            ])

            def read(args):
                expected, response = next(reads)
                self.assertEqual(args, expected)
                return json.dumps(response)

            with patch.dict(os.environ, inputs, clear=True), patch("subprocess.check_output",
                    side_effect=read), patch("subprocess.run") as publish:
                if error:
                    with self.assertRaisesRegex(SystemExit, error):
                        exec(script, {})
                    publish.assert_not_called()
                else:
                    exec(script, {})
                    self.assertIsNone(next(reads, None))
                    publish.assert_called_once()
                    args = publish.call_args.args[0]
                    self.assertIn(f"repos/team-telnyx/telnyx-php/statuses/{sha}", args)
                    self.assertIn("context=release-provenance", args)
                    self.assertIn("state=success", args)

        check()
        for field, value in [("GITHUB_REF", "refs/heads/master"), ("GITHUB_REF_PROTECTED", "false"),
                             ("INPUT_PR_NUMBER", "402"), ("INPUT_EXPECTED_HEAD", "a" * 40)]:
            check("Invalid dispatch", inputs=dict(env, **{field: value}))
        check("Invalid CI", ci=dict(run, conclusion="failure"))
        check("Invalid CI", ci=dict(run, pull_requests=[]))
        check("Invalid CI", ci=dict(run, head_sha="b" * 40))
        check("Unexpected PR", pulls=[[dict(pr, number=402)]])
        check("Missing successful jobs", rows=jobs[:-1])
        check("Ambiguous or stale", pulls=[[pr], [dict(pr, number=402)]])
        check("Unexpected PR", pulls=[[dict(pr, head=dict(pr["head"], ref="release-please--master"))]])
        check("Unexpected PR", pulls=[[dict(pr, base=dict(pr["base"], sha="b" * 40))]])


if __name__=='__main__': unittest.main()
