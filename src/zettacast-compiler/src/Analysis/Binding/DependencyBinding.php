<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Maps a requested type to a scoped implementation.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Binding;

use Zettacast\Compiler\Analysis\Graph\Scope;

/**
 * Maps a requested type to a scoped implementation.
 * @since 1.0
 */
final readonly class DependencyBinding implements BindingInterface
{
    /**
     * Creates the DependencyBinding record.
     * @param class-string $module Declaring module.
     * @param class-string $abstraction Requested type.
     * @param class-string $implementation Concrete type.
     * @param Scope $scope Object lifetime.
     * @return void Initializes the record.
     */
    public function __construct(
        public string $module,
        public string $abstraction,
        public string $implementation,
        public Scope $scope,
    ) {}
}
