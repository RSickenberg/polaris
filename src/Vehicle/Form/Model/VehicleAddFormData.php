<?php

declare(strict_types=1);

namespace Polaris\Vehicle\Form\Model;

use Polaris\Vehicle\Entity\Vehicle;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The VIN and the name of a vehicle the user adds by hand. The VIN format and the quota are checked by
 * {@see \Polaris\Vehicle\Service\ManualVehicleAdder}, which is the one place that knows them.
 *
 * Not readonly: the Form component writes the submitted values into it.
 */
final class VehicleAddFormData
{
    #[Assert\NotBlank(message: 'vehicle.add.vin_required')]
    public ?string $vin = null;

    #[Assert\NotBlank(message: 'vehicle.add.name_required')]
    #[Assert\Length(max: Vehicle::NAME_MAX_LENGTH, maxMessage: 'vehicle.add.name_too_long')]
    public ?string $name = null;
}
