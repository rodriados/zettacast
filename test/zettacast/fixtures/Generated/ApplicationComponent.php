<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Implements the example report component.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace ZettacastGenerated\Zettacast\Test;

use Zettacast\Test\Report;
use Zettacast\Test\SystemClock;

/**
 * Handwritten compiler output with an optional time zone.
 * @since 1.0
 */
final class ApplicationComponent extends \Zettacast\Test\ApplicationComponent
{
    /**
     * Captures shared report settings.
     * @param string $timezone The clock’s time zone.
     * @return void Stores the component inputs.
     */
    protected function __construct(private readonly string $timezone = 'UTC') {}

    /**
     * Creates a report using the component settings.
     * @param string $title The title supplied for this report.
     * @return Report A new report with its configured clock.
     */
    public function createReport(string $title): Report
    {
        return new Report(new SystemClock($this->timezone), $title);
    }
}
