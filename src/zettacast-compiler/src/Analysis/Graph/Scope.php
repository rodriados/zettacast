<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Defines the lifetime of a construction.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Graph;

/**
 * Defines the lifetime of a construction.
 * @since 1.0
 */
enum Scope
{
    case Transient;
    case Singleton;
}
