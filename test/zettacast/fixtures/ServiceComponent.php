<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the ServiceComponent fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * Exercises ServiceComponent analysis.
 * @since 1.0
 */
#[Component(modules: [ServiceModule::class], inputs: ['serverHost', 'clock'])]
abstract class ServiceComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return Database The requested object.
     */
    abstract public function database(): Database;

    /**
     * Declares a test entry point.
     * @return Mailer The requested object.
     */
    abstract public function mailer(): Mailer;
}
