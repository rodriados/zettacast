<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the ScalarComponent fixture.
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
 * Exercises ScalarComponent analysis.
 * @since 1.0
 */
#[Component(modules: [ApplicationModule::class])]
abstract class ScalarComponent extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return Report The requested object.
     */
    abstract public function report(): Report;
}
