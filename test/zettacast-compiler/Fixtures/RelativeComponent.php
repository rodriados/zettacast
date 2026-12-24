<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the RelativeComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * Exercises RelativeComponent analysis.
 * @since 1.0
 */
#[Component]
abstract class RelativeComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @param RelativeBase $peer Method argument.
     * @return RelativeChild The requested object.
     */
    abstract public function peer(RelativeBase $peer): RelativeChild;

    /**
     * Declares a test entry point.
     * @param ?RelativeBase $peer Method argument.
     * @return Inherited An object using the inherited constructor.
     */
    abstract public function base(?RelativeBase $peer): Inherited;
}
