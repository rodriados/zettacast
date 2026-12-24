<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Describes an ordered constructor call.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Graph;

/**
 * Describes an ordered constructor call.
 * @since 1.0
 */
final readonly class Construction implements ArgumentInterface
{
    /**
     * Creates the Construction record.
     * @param class-string $type Requested type.
     * @param class-string $implementation Class to build.
     * @param Scope $scope Object lifetime.
     * @param list<ArgumentInterface> $arguments Sources.
     * @return void Initializes the record.
     */
    public function __construct(
        public string $type,
        public string $implementation,
        public Scope $scope,
        public array $arguments,
    ) {}
}
