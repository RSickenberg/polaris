<?php

declare(strict_types=1);

namespace Polaris\Vehicle\Service;

use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Polaris\Account\Entity\User;
use Polaris\Vehicle\Domain\Vin;
use Polaris\Vehicle\Entity\Vehicle;
use Polaris\Vehicle\Service\Enum\VehicleRejection;
use Polaris\Vehicle\Service\Exception\VehicleLimitReached;
use Polaris\Vehicle\Service\Exception\VehicleRejected;

/**
 * Adds a vehicle from a VIN and a name typed by the owner, with no Tesla connection. It follows the same rules as
 * `polaris:vehicle:add` (a valid VIN, unused by anyone, the {@see VehicleQuota}) but the vehicle is marked manual: only
 * readings entered by hand feed it, and it is never read through the Tesla API.
 */
final readonly class ManualVehicleAdder
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private VehicleQuota $quota,
    ) {
    }

    /**
     * @throws VehicleRejected     when the VIN or the name is invalid, or the VIN is already used
     * @throws VehicleLimitReached when the owner may not have another vehicle
     * @throws ORMException
     */
    public function add(User $owner, string $vin, string $name): Vehicle
    {
        try {
            $vin = new Vin($vin);
        } catch (\InvalidArgumentException $invalid) {
            throw new VehicleRejected(VehicleRejection::InvalidVin, $invalid);
        }

        try {
            $vehicle = new Vehicle($vin, $name, $owner, manual: true);
        } catch (\InvalidArgumentException $invalid) {
            throw new VehicleRejected(VehicleRejection::InvalidName, $invalid);
        }

        $vehicles = $this->entityManager->getRepository(Vehicle::class);

        if (null !== $vehicles->findOneBy(['vin' => $vin->value()])) {
            throw new VehicleRejected(VehicleRejection::VinTaken);
        }

        $this->quota->assertCanAdd($owner);

        $this->entityManager->persist($vehicle);

        try {
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException $taken) {
            // Someone added the same VIN between the check and the insert.
            throw new VehicleRejected(VehicleRejection::VinTaken, $taken);
        }

        return $vehicle;
    }
}
