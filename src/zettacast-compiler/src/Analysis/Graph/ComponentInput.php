<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Describes a named input and its required flag.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Graph;

use ReflectionNamedType;

/**
 * Describes a named input and its required flag.
 * @since 1.0
 */
final readonly class ComponentInput
{
    /**
     * Creates the ComponentInput record.
     * @param string $name Input name.
     * @param ReflectionNamedType $type Type.
     * @param class-string $declaringClass Type context.
     * @param bool $required Whether omission is invalid.
     * @return void Initializes the record.
     */
    public function __construct(
        public string $name,
        public ReflectionNamedType $type,
        public string $declaringClass,
        public bool $required,
    ) {}
}
