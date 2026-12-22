<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares a module without component inputs.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * A component with no declared inputs.
 * @since 1.0
 */
#[Component(modules: [ApplicationModule::class])]
abstract class ModuleComponent extends AbstractComponent {}
