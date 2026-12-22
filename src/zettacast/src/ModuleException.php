<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reports errors during module configuration.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

use Throwable;

/**
 * The exception type for all errors related to modules.
 * @phpstan-consistent-constructor
 * @since 1.0
 */
class ModuleException extends ZettacastException
{
    /**
     * Reports an attempt to configure a module that is already active.
     * @param Throwable|null $previous The underlying failure, if any.
     * @return static An exception describing the rejected reentry.
     */
    public static function reentryIsNotAllowed(?Throwable $previous = null): static
    {
        return new static(
            message: "Re-entry to modules is not allowed.",
            previous: $previous,
        );
    }
}
