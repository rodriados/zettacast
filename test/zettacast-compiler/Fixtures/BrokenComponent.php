<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the BrokenComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * Exercises BrokenComponent analysis.
 * @since 1.0
 */
#[Component(modules: [BrokenModule::class])]
abstract class BrokenComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return Pair The requested object.
     */
    abstract public function pair(): Pair;
}
