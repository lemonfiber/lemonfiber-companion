<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * What the quality sync's detail draws: how the reading went, each curator's sync, and whether a preview waits on a yes.
 */
final readonly class TheSyncAsShown
{
    /** @param list<ACuratorsSyncAsShown> $curators */
    public function __construct(public HowTheReadingWent $went, public array $curators, public bool $previewed, public bool $wouldWrite) {}
}
