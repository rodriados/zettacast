<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Declares the example report component.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;

/**
 * The application contract with an optional time zone.
 * @since 1.0
 */
#[Component(modules: [ApplicationModule::class], inputs: ['timezone'])]
abstract class ApplicationComponent extends AbstractComponent
{
    /**
     * Creates a report using the component settings.
     * @param string $title The title supplied for this report.
     * @return Report A new report with its configured clock.
     */
    abstract public function createReport(string $title): Report;
}
