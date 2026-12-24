<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reports binding errors during analysis.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Exception;

use Throwable;
use Zettacast\Compiler\Analysis\DependencyPath;
use Zettacast\ModuleException;

/**
 * Reports binding errors during analysis.
 * @since 1.0
 */
final class BindingException extends AnalysisException
{
    /**
     * Reports missing binding.
     * @param string $type Requested type.
     * @param DependencyPath $path Path to the failure.
     * @return self The analysis failure.
     */
    public static function missingBinding(string $type, DependencyPath $path): self
    {
        return new self(
            "No implementation was bound to $type.",
            ErrorCode::MissingBinding,
            [$path],
        );
    }

    /**
     * Reports invalid implementation.
     * @param string $type Requested type.
     * @param string $implementation Selected class.
     * @param DependencyPath $path Path to the failure.
     * @return self The analysis failure.
     */
    public static function invalidImplementation(string $type, string $implementation, DependencyPath $path): self
    {
        return new self(
            "Cannot construct $implementation as $type.",
            ErrorCode::InvalidImplementation,
            [$path],
        );
    }

    /**
     * Reports conflicting binding.
     * @param string $key Conflicting binding key.
     * @param string $first Original declaration.
     * @param string $second New declaration.
     * @return self The analysis failure.
     */
    public static function conflictingBinding(string $key, string $first, string $second): self
    {
        return new self(
            "Conflicting bindings for $key. $first conflicts with $second.",
            ErrorCode::ConflictingBinding,
        );
    }

    /**
     * Reports an attempt to install a module already being configured.
     * @param class-string $module The active module class.
     * @return self The binding failure with its module cause.
     */
    public static function reentryIsNotAllowed(string $module): self
    {
        return self::invalidModule($module, ModuleException::reentryIsNotAllowed());
    }

    /**
     * Reports invalid module.
     * @param string $module Module class.
     * @param Throwable $previous Configuration failure.
     * @return self The analysis failure.
     */
    public static function invalidModule(string $module, Throwable $previous): self
    {
        return new self(
            "Cannot configure module $module. {$previous->getMessage()}",
            ErrorCode::InvalidModule,
            previous: $previous,
        );
    }
}
