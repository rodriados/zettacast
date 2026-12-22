<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Defines how a binder installs modules.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

/**
 * Collects bindings and other configuration from application modules.
 * @since 1.0
 */
interface BinderInterface
{
    /**
     * Installs another module into this binder.
     * @param ModuleInterface $module The module whose bindings to include.
     * @return void Adds the module's bindings to this binder.
     */
    public function install(ModuleInterface $module): void;
}
