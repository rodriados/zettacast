<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Maps one parameter to a component input.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Binding;

/**
 * Maps one parameter to a component input.
 * @since 1.0
 */
final readonly class InputBinding implements BindingInterface
{
    /**
     * Creates the InputBinding record.
     * @param class-string $module Declaring module.
     * @param class-string $class Consumer.
     * @param string $parameter Constructor parameter.
     * @param string $input Input name.
     * @return void Initializes the record.
     */
    public function __construct(
        public string $module,
        public string $class,
        public string $parameter,
        public string $input,
    ) {}
}
