<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Tests module reentry, cleanup and exception chaining.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use PHPUnit\Framework\TestCase;
use Zettacast\AbstractModule;
use Zettacast\BinderInterface;
use Zettacast\ModuleException;
use Zettacast\ZettacastException;

/**
 * Exercises module cleanup and exception handling when configuration fails.
 * @since 1.0
 */
final class ModuleLifecycleTest extends TestCase
{
    /**
     * Checks that a rejected nested call leaves the module available for reuse.
     * @return void Fails if reentry succeeds or a later retry fails.
     */
    public function testReentryFailsAndReleasesTheBinder(): void
    {
        $binder = $this->createStub(BinderInterface::class);

        /**
         * Attempts reentry only on the first call so a retry can succeed.
         * @since 1.0
         */
        $module = new class ($binder) extends AbstractModule {
            public int $calls = 0;

            /**
             * Prepares the module for a nested call.
             * @param BinderInterface $binder The binder to reuse on reentry.
             * @return void Stores the binder for the first attempt.
             */
            public function __construct(private readonly BinderInterface $binder) {}

            /**
             * Attempts reentry during the first configuration only.
             * @return void Counts each attempt, including a failed one.
             */
            protected function configure(): void
            {
                if (++$this->calls === 1) {
                    $this->useBinder($this->binder);
                }
            }
        };

        try {
            $module->useBinder($binder);
            self::fail('Expected module reentry to fail.');
        } catch (ModuleException $e) {
            self::assertSame('Re-entry to modules is not allowed.', $e->getMessage());
        }

        $module->useBinder($binder);
        self::assertSame(2, $module->calls);
    }

    /**
     * Checks that callers can recover the original cause of a module failure.
     * @return void Fails if the exception loses its original cause.
     */
    public function testExceptionPreservesPreviousFailure(): void
    {
        $cause = ZettacastException::notImplemented('configure');
        self::assertSame($cause, ModuleException::expectedModule($cause)->getPrevious());
        self::assertSame($cause, ModuleException::configurationRequired($cause)->getPrevious());
        self::assertSame($cause, ModuleException::reentryIsNotAllowed($cause)->getPrevious());
    }
}
