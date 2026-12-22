<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Configures PHP CS Fixer rules and source directories.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PER-CS3x0' => true,
        'blank_line_after_opening_tag' => false,
        'declare_strict_types' => true,
        'no_unused_imports' => true,
    ])
    ->setFinder(Finder::create()
        ->in([__DIR__ . '/src/*/src', __DIR__ . '/test', __DIR__ . '/support'])
        ->append([__FILE__]))
    ->setCacheFile(__DIR__ . '/build/.php-cs-fixer.cache');
