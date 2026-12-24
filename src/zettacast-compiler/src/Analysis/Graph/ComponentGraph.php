<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Describes a validated component.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Graph;

/**
 * Describes a validated component.
 * @since 1.0
 */
final readonly class ComponentGraph
{
    /**
     * Creates the ComponentGraph record.
     * @param class-string $component Component class.
     * @param array<string, ComponentInput> $inputs Inputs.
     * @param array<string, EntryPoint> $entryPoints Methods.
     * @return void Initializes the record.
     */
    public function __construct(
        public string $component,
        public array $inputs,
        public array $entryPoints,
    ) {}
}
