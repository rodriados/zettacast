<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Pairs a method with its construction plan.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Graph;

use ReflectionMethod;

/**
 * Pairs a method with its construction plan.
 * @since 1.0
 */
final readonly class EntryPoint
{
    /**
     * Creates the EntryPoint record.
     * @param ReflectionMethod $method Factory method.
     * @param Construction $result Return plan.
     * @return void Initializes the record.
     */
    public function __construct(
        public ReflectionMethod $method,
        public Construction $result,
    ) {}
}
