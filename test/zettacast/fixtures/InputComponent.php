<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares an input without modules.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * A component that needs no application constructor.
 * @since 1.0
 */
#[Component(inputs: ['timezone'])]
abstract class InputComponent extends AbstractComponent {}
