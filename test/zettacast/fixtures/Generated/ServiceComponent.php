<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Preserves omitted inputs in handwritten output.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace ZettacastGenerated\Zettacast\Test;

use Zettacast\Test\Clock;
use Zettacast\Test\Database;
use Zettacast\Test\Mailer;

/**
 * Demonstrates independent defaults with shared overrides.
 * @since 1.0
 */
final class ServiceComponent extends \Zettacast\Test\ServiceComponent
{
    /** @var array{host?: ?string, clock?: Clock} */
    private readonly array $arguments;

    /**
     * Forwards only explicitly supplied arguments.
     * @param string|Absent|null $serverHost Optional shared host.
     * @param Clock|Absent $clock Optional shared clock.
     * @return void Stores supplied values including null.
     */
    protected function __construct(
        string|Absent|null $serverHost = Absent::Input,
        Clock|Absent $clock = Absent::Input,
    ) {
        $arguments = [];

        if ($serverHost !== Absent::Input) {
            $arguments['host'] = $serverHost;
        }

        if ($clock !== Absent::Input) {
            $arguments['clock'] = $clock;
        }

        $this->arguments = $arguments;
    }

    /**
     * Creates a database with its own fallback values.
     * @return Database A fresh database.
     */
    public function database(): Database
    {
        return new Database(...$this->arguments);
    }

    /**
     * Creates a mailer with its own fallback values.
     * @return Mailer A fresh mailer.
     */
    public function mailer(): Mailer
    {
        return new Mailer(...$this->arguments);
    }
}
