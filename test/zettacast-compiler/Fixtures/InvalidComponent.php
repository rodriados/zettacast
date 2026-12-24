<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the InvalidComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;
use Zettacast\Test\Report;

/**
 * Exercises InvalidComponent analysis.
 * @since 1.0
 */
#[Component(modules: [InvalidClock::class])]
abstract class InvalidComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @param string $title Method argument.
     * @return Report The requested object.
     */
    abstract public function report(string $title): Report;
}
