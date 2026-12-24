<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the UnionComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * Exercises UnionComponent analysis.
 * @since 1.0
 */
#[Component]
abstract class UnionComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return UnionArgument The requested object.
     */
    abstract public function number(): UnionArgument;
}
