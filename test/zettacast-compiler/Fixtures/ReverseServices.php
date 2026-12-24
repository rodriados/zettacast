<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the ReverseServices fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;
use Zettacast\Test\Database;
use Zettacast\Test\Mailer;
use Zettacast\Test\ServiceModule;

/**
 * Exercises ReverseServices analysis.
 * @since 1.0
 */
#[Component(modules: [ServiceModule::class], inputs: ['serverHost', 'clock'])]
abstract class ReverseServices extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return Mailer The requested object.
     */
    abstract public function mailer(): Mailer;

    /**
     * Declares a test entry point.
     * @return Database The requested object.
     */
    abstract public function database(): Database;
}
