<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Creates components from autoloadable implementations.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

use InvalidArgumentException;

/**
 * The inherited entry point for compiled components.
 * @since 1.0
 */
abstract class AbstractComponent
{
    /**
     * Creates the compiled implementation with the given named inputs.
     * @param array<array-key, mixed> $inputs Values keyed by input name.
     * @return static The initialized component.
     * @throws InvalidArgumentException If any key is an integer.
     * @throws ComponentException If the compiled subclass is unavailable.
     */
    final public static function create(array $inputs = []): static
    {
        $implementation = 'ZettacastGenerated\\' . static::class;
        if (!is_subclass_of($implementation, static::class)) {
            throw ComponentException::implementationNotFound(static::class);
        }

        foreach (array_keys($inputs) as $name) {
            if (is_int($name)) {
                throw new InvalidArgumentException('Component inputs must be keyed by name.');
            }
        }

        return new $implementation(...$inputs);
    }
}
