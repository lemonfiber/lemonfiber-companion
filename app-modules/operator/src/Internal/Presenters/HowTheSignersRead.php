<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\Presenters;

use Modules\Design\Api\ATap;
use Modules\Kernel\Api\TheSigners;
use Modules\Operator\Internal\ViewModels\ASignerAsShown;

/**
 * The keys the operator named for a plugin's images, one line each, in the order named.
 */
final readonly class HowTheSignersRead
{
    /** @return list<ASignerAsShown> */
    public function these(TheSigners $signers): array
    {
        $shown = [];

        foreach ($signers as $at => $signer) {
            $forget = ATap::calling('forgetTheKey', $at)->written();
            $shown[] = $signer->either(
                key: static fn(string $pem): ASignerAsShown => new ASignerAsShown('plugins.keys.a_key', ['key' => $pem], $forget),
                identity: static fn(string $issuer, string $subject, string $repository): ASignerAsShown => new ASignerAsShown('plugins.keys.an_identity', ['subject' => $subject, 'issuer' => $issuer, 'repository' => $repository], $forget),
            );
        }

        return $shown;
    }
}
