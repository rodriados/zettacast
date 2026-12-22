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
