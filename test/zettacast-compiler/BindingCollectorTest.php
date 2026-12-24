<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Tests collection and immutable registry snapshots.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test;

use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Zettacast\Compiler\Analysis\Binding\BindingCollector;
use Zettacast\Compiler\Analysis\Graph\Scope;
use Zettacast\Compiler\Exception\BindingException;
use Zettacast\Compiler\Exception\ErrorCode;
use Zettacast\Compiler\Test\Fixtures\AlternateZone;
use Zettacast\Compiler\Test\Fixtures\ClockZone;
use Zettacast\Compiler\Test\Fixtures\InvalidClock;
use Zettacast\Compiler\Test\Fixtures\NestedModule;
use Zettacast\Compiler\Test\Fixtures\RecursiveModule;
use Zettacast\Compiler\Test\Fixtures\SharedClock;
use Zettacast\ModuleException;
use Zettacast\ModuleInterface;
use Zettacast\Test\ApplicationModule;
use Zettacast\Test\Clock;
use Zettacast\Test\Report;
use Zettacast\Test\SystemClock;

/**
 * Tests collection and immutable registry snapshots.
 * @since 1.0
 */
final class BindingCollectorTest extends TestCase
{
    /**
     * Reads mappings lazily in declaration order on each request.
     * @return void Fails if a snapshot loses mappings or changes keys.
     */
    public function testInputBindingIteration(): void
    {
        $collector = new BindingCollector();
        $collector->bindInput(SystemClock::class, ['timezone' => 'zone']);
        $collector->bindInput(Report::class, ['locale' => 'language']);
        $registry = $collector->registry();
        $bindings = $registry->inputBindings();

        self::assertInstanceOf(Generator::class, $bindings);
        $expected = [
            $registry->inputBinding(SystemClock::class, 'timezone'),
            $registry->inputBinding(Report::class, 'locale'),
        ];
        self::assertSame($expected, iterator_to_array($bindings));
        self::assertSame($expected, iterator_to_array($registry->inputBindings()));
    }

    /**
     * Takes a snapshot before installing a module.
     * @return void Fails if later declarations change the snapshot.
     */
    public function testRegistrySnapshot(): void
    {
        $collector = new BindingCollector();
        $empty = $collector->registry();
        $collector->install(new NestedModule());
        self::assertNull($empty->dependencyBinding(Clock::class));
        self::assertNull($empty->inputBinding(SystemClock::class, 'timezone'));
    }

    /**
     * Preserves origins across nested module installations.
     * @return void Fails if a binding points at the enclosing module.
     */
    public function testNestedModules(): void
    {
        $collector = new BindingCollector();
        $collector->install(new NestedModule());
        $bindings = $collector->registry();
        $clock = $bindings->dependencyBinding(Clock::class);
        self::assertNotNull($clock);
        self::assertSame(ApplicationModule::class, $clock->module);
        self::assertSame(Scope::Transient, $clock->scope);
        $zone = $bindings->inputBinding(SystemClock::class, 'timezone');
        self::assertNotNull($zone);
        self::assertSame(ClockZone::class, $zone->module);
        self::assertSame('zone', $zone->input);
    }

    /**
     * Exercises both installation orders for every kind of conflict.
     * @return iterable<string, array{ModuleInterface, ModuleInterface}>
     *     Modules with competing declarations.
     */
    public static function conflicts(): iterable
    {
        yield 'scope' => [new ApplicationModule(), new SharedClock()];
        yield 'scope reversed' => [new SharedClock(), new ApplicationModule()];
        yield 'implementation' => [new ApplicationModule(), new InvalidClock()];
        yield 'implementation reversed' => [new InvalidClock(), new ApplicationModule()];
        yield 'input' => [new ClockZone(), new AlternateZone()];
        yield 'input reversed' => [new AlternateZone(), new ClockZone()];
    }

    /**
     * Accepts repeated declarations until another module disagrees.
     * @param ModuleInterface $first Original declaration.
     * @param ModuleInterface $second Conflicting declaration.
     * @return void Fails if the conflict loses either module's origin.
     */
    #[DataProvider('conflicts')]
    public function testConflicts(ModuleInterface $first, ModuleInterface $second): void
    {
        $collector = new BindingCollector();
        $collector->install($first);
        $collector->install($first);

        try {
            $collector->install($second);
            self::fail('Expected a declaration conflict.');
        } catch (BindingException $failure) {
            self::assertSame(ErrorCode::ConflictingBinding, $failure->error);
            self::assertSame(1002, $failure->getCode());
            self::assertSame([], $failure->paths);
            self::assertStringContainsString($first::class, $failure->getMessage());
            self::assertStringContainsString($second::class, $failure->getMessage());
        }
    }

    /**
     * Stops recursive installations even across distinct instances.
     * @return void Fails if recursion loses its module context.
     */
    public function testRecursiveModule(): void
    {
        $collector = new BindingCollector();

        try {
            $collector->install(new RecursiveModule());
            self::fail('Expected a recursive installation failure.');
        } catch (BindingException $failure) {
            self::assertSame(ErrorCode::InvalidModule, $failure->error);
            self::assertInstanceOf(ModuleException::class, $failure->getPrevious());
            self::assertStringContainsString(RecursiveModule::class, $failure->getMessage());
        }

        $collector->install(new ApplicationModule());
        $binding = $collector->registry()->dependencyBinding(Clock::class);
        self::assertNotNull($binding);
        self::assertSame(ApplicationModule::class, $binding->module);
    }
}
