<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function is_array;

use Modules\Kernel\Api\AnInstallAStartOffers;
use Modules\Kernel\Api\TheInstallsAStartOffers;
use Modules\Sdk\Api\Fields\LifecycleField;
use Modules\Sdk\Api\LifecycleIsUnreadable;
use Modules\Sdk\Api\WireField;

/**
 * Each part a start or a switch offers to install from this build, with what its install asks apart from the offer, read into the kernel's shape.
 */
final readonly class InstallsOfferedSent
{
    /**
     * Each install on offer, in the stack's order, or none.
     *
     * @param array<mixed> $data
     */
    public static function in(array $data): TheInstallsAStartOffers
    {
        $found = [];

        foreach (Optional::rows($data, LifecycleField::Installing, LifecycleIsUnreadable::missing(LifecycleField::Installing)) as $position => $row) {
            $refused = LifecycleIsUnreadable::entry(LifecycleField::Installing, $position);

            if (! is_array($row)) {
                throw $refused;
            }

            $found[] = AnInstallAStartOffers::of(Required::text($row, WireField::Plugin, $refused), Optional::text($row, WireField::Why, $refused))
                ->asking(ShapesTakenSent::apart($row, $refused));
        }

        return TheInstallsAStartOffers::these(...$found);
    }
}
