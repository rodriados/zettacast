<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the BoundComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;
use Zettacast\Test\ApplicationModule;

/**
 * Exercises BoundComponent analysis.
 * @since 1.0
 */
#[Component(modules: [ApplicationModule::class])]
abstract class BoundComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return OptionalClock The requested object.
     */
    abstract public function clock(): OptionalClock;
}
