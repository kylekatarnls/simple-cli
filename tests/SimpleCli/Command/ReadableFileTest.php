<?php

namespace Tests\SimpleCli\Command;

use Closure;
use Tests\SimpleCli\DemoApp\FileCli;
use Tests\SimpleCli\TestCase;

class ReadableFileTest extends TestCase
{
    /**
     * @covers \SimpleCli\Attribute\ReadableFile::proceed
     * @covers \SimpleCli\Attribute\WritableFile::proceed
     * @covers \SimpleCli\Trait\Validations::validateValueWith
     * @covers \SimpleCli\Trait\Validations::validateExpectedOptions
     */
    public function testCopy(): void
    {
        static::assertOutput(
            'copy '.__FILE__.' to '.sys_get_temp_dir()."/out\n",
            static function () {
                $command = new FileCli();
                $command('file', 'copy', '-i', __FILE__, '-o', sys_get_temp_dir().'/out');
            },
        );

        static::assertOutput(
            'copy '.__FILE__.' to '.sys_get_temp_dir().DIRECTORY_SEPARATOR."out\n",
            self::withTempDir(static function () {
                $command = new FileCli();
                $command('file', 'copy', '-i', __FILE__, '-o', 'out');
            }),
        );

        static::assertOutput(
            'copy '.sys_get_temp_dir().DIRECTORY_SEPARATOR.'dup.txt to '.
            sys_get_temp_dir().DIRECTORY_SEPARATOR."out\n",
            self::withTempDir(static function () {
                copy(__FILE__, sys_get_temp_dir().DIRECTORY_SEPARATOR.'dup.txt');
                $command = new FileCli();
                $command('file', 'copy', '-i', 'dup.txt', '-o', 'out');
            }),
        );

        static::assertOutput(
            '[ESCAPE][0;31mValidation failed for inputFile: '.
            var_export('i-do-not-exist/dup.txt', true).
            ' is not a readable file path.[ESCAPE][0m',
            self::withTempDir(static function () {
                $command = new FileCli();
                $command('file', 'copy', '-i', 'i-do-not-exist/dup.txt', '-o', 'out');
            }),
        );

        static::assertOutput(
            '[ESCAPE][0;31mValidation failed for outputFile: '.
            var_export('i-do-not-exist/out', true).
            ' is not a writable file path.[ESCAPE][0m',
            self::withTempDir(static function () {
                $command = new FileCli();
                $command('file', 'copy', '-i', 'dup.txt', '-o', 'i-do-not-exist/out');
            }),
        );
    }

    private static function withTempDir(Closure $callback): Closure
    {
        return static function () use ($callback): void {
            $workingDirectory = getcwd();
            chdir(sys_get_temp_dir());
            $callback();

            if (is_string($workingDirectory)) {
                chdir($workingDirectory);
            }
        };
    }
}
