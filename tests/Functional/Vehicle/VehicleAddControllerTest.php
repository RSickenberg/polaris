<?php

declare(strict_types=1);

namespace Polaris\Tests\Functional\Vehicle;

use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Polaris\Account\Entity\User;
use Polaris\Tests\Support\FleetApiResponses;
use Polaris\Tests\Support\LiftsVehicleLimit;
use Polaris\Tests\Support\SignsIn;
use Polaris\Vehicle\Controller\VehicleAddController;
use Polaris\Vehicle\Entity\Vehicle;
use Polaris\Vehicle\Service\Exception\VehicleLimitReached;
use Polaris\Vehicle\Service\ManualVehicleAdder;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

#[CoversClass(VehicleAddController::class)]
#[CoversClass(ManualVehicleAdder::class)]
final class VehicleAddControllerTest extends WebTestCase
{
    use LiftsVehicleLimit;
    use SignsIn;

    private KernelBrowser $client;
    private User $user;

    protected function setUp(): void
    {
        $this->client = self::createClient();
        // Tests replace services in the container: keep the same container for the whole test.
        $this->client->disableReboot();
        $this->user = self::signIn($this->client);
    }

    public function testAnonymousVisitorsAreSentToTheLogin(): void
    {
        self::ensureKernelShutdown();
        $anonymous = self::createClient();

        $anonymous->request('GET', '/vehicles/new');

        self::assertResponseRedirects('http://localhost/login');
    }

    public function testTheHomePageLinksToTheForm(): void
    {
        $this->client->request('GET', '/dashboard');

        self::assertSelectorExists('a[href="/vehicles/new"]');
    }

    public function testAddsAVehicleWithoutAnyTeslaConnection(): void
    {
        // Tesla is never reached: any call would fail this test.
        $tesla = new MockHttpClient(static fn (): MockResponse => throw new \LogicException('Tesla was called.'));
        self::getContainer()->set('http_client', $tesla);

        $this->submit(strtolower(FleetApiResponses::VIN), ' Model 3 ');

        self::assertResponseRedirects('/dashboard');
        $vehicles = $this->vehicles();
        self::assertCount(1, $vehicles);
        self::assertSame(FleetApiResponses::VIN, $vehicles[0]->getVin()->value());
        self::assertSame('Model 3', $vehicles[0]->getName());
        self::assertTrue($vehicles[0]->isManual());
        self::assertSame($this->user->getId()->toRfc4122(), $vehicles[0]->getOwner()->getId()->toRfc4122());
        self::assertSame(0, $tesla->getRequestsCount());

        $this->client->followRedirect();
        self::assertSelectorTextContains('[data-flash="success"]', 'Vehicle added: Model 3.');
        self::assertSelectorTextContains('main', 'Model 3');
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function refusals(): iterable
    {
        yield 'a VIN that is too short' => ['5YJ3E7EB2NF00000', 'Model 3', 'This VIN is not valid'];
        yield 'a VIN with a letter O' => ['5YJ3E7EB2NF00000O', 'Model 3', 'This VIN is not valid'];
        yield 'a blank VIN' => ['', 'Model 3', 'Enter the VIN of the vehicle.'];
        yield 'a blank name' => [FleetApiResponses::VIN, '', 'Enter a name for the vehicle.'];
        yield 'a name that is too long' => [
            FleetApiResponses::VIN,
            str_repeat('a', Vehicle::NAME_MAX_LENGTH + 1),
            'The name must have at most 100 characters.',
        ];
    }

    #[DataProvider('refusals')]
    public function testARefusedVehicleIsNotAddedAndTheMessageSaysWhy(string $vin, string $name, string $message): void
    {
        $this->submit($vin, $name);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('main', $message);
        self::assertSame([], $this->vehicles());
    }

    public function testAVinAlreadyUsedIsRefused(): void
    {
        $this->liftVehicleLimit();
        $this->submit(FleetApiResponses::VIN, 'Model 3');
        self::assertResponseRedirects('/dashboard');

        $this->submit(FleetApiResponses::VIN, 'Again');

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('main', 'A vehicle with this VIN already exists.');
        self::assertCount(1, $this->vehicles());
    }

    public function testAVinUsedByAnotherUserIsRefusedToo(): void
    {
        $this->liftVehicleLimit();
        $other = self::createUser('other@example.test');
        self::getContainer()->get(ManualVehicleAdder::class)->add($other, FleetApiResponses::VIN, 'Theirs');

        $this->submit(FleetApiResponses::VIN, 'Mine');

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('main', 'A vehicle with this VIN already exists.');
        self::assertCount(1, $this->vehicles());
    }

    public function testAnOwnerAtTheLimitIsToldSoAndSeesNoForm(): void
    {
        $this->submit(FleetApiResponses::VIN, 'Model 3');
        self::assertResponseRedirects('/dashboard');

        $this->client->request('GET', '/vehicles/new');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-add-status="limit_reached"]');
        self::assertSelectorNotExists('form[name="vehicle_add"]');
    }

    public function testASecondVehicleIsRefusedOnASelfHostedInstance(): void
    {
        $this->submit(FleetApiResponses::VIN, 'Model 3');
        self::assertResponseRedirects('/dashboard');

        // The page is not shown at the limit, but a posted form must be refused all the same.
        $this->client->request('POST', '/vehicles/new', [
            'vehicle_add' => ['vin' => FleetApiResponses::OTHER_VIN, 'name' => 'Model Y'],
        ]);

        self::assertCount(1, $this->vehicles());
    }

    public function testTheQuotaOfTheImportAppliesToTheService(): void
    {
        $adder = self::getContainer()->get(ManualVehicleAdder::class);
        $adder->add($this->user, FleetApiResponses::VIN, 'Model 3');

        $this->expectException(VehicleLimitReached::class);
        $adder->add($this->user, FleetApiResponses::OTHER_VIN, 'Model Y');
    }

    public function testAReplacedPolicyLetsTheOwnerAddMore(): void
    {
        $this->liftVehicleLimit();

        $this->submit(FleetApiResponses::VIN, 'Model 3');
        $this->submit(FleetApiResponses::OTHER_VIN, 'Model Y');

        self::assertResponseRedirects('/dashboard');
        self::assertCount(2, $this->vehicles());
    }

    private function submit(string $vin, string $name): void
    {
        $crawler = $this->client->request('GET', '/vehicles/new');
        $form = $crawler->selectButton('Add the vehicle')->form();
        $this->client->submit($form, ['vehicle_add[vin]' => $vin, 'vehicle_add[name]' => $name]);
    }

    /**
     * @return list<Vehicle>
     */
    private function vehicles(): array
    {
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $entityManager->clear();

        return $entityManager->getRepository(Vehicle::class)->findAll();
    }
}
