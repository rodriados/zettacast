<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the SharedComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;
use Zettacast\Test\Report;
use Zettacast\Test\SystemClock;

/**
 * Exercises SharedComponent analysis.
 * @since 1.0
 */
#[Component(modules: [SharedClock::class], inputs: ['timezone'])]
abstract class SharedComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @param string $title Method argument.
     * @return Report The requested object.
     */
    abstract public function first(string $title): Report;

    /**
     * Declares a test entry point.
     * @param string $title Method argument.
     * @return Report The requested object.
     */
    abstract public function second(string $title): Report;

    /**
     * Declares a test entry point.
     * @return SystemClock The requested object.
     */
    abstract public function direct(): SystemClock;
}
