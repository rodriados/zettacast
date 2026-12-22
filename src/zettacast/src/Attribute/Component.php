<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares a component’s modules and named inputs.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Attribute;

use Attribute;
use Zettacast\ModuleInterface;

/**
 * Build-time metadata for an abstract component.
 * @since 1.0
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class Component
{
    /**
     * Describes the inputs and modules available at build time.
     * @param list<class-string<ModuleInterface>> $modules Module names.
     * @param list<string> $inputs Accepted component input names.
     * @return void Stores the component metadata.
     */
    public function __construct(
        public array $modules = [],
        public array $inputs = [],
    ) {}
}
