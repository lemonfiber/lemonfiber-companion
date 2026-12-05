<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function array_key_exists;

use InvalidArgumentException;

use function is_array;

use Modules\Kernel\Api\ItsProof;
use Modules\Kernel\Api\WhatTheProofSays;
use Modules\Sdk\Api\WireField;

/**
 * An automation's `proof`, in the one shape every automation's read carries it.
 */
final readonly class ItsProofRead
{
    /**
     * The proof under `proof` on one row; anything unreadable in it, an unknown state included, is refused with `$refused`.
     *
     * @param array<mixed> $row
     */
    public static function on(array $row, InvalidArgumentException $refused): ItsProof
    {
        if (! array_key_exists(WireField::Proof->value, $row) || ! is_array($row[WireField::Proof->value])) {
            throw $refused;
        }

        $proof = $row[WireField::Proof->value];

        return ItsProof::of(
            WhatTheProofSays::tryFrom(Required::text($proof, WireField::State, $refused)) ?? throw $refused,
            Required::text($proof, WireField::Against, $refused),
            Optional::instant($proof, WireField::Checked, $refused),
            Optional::text($proof, WireField::Why, $refused),
        );
    }
}
