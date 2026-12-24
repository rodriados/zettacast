<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares NestedModule for analysis tests.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\BinderInterface;
use Zettacast\ModuleInterface;
use Zettacast\Test\ApplicationModule;
use Zettacast\Test\Clock;
use Zettacast\Test\SystemClock;

/**
 * Supplies the NestedModule test bindings.
 * @since 1.0
 */
final class NestedModule implements ModuleInterface
{
    /**
     * Configures the test graph.
     * @param BinderInterface $binder Destination for declarations.
     * @return void Registers the fixture bindings.
     */
    public function useBinder(BinderInterface $binder): void
    {
        $binder->install(new ApplicationModule());
        $binder->bindTo(Clock::class, SystemClock::class);
        $binder->install(new ClockZone());
    }
}
