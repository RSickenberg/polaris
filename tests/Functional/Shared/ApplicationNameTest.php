<?php

declare(strict_types=1);

namespace Polaris\Tests\Functional\Shared;

use Carbon\CarbonImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use Polaris\Lease\Domain\Allowance;
use Polaris\Lease\Domain\EndDateConvention;
use Polaris\Lease\Domain\LeaseTerm;
use Polaris\Lease\Domain\Tolerance;
use Polaris\Lease\Entity\LeaseContract;
use Polaris\Reading\Entity\OdometerReading;
use Polaris\Shared\Domain\Currency;
use Polaris\Shared\Domain\Distance;
use Polaris\Shared\Domain\Money;
use Polaris\Tests\Support\SignsIn;
use Polaris\Tests\Support\TeslaFixtures;
use Polaris\Vehicle\Domain\Vin;
use Polaris\Vehicle\Entity\Vehicle;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;

/**
 * Messages take the name of the app as a placeholder: a page that forgets to pass it shows the placeholder.
 */
#[CoversNothing]
final class ApplicationNameTest extends WebTestCase
{
    use ClockSensitiveTrait;
    use SignsIn;
    use TeslaFixtures;

    /**
     * @return iterable<string, array{0: string, 1?: bool}> the pages with such a message; `{id}` is the vehicle,
     *                                                      false a user who has not consented yet
     */
    public static function pages(): iterable
    {
        yield 'dashboard and its help dialogs' => ['/vehicles/{id}'];
        yield 'lease and driving hours' => ['/vehicles/{id}/lease'];
        yield 'Tesla settings' => ['/settings/tesla'];
        yield 'consent' => ['/settings/tesla/consent', false];
        yield 'connection' => ['/settings/tesla/connect'];
    }

    #[DataProvider('pages')]
    public function testThePageShowsTheNameAndNoPlaceholder(string $path, bool $consented = true): void
    {
        self::mockTime('2026-07-02 12:00:00 UTC');
        $client = self::createClient();
        $user = self::signIn($client);
        self::createConfiguredApp($user, $consented);

        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $vehicle = new Vehicle(new Vin('5YJ3E7EB2NF000061'), 'Model 3', $user);
        $entityManager->persist($vehicle);
        $start = CarbonImmutable::parse('2026-01-01', 'UTC');
        $entityManager->persist(new LeaseContract(
            $vehicle,
            LeaseTerm::fromCalendarDates($start, $start->addMonthsNoOverflow(12), EndDateConvention::Exclusive),
            Allowance::ofTotal(Distance::fromKilometres(15_000)),
            Distance::fromKilometres(0),
            Money::fromDecimal('0.12', Currency::CHF),
            Tolerance::fromPercent(0),
        ));
        $entityManager->persist(OdometerReading::manual(
            $vehicle,
            CarbonImmutable::parse('2026-07-01 12:00:00', 'UTC'),
            Distance::fromKilometres(7_000),
        ));
        $entityManager->flush();

        $client->request('GET', str_replace('{id}', $vehicle->getId()->toBase32(), $path));

        self::assertResponseIsSuccessful();
        $html = (string) $client->getResponse()->getContent();
        self::assertStringContainsString(self::getContainer()->getParameter('polaris.app_name'), $html);
        self::assertStringNotContainsString('%name%', $html);
        self::assertStringNotContainsString('{name}', $html);
    }
}
