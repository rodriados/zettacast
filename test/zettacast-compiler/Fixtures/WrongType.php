<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the WrongType fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;
use Zettacast\Test\ApplicationModule;
use Zettacast\Test\Report;

/**
 * Exercises WrongType analysis.
 * @since 1.0
 */
#[Component(modules: [ApplicationModule::class])]
abstract class WrongType extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @param int $title Method argument.
     * @return Report The requested object.
     */
    abstract public function report(int $title): Report;
}
