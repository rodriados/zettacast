<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Models the UnionArgument dependency.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

/**
 * Provides a constructor for dependency analysis.
 * @since 1.0
 */
final readonly class UnionArgument
{
    /**
     * Receives the fixture dependencies.
     * @param int|string $number Constructor input.
     * @return void Stores the constructor inputs.
     */
    public function __construct(
        public int|string $number,
    ) {}
}
