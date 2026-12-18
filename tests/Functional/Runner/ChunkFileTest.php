<?php

declare(strict_types=1);

namespace Tests\Functional\Runner;

use Tests\Stub\EntityManagerClosedTestStub;
use Tests\Stub\MySQLDeadLockTestStub;
use Tests\Stub\MySQLLockTimeoutTestStub;
use Tests\Stub\PostgreSQLDeadLockTestStub;
use Tests\Stub\SQLiteDeadLockTestStub;
use Tests\Stub\RaisingNoticeTestStub;
use Tests\Stub\TestBTestStubSigInt;
use Tests\Stub\TestCTestStubSigInt;
use Paraunit\Bin\Paraunit;
use Paraunit\Runner\ChunkFile;
use Paraunit\Runner\Runner;
use Tests\BaseIntegrationTestCase;

use function function_exists;

class ChunkFileTest extends BaseIntegrationTestCase
{
    // TODO: test chunk output with normal outcomes -- test name is now available!
    // TODO: test chunk output with abnormal termination

    public function testChunkedPlusTestSuiteOptions(): void
    {
        $this->setOption('chunk-size', '2');
        $this->setOption('testsuite', 'stubs');
        $this->setOption('debug', '1');
        $this->loadContainer();

        $this->executeRunner();

        $output = $this->getConsoleOutput();
        $this->assertStringNotContainsString('--testsuite', $output->getOutput());
        $this->assertStringContainsString('--configuration', $output->getOutput());
    }

    public function testChunkedAllStubsSuite(): void
    {
        $chunkCount = 8;

        $this->setOption('chunk-size', '2');
        $this->setOption('display-all-issues', 'true');
        $this->loadContainer();

        $output = $this->getConsoleOutput();

        $this->assertEquals(10, $this->executeRunner(), $output->getOutput());

        $outputText = $output->getOutput();
        $this->assertStringNotContainsString('Coverage', $outputText);

        $this->assertOutputOrder($output, [
            'PARAUNIT',
            Paraunit::getVersion(),
            '...',
            //            '     39',
            'Execution time',
            //            "Executed: $chunkCount chunks (12 retried), 24 tests",
            'Abnormal Terminations (fatal Errors, Segfaults) output:',
            'Errors output:',
            'Failures output:',
            'Warnings output:',
            'Deprecations output:',
            ' chunks with ABNORMAL TERMINATIONS (FATAL ERRORS, SEGFAULTS):',
            ' chunks with ERRORS:',
            ' chunks with FAILURES:',
            ' chunks with WARNINGS:',
            ' chunks with DEPRECATIONS:',
            ' chunks with NOTICES:',
            ' chunks with RETRIED:',
        ]);

        $this->assertStringContainsString(EntityManagerClosedTestStub::class . '::testBrokenTest', $outputText);
        $this->assertStringContainsString('Blah Blah The EntityManager is closed Blah Blah', $outputText);

        $this->assertStringContainsString(MySQLDeadLockTestStub::class . '::testBrokenTest', $outputText);
        $this->assertStringContainsString('SQLSTATE[HY000]: General error: Deadlock found; try restarting transaction', $outputText);

        $this->assertStringContainsString(MySQLLockTimeoutTestStub::class . '::testBrokenTest', $outputText);
        $this->assertStringContainsString('SQLSTATE[HY000]: General error: 1205 Lock wait timeout exceeded; try restarting transaction', $outputText);

        $this->assertStringContainsString(PostgreSQLDeadLockTestStub::class . '::testBrokenTest', $outputText);
        $this->assertStringContainsString('SQLSTATE[40P01]: Deadlock detected: 7 ERROR:  deadlock detected', $outputText);

        $this->assertStringContainsString("Tests\Stub\RaisingNoticeTestStub::testRaise with data set #0", $outputText);

        $this->assertStringContainsString("Tests\Stub\RaisingNoticeTestStub::testRaise with data set #1", $outputText);

        $this->assertStringContainsString("Tests\Stub\RaisingNoticeTestStub::testRaise with data set #2", $outputText);

        $this->assertStringContainsString(SQLiteDeadLockTestStub::class . '::testBrokenTest', $outputText);

        $this->assertStringContainsString(RaisingNoticeTestStub::class . '::testVarDump', $outputText);

        if ('disabled' !== getenv('SYMFONY_DEPRECATIONS_HELPER')) {
            $this->assertStringContainsString('There was 1 error:', $outputText);
            $this->assertStringContainsString(PostgreSQLDeadLockTestStub::class . '::testBrokenTest', $outputText);
            $this->assertStringContainsString('Exception: SQLSTATE[40P01]: Deadlock detected: 7 ERROR:  deadlock detected', $outputText);

            $this->assertStringContainsString('Remaining self deprecation notices (3)', $outputText);
            $this->assertStringContainsString('3x: This "Foo" method is deprecated', $outputText);
            $this->assertStringContainsString('3x in RaisingDeprecationTestStub::testDeprecation from Tests\Stub', $outputText);
        }

        /** @var ChunkFile $chunkFileService */
        $chunkFileService = $this->getService(ChunkFile::class);
        $fileFullPath = $this->getConfigForStubs();
        $this->assertFileExists($fileFullPath);
        foreach (range(0, $chunkCount - 1) as $chunkNumber) {
            $chunkFileName = $chunkFileService->getChunkFileName($fileFullPath, $chunkNumber);
            $this->assertFileDoesNotExist($chunkFileName);
        }
    }

    public function testStopOnFailureChunkedRemovesQueuedChunkFiles(): void
    {
        $configPath = $this->getStubPath() . 'phpunit_stop_on_two_files.xml';
        $this->setOption('configuration', $configPath);
        $this->setOption('chunk-size', '1');
        $this->setOption('parallel', '1');
        $this->setOption('stop-on-failure', 'true');
        $this->loadContainer();

        $this->assertNotEquals(0, $this->executeRunner(), $this->getConsoleOutput()->getOutput());

        $chunkFileService = $this->getService(ChunkFile::class);
        $this->assertFileExists($configPath);
        foreach (range(0, 1) as $chunkNumber) {
            $chunkFileName = $chunkFileService->getChunkFileName($configPath, $chunkNumber);
            $this->assertFileDoesNotExist($chunkFileName);
        }
    }

    public function testChunkedSigIntHandling(): void
    {
        if (! function_exists('posix_kill')) {
            $this->markTestSkipped('posix_kill is unavailable');
        }

        $chunkCount = 2;

        $this->setOption('configuration', $this->getStubPath() . DIRECTORY_SEPARATOR . 'phpunit_for_sigint_stubs.xml');
        $this->setOption('display-all-issues', 'true');
        $this->setTextFilter('TestStubSigInt.php');
        $this->setOption('chunk-size', '2');
        $this->loadContainer();

        $output = $this->getConsoleOutput();

        $this->assertEquals(0, $this->executeRunner(), $output->getOutput());

        $outputText = $output->getOutput();
        $this->assertStringNotContainsString('Coverage', $outputText);
        $this->assertOutputOrder($output, [
            'PARAUNIT',
            Paraunit::getVersion(),
            '     3',
            'Execution time',
            "Executed: {$chunkCount} chunks, 3 tests",
            'Risky Outcome output:',
            '2 chunks with RISKY OUTCOME:',
        ]);

        $this->assertStringContainsString(TestBTestStubSigInt::class . '::testBrokenTest', $outputText);
        $this->assertStringContainsString(TestCTestStubSigInt::class . '::testBrokenTest', $outputText);
        $this->assertStringContainsString('This test did not perform any assertions', $outputText);

        /** @var ChunkFile $chunkFileService */
        $chunkFileService = $this->getService(ChunkFile::class);
        $fileFullPath = $this->getConfigForStubs();
        $this->assertFileExists($fileFullPath);
        foreach (range(0, $chunkCount - 1) as $chunkNumber) {
            $chunkFileName = $chunkFileService->getChunkFileName($fileFullPath, $chunkNumber);
            $this->assertFileDoesNotExist($chunkFileName);
        }
    }

    private function executeRunner(): int
    {
        /** @var Runner $runner */
        $runner = $this->getService(Runner::class);

        return $runner->run();
    }
}
