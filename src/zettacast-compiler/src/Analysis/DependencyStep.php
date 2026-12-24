<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Records a constructor edge and its binding.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis;

use ReflectionParameter;
use Zettacast\Compiler\Analysis\Binding\DependencyBinding;

/**
 * Records a constructor edge and its binding.
 * @since 1.0
 */
final readonly class DependencyStep
{
    /**
     * Creates the DependencyStep record.
     * @param ReflectionParameter $parameter Edge.
     * @param ?DependencyBinding $binding Mapping.
     * @return void Initializes the record.
     */
    public function __construct(
        public ReflectionParameter $parameter,
        public ?DependencyBinding $binding = null,
    ) {}
}
