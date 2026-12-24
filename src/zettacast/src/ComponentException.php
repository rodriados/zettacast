<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reports failures during component creation.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

use InvalidArgumentException;

/**
 * Reports component lookup and input errors.
 * @since 1.0
 */
final class ComponentException extends ZettacastException
{
    /**
     * Reports an integer key in the component input map.
     * @return InvalidArgumentException The named input requirement.
     */
    public static function inputsMustBeNamed(): InvalidArgumentException
    {
        return new InvalidArgumentException('Component inputs must be keyed by name.');
    }

    /**
     * Explains how to make a compiled component available.
     * @param class-string $component The requested component class.
     * @return self The lookup failure with recovery instructions.
     */
    public static function implementationNotFound(string $component): self
    {
        return new self(
            "Missing implementation for $component. Compile the component and check the application autoloader.",
        );
    }
}
