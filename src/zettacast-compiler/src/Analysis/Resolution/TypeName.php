<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Interprets relative types in their declaring class.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Resolution;

use ReflectionNamedType;

/**
 * Resolves relative names before comparison and lookup.
 * @since 1.0
 */
final class TypeName
{
    /**
     * Interprets a type in the original declaration.
     * @param ReflectionNamedType $type Reflected type.
     * @param class-string $context Declaring class.
     * @return string The class or built-in type name.
     */
    public static function resolve(ReflectionNamedType $type, string $context): string
    {
        return match ($type->getName()) {
            'self' => $context,
            'parent' => get_parent_class($context) ?: 'parent',
            default => $type->getName(),
        };
    }
}
