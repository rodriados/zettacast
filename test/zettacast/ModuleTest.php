<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Tests binding declarations and binder lifetimes.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Zettacast\AbstractModule;
use Zettacast\ModuleException;

/**
 * Exercises binding collection during module configuration.
 * @since 1.0
 */
final class ModuleTest extends TestCase
{
    /**
     * Attempts reentry during configuration.
     * @return void Fails if nested configuration runs.
     */
    public function testReentryIsRejectedBeforeNestedConfiguration(): void
    {

        /**
         * Attempts nested configuration.
         * @since 1.0
         */
        $module = new class extends AbstractModule {
            public int $calls = 0;

            /**
             * Declares the example bindings.
             * @return void Attempts reentry on the first call.
             */
            protected function configure(): void
            {
                if (++$this->calls === 1) {
                    $this->useBinder(new RecordingBinder());
                }
            }
        };

        try {
            $module->useBinder(new RecordingBinder());
            self::fail('Expected reentry to fail');
        } catch (ModuleException $e) {
            self::assertSame(1, $module->calls);
        }
    }

    /**
     * Retries a module after a configuration error.
     * @return void Fails if a failed configuration prevents reuse.
     */
    public function testRetryAfterConfigurationThrows(): void
    {
        $failure = new RuntimeException('Configuration failed');

        /**
         * Fails once and allows a retry.
         * @since 1.0
         */
        $module = new class ($failure) extends AbstractModule {
            public int $calls = 0;

            /**
             * Stores the failure for the initial attempt.
             * @param RuntimeException $failure The error to raise.
             * @return void Prepares the failing configuration.
             */
            public function __construct(private readonly RuntimeException $failure) {}

            /**
             * Declares the example bindings.
             * @return void Throws on the first call only.
             */
            protected function configure(): void
            {
                if (++$this->calls === 1) {
                    throw $this->failure;
                }
            }
        };

        try {
            $module->useBinder(new RecordingBinder());
            self::fail('Expected configuration to fail');
        } catch (RuntimeException $e) {
            self::assertSame($failure, $e);
        }

        $module->useBinder(new RecordingBinder());
        self::assertSame(2, $module->calls);
    }

    /**
     * Installs the same module into two independent binders.
     * @return void Fails if bindings leak between configurations.
     */
    public function testSequentialConfigurationUsesOnlyTheCurrentBinder(): void
    {
        $module = new ApplicationModule();
        $first = new RecordingBinder();
        $second = new RecordingBinder();

        $first->install($module);
        $second->install($module);

        self::assertSame([[Clock::class, SystemClock::class]], $first->classes);
        self::assertSame($first->classes, $second->classes);
    }

    /**
     * Attempts a binding after configuration has ended.
     * @return void Fails if a binding succeeds after configuration.
     */
    public function testBindingOutsideConfigurationFails(): void
    {

        /**
         * Exposes a binding after configuration.
         * @since 1.0
         */
        $module = new class extends AbstractModule {
            /**
             * Declares the example bindings.
             * @return void Leaves the binder unused.
             */
            protected function configure(): void {}

            /**
             * Attempts a binding after configuration.
             * @return void Fails without an active binder.
             */
            public function declareClock(): void
            {
                $this->bindTo(Clock::class, SystemClock::class);
            }
        };

        $module->useBinder(new RecordingBinder());
        $this->expectException(ModuleException::class);
        $this->expectExceptionMessage('Bindings require an active configure() call.');
        $module->declareClock();
    }

    /**
     * Maps two parameters while leaving the clock unmapped.
     * @return void Fails if parameter mappings are lost or reversed.
     */
    public function testMapsOnlySpecifiedParametersInOneCall(): void
    {
        $binder = new RecordingBinder();

        /**
         * Maps two report parameters together.
         * @since 1.0
         */
        $binder->install(new class extends AbstractModule {
            /**
             * Declares the example bindings.
             * @return void Maps the title and locale.
             */
            protected function configure(): void
            {
                $this->bindInput(Report::class, [
                    'title' => 'reportTitle',
                    'locale' => 'reportLocale',
                ]);
            }
        });

        self::assertSame([
            [Report::class, ['title' => 'reportTitle', 'locale' => 'reportLocale']],
        ], $binder->inputs);
    }

    /**
     * Maps two host parameters to one input.
     * @return void Fails if classes cannot share the same input.
     */
    public function testClassesCanShareAnInputExplicitly(): void
    {
        $binder = new RecordingBinder();

        /**
         * Shares a single host between services.
         * @since 1.0
         */
        $binder->install(new class extends AbstractModule {
            /**
             * Declares the example bindings.
             * @return void Maps both host parameters.
             */
            protected function configure(): void
            {
                $this->bindInput(Database::class, ['host' => 'serverHost']);
                $this->bindInput(Mailer::class, ['host' => 'serverHost']);
            }
        });

        self::assertSame([
            [Database::class, ['host' => 'serverHost']],
            [Mailer::class, ['host' => 'serverHost']],
        ], $binder->inputs);
    }

    /**
     * Distinguishes the two class binding methods.
     * @return void Fails if a singleton becomes a fresh binding.
     */
    public function testSingletonForwarding(): void
    {
        $binder = new RecordingBinder();

        /**
         * Shares the clock across component methods.
         * @since 1.0
         */
        $binder->install(new class extends AbstractModule {
            /**
             * Declares the clock lifetime.
             * @return void Requests one clock per component.
             */
            protected function configure(): void
            {
                $this->bindSingleton(Clock::class, SystemClock::class);
            }
        });

        self::assertSame([], $binder->classes);
        self::assertSame([[Clock::class, SystemClock::class]], $binder->singletons);
    }
}
