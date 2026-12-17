<?php

declare(strict_types=1);

namespace Polaris\Vehicle\Service\Exception;

use Polaris\Vehicle\Service\Enum\VehicleRejection;

/**
 * A vehicle that cannot be added by hand. The message is an English fallback; callers translate {@see $reason} (its
 * value is a key of the `vehicle` translation domain).
 */
final class VehicleRejected extends \DomainException
{
    public function __construct(public readonly VehicleRejection $reason, ?\Throwable $previous = null)
    {
        parent::__construct(\sprintf('The vehicle was rejected: %s.', $reason->name), 0, $previous);
    }
}
