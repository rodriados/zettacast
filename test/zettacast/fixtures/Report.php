<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Holds a report title, clock and locale.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

/**
 * The object returned by the example component.
 * @since 1.0
 */
final class Report
{
    /**
     * Captures the settings for a single report.
     * @param Clock $clock The source of time.
     * @param string $title The requested heading.
     * @param string $locale The language of the report.
     * @return void Initializes the report.
     */
    public function __construct(
        public readonly Clock $clock,
        public readonly string $title,
        public readonly string $locale = 'en',
    ) {}
}
