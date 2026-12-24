<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Loads the runtime and compiler test fixtures.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

use Composer\Autoload\ClassLoader;

// Keep compiler fixtures out of the isolated production example.
require __DIR__ . '/zettacast/fixtures.php';
$compilerFixtures = new ClassLoader();
$compilerFixtures->addPsr4('Zettacast\\Compiler\\Test\\', __DIR__ . '/zettacast-compiler');
$compilerFixtures->register();
