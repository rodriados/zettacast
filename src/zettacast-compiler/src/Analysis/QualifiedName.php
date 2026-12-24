<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Formats qualified method and constructor parameter names.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis;

use ReflectionMethod;

/**
 * Keeps names consistent across binding lookups and diagnostics.
 * @internal
 * @since 1.0
 */
final class QualifiedName
{
    /**
     * Qualifies a method with its declaring class.
     * @param ReflectionMethod $method Method being analyzed.
     * @return string The method in ClassName::method form.
     */
    public static function method(ReflectionMethod $method): string
    {
        return $method->class . '::' . $method->name;
    }

    /**
     * Qualifies a parameter with its concrete consumer.
     * @param string $class Consumer class name.
     * @param string $parameter Parameter name without the dollar sign.
     * @return string The parameter in ClassName::$parameter form.
     */
    public static function parameter(string $class, string $parameter): string
    {
        return $class . '::$' . $parameter;
    }
}
