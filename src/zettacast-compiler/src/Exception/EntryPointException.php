<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reports entry point errors during analysis.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Exception;

use ReflectionNamedType;
use Throwable;
use Zettacast\Compiler\Analysis\DependencyPath;
use Zettacast\Compiler\Analysis\Graph\MethodArgument;

/**
 * Reports entry point errors during analysis.
 * @since 1.0
 */
final class EntryPointException extends AnalysisException
{
    /**
     * Reports a class that lacks the required component declaration.
     * @param class-string $component Class submitted for analysis.
     * @return self The declaration failure.
     */
    public static function expectedAbstractComponent(string $component): self
    {
        return new self(
            "Expected an abstract class with exactly one #[Component]. Received $component.",
            ErrorCode::InvalidEntryPoint,
        );
    }

    /**
     * Preserves the failure raised while instantiating the attribute.
     * @param class-string $component Class declaring the attribute.
     * @param Throwable $previous Original attribute failure.
     * @return self The metadata failure with its original cause.
     */
    public static function invalidComponentMetadata(string $component, Throwable $previous): self
    {
        return new self(
            "Cannot instantiate #[Component] on $component.",
            ErrorCode::InvalidEntryPoint,
            previous: $previous,
        );
    }

    /**
     * Reports invalid entry point.
     * @param string $reason Cause of the failure.
     * @param list<DependencyPath> $paths Affected consumers.
     * @return self The analysis failure.
     */
    public static function invalidEntryPoint(string $reason, array $paths): self
    {
        return new self(
            "Invalid component or entry point. $reason",
            ErrorCode::InvalidEntryPoint,
            $paths,
        );
    }

    /**
     * Reports a method argument incompatible with its constructor parameter.
     * @param MethodArgument $argument Argument supplied by the entry point.
     * @param ReflectionNamedType $expected Constructor parameter type.
     * @param DependencyPath $path Path to the parameter.
     * @return self The argument type mismatch.
     */
    public static function incompatibleMethodArgument(
        MethodArgument $argument,
        ReflectionNamedType $expected,
        DependencyPath $path,
    ): self {
        return self::invalidEntryPoint(
            "Argument $argument->name expects $expected, received {$argument->type}.",
            [$path],
        );
    }

    /**
     * Reports unused method argument.
     * @param string $parameter Parameter name.
     * @param DependencyPath $path Path to the failure.
     * @return self The analysis failure.
     */
    public static function unusedMethodArgument(string $parameter, DependencyPath $path): self
    {
        return new self(
            "No matching result parameter for $parameter.",
            ErrorCode::UnusedMethodArgument,
            [$path],
        );
    }
}
