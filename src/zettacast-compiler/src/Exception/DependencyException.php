<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reports dependency errors during analysis.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Exception;

use Zettacast\Compiler\Analysis\DependencyPath;

/**
 * Reports dependency errors during analysis.
 * @since 1.0
 */
final class DependencyException extends AnalysisException
{
    /**
     * Reports circular dependency.
     * @param string $type Requested type.
     * @param DependencyPath $path Path to the failure.
     * @return self The analysis failure.
     */
    public static function circularDependency(string $type, DependencyPath $path): self
    {
        return new self(
            "Constructor cycle through $type.",
            ErrorCode::CircularDependency,
            [$path],
        );
    }

    /**
     * Reports unresolved parameter.
     * @param string $parameter Parameter name.
     * @param DependencyPath $path Path to the failure.
     * @return self The analysis failure.
     */
    public static function unresolvedParameter(string $parameter, DependencyPath $path): self
    {
        return new self(
            "Cannot resolve required parameter $parameter.",
            ErrorCode::UnresolvedParameter,
            [$path],
        );
    }

    /**
     * Reports unsupported signature.
     * @param string $parameter Parameter name.
     * @param DependencyPath $path Path to the failure.
     * @return self The analysis failure.
     */
    public static function unsupportedSignature(string $parameter, DependencyPath $path): self
    {
        return new self(
            "Unsupported signature for $parameter.",
            ErrorCode::UnsupportedSignature,
            [$path],
        );
    }
}
