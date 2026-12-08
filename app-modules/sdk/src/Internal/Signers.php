<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use Modules\Kernel\Api\ASigner;
use Modules\Kernel\Api\TheSigners;

/**
 * The keys the operator named for a plugin's images, as `signers` carries them: a key as `{pem}`, an identity as `{issuer, subject, repository}`.
 */
final readonly class Signers
{
    /** @return list<array{pem: string}|array{issuer: string, repository: string, subject: string}> */
    public static function named(TheSigners $signers): array
    {
        $named = [];

        foreach ($signers as $signer) {
            $named[] = self::one($signer)->fields;
        }

        return $named;
    }

    private static function one(ASigner $signer): ASignerAsSent
    {
        return $signer->either(
            key: static fn(string $pem): ASignerAsSent => new ASignerAsSent(['pem' => $pem]),
            identity: static fn(string $issuer, string $subject, string $repository): ASignerAsSent => new ASignerAsSent(['issuer' => $issuer, 'subject' => $subject, 'repository' => $repository]),
        );
    }
}
