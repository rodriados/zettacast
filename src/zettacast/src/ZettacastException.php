<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Defines the base exception for Zettacast errors.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

use Exception;

/**
 * The base exception type for all exceptions thrown by the framework.
 * @since 1.0
 */
abstract class ZettacastException extends Exception
{
    /**
     * Reports a call to a method awaiting implementation.
     * @param string $methodname The name of the unimplemented method.
     * @return ZettacastException An exception naming the missing method.
     */
    public static function notImplemented(string $methodname)
    {
        /**
         * Reports a missing implementation without adding a public type.
         * @since 1.0
         */
        return new class ($methodname) extends ZettacastException {
            /**
             * Initializes the exception message.
             * @param string $methodname The method named in the message.
             * @return void Sets the message on this exception.
             */
            public function __construct(string $methodname)
            {
                parent::__construct(message: "The method has not yet been implemented: '$methodname'.");
            }
        };
    }
}
