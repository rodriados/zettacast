<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Identifies analysis errors independently of wording.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Exception;

/**
 * Identifies analysis errors independently of wording.
 * @since 1.0
 */
enum ErrorCode: int
{
    case MissingBinding = 1001;
    case ConflictingBinding = 1002;
    case InvalidImplementation = 1003;
    case InvalidModule = 1004;
    case CircularDependency = 2001;
    case UnresolvedParameter = 2002;
    case UnsupportedSignature = 2003;
    case AmbiguousInput = 3001;
    case IncompatibleInput = 3002;
    case UnusedInput = 3003;
    case UnknownInput = 3004;
    case CompetingSources = 3005;
    case InvalidEntryPoint = 4001;
    case UnusedMethodArgument = 4002;
    case CapturedMethodArgument = 5001;
}
