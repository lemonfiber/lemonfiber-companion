<?php

declare(strict_types=1);

namespace Modules\Operator\Internal;

use function array_filter;
use function array_key_exists;
use function array_values;
use function in_array;

use Modules\Kernel\Api\PluginLines;
use Modules\Kernel\Api\TheShapesTaken;
use Modules\Kernel\Api\WhatIsApprovedApart;
use Modules\Operator\Internal\Presenters\HowAPluginAccountReads;
use Modules\Operator\Internal\ViewModels\AShapeTakenAsShown;
use Native\Mobile\Edge\NativeComponent;

/**
 * Each service a start, a switch or an update would have take a privileged shape, approved one at a time apart from the offer.
 *
 * Agreeing to the offer approves none of them: the yes carries exactly the
 * shapes switched on against what is on the screen, and each one the last yes
 * left out is named with why the service needs it.
 *
 * @phpstan-require-extends NativeComponent
 */
trait ApprovesEachShapeApart
{
    /** @var list<string> every shape approved against what is on offer, as the stack spells its approval */
    public array $approvedShapes = [];

    /** Approve one service's privileged shape, or take the approval back, named by its place among the shapes on offer; a place none holds changes nothing. */
    public function approveTheShape(int $which): void
    {
        $approvals = [...$this->askedApart()->taking()->approvals()];

        if (! array_key_exists($which, $approvals)) {
            return;
        }

        $approval = $approvals[$which];

        $this->approvedShapes = in_array($approval, $this->approvedShapes, strict: true)
            ? array_values(array_filter($this->approvedShapes, static fn(string $given): bool => $given !== $approval))
            : [...$this->approvedShapes, $approval];
    }

    /**
     * Each service on offer taking a shape, with its switch while the yes can be given.
     *
     * @return list<AShapeTakenAsShown>
     */
    public function shapesOnOffer(bool $approvable): array
    {
        return new HowAPluginAccountReads()->taking($this->askedApart()->taking(), $this->approvedShapes, $approvable);
    }

    /**
     * Each service the last yes left unapproved to take its shape.
     *
     * @return list<AShapeTakenAsShown>
     */
    public function shapesUnapproved(): array
    {
        return new HowAPluginAccountReads()->leftUnapproved($this->leftUnapproved());
    }

    /** Whether what is on offer asks an approval beyond its shapes, which only the terminal gives. */
    public function asksBeyondTheShapes(): bool
    {
        return $this->askedApart()->asksBeyondTheShapes();
    }

    /** What the yes on the screen would be given against, apart from its offer. */
    abstract protected function askedApart(): WhatIsApprovedApart;

    /** Every service the last yes given here left unapproved to take its shape, or none where no yes was given to one. */
    abstract protected function leftUnapproved(): TheShapesTaken;

    /** The shapes approved against what is on offer, for the yes to carry; the switches start afresh. */
    protected function theShapesApproved(): PluginLines
    {
        $approved = PluginLines::under('approved', ...$this->approvedShapes)->alsoIn($this->askedApart()->taking()->approvals());
        $this->approvedShapes = [];

        return $approved;
    }
}
