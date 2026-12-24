<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Traces an entry point to a dependency.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis;

use ReflectionMethod;

/**
 * Traces an entry point to a dependency.
 * @since 1.0
 */
final readonly class DependencyPath
{
    /**
     * Creates the DependencyPath record.
     * @param ReflectionMethod $entryPoint Root.
     * @param list<DependencyStep> $steps Edges in traversal order.
     * @return void Initializes the record.
     */
    public function __construct(
        public ReflectionMethod $entryPoint,
        public array $steps,
    ) {}
}
