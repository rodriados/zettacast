<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares BadMapping for analysis tests.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractModule;
use Zettacast\Test\Database;

/**
 * Supplies the BadMapping test bindings.
 * @since 1.0
 */
final class BadMapping extends AbstractModule
{
    /**
     * Configures the test graph.
     * @return void Registers the fixture bindings.
     */
    protected function configure(): void
    {
        $this->bindInput(Database::class, ['absent' => 'host']);
    }
}
