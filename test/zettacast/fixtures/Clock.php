<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Defines the time source for reports.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use DateTimeImmutable;

/**
 * The report’s source of time.
 * @since 1.0
 */
interface Clock
{
    /**
     * Reads the clock.
     * @return DateTimeImmutable The current date and time.
     */
    public function now(): DateTimeImmutable;
}
