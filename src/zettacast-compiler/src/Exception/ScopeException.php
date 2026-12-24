<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reports scope errors during analysis.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Exception;

use Zettacast\Compiler\Analysis\DependencyPath;

/**
 * Reports scope errors during analysis.
 * @since 1.0
 */
final class ScopeException extends AnalysisException
{
    /**
     * Reports captured method argument.
     * @param string $type Requested type.
     * @param string $parameter Parameter name.
     * @param DependencyPath $path Path to the failure.
     * @return self The analysis failure.
     */
    public static function capturedMethodArgument(string $type, string $parameter, DependencyPath $path): self
    {
        return new self(
            "Singleton $type cannot capture method argument $parameter.",
            ErrorCode::CapturedMethodArgument,
            [$path],
        );
    }
}
