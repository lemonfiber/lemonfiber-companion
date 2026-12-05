<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

use Modules\Operator\Internal\Presenters\AgoAsShown;

/**
 * One subtitle provider as the subtitle finder's screen draws it: where it stands, until when it is rate-limited, why it is unavailable or refused, and whether it is in use, paid and needs an account.
 */
final readonly class AProviderAsShown
{
    public function __construct(
        public string $name,
        public string $stateSaid,
        public string $tone,
        public AgoAsShown $until,
        public string $why,
        public bool $inUse,
        public bool $paid,
        public bool $account,
    ) {}
}
