<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Reports input errors during analysis.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Exception;

use ReflectionNamedType;
use Zettacast\Compiler\Analysis\Binding\InputBinding;
use Zettacast\Compiler\Analysis\DependencyPath;
use Zettacast\Compiler\Analysis\Graph\ComponentInput;
use Zettacast\Compiler\Analysis\QualifiedName;

/**
 * Reports input errors during analysis.
 * @since 1.0
 */
final class InputException extends AnalysisException
{
    /**
     * Reports ambiguous input.
     * @param string $name Input name.
     * @param list<DependencyPath> $paths Affected consumers.
     * @return self The analysis failure.
     */
    public static function ambiguousInput(string $name, array $paths): self
    {
        return new self(
            "Ambiguous input $name. Map each consumer with bindInput().",
            ErrorCode::AmbiguousInput,
            $paths,
        );
    }

    /**
     * Reports a type conflict between consumers of the same input.
     * @param ComponentInput $input Previously inferred input.
     * @param ReflectionNamedType $actual Conflicting parameter type.
     * @param list<DependencyPath> $paths Affected consumers.
     * @return self The type mismatch.
     */
    public static function incompatibleInputTypes(
        ComponentInput $input,
        ReflectionNamedType $actual,
        array $paths,
    ): self {
        return self::incompatibleInput($input->name, "Expected {$input->type}, found $actual.", $paths);
    }

    /**
     * Reports incompatible input.
     * @param string $name Input name.
     * @param string $reason Cause of the failure.
     * @param list<DependencyPath> $paths Affected consumers.
     * @return self The analysis failure.
     */
    public static function incompatibleInput(string $name, string $reason, array $paths): self
    {
        return new self(
            "Incompatible types for $name. $reason",
            ErrorCode::IncompatibleInput,
            $paths,
        );
    }

    /**
     * Reports unused input.
     * @param string $component Component name.
     * @param string $name Input name.
     * @return self The analysis failure.
     */
    public static function unusedInput(string $component, string $name): self
    {
        return new self(
            "Unused input $name on $component.",
            ErrorCode::UnusedInput,
        );
    }

    /**
     * Reports an invalid or repeated component input name.
     * @param string $name Rejected input name.
     * @return self The declaration failure.
     */
    public static function invalidInputName(string $name): self
    {
        return self::unknownInput("Invalid or duplicate input '$name'.");
    }

    /**
     * Reports a mapping to an unknown parameter or component input.
     * @param InputBinding $mapping Rejected module declaration.
     * @return self The mapping failure.
     */
    public static function invalidInputMapping(InputBinding $mapping): self
    {
        $site = QualifiedName::parameter($mapping->class, $mapping->parameter);
        return self::unknownInput("$mapping->module maps $site to '$mapping->input'.");
    }

    /**
     * Reports unknown input.
     * @param string $reason Cause of the failure.
     * @return self The analysis failure.
     */
    public static function unknownInput(string $reason): self
    {
        return new self(
            "Invalid input declaration. $reason",
            ErrorCode::UnknownInput,
        );
    }

    /**
     * Reports competing sources.
     * @param string $name Input name.
     * @param DependencyPath $path Path to the failure.
     * @return self The analysis failure.
     */
    public static function competingSources(string $name, DependencyPath $path): self
    {
        return new self(
            "A method argument and a component input both supply $name.",
            ErrorCode::CompetingSources,
            [$path],
        );
    }
}
