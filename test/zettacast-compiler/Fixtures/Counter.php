<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Detects accidental construction during analysis.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test\Fixtures;

/**
 * Tracks evaluation of object defaults.
 * @since 1.0
 */
final class Counter
{
    public static int $calls = 0;

    /**
     * Records creation of a default object.
     * @return void Increments the construction count.
     */
    public function __construct()
    {
        ++self::$calls;
    }
}
