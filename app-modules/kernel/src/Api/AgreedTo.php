<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * A verb the operator said yes to, against the thing it will be done to.
 *
 * {@see Confirmed}'s argument applied to a service. A disruptive
 * action to state what it disturbs before it is confirmed, and the way that
 * requirement is broken is never a deliberate decision: a screen draws a row,
 * the stop button is right there, and somewhere a tap handler calls the thing
 * that stops it. Nothing in the code says *this was confirmed*, because nothing
 * had to.
 *
 * So {@see Supervising::told()} takes one of these, and the only ways to make
 * one need the thing and the verb named together with what the operator was
 * shown. Rendering a listing produces no `AgreedTo` and cannot be made to.
 *
 * **Two constructors, because a form and a service are different acts.** Not a
 * nullable field told apart by an `instanceof`: an operator stopping *media*
 * and one stopping *sonarr* have agreed to different amounts of disruption, and
 * the confirmation they were shown said different things. A single constructor
 * taking either would let a screen confirm about one and act on the other.
 *
 * **Every verb arrives here the same shape, including a start.** Which of them
 * owes an operator a sentence beforehand is
 * {@see WhatToDoWithIt::takesSomethingAway()}'s decision and is made on the
 * screen; this type carries what was agreed, whichever verb it was. One shape
 * means the port has one signature, and a start being a tap rather than a
 * dialog is a difference in what the screen draws rather than in what it hands
 * over.
 *
 * **One field rather than two nullable ones.** A pair would have a third state
 * neither constructor can reach — agreed about neither a service nor a form —
 * and every reader would carry a branch for it, ending in a blank name or a
 * raise nothing can cause. A union has the two states the type has, so the
 * name is read without asking which arm it came from: {@see ServiceId} and
 * {@see Form} each answer {@see ServiceId::named()}, and only the argument it
 * travels under differs.
 */
final readonly class AgreedTo
{
    private function __construct(
        private WhatToDoWithIt $doing,
        private ServiceId|Form $about,
        private AnOffer $offer,
        private WhetherToWait $waiting,
        private PluginLines $approved,
    ) {}

    /**
     * The operator agreed to this, for one service.
     *
     * A verb done only to a whole form is refused here, as
     * {@see OnlyAFormIsFetched}, so no road to this value can ask the stack
     * to fetch for one service.
     */
    public static function theService(WhatToDoWithIt $doing, ServiceId $service): self
    {
        if (! $doing->reachesAService()) {
            throw OnlyAFormIsFetched::named($doing, $service);
        }

        return new self($doing, $service, AnOffer::none(), WhetherToWait::GoAheadNow, PluginLines::none());
    }

    /** The operator agreed to this, for a whole form. */
    public static function theForm(WhatToDoWithIt $doing, Form $form): self
    {
        return new self($doing, $form, AnOffer::none(), WhetherToWait::GoAheadNow, PluginLines::none());
    }

    /**
     * The same agreement, given to what the stack offered under this name.
     *
     * A restart's rehearsal names what it would restart, and the yes carries
     * that name back so the stack refuses it where the services have moved.
     */
    public function quoting(AnOffer $offer): self
    {
        return new self($this->doing, $this->about, $offer, $this->waiting, $this->approved);
    }

    /** The same agreement, approving these shapes apart from the offer, each written `<shape>@<service>`. */
    public function approving(PluginLines $shapes): self
    {
        return new self($this->doing, $this->about, $this->offer, $this->waiting, $shapes);
    }

    /** Every shape approved apart from the offer, or none. */
    public function approved(): PluginLines
    {
        return $this->approved;
    }

    /** The same agreement, letting what is still coming down land first or not. */
    public function letting(WhetherToWait $waiting): self
    {
        return new self($this->doing, $this->about, $this->offer, $waiting, $this->approved);
    }

    /** Whether what is still coming down lands first. */
    public function waiting(): WhetherToWait
    {
        return $this->waiting;
    }

    /** What the stack is asked is still coming down inside it. */
    public function reach(): WhatAStopReaches
    {
        return $this->about instanceof Form ? WhatAStopReaches::theForm($this->about) : WhatAStopReaches::theServices($this->about);
    }

    /** The name of what was agreed to, as the stack offered it, or none. */
    public function offer(): AnOffer
    {
        return $this->offer;
    }

    /** Which verb was agreed to. */
    public function doing(): WhatToDoWithIt
    {
        return $this->doing;
    }

    /**
     * What it was agreed about, as the name an adapter asks with.
     *
     * One accessor rather than two, because the caller that needs this is the
     * adapter putting it on the wire and it treats the two the same — the
     * difference between a form and a service is in *what was confirmed*, which
     * is the screen's business and is settled before anything reaches here.
     */
    public function named(): string
    {
        return $this->about->named();
    }

    /** Whether this was agreed about a whole form rather than one service. */
    public function isAboutAForm(): bool
    {
        return $this->about instanceof Form;
    }

    /** Whether this is a start of a whole form, the one start a yes to the installs it names can carry. */
    public function startsAForm(): bool
    {
        return $this->doing === WhatToDoWithIt::Start && $this->isAboutAForm();
    }
}
