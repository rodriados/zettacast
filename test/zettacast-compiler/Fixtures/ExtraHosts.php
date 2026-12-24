<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares ExtraHosts for analysis tests.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

use Zettacast\AbstractModule;
use Zettacast\Test\Database;

/**
 * Supplies the ExtraHosts test bindings.
 * @since 1.0
 */
final class ExtraHosts extends AbstractModule
{
    /**
     * Configures the test graph.
     * @return void Registers the fixture bindings.
     */
    protected function configure(): void
    {
        $this->bindInput(Database::class, ['host' => 'serverHost']);
        $this->bindInput(RequiredServer::class, ['host' => 'serverHost']);
        $this->bindInput(OtherServer::class, ['host' => 'serverHost']);
        $this->bindInput(InvalidServer::class, ['host' => 'serverHost']);
    }
}
