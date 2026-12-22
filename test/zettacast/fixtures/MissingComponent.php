<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Exercises lookup with no compiled implementation.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * A component deliberately left without an implementation.
 * @since 1.0
 */
#[Component]
abstract class MissingComponent extends AbstractComponent {}
