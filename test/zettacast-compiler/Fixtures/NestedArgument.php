<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the NestedArgument fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * Exercises NestedArgument analysis.
 * @since 1.0
 */
#[Component]
abstract class NestedArgument extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @param string $timezone Method argument.
     * @return Pair The requested object.
     */
    abstract public function pair(string $timezone): Pair;
}
