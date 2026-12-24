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
    private const string ZETTACAST_GENERATED_NAMESPACE = 'ZettacastGenerated';

    /**
     * Creates the compiled implementation with the given named inputs.
     * @param array<array-key, mixed> $inputs Values keyed by input name.
     * @return static The initialized component.
     * @throws InvalidArgumentException If any key is an integer.
     * @throws ComponentException If the compiled subclass is unavailable.
     */
    final public static function create(array $inputs = []): static
    {
        $implementation = join('\\', [self::ZETTACAST_GENERATED_NAMESPACE, static::class]);

        if (!is_subclass_of($implementation, static::class)) {
            throw ComponentException::implementationNotFound(static::class);
        }

        self::validateInputNames($inputs);
        return new $implementation(...$inputs);
    }

    /**
     * Checks all keys before PHP unpacks the constructor arguments.
     * @param array<array-key, mixed> $inputs Supplied component inputs.
     * @return void Rejects positional arguments.
     */
    private static function validateInputNames(array $inputs): void
    {
        foreach ($inputs as $name => $_) {
            if (is_int($name)) {
                throw ComponentException::inputsMustBeNamed();
            }
        }
    }
}
