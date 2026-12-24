<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Identifies the origin of a module declaration.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Binding;

/**
 * Identifies the origin of a module declaration.
 * @since 1.0
 */
interface BindingInterface
{
    public string $module { get; }
}
