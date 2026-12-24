<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Tracks a constructor during iterative traversal.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Resolution;

use ReflectionParameter;
use Zettacast\Compiler\Analysis\DependencyStep;
use Zettacast\Compiler\Analysis\Graph\ArgumentInterface;
use Zettacast\Compiler\Analysis\Graph\Scope;

/**
 * Tracks a constructor during iterative traversal.
 * @since 1.0
 */
final class ResolutionFrame
{
    /** @var list<ArgumentInterface> */
    public array $arguments = [];

    /**
     * Creates the ResolutionFrame record.
     * @param class-string $type Requested type.
     * @param class-string $implementation Class to build.
     * @param Scope $scope Object lifetime.
     * @param list<ReflectionParameter> $parameters Slots.
     * @param ?DependencyStep $incoming Parent edge.
     * @return void Initializes the record.
     */
    public function __construct(
        public readonly string $type,
        public readonly string $implementation,
        public readonly Scope $scope,
        public readonly array $parameters,
        public readonly ?DependencyStep $incoming,
    ) {}

    /**
     * Only the result constructor accepts entry point arguments.
     * @return bool Whether this frame represents the method result.
     */
    public function isRoot(): bool
    {
        return $this->incoming === null;
    }

    /**
     * Each completed argument fills one constructor parameter in order.
     * @return ?ReflectionParameter The next open slot, or null when done.
     */
    public function nextParameter(): ?ReflectionParameter
    {
        return $this->parameters[count($this->arguments)] ?? null;
    }
}
