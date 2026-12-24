<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the InvalidMapping fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;
use Zettacast\Test\Database;

/**
 * Exercises InvalidMapping analysis.
 * @since 1.0
 */
#[Component(modules: [BadMapping::class], inputs: ['host'])]
abstract class InvalidMapping extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return Database The requested object.
     */
    abstract public function database(): Database;
}
