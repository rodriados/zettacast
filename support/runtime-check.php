<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Verifies the runtime and its production dependencies.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

use Composer\InstalledVersions;
use Zettacast\AbstractModule;
use Zettacast\Test\ApplicationComponent;
use Zettacast\Test\ApplicationModule;
use Zettacast\Test\SystemClock;

// Load the autoloader next to this copy of the script so the check
// only sees packages installed in the temporary workspace.
require __DIR__ . '/vendor/autoload.php';

if (!class_exists(AbstractModule::class)) {
    throw new RuntimeException('Cannot load the Zettacast runtime.');
}

// A production install must work without the compiler, static analysis
// or formatting tools used during development.
$developmentPackages = [
    'rodriados/zettacast-compiler',
    'phpstan/phpstan',
    'friendsofphp/php-cs-fixer',
];

foreach ($developmentPackages as $package) {
    if (InstalledVersions::isInstalled($package)) {
        throw new RuntimeException("Found $package in the production install.");
    }
}

// The handwritten component stands in for generated output. It must
// create independent reports with the same component input.
require __DIR__ . '/test/zettacast/fixtures.php';

$app = ApplicationComponent::create(['timezone' => 'America/New_York']);
foreach (['Annual report', 'Monthly report'] as $title) {
    $report = $app->createReport($title);
    $timezone = match (true) {
        $report->title !== $title => throw new RuntimeException("Unexpected title for $title."),
        !$report->clock instanceof SystemClock => throw new RuntimeException("Unexpected clock for $title."),
        default => $report->clock->now()->getTimezone()->getName(),
    };

    if ($timezone !== 'America/New_York') {
        throw new RuntimeException("Unexpected time zone $timezone for $title.");
    }

    echo $report->title, ' - ', $report->clock->timezone, PHP_EOL;
}

if (ApplicationModule::$configurations !== 0) {
    throw new RuntimeException('A module ran at runtime.');
}
