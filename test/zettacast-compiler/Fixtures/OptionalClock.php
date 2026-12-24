<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Models the OptionalClock dependency.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\Test\Clock;
use Zettacast\Test\SystemClock;

/**
 * Provides a constructor for dependency analysis.
 * @since 1.0
 */
final readonly class OptionalClock
{
    /**
     * Receives the fixture dependencies.
     * @param ?Clock $clock Constructor input.
     * @param ?SystemClock $fallback Constructor input.
     * @return void Stores the constructor inputs.
     */
    public function __construct(
        public ?Clock $clock = null,
        public ?SystemClock $fallback = null,
    ) {}
}
