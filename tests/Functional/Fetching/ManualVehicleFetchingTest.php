<?php

declare(strict_types=1);

namespace Polaris\Tests\Functional\Fetching;

use Carbon\CarbonImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use Polaris\Fetching\Domain\RefreshOutcome;
use Polaris\Fetching\Domain\SlotRunStatus;
use Polaris\Fetching\Entity\FetchSlotRun;
use Polaris\Fetching\Entity\RefreshAttempt;
use Polaris\Fetching\Message\FetchOdometerMessage;
use Polaris\Fetching\Service\DueFetchDispatcher;
use Polaris\Fetching\Service\Enum\RefreshRequestStatus;
use Polaris\Fetching\Service\Enum\WakeRequestStatus;
use Polaris\Fetching\Service\ManualRefreshService;
use Polaris\Fetching\Service\OdometerFetcher;
use Polaris\Tests\Support\FleetApiResponses;
use Polaris\Tests\Support\LiftsVehicleLimit;
use Polaris\Tests\Support\SignsIn;
use Polaris\Tests\Support\TeslaFixtures;
use Polaris\Vehicle\Domain\Vin;
use Polaris\Vehicle\Entity\Vehicle;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;

/**
 * A vehicle added by hand is fed by manual readings only: no slot, no manual refresh, no wake, and not a single call
 * to Tesla, not even for a message queued for it. A vehicle of the Tesla account next to it is still read.
 */
#[CoversClass(DueFetchDispatcher::class)]
#[CoversClass(ManualRefreshService::class)]
#[CoversClass(OdometerFetcher::class)]
final class ManualVehicleFetchingTest extends KernelTestCase
{
    use ClockSensitiveTrait;
    use LiftsVehicleLimit;
    use SignsIn;
    use TeslaFixtures;

    private Vehicle $manual;
    private Vehicle $tesla;

    /**
     * @var list<string> "METHOD url" of every request sent to Tesla
     */
    private array $requests = [];

    protected function setUp(): void
    {
        self::bootKernel();
        // The default slot, 21:00 in UTC for a user who never changed their time zone.
        self::mockTime('2026-10-25 21:02:00 UTC');
        $owner = self::createUser();
        $app = self::createConfiguredApp($owner);
        self::createToken($app, CarbonImmutable::parse('2026-10-26 12:00:00', 'UTC'));
        $client = new MockHttpClient(function (string $method, string $url): MockResponse {
            $this->requests[] = $method . ' ' . $url;

            return new MockResponse(FleetApiResponses::vehicle('asleep'));
        });
        self::getContainer()->set('http_client', $client);
        $this->liftVehicleLimit();

        $this->manual = new Vehicle(new Vin(FleetApiResponses::VIN), 'By hand', $owner, manual: true);
        $this->tesla = new Vehicle(new Vin(FleetApiResponses::OTHER_VIN), 'From Tesla', $owner);
        $this->entityManager()->persist($this->manual);
        $this->entityManager()->persist($this->tesla);
        $this->entityManager()->flush();
    }

    public function testOnlyTheTeslaVehicleGetsASlot(): void
    {
        self::assertSame(1, self::getContainer()->get(DueFetchDispatcher::class)->dispatch());

        $runs = $this->entityManager()->getRepository(FetchSlotRun::class)->findAll();
        self::assertCount(1, $runs);
        self::assertSame($this->tesla->getId()->toRfc4122(), $runs[0]->getVehicle()->getId()->toRfc4122());
        self::assertCount(1, $this->queued());
    }

    public function testAManualRefreshIsRefusedAndAsksNothing(): void
    {
        $result = self::getContainer()->get(ManualRefreshService::class)->request($this->manual);

        self::assertSame(RefreshRequestStatus::Manual, $result->status);
        self::assertFalse($result->isAccepted());
        self::assertSame([], $this->entityManager()->getRepository(RefreshAttempt::class)->findAll());
        self::assertSame([], $this->queued());
    }

    public function testAWakeIsRefusedWhetherOfferedOrRequested(): void
    {
        $service = self::getContainer()->get(ManualRefreshService::class);
        $id = '01KB0000000000000000000000';

        self::assertSame(WakeRequestStatus::Manual, $service->wakeOffer($this->manual, $id)->status);
        self::assertSame(WakeRequestStatus::Manual, $service->requestWake($this->manual, $id)->status);
        self::assertSame([], $this->queued());
    }

    public function testAMessageQueuedForItMakesNoTeslaCall(): void
    {
        $attempt = new RefreshAttempt($this->manual, CarbonImmutable::now());
        $this->entityManager()->persist($attempt);
        $this->entityManager()->flush();

        $status = self::getContainer()->get(OdometerFetcher::class)->fetch(
            new FetchOdometerMessage($this->manual->getId()->toRfc4122(), null, 0, $attempt->getId()->toRfc4122())
        );

        self::assertSame(SlotRunStatus::Skipped, $status);
        self::assertSame([], $this->requests);
        $this->entityManager()->clear();
        self::assertSame(
            RefreshOutcome::Failed,
            $this->entityManager()->getRepository(RefreshAttempt::class)->findOneBy([])?->getOutcome(),
        );
    }

    private function entityManager(): EntityManagerInterface
    {
        return self::getContainer()->get(EntityManagerInterface::class);
    }

    /**
     * @return list<\Symfony\Component\Messenger\Envelope>
     */
    private function queued(): array
    {
        $transport = self::getContainer()->get('messenger.transport.tesla');
        self::assertInstanceOf(InMemoryTransport::class, $transport);

        return array_values($transport->getSent());
    }
}
