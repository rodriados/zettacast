<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Carries a diagnostic and its dependency paths.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Exception;

use Throwable;
use Zettacast\Compiler\Analysis\DependencyPath;
use Zettacast\ZettacastException;

/**
 * Base failure for component analysis.
 * @since 1.0
 */
abstract class AnalysisException extends ZettacastException
{
    /**
     * Preserves the machine-readable cause and its context.
     * @param string $message Human-readable cause.
     * @param ErrorCode $error Diagnostic identifier.
     * @param list<DependencyPath> $paths Affected dependency paths.
     * @param ?Throwable $previous Underlying error, when available.
     * @return void Initializes the diagnostic.
     */
    protected function __construct(
        string $message,
        public readonly ErrorCode $error,
        public readonly array $paths = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $error->value, $previous);
    }
}
