<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use function is_array;

use Lemonfiber\Sdk\Envelope\Envelope;
use Lemonfiber\Sdk\Generated\AutomationsEnvelope;
use Modules\Kernel\Api\AnAutomation;
use Modules\Kernel\Api\TheAutomations;
use Modules\Kernel\Api\WhatAnAutomationRuns;
use Modules\Sdk\Api\Fields\AutomationsField;
use Modules\Sdk\Internal\InTheOrderSent;
use Modules\Sdk\Internal\ItsProofRead;
use Modules\Sdk\Internal\Required;
use Modules\Sdk\Internal\Wire;

/**
 * The `automations` envelope, as every automation the stack runs.
 */
final readonly class TheAutomationsRead
{
    /**
     * Every automation, in the order the stack listed them.
     *
     * @param Envelope<mixed> $envelope the `automations` envelope, as the client returned it
     */
    public static function in(Envelope $envelope): TheAutomations
    {
        $data = self::payload(Wire::checked($envelope));

        if (! is_array($data)) {
            throw AutomationsAreUnreadable::missing(WireField::Data);
        }

        $found = [];

        foreach (InTheOrderSent::rows(Required::rows($data, AutomationsField::Automations, AutomationsAreUnreadable::missing(AutomationsField::Automations))) as $position => $row) {
            if (! is_array($row)) {
                throw AutomationsAreUnreadable::entry(WireField::Kind, $position);
            }

            $found[] = AnAutomation::runs(
                WhatAnAutomationRuns::tryFrom(Required::text($row, WireField::Kind, AutomationsAreUnreadable::entry(WireField::Kind, $position)))
                    ?? throw AutomationsAreUnreadable::entry(WireField::Kind, $position),
                Required::text($row, WireField::Name, AutomationsAreUnreadable::entry(WireField::Name, $position)),
                ItsProofRead::on($row, AutomationsAreUnreadable::entry(WireField::Proof, $position)),
            );
        }

        return TheAutomations::these(...$found);
    }

    /** @param Envelope<mixed> $envelope */
    private static function payload(Envelope $envelope): mixed
    {
        return AutomationsEnvelope::in($envelope)->data;
    }
}
