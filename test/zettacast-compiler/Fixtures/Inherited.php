<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Inherits a constructor whose parameter uses self.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

/**
 * Keeps the type context of the parent constructor.
 * @since 1.0
 */
final readonly class Inherited extends RelativeBase {}
