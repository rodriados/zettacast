<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares SharedReport for analysis tests.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractModule;
use Zettacast\Test\Clock;
use Zettacast\Test\Report;
use Zettacast\Test\SystemClock;

/**
 * Supplies the SharedReport test bindings.
 * @since 1.0
 */
final class SharedReport extends AbstractModule
{
    /**
     * Configures the test graph.
     * @return void Registers the fixture bindings.
     */
    protected function configure(): void
    {
        $this->bindSingleton(Report::class, Report::class);
        $this->bindTo(Clock::class, SystemClock::class);
    }
}
