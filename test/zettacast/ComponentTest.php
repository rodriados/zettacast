<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Tests component lookup and named input handling.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use PHPUnit\Framework\TestCase;
use Zettacast\ComponentException;
use Zettacast\Test\Other\ApplicationComponent as OtherComponent;

/**
 * Exercises the public factory through handwritten subclasses.
 * @since 1.0
 */
final class ComponentTest extends TestCase
{
    /**
     * Creates two reports with the default time zone.
     * @return void Fails if titles, clock defaults or module counts change.
     */
    public function testReportTitlesAndDefaultTimezone(): void
    {
        $before = ApplicationModule::$configurations;
        $app = ApplicationComponent::create();

        foreach (['Annual', 'Monthly'] as $title) {
            $report = $app->createReport($title);
            self::assertSame($title, $report->title);
            self::assertInstanceOf(SystemClock::class, $report->clock);
            self::assertSame('UTC', $report->clock->timezone);
        }

        self::assertSame($before, ApplicationModule::$configurations);
    }

    /**
     * Resolves identically named components in different namespaces.
     * @return void Fails if lookup loses the application namespace.
     */
    public function testSameShortNameInDifferentNamespaces(): void
    {
        self::assertInstanceOf(ApplicationComponent::class, ApplicationComponent::create());
        self::assertInstanceOf(OtherComponent::class, OtherComponent::create(['timezone' => 'UTC']));
    }

    /**
     * Checks the recovery instructions for missing output.
     * @return void Fails if missing output lacks recovery instructions.
     */
    public function testMissingImplementationIncludesRecoveryInstructions(): void
    {
        $this->expectException(ComponentException::class);
        $this->expectExceptionMessage(MissingComponent::class);
        $this->expectExceptionMessageMatches('/compile.*autoload/i');
        MissingComponent::create();
    }

    /**
     * Reuses a supplied time zone and the default locale.
     * @return void Fails if the shared time zone or locale default changes.
     */
    public function testRequiredInputAndOptionalDefaultPersistAcrossCalls(): void
    {
        $app = OtherComponent::create(['timezone' => 'America/New_York']);

        foreach (['Annual', 'Monthly'] as $title) {
            $report = $app->createReport($title);
            self::assertInstanceOf(SystemClock::class, $report->clock);
            self::assertSame('America/New_York', $report->clock->timezone);
            self::assertSame('en', $report->locale);
        }
    }

    /**
     * Supplies the locale before the time zone.
     * @return void Fails if the factory treats named values as positional.
     */
    public function testNamedInputsCanBeReordered(): void
    {
        $app = OtherComponent::create(['locale' => 'pt', 'timezone' => 'UTC']);
        $report = $app->createReport('Annual');
        self::assertInstanceOf(SystemClock::class, $report->clock);
        self::assertSame('pt', $report->locale);
        self::assertSame('UTC', $report->clock->timezone);
    }

    /**
     * Omits the required time zone.
     * @return void Fails if a missing required value is accepted.
     */
    public function testMissingRequiredInput(): void
    {
        $this->expectException(\ArgumentCountError::class);
        OtherComponent::create();
    }

    /**
     * Supplies an undeclared input name.
     * @return void Fails if an unknown name is accepted.
     */
    public function testUnknownInput(): void
    {
        $this->expectException(\Error::class);
        $this->expectExceptionMessage('unknownInput');
        ApplicationComponent::create(['unknownInput' => 'UTC']);
    }

    /**
     * Passes an array to a string parameter.
     * @return void Fails if the constructor accepts an invalid type.
     */
    public function testWrongInputType(): void
    {
        $this->expectException(\TypeError::class);
        ApplicationComponent::create(['timezone' => []]);
    }

    /**
     * Passes an input without a name.
     * @return void Fails if a numeric key reaches the constructor.
     */
    public function testPositionalInputIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Component inputs must be keyed by name.');
        ApplicationComponent::create(['UTC']);
    }

    /**
     * Combines a named input with an integer key.
     * @return void Fails if mixed keys reach the constructor.
     */
    public function testMixedKeysAreRejectedBeforeUnpacking(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        OtherComponent::create(['timezone' => 'UTC', 3 => 'en']);
    }

    /**
     * Leaves absent values to each service constructor.
     * @return void Fails if defaults are shared across services.
     */
    public function testServiceDefaults(): void
    {
        $services = ServiceComponent::create();
        $database = $services->database();
        $mailer = $services->mailer();
        self::assertSame('localhost', $database->host);
        self::assertSame('smtp.example.com', $mailer->host);
        self::assertNotSame($database->clock, $mailer->clock);
        self::assertNotSame($database->clock, $services->database()->clock);
    }

    /**
     * Passes explicit null and a shared clock to both services.
     * @return void Fails if a supplied value is replaced by a default.
     */
    public function testSharedServiceInputs(): void
    {
        $clock = new SystemClock();
        $shared = ServiceComponent::create(['clock' => $clock, 'serverHost' => null]);
        self::assertNull($shared->database()->host);
        self::assertNull($shared->mailer()->host);
        self::assertSame($clock, $shared->database()->clock);
        self::assertSame($clock, $shared->mailer()->clock);
    }
}
