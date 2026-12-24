<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Checks global input inference and consumer paths.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Zettacast\Compiler\Analysis\Binding\BindingCollector;
use Zettacast\Compiler\Analysis\ComponentAnalyzer;
use Zettacast\Compiler\Analysis\Graph\InputReference;
use Zettacast\Compiler\Analysis\Resolution\InputResolver;
use Zettacast\Compiler\Exception\ErrorCode;
use Zettacast\Compiler\Exception\InputException;
use Zettacast\Compiler\Test\Fixtures\AmbiguousHost;
use Zettacast\Compiler\Test\Fixtures\BadMapping;
use Zettacast\Compiler\Test\Fixtures\IncompatibleHost;
use Zettacast\Compiler\Test\Fixtures\InvalidMapping;
use Zettacast\Compiler\Test\Fixtures\RepeatedHost;
use Zettacast\Compiler\Test\Fixtures\RequiredHost;
use Zettacast\Compiler\Test\Fixtures\ReverseRequired;
use Zettacast\Compiler\Test\Fixtures\ReverseServices;
use Zettacast\Compiler\Test\Fixtures\UnknownMapping;
use Zettacast\Compiler\Test\Fixtures\UnusedComponent;
use Zettacast\Test\Database;
use Zettacast\Test\ServiceComponent;

/**
 * Checks global input inference and consumer paths.
 * @since 1.0
 */
final class InputResolverTest extends TestCase
{
    /**
     * Identifies both ends of a broken mapping and its source.
     * @return void Fails if the diagnostic loses the declaration context.
     */
    public function testInvalidMappingMessage(): void
    {
        $this->expectException(InputException::class);
        $this->expectExceptionMessage(BadMapping::class . ' maps ' . Database::class . '::$absent to \'host\'.');
        new ComponentAnalyzer()->analyze(InvalidMapping::class);
    }

    /**
     * Distinguishes the original input type from the conflicting type.
     * @return void Fails if the diagnostic loses nullability or type order.
     */
    public function testIncompatibleInputMessage(): void
    {
        $this->expectException(InputException::class);
        $this->expectExceptionMessage('Incompatible types for serverHost. Expected string, found ?string.');
        new ComponentAnalyzer()->analyze(IncompatibleHost::class);
    }

    /**
     * Lists rejected declarations and the first offending name.
     * @return iterable<string, array{list<string>, string}> Invalid cases.
     */
    public static function invalidNames(): iterable
    {
        yield 'empty' => [[''], ''];
        yield 'leading digit' => [['2hosts'], '2hosts'];
        yield 'punctuation' => [['server-host'], 'server-host'];
        yield 'duplicate' => [['host', 'port', 'host'], 'host'];
    }

    /**
     * Rejects invalid declarations before resolving any consumers.
     * @param list<string> $names Declared component inputs.
     * @param string $name Offending input name.
     * @return void Fails if construction accepts an invalid name.
     */
    #[DataProvider('invalidNames')]
    public function testInvalidName(array $names, string $name): void
    {
        $registry = new BindingCollector()->registry();
        $this->expectException(InputException::class);
        $this->expectExceptionCode(ErrorCode::UnknownInput->value);
        $this->expectExceptionMessage("Invalid input declaration. Invalid or duplicate input '$name'.");
        new InputResolver($names, $registry);
    }

    /**
     * Checks unused inputs when the resolver's results are consumed.
     * @return void Fails if validation runs too early or is skipped.
     */
    public function testUnusedInputIsCheckedDuringIteration(): void
    {
        $registry = new BindingCollector()->registry();
        $resolver = new InputResolver(['region'], $registry);
        $inputs = $resolver->finish(UnusedComponent::class);

        $this->expectException(InputException::class);
        $this->expectExceptionCode(ErrorCode::UnusedInput->value);
        iterator_to_array($inputs);
    }

    /**
     * Covers both visit orders and repeated visits to one consumer.
     * @return iterable<string, array{class-string, bool}> Required flags.
     */
    public static function sharedInputs(): iterable
    {
        yield 'optional' => [ServiceComponent::class, false];
        yield 'optional reversed' => [ReverseServices::class, false];
        yield 'repeated consumer' => [RepeatedHost::class, false];
        yield 'required' => [RequiredHost::class, true];
        yield 'required reversed' => [ReverseRequired::class, true];
    }

    /**
     * Keeps a shared input nullable even if one consumer requires it.
     * @param class-string $component Component declaring the input.
     * @param bool $required Whether callers must supply a value.
     * @return void Fails if resolution depends on visit order.
     */
    #[DataProvider('sharedInputs')]
    public function testSharedInput(string $component, bool $required): void
    {
        $graph = new ComponentAnalyzer()->analyze($component);
        $host = $graph->inputs['serverHost'];
        self::assertSame($required, $host->required);
        self::assertTrue($host->type->allowsNull());
        foreach ($graph->entryPoints as $entry) {
            self::assertEquals(new InputReference('serverHost'), $entry->result->arguments[0]);
        }
    }

    /**
     * Lists invalid input declarations and conflicting consumers.
     * @return iterable<string, array{class-string, ErrorCode}> Failures.
     */
    public static function invalidInputs(): iterable
    {
        yield 'incompatible types' => [IncompatibleHost::class, ErrorCode::IncompatibleInput];
        yield 'ambiguous name' => [AmbiguousHost::class, ErrorCode::AmbiguousInput];
        yield 'unused input' => [UnusedComponent::class, ErrorCode::UnusedInput];
        yield 'invalid mapping' => [InvalidMapping::class, ErrorCode::UnknownInput];
        yield 'unknown mapping' => [UnknownMapping::class, ErrorCode::UnknownInput];
    }

    /**
     * Keeps independent snapshots for conflicting uses.
     * @param class-string $component Component with an input error.
     * @param ErrorCode $error Expected diagnostic.
     * @return void Fails if an error loses a consumer path.
     */
    #[DataProvider('invalidInputs')]
    public function testInvalidInputs(string $component, ErrorCode $error): void
    {
        try {
            new ComponentAnalyzer()->analyze($component);
            self::fail("Expected failure for $component.");
        } catch (InputException $failure) {
            self::assertSame($error, $failure->error);
            match ($error) {
                ErrorCode::AmbiguousInput, ErrorCode::IncompatibleInput => self::assertConsumerPaths($failure),
                ErrorCode::UnknownInput, ErrorCode::UnusedInput => self::assertSame([], $failure->paths),
                default => self::fail("Unexpected input error $error->name."),
            };
        }
    }

    /**
     * Verifies that each path identifies its own use of the host.
     * @param InputException $failure Error with two consumer paths.
     * @return void Fails if the paths point to the same entry point.
     */
    private static function assertConsumerPaths(InputException $failure): void
    {
        self::assertCount(2, $failure->paths);
        [$first, $second] = $failure->paths;
        self::assertNotSame($first->entryPoint, $second->entryPoint);
        self::assertSame('host', $first->steps[0]->parameter->name);
        self::assertSame('host', $second->steps[0]->parameter->name);
    }
}
