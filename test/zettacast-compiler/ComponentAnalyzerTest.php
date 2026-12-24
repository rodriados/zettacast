<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Checks the report graph against the runtime example.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Test;

use PHPUnit\Framework\TestCase;
use TypeError;
use Zettacast\Compiler\Analysis\ComponentAnalyzer;
use Zettacast\Compiler\Analysis\Graph\Construction;
use Zettacast\Compiler\Analysis\Graph\InputReference;
use Zettacast\Compiler\Analysis\Graph\MethodArgument;
use Zettacast\Compiler\Analysis\Graph\OmittedArgument;
use Zettacast\Compiler\Analysis\Graph\Scope;
use Zettacast\Compiler\Exception\EntryPointException;
use Zettacast\Compiler\Exception\ErrorCode;
use Zettacast\Test\ApplicationComponent;
use Zettacast\Test\ApplicationModule;
use Zettacast\Test\Clock;
use Zettacast\Test\Report;
use Zettacast\Test\SystemClock;
use ZettacastGenerated\Zettacast\Test\ApplicationComponent as GeneratedComponent;

/**
 * Exercises the public analysis boundary.
 * @since 1.0
 */
final class ComponentAnalyzerTest extends TestCase
{
    /**
     * Rejects a concrete implementation passed in for analysis.
     * @return void Fails if the diagnostic omits the expected declaration.
     */
    public function testExpectedAbstractComponent(): void
    {
        $this->expectException(EntryPointException::class);
        $this->expectExceptionCode(ErrorCode::InvalidEntryPoint->value);
        $this->expectExceptionMessage(
            'Expected an abstract class with exactly one #[Component]. Received ' . GeneratedComponent::class,
        );
        new ComponentAnalyzer()->analyze(GeneratedComponent::class);
    }

    /**
     * Keeps the original attribute failure available for inspection.
     * @return void Fails if the diagnostic loses the underlying error.
     */
    public function testMetadataFailurePreservesCause(): void
    {
        $cause = new TypeError('Invalid attribute argument.');
        $failure = EntryPointException::invalidComponentMetadata(ApplicationComponent::class, $cause);

        self::assertSame($cause, $failure->getPrevious());
        self::assertSame(ErrorCode::InvalidEntryPoint, $failure->error);
        self::assertSame([], $failure->paths);
        self::assertStringContainsString(ApplicationComponent::class, $failure->getMessage());
    }

    /**
     * Analyzes the example without requesting a report.
     * @return void Fails if an argument has the wrong source.
     */
    public function testReportGraph(): void
    {
        $before = ApplicationModule::$configurations;
        $graph = new ComponentAnalyzer()->analyze(ApplicationComponent::class);
        self::assertSame($before + 1, ApplicationModule::$configurations);
        $report = $graph->entryPoints['createReport']->result;
        self::assertSame(Report::class, $report->implementation);
        self::assertSame(Scope::Transient, $report->scope);
        [, $title, $locale] = $report->arguments;
        self::assertInstanceOf(MethodArgument::class, $title);
        self::assertSame('title', $title->name);
        self::assertInstanceOf(OmittedArgument::class, $locale);
    }

    /**
     * Checks the nested clock binding and its optional input.
     * @return void Fails if the clock loses its scope or time zone.
     */
    public function testClockBinding(): void
    {
        $graph = new ComponentAnalyzer()->analyze(ApplicationComponent::class);
        $clock = $graph->entryPoints['createReport']->result->arguments[0];
        self::assertInstanceOf(Construction::class, $clock);
        self::assertSame(Clock::class, $clock->type);
        self::assertSame(SystemClock::class, $clock->implementation);
        self::assertSame(Scope::Transient, $clock->scope);
        self::assertEquals(new InputReference('timezone'), $clock->arguments[0]);
        self::assertFalse($graph->inputs['timezone']->required);
        self::assertSame('string', (string) $graph->inputs['timezone']->type);
    }
}
