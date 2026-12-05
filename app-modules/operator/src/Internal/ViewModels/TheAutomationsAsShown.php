<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * What the automations screen draws: how the reading went and every automation the stack runs.
 */
final readonly class TheAutomationsAsShown
{
    /** @param list<AnAutomationAsShown> $automations */
    public function __construct(public HowTheReadingWent $went, public array $automations) {}
}
