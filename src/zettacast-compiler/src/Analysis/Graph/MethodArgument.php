<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Supplies an argument from a component method.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Graph;

use ReflectionNamedType;

/**
 * Supplies an argument from a component method.
 * @since 1.0
 */
final readonly class MethodArgument implements ArgumentInterface
{
    /**
     * Creates the MethodArgument record.
     * @param string $name Argument name.
     * @param ReflectionNamedType $type Type.
     * @param class-string $declaringClass Type context.
     * @return void Initializes the record.
     */
    public function __construct(
        public string $name,
        public ReflectionNamedType $type,
        public string $declaringClass,
    ) {}
}
