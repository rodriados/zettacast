<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the RepeatedHost fixture.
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
 * Exercises RepeatedHost analysis.
 * @since 1.0
 */
#[Component(modules: [ExtraHosts::class], inputs: ['serverHost'])]
abstract class RepeatedHost extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return OtherServer The requested object.
     */
    abstract public function other(): OtherServer;

    /**
     * Declares a test entry point.
     * @return Database The requested object.
     */
    abstract public function database(): Database;
}
