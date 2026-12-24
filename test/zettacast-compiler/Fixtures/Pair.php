<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Models the Pair dependency.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\Test\SystemClock;

/**
 * Provides a constructor for dependency analysis.
 * @since 1.0
 */
final readonly class Pair
{
    /**
     * Receives the fixture dependencies.
     * @param SystemClock $first Constructor input.
     * @param SystemClock $second Constructor input.
     * @return void Stores the constructor inputs.
     */
    public function __construct(
        public SystemClock $first,
        public SystemClock $second,
    ) {}
}
