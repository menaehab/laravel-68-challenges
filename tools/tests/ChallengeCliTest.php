<?php

declare(strict_types=1);

/**
 * Automated Test Suite for the `./challenge` Repository CLI Tool.
 *
 * Covers all 9 test cases specified in laravel-68-challenges-repo.md:
 * 1. start loads exactly the files of the chosen challenge.
 * 2. An unknown challenge number gives a clear error and changes nothing.
 * 3. next with failing tests does not move on or delete anything.
 * 4. next with passing tests saves the solution and updates progress.json.
 * 5. After cleaning, no extra file from the previous challenge remains, including files the learner created.
 * 6. If saving fails (e.g. unwritable destination / no disk space), the workspace is not cleaned.
 * 7. reset without confirmation changes nothing.
 * 8. The commands still work when the learner's code has a syntax error.
 * 9. next on the last challenge reports completion.
 */

final class ChallengeCliTestRunner
{
    private string $cliPath;
    private int $passed = 0;
    private int $failed = 0;
    /** @var string[] */
    private array $tempDirs = [];

    public function __construct()
    {
        $this->cliPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'challenge';
    }

    public function runAll(): int
    {
        $tests = [
            'test_start_loads_exact_challenge_files',
            'test_unknown_challenge_gives_clear_error_and_changes_nothing',
            'test_next_with_failing_tests_does_not_move_on_or_delete_anything',
            'test_next_with_passing_tests_saves_solution_and_updates_progress',
            'test_cleaning_removes_all_extra_files_including_learner_created_files',
            'test_failed_save_does_not_clean_workspace',
            'test_reset_without_confirmation_changes_nothing',
            'test_commands_still_work_when_learner_code_has_syntax_error',
            'test_next_on_last_challenge_reports_completion',
        ];

        foreach ($tests as $test) {
            try {
                $this->$test();
                $this->passed++;
                echo "[PASS] {$test}\n";
            } catch (Throwable $e) {
                $this->failed++;
                echo "[FAIL] {$test}: {$e->getMessage()}\n";
            } finally {
                $this->cleanupTempDirs();
            }
        }

        echo "\nSummary: {$this->passed} passed, {$this->failed} failed.\n";
        return $this->failed === 0 ? 0 : 1;
    }

    private function createFixtureRepo(): string
    {
        $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'l68_cli_test_' . uniqid('', true);
        $this->tempDirs[] = $dir;

        $this->writeFile("{$dir}/base/artisan", "<?php\nexit(0);\n");
        $this->writeFile("{$dir}/base/.env", "APP_ENV=testing\n");
        $this->writeFile("{$dir}/base/.env.example", "APP_ENV=testing\n");
        $this->writeFile("{$dir}/base/vendor/autoload.php", "<?php // preserved vendor\n");
        $this->writeFile("{$dir}/base/routes/api.php", "<?php\n// base api\n");
        $this->writeFile("{$dir}/base/app/BaseFile.php", "<?php\n// base\n");
        $this->writeFile("{$dir}/base/tests/TestCase.php", "<?php\n// base testcase\n");

        // Challenge 1.1
        $this->writeFile("{$dir}/challenges/1.1/README.md", "# 1.1 First Challenge\n");
        $this->writeFile("{$dir}/challenges/1.1/starter/app/ChallengeOne.php", "<?php\n// starter 1.1\n");
        $this->writeFile("{$dir}/challenges/1.1/tests/Feature/ChallengeOneTest.php", "<?php\n// test 1.1\n");

        // Challenge 1.2 (last challenge in fixture)
        $this->writeFile("{$dir}/challenges/1.2/README.md", "# 1.2 Second Challenge\n");
        $this->writeFile("{$dir}/challenges/1.2/starter/app/ChallengeTwo.php", "<?php\n// starter 1.2\n");
        $this->writeFile("{$dir}/challenges/1.2/tests/Feature/ChallengeTwoTest.php", "<?php\n// test 1.2\n");

        $this->writeFile("{$dir}/progress.json", json_encode(['current' => null, 'completed' => []], JSON_PRETTY_PRINT));
        mkdir("{$dir}/solutions", 0777, true);

        return $dir;
    }

    /**
     * @param array<string, string> $env
     * @return array{code: int, stdout: string, stderr: string}
     */
    private function runCli(string $root, array $args, string $stdin = '', array $env = []): array
    {
        $php = escapeshellarg(PHP_BINARY);
        $cli = escapeshellarg($this->cliPath);
        $argStr = implode(' ', array_map('escapeshellarg', $args));
        $cmd = "{$php} {$cli} {$argStr}";

        $processEnv = array_merge($_ENV, getenv(), [
            'CHALLENGE_ROOT' => $root,
            'CHALLENGE_SKIP_MIGRATE' => '1',
        ], $env);

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $proc = proc_open($cmd, $descriptors, $pipes, $root, $processEnv);
        if (!is_resource($proc)) {
            throw new RuntimeException("Failed to start CLI process.");
        }

        fwrite($pipes[0], $stdin);
        fclose($pipes[0]);

        $stdout = stream_get_contents($pipes[1]) ?: '';
        fclose($pipes[1]);

        $stderr = stream_get_contents($pipes[2]) ?: '';
        fclose($pipes[2]);

        $code = proc_close($proc);

        return ['code' => $code, 'stdout' => $stdout, 'stderr' => $stderr];
    }

    private function test_start_loads_exact_challenge_files(): void
    {
        $root = $this->createFixtureRepo();
        $res = $this->runCli($root, ['start', '1.1']);

        $this->assertSame(0, $res['code'], "Expected exit 0, got {$res['code']}: {$res['stderr']}");
        $this->assertTrue(is_file("{$root}/workspace/app/ChallengeOne.php"), 'Challenge 1.1 starter file should exist');
        $this->assertTrue(is_file("{$root}/workspace/tests/Feature/ChallengeOneTest.php"), 'Challenge 1.1 test file should exist');
        $this->assertTrue(is_file("{$root}/workspace/CHALLENGE.md"), 'Challenge 1.1 README should be copied to workspace/CHALLENGE.md');
        $this->assertContains('1.1 First Challenge', (string) file_get_contents("{$root}/workspace/CHALLENGE.md"), 'workspace/CHALLENGE.md should match challenge 1.1 README');
        $this->assertFalse(is_file("{$root}/workspace/app/ChallengeTwo.php"), 'Challenge 1.2 starter file must not exist');
        $this->assertTrue(is_file("{$root}/workspace/vendor/autoload.php"), 'vendor should exist');
        $this->assertTrue(is_file("{$root}/workspace/.env"), '.env should exist');

        $progress = json_decode((string) file_get_contents("{$root}/progress.json"), true);
        $this->assertSame('1.1', $progress['current'], 'progress.json current should be 1.1');
    }

    private function test_unknown_challenge_gives_clear_error_and_changes_nothing(): void
    {
        $root = $this->createFixtureRepo();
        $this->runCli($root, ['start', '1.1']);
        $this->writeFile("{$root}/workspace/app/LearnerWork.php", "<?php // work\n");

        $res = $this->runCli($root, ['start', '99.9']);

        $this->assertTrue($res['code'] !== 0, 'Unknown challenge should exit non-zero');
        $this->assertContains('Unknown challenge', $res['stderr'], 'Error message should clearly mention unknown challenge');
        $this->assertTrue(is_file("{$root}/workspace/app/LearnerWork.php"), 'Workspace must remain unchanged');

        $progress = json_decode((string) file_get_contents("{$root}/progress.json"), true);
        $this->assertSame('1.1', $progress['current'], 'progress.json must remain unchanged');
    }

    private function test_next_with_failing_tests_does_not_move_on_or_delete_anything(): void
    {
        $root = $this->createFixtureRepo();
        $this->runCli($root, ['start', '1.1']);
        $this->writeFile("{$root}/workspace/app/LearnerWork.php", "<?php // unfinished\n");

        $failCmd = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg('exit(1);');
        $res = $this->runCli($root, ['next'], '', ['CHALLENGE_TEST_COMMAND' => $failCmd]);

        $this->assertTrue($res['code'] !== 0, 'next with failing tests must exit non-zero');
        $this->assertTrue(is_file("{$root}/workspace/app/LearnerWork.php"), 'Learner file must not be deleted');
        $this->assertFalse(is_dir("{$root}/solutions/1.1"), 'Failing solution must not be saved');

        $progress = json_decode((string) file_get_contents("{$root}/progress.json"), true);
        $this->assertSame('1.1', $progress['current'], 'Current challenge must remain 1.1');
        $this->assertSame([], $progress['completed'], 'Completed list must remain empty');
    }

    private function test_next_with_passing_tests_saves_solution_and_updates_progress(): void
    {
        $root = $this->createFixtureRepo();
        $this->runCli($root, ['start', '1.1']);
        $this->writeFile("{$root}/workspace/app/ChallengeOne.php", "<?php\n// solved 1.1\n");

        $passCmd = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg('exit(0);');
        $res = $this->runCli($root, ['next'], '', ['CHALLENGE_TEST_COMMAND' => $passCmd]);

        $this->assertSame(0, $res['code'], "Expected exit 0, got {$res['code']}: {$res['stderr']}");
        $this->assertTrue(is_file("{$root}/solutions/1.1/app/ChallengeOne.php"), 'Solution file must be saved');
        $this->assertContains('solved 1.1', (string) file_get_contents("{$root}/solutions/1.1/app/ChallengeOne.php"), 'Saved solution content must match');

        $progress = json_decode((string) file_get_contents("{$root}/progress.json"), true);
        $this->assertSame('1.2', $progress['current'], 'Current challenge should advance to 1.2');
        $this->assertSame(['1.1'], $progress['completed'], '1.1 should be recorded in completed');
    }

    private function test_cleaning_removes_all_extra_files_including_learner_created_files(): void
    {
        $root = $this->createFixtureRepo();
        $this->runCli($root, ['start', '1.1']);
        $this->writeFile("{$root}/workspace/app/ExtraLearnerClass.php", "<?php // extra\n");
        $this->writeFile("{$root}/workspace/scratch_notes.txt", "notes\n");
        $this->writeFile("{$root}/workspace/.env", "APP_ENV=custom_preserved\n");

        $passCmd = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg('exit(0);');
        $res = $this->runCli($root, ['next'], '', ['CHALLENGE_TEST_COMMAND' => $passCmd]);

        $this->assertSame(0, $res['code'], "Expected exit 0: {$res['stderr']}");
        $this->assertFalse(is_file("{$root}/workspace/app/ExtraLearnerClass.php"), 'Extra learner class must be removed');
        $this->assertFalse(is_file("{$root}/workspace/scratch_notes.txt"), 'Extra root file must be removed');
        $this->assertFalse(is_file("{$root}/workspace/app/ChallengeOne.php"), 'Previous challenge starter must be removed');
        $this->assertTrue(is_file("{$root}/workspace/app/ChallengeTwo.php"), 'Next challenge starter must be loaded');
        $this->assertContains('1.2 Second Challenge', (string) file_get_contents("{$root}/workspace/CHALLENGE.md"), 'workspace/CHALLENGE.md should update to challenge 1.2');
        $this->assertContains('custom_preserved', (string) file_get_contents("{$root}/workspace/.env"), '.env must be preserved');
        $this->assertTrue(is_file("{$root}/workspace/vendor/autoload.php"), 'vendor must be preserved');
    }

    private function test_failed_save_does_not_clean_workspace(): void
    {
        $root = $this->createFixtureRepo();
        $this->runCli($root, ['start', '1.1']);
        $this->writeFile("{$root}/workspace/app/PreciousSolution.php", "<?php // precious\n");

        // Corrupt solutions/ by replacing it with a regular file so saving fails
        rmdir("{$root}/solutions");
        file_put_contents("{$root}/solutions", 'not-a-directory');

        $passCmd = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg('exit(0);');
        $res = $this->runCli($root, ['next'], '', ['CHALLENGE_TEST_COMMAND' => $passCmd]);

        $this->assertTrue($res['code'] !== 0, 'Failed save must exit non-zero');
        $this->assertTrue(is_file("{$root}/workspace/app/PreciousSolution.php"), 'Workspace must NOT be cleaned when saving fails');

        $progress = json_decode((string) file_get_contents("{$root}/progress.json"), true);
        $this->assertSame('1.1', $progress['current'], 'progress.json must NOT advance when saving fails');
    }

    private function test_reset_without_confirmation_changes_nothing(): void
    {
        $root = $this->createFixtureRepo();
        $this->runCli($root, ['start', '1.1']);
        $this->writeFile("{$root}/workspace/app/ChallengeOne.php", "<?php // modified by learner\n");

        $res = $this->runCli($root, ['reset'], "n\n");

        $this->assertSame(0, $res['code'], 'Declining reset should exit cleanly');
        $this->assertContains('modified by learner', (string) file_get_contents("{$root}/workspace/app/ChallengeOne.php"), 'Declining reset must keep learner changes');
    }

    private function test_commands_still_work_when_learner_code_has_syntax_error(): void
    {
        $root = $this->createFixtureRepo();
        $this->runCli($root, ['start', '1.1']);
        // Introduce severe PHP syntax error into workspace
        $this->writeFile("{$root}/workspace/app/ChallengeOne.php", "<?php class Broken { {{{ syntax error !!!");
        $this->writeFile("{$root}/workspace/routes/api.php", "<?php {{{ broken");

        $statusRes = $this->runCli($root, ['status']);
        $this->assertSame(0, $statusRes['code'], 'status must work despite workspace syntax error');

        $resetRes = $this->runCli($root, ['reset'], "y\n");
        $this->assertSame(0, $resetRes['code'], 'reset must work despite workspace syntax error');
        $this->assertContains('starter 1.1', (string) file_get_contents("{$root}/workspace/app/ChallengeOne.php"), 'reset should restore clean starter file');
    }

    private function test_next_on_last_challenge_reports_completion(): void
    {
        $root = $this->createFixtureRepo();
        $this->runCli($root, ['start', '1.2']);
        $this->writeFile("{$root}/workspace/app/ChallengeTwo.php", "<?php // solved 1.2\n");

        $passCmd = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg('exit(0);');
        $res = $this->runCli($root, ['next'], '', ['CHALLENGE_TEST_COMMAND' => $passCmd]);

        $this->assertSame(0, $res['code'], "Expected exit 0: {$res['stderr']}");
        $this->assertContains('Congratulations', $res['stdout'], 'Should report completion on last challenge');
        $this->assertTrue(is_file("{$root}/solutions/1.2/app/ChallengeTwo.php"), 'Last challenge solution must be saved');

        $progress = json_decode((string) file_get_contents("{$root}/progress.json"), true);
        $this->assertSame(null, $progress['current'], 'Current should be null after final challenge');
        $this->assertSame(['1.2'], $progress['completed'], 'Final challenge should be marked completed');
    }

    private function writeFile(string $path, string $content): void
    {
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($path, $content);
    }

    private function assertSame(mixed $expected, mixed $actual, string $message): void
    {
        if ($expected !== $actual) {
            throw new RuntimeException($message . ' (expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . ')');
        }
    }

    private function assertTrue(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    private function assertFalse(bool $condition, string $message): void
    {
        if ($condition) {
            throw new RuntimeException($message);
        }
    }

    private function assertContains(string $needle, string $haystack, string $message): void
    {
        if (!str_contains($haystack, $needle)) {
            throw new RuntimeException($message . " (could not find '{$needle}' in '{$haystack}')");
        }
    }

    private function cleanupTempDirs(): void
    {
        foreach ($this->tempDirs as $dir) {
            $this->deleteRecursive($dir);
        }
        $this->tempDirs = [];
    }

    private function deleteRecursive(string $path): void
    {
        if (!file_exists($path) && !is_link($path)) {
            return;
        }
        if (is_file($path) || is_link($path)) {
            @unlink($path);
            return;
        }
        $entries = @scandir($path);
        if ($entries !== false) {
            foreach ($entries as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                $this->deleteRecursive($path . DIRECTORY_SEPARATOR . $entry);
            }
        }
        @rmdir($path);
    }
}

$runner = new ChallengeCliTestRunner();
exit($runner->runAll());
