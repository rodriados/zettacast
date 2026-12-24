<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares BrokenModule for analysis tests.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use RuntimeException;
use Zettacast\AbstractModule;

/**
 * Supplies the BrokenModule test bindings.
 * @since 1.0
 */
final class BrokenModule extends AbstractModule
{
    /**
     * Configures the test graph.
     * @return void Registers the fixture bindings.
     */
    protected function configure(): void
    {
        throw new RuntimeException('Broken fixture.');
    }
}
