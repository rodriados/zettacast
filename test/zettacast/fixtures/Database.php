<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Models a database with a configurable host.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

/**
 * One consumer of the shared host input.
 * @since 1.0
 */
final readonly class Database
{
    /**
     * Configures the service.
     * @param ?string $host The shared server name.
     * @param Clock $clock The service clock.
     * @return void Stores the host.
     */
    public function __construct(
        public ?string $host = 'localhost',
        public Clock $clock = new SystemClock(),
    ) {}
}
