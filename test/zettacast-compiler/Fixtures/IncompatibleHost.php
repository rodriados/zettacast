<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the IncompatibleHost fixture.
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
 * Exercises IncompatibleHost analysis.
 * @since 1.0
 */
#[Component(modules: [ExtraHosts::class], inputs: ['serverHost'])]
abstract class IncompatibleHost extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return InvalidServer The requested object.
     */
    abstract public function other(): InvalidServer;

    /**
     * Declares a test entry point.
     * @return Database The requested object.
     */
    abstract public function database(): Database;
}
