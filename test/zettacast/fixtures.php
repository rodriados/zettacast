<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Registers fixture namespaces for tests and the example.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

use Composer\Autoload\ClassLoader;

// Register the example separately from the runtime package. This keeps
// the same fixture available to PHPUnit and the production-only check.
require_once __DIR__ . '/../../vendor/autoload.php';

$fixtures = new ClassLoader();
$fixtures->addPsr4('Zettacast\\Test\\', __DIR__ . '/fixtures');
$fixtures->addPsr4('ZettacastGenerated\\Zettacast\\Test\\', __DIR__ . '/fixtures/Generated');
$fixtures->register();
