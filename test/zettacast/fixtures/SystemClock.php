<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reads the current time in the configured time zone.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use DateTimeImmutable;
use DateTimeZone;

/**
 * A clock that uses the configured time zone.
 * @since 1.0
 */
final class SystemClock implements Clock
{
    /**
     * Selects the clock’s time zone.
     * @param string $timezone The time zone identifier.
     * @return void Stores the time zone.
     */
    public function __construct(public readonly string $timezone = 'UTC') {}

    /**
     * Reads the clock.
     * @return DateTimeImmutable The current date and time.
     */
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('now', new DateTimeZone($this->timezone));
    }
}
