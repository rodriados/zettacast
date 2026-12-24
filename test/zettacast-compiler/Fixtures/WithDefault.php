<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Models the WithDefault dependency.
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
final readonly class WithDefault
{
    private const string LABEL = 'local';

    /**
     * Receives the fixture dependencies.
     * @param Counter $counter Constructor input.
     * @param string $label Constant default.
     * @return void Stores the constructor inputs.
     */
    public function __construct(
        public Counter $counter = new Counter(),
        public string $label = self::LABEL,
    ) {}
}
