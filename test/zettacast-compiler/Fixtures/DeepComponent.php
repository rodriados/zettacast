<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the DeepComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * Exercises DeepComponent analysis.
 * @since 1.0
 */
#[Component(inputs: ['timezone'])]
abstract class DeepComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return Outer The requested object.
     */
    abstract public function outer(): Outer;
}
