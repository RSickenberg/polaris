<?php

declare(strict_types=1);

namespace Polaris\Vehicle\Service\Enum;

/**
 * Why a vehicle cannot be added by hand. The value is the key of the message in the `vehicle` translation domain.
 */
enum VehicleRejection: string
{
    case InvalidVin = 'rejected.invalid_vin';
    case InvalidName = 'rejected.invalid_name';
    case VinTaken = 'rejected.vin_taken';
}
