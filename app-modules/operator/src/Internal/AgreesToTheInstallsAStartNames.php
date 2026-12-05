<?php

declare(strict_types=1);

namespace Modules\Operator\Internal;

use Modules\Kernel\Api\AgreedTo;
use Modules\Kernel\Api\AnOffer;
use Modules\Kernel\Api\TheShapesTaken;
use Modules\Kernel\Api\WhatIsApprovedApart;
use Native\Mobile\Edge\NativeComponent;

/**
 * A start of a form agreed to again with a yes to the installs it named, each privileged shape they take approved apart from that yes.
 *
 * The yes is the start that was sent, carrying the name the stack gave those
 * installs, so what is agreed to is what the operator read, and every shape
 * switched on, written as the stack spells its approval. Only a start of a
 * form takes one, only where the stack named an offer, and only where the
 * installs ask nothing apart from it beyond their shapes: an install it could
 * not read answers none, and any other approval is given at the terminal.
 *
 * Reads the using screen's `$sent`, `$installsAskApart` and `whatItCameTo()`
 * from {@see FollowsWhatTheVerbCameTo}, and its own `send()`.
 *
 * @phpstan-require-extends NativeComponent
 */
trait AgreesToTheInstallsAStartNames
{
    use ApprovesEachShapeApart;

    /** Start the form again with a yes to the installs its start named, and each shape approved. */
    public function installAndStart(): void
    {
        $sent = $this->sent;

        if ($this->answer()->waitsForTheStack || ! $sent instanceof AgreedTo || ! $this->mayInstallAndStart()) {
            return;
        }

        $this->send($sent->quoting(AnOffer::named($this->whatItCameTo()->installOffer))->approving($this->theShapesApproved()));
    }

    /** Whether the start sent here can be agreed to again with a yes to the installs it named. */
    public function mayInstallAndStart(): bool
    {
        $sent = $this->sent;

        return $sent instanceof AgreedTo && $sent->startsAForm() && $this->whatItCameTo()->installOffer !== '' && ! $this->asksBeyondTheShapes();
    }

    /** The catalogue key for where a yes to the installs a start named is given. */
    public function howTheInstallsAreAgreed(): string
    {
        $sent = $this->sent;

        return match (true) {
            ! $sent instanceof AgreedTo || ! $sent->startsAForm() => 'health.installs.by_its_form',
            $this->whatItCameTo()->installOffer === '' => 'health.installs.unreadable',
            $this->asksBeyondTheShapes() => 'health.installs.beyond_the_shapes',
            default => 'health.installs.offline',
        };
    }

    protected function askedApart(): WhatIsApprovedApart
    {
        return $this->installsAskApart ?? WhatIsApprovedApart::nothing();
    }

    protected function leftUnapproved(): TheShapesTaken
    {
        $sent = $this->sent;

        return $sent instanceof AgreedTo && $sent->startsAForm() && $sent->offer()->wasNamed()
            ? $this->askedApart()->taking()->leftOutOf($sent->approved())
            : TheShapesTaken::these();
    }
}
