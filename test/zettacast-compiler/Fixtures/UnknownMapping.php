<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the UnknownMapping fixture.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;
use Zettacast\Test\SystemClock;

/**
 * Exercises UnknownMapping analysis.
 * @since 1.0
 */
#[Component(modules: [ClockZone::class])]
abstract class UnknownMapping extends AbstractComponent
{
    /**
     * Declares a test entry point.
     * @return SystemClock The requested object.
     */
    abstract public function clock(): SystemClock;
}
