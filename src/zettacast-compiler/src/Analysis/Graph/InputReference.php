<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file References an input by its component name.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Graph;

/**
 * References an input by its component name.
 * @since 1.0
 */
final readonly class InputReference implements ArgumentInterface
{
    /**
     * Creates the InputReference record.
     * @param string $name Mapped input name.
     * @return void Initializes the record.
     */
    public function __construct(
        public string $name,
    ) {}
}
