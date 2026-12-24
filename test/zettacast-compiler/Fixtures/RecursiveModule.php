<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares RecursiveModule for analysis tests.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\BinderInterface;
use Zettacast\ModuleInterface;

/**
 * Supplies the RecursiveModule test bindings.
 * @since 1.0
 */
final class RecursiveModule implements ModuleInterface
{
    /**
     * Configures the test graph.
     * @param BinderInterface $binder Destination for declarations.
     * @return void Registers the fixture bindings.
     */
    public function useBinder(BinderInterface $binder): void
    {
        $binder->install(new self());
    }
}
