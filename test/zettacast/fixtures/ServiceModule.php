<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Maps shared inputs to two services.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use Zettacast\AbstractModule;

/**
 * Shares explicitly supplied settings between services.
 * @since 1.0
 */
final class ServiceModule extends AbstractModule
{
    /**
     * Declares both consumers of each input.
     * @return void Records the host and clock mappings.
     */
    protected function configure(): void
    {
        foreach ([Database::class, Mailer::class] as $service) {
            $this->bindInput($service, [
                'host' => 'serverHost',
                'clock' => 'clock',
            ]);
        }
    }
}
