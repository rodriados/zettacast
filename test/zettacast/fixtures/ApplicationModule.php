<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Selects the system clock for reports.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use Zettacast\AbstractModule;

/**
 * Counts configuration calls to detect runtime execution.
 * @since 1.0
 */
final class ApplicationModule extends AbstractModule
{
    public static int $configurations = 0;

    /**
     * Declares the example bindings.
     * @return void Selects the system clock.
     */
    protected function configure(): void
    {
        ++self::$configurations;
        $this->bindTo(Clock::class, SystemClock::class);
    }
}
