<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Leaves the constructor default to PHP.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Graph;

/**
 * Leaves the constructor default to PHP.
 * @since 1.0
 */
final readonly class OmittedArgument implements ArgumentInterface {}
