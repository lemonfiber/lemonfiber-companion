<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function array_key_exists;

use Closure;
use InvalidArgumentException;

use function is_array;

use Modules\Kernel\Api\APrivilegedShape;
use Modules\Kernel\Api\AShapeTaken;
use Modules\Kernel\Api\PluginLines;
use Modules\Kernel\Api\TheShapesTaken;
use Modules\Kernel\Api\WhatIsApprovedApart;
use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\WireField;

/**
 * Every service an install would have take a privileged shape, and every approval it asks apart from its offer, read into the kernel's shape.
 *
 * One reading for a plugin's own install, a part a start or a switch offers
 * to install, and a move in place an update offers.
 */
final readonly class ShapesTakenSent
{
    /**
     * Each service a row's install would have take a shape, or none where the row says nothing of it.
     *
     * @param array<mixed>                                            $row
     * @param Closure(NamesAWireField, int): InvalidArgumentException $entry the refusal of one field of the entry at a place
     */
    public static function in(array $row, InvalidArgumentException $unlisted, Closure $entry): TheShapesTaken
    {
        if (! array_key_exists(WireField::Taking->value, $row)) {
            return TheShapesTaken::these();
        }

        $found = [];

        foreach (InTheOrderSent::rows(Required::rows($row, WireField::Taking, $unlisted)) as $position => $taking) {
            if (! is_array($taking)) {
                throw $entry(WireField::Service, $position);
            }

            $found[] = self::one($taking, static fn(NamesAWireField $field): InvalidArgumentException => $entry($field, $position));
        }

        return TheShapesTaken::these(...$found);
    }

    /**
     * What a row's install asks apart from its offer: each shape taken, and every approval listed.
     *
     * @param array<mixed> $row
     */
    public static function apart(array $row, InvalidArgumentException $refused): WhatIsApprovedApart
    {
        $approvals = [];

        foreach (Optional::rows($row, WireField::Approvals, $refused) as $approval) {
            $approvals[] = Required::isText($approval) ? $approval : throw $refused;
        }

        return WhatIsApprovedApart::of(
            self::in($row, $refused, static fn(): InvalidArgumentException => $refused),
            PluginLines::under(WireField::Approvals->value, ...$approvals),
        );
    }

    /**
     * One service taking a shape.
     *
     * @param array<mixed>                                       $taking
     * @param Closure(NamesAWireField): InvalidArgumentException $refused
     */
    private static function one(array $taking, Closure $refused): AShapeTaken
    {
        $shape = Required::text($taking, WireField::Shape, $refused(WireField::Shape));

        $taken = AShapeTaken::by(
            Required::text($taking, WireField::Service, $refused(WireField::Service)),
            APrivilegedShape::tryFrom($shape) ?? throw $refused(WireField::Shape),
            PluginLines::under(WireField::Grants->value, ...self::words($taking, WireField::Grants, $refused(WireField::Grants))),
            PluginLines::under(WireField::Devices->value, ...self::words($taking, WireField::Devices, $refused(WireField::Devices))),
            Required::text($taking, WireField::Approval, $refused(WireField::Approval)),
        );

        return Required::flag($taking, WireField::Grouped, $refused(WireField::Grouped)) ? $taken->joiningTheDevicesGroup() : $taken;
    }

    /**
     * Each word of a list the entry must carry.
     *
     * @param  array<mixed> $taking
     * @return list<string>
     */
    private static function words(array $taking, NamesAWireField $field, InvalidArgumentException $refused): array
    {
        $found = [];

        foreach (Required::rows($taking, $field, $refused) as $word) {
            $found[] = Required::isText($word) ? $word : throw $refused;
        }

        return $found;
    }
}
