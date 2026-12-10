<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One service that claims a capability, with where it came from, as a template draws it.
 *
 * Where it came from is drawn in the line every service's origin is drawn in,
 * under the key `$said` names. A claimant the stack named without saying where
 * it came from is of unknown origin, said without a reason.
 */
final readonly class AClaimantAsShown
{
    public function __construct(
        public string $name,
        public WhereARowSaysItCameFrom $from,
        public string $said,
    ) {}
}
