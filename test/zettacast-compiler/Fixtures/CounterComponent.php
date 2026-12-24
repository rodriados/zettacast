<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the CounterComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * Exercises CounterComponent analysis.
 * @since 1.0
 */
#[Component(inputs: ['counter', 'label'])]
abstract class CounterComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return WithDefault The requested object.
     */
    abstract public function counter(): WithDefault;
}
