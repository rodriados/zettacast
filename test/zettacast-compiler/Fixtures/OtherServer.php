<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Models the OtherServer dependency.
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
final readonly class OtherServer
{
    /**
     * Receives the fixture dependencies.
     * @param ?string $host Constructor input.
     * @return void Stores the constructor inputs.
     */
    public function __construct(
        public ?string $host = 'localhost',
    ) {}
}
