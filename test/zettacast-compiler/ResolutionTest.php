<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Verifies traversal, failures and object lifetimes.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use RuntimeException;
use Zettacast\AbstractComponent;
use Zettacast\Compiler\Analysis\Binding\BindingCollector;
use Zettacast\Compiler\Analysis\ComponentAnalyzer;
use Zettacast\Compiler\Analysis\Graph\Construction;
use Zettacast\Compiler\Analysis\Graph\MethodArgument;
use Zettacast\Compiler\Analysis\Graph\OmittedArgument;
use Zettacast\Compiler\Analysis\Graph\Scope;
use Zettacast\Compiler\Analysis\Resolution\DependencyResolver;
use Zettacast\Compiler\Analysis\Resolution\InputResolver;
use Zettacast\Compiler\Exception\AnalysisException;
use Zettacast\Compiler\Exception\BindingException;
use Zettacast\Compiler\Exception\DependencyException;
use Zettacast\Compiler\Exception\EntryPointException;
use Zettacast\Compiler\Exception\ErrorCode;
use Zettacast\Compiler\Test\Fixtures\BoundComponent;
use Zettacast\Compiler\Test\Fixtures\BrokenComponent;
use Zettacast\Compiler\Test\Fixtures\CapturedComponent;
use Zettacast\Compiler\Test\Fixtures\Collision;
use Zettacast\Compiler\Test\Fixtures\Counter;
use Zettacast\Compiler\Test\Fixtures\CounterComponent;
use Zettacast\Compiler\Test\Fixtures\CycleComponent;
use Zettacast\Compiler\Test\Fixtures\DeepComponent;
use Zettacast\Compiler\Test\Fixtures\InvalidComponent;
use Zettacast\Compiler\Test\Fixtures\MissingComponent;
use Zettacast\Compiler\Test\Fixtures\NestedArgument;
use Zettacast\Compiler\Test\Fixtures\OptionalComponent;
use Zettacast\Compiler\Test\Fixtures\RelativeComponent;
use Zettacast\Compiler\Test\Fixtures\ScalarComponent;
use Zettacast\Compiler\Test\Fixtures\SharedComponent;
use Zettacast\Compiler\Test\Fixtures\UnionComponent;
use Zettacast\Compiler\Test\Fixtures\WrongType;
use Zettacast\Test\Clock;

/**
 * Verifies traversal, failures and object lifetimes.
 * @since 1.0
 */
final class ResolutionTest extends TestCase
{
    /**
     * Resolves self and parent against their declaring classes.
     * @return void Fails on an unexpected result.
     */
    public function testRelativeTypes(): void
    {
        $graph = new ComponentAnalyzer()->analyze(RelativeComponent::class);

        foreach ($graph->entryPoints as $entry) {
            self::assertInstanceOf(MethodArgument::class, $entry->result->arguments[0]);
        }
    }

    /**
     * Builds a nested graph and reuses types on sibling paths.
     * @return void Fails on an unexpected result.
     */
    public function testTraversal(): void
    {
        $node = new ComponentAnalyzer()->analyze(DeepComponent::class)->entryPoints['outer']->result;

        for ($depth = 0; $depth < 3; ++$depth) {
            $child = $node->arguments[0];
            self::assertInstanceOf(Construction::class, $child);
            $node = $child;
        }

        self::assertCount(2, $node->arguments);
        self::assertNotSame($node->arguments[0], $node->arguments[1]);
    }

    /**
     * Leaves unbound defaults untouched, even for objects.
     * @return void Fails on an unexpected result.
     */
    public function testOptionalValues(): void
    {
        $before = Counter::$calls;
        $analyzer = new ComponentAnalyzer();
        $entries = $analyzer->analyze(OptionalComponent::class)->entryPoints;
        self::assertInstanceOf(OmittedArgument::class, $entries['clock']->result->arguments[0]);
        self::assertInstanceOf(OmittedArgument::class, $entries['clock']->result->arguments[1]);
        self::assertInstanceOf(OmittedArgument::class, $entries['counter']->result->arguments[0]);
        self::assertSame($before, Counter::$calls);
    }

    /**
     * Prefers an explicit binding over a constructor default.
     * @return void Fails if the default hides a binding.
     */
    public function testBoundDefault(): void
    {
        $bound = new ComponentAnalyzer()->analyze(BoundComponent::class);
        self::assertInstanceOf(Construction::class, $bound->entryPoints['clock']->result->arguments[0]);
    }

    /**
     * Infers optional inputs without evaluating default expressions.
     * @return void Fails if analysis instantiates a counter.
     */
    public function testOptionalInputs(): void
    {
        $before = Counter::$calls;
        $inputs = new ComponentAnalyzer()->analyze(CounterComponent::class)->inputs;
        self::assertFalse($inputs['counter']->required);
        self::assertFalse($inputs['label']->required);
        self::assertSame($before, Counter::$calls);
    }

    /**
     * Shares only the singleton binding across entry points.
     * @return void Fails on an unexpected result.
     */
    public function testLifetime(): void
    {
        $analyzer = new ComponentAnalyzer();
        $graph = $analyzer->analyze(SharedComponent::class);
        $entries = $graph->entryPoints;
        $first = $entries['first']->result->arguments[0];
        self::assertInstanceOf(Construction::class, $first);
        self::assertSame(Scope::Singleton, $first->scope);
        self::assertSame($first, $entries['second']->result->arguments[0]);
        self::assertSame(Scope::Transient, $entries['direct']->result->scope);
        self::assertNotSame($first, $entries['direct']->result);
        $again = $analyzer->analyze(SharedComponent::class);
        self::assertNotSame($first, $again->entryPoints['first']->result->arguments[0]);
    }

    /**
     * Lists invalid components and the paths to their failures.
     * @return iterable<array{class-string, ErrorCode, string, list<string>}>
     *     Expected error, method and constructor parameters per component.
     */
    public static function failurePaths(): iterable
    {
        yield [CycleComponent::class, ErrorCode::CircularDependency, 'cycle', ['b', 'a']];
        yield [MissingComponent::class, ErrorCode::MissingBinding, 'report', ['clock']];
        yield [InvalidComponent::class, ErrorCode::InvalidImplementation, 'report', ['clock']];
        yield [ScalarComponent::class, ErrorCode::UnresolvedParameter, 'report', ['title']];
        yield [NestedArgument::class, ErrorCode::UnusedMethodArgument, 'pair', []];
        yield [UnionComponent::class, ErrorCode::UnsupportedSignature, 'number', ['number']];
        yield [WrongType::class, ErrorCode::InvalidEntryPoint, 'report', ['title']];
        yield [Collision::class, ErrorCode::CompetingSources, 'report', ['title']];
        yield [CapturedComponent::class, ErrorCode::CapturedMethodArgument, 'report', ['title']];
    }

    /**
     * Checks category, code and ordered parameter paths.
     * @param class-string $component Component with a broken dependency.
     * @param ErrorCode $error Expected diagnostic.
     * @param string $method Entry point where analysis started.
     * @param list<string> $parameters Expected path to the failure.
     * @return void Fails if the diagnostic or its path changes.
     */
    #[DataProvider('failurePaths')]
    public function testFailurePaths(string $component, ErrorCode $error, string $method, array $parameters): void
    {
        try {
            new ComponentAnalyzer()->analyze($component);
            self::fail("Expected failure for $component.");
        } catch (AnalysisException $failure) {
            self::assertSame($error, $failure->error);
            self::assertSame($error->value, $failure->getCode());
            $path = $failure->paths[0];
            self::assertSame($method, $path->entryPoint->name);
            self::assertSame($parameters, array_column(array_column($path->steps, 'parameter'), 'name'));
        }
    }

    /**
     * Identifies the declaring class of an invalid entry point.
     * @return void Fails if the diagnostic loses the qualified method.
     */
    public function testQualifiedMethodName(): void
    {
        $registry = new BindingCollector()->registry();
        $resolver = new DependencyResolver($registry, new InputResolver([], $registry));
        $method = new ReflectionMethod(MissingComponent::class, 'create');

        $this->expectException(EntryPointException::class);
        $this->expectExceptionMessage(AbstractComponent::class . '::create');
        $resolver->resolve($method);
    }

    /**
     * Identifies the constructor type and the supplied argument type.
     * @return void Fails if the diagnostic omits or reverses the types.
     */
    public function testIncompatibleMethodArgument(): void
    {
        $this->expectException(EntryPointException::class);
        $this->expectExceptionMessage('Argument title expects string, received int.');
        new ComponentAnalyzer()->analyze(WrongType::class);
    }

    /**
     * Identifies the constructor parameter in a signature error.
     * @return void Fails if the qualified parameter name changes.
     */
    public function testQualifiedParameterName(): void
    {
        $this->expectException(DependencyException::class);
        $this->expectExceptionMessage('Zettacast\Compiler\Test\Fixtures\UnionArgument::$number');
        new ComponentAnalyzer()->analyze(UnionComponent::class);
    }

    /**
     * Simulates a binding whose implementation cannot be autoloaded.
     * @return void Fails if reflection errors escape the resolver.
     */
    public function testUnavailableImplementation(): void
    {
        $collector = new BindingCollector();
        $bind = new ReflectionMethod($collector, 'bindTo');
        $bind->invoke($collector, Clock::class, 'UnavailableClock');
        $registry = $collector->registry();
        $resolver = new DependencyResolver($registry, new InputResolver([], $registry));

        $this->expectException(BindingException::class);
        $this->expectExceptionCode(ErrorCode::InvalidImplementation->value);
        $resolver->resolve(new ReflectionMethod(MissingComponent::class, 'report'));
    }

    /**
     * Preserves module failure context and allows retries.
     * @return void Fails on an unexpected result.
     */
    public function testConfigurationFailure(): void
    {
        $analyzer = new ComponentAnalyzer();

        try {
            $analyzer->analyze(BrokenComponent::class);
            self::fail('Expected configuration failure.');
        } catch (BindingException $failure) {
            self::assertInstanceOf(RuntimeException::class, $failure->getPrevious());
            self::assertStringContainsString('Broken fixture.', $failure->getMessage());
        }

        self::assertCount(1, $analyzer->analyze(DeepComponent::class)->entryPoints);
    }
}
