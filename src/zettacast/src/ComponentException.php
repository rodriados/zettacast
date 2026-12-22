<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reports missing component implementations.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

/**
 * A failure to locate a compiled component.
 * @since 1.0
 */
final class ComponentException extends ZettacastException
{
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
