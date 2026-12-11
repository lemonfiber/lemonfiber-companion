@use('Modules\Operator\Internal\AGlossedWord')
@use('Modules\Operator\Internal\TheOfferAndItsYes')
@use('Modules\Kernel\Api\WhatToDoWithADownload')
@use('Modules\Stacks\Api\AStacksScreen')
<x-wayfinding::stack-opens :back="$this->hasAWayBack()" :title="$this->stack()->name()->shown()" :stacks="$this->stacksToChooseFrom()" :choosing="$this->choosingAStack" :words="$this->wordsOnThisScreen(AGlossedWord::DownloadClient, AGlossedWord::Seeding)" />

@if ($this->answer()->stands->went->cameBack())
<x-operator::content>
@if (! $this->answer()->namesADownload)
    {{-- Opened on no download at all, so there is nothing to ask about and
         nothing to agree to. How full the machine is lists each one. --}}
    <x-operator::emphasis>{{ __('stacks.let_go.names_no_download') }}</x-operator::emphasis>
    <x-operator::action :label="__('stacks.let_go.see_the_room')" :goes="$this->goes()->to(AStacksScreen::Room)" />
@elseif ($this->wasAgreedTo())
    {{-- What the stack did, drawn from its report and never from the offer
         above it, so an offer cannot read as something that happened. --}}
    @if (! $this->done()->stands->went->cameBack())
        <x-operator::what-stood-in-the-way
            :settings-would-not-open="$this->theSettingsWouldNotOpen"
            :went="$this->done()->stands->went"
            :goes="$this->goes()"
        />
    @elseif ($this->done()->stands->isWorking())
        <x-operator::emphasis>{{ __('stacks.let_go.letting_go', ['download' => $this->downloadNamed()]) }}</x-operator::emphasis>
        <x-operator::following-a-job :said="$this->whatItSays(TheOfferAndItsYes::TheYes)" />
    @elseif ($this->done()->stands->hasEnded())
        <x-operator::why-it-ended :stands="$this->done()->stands" />
        {{-- Not a failure: the client may well have let it go, and how full
             the machine is says whether it is still there. --}}
        <x-operator::emphasis>{{ __('stacks.let_go.no_outcome', ['download' => $this->downloadNamed()]) }}</x-operator::emphasis>
        <x-design::body>{{ __('stacks.let_go.no_outcome_action') }}</x-design::body>
        <x-operator::action :label="__('stacks.let_go.see_the_room')" :goes="$this->goes()->to(AStacksScreen::Room)" />
    @elseif ($this->done()->wasRehearsed)
        {{-- A rehearsal, said to be one before anything else, and never
             worded as room freed: the client still holds all of it. --}}
        <x-operator::heading>{{ __('stacks.a_rehearsal') }}</x-operator::heading>
        <x-design::body>{{ __('stacks.let_go.a_rehearsal_said') }}</x-design::body>
        <x-operator::emphasis>{{ __('stacks.let_go.rehearsed', ['download' => $this->done()->name]) }}</x-operator::emphasis>
        <x-design::body>{{ __('stacks.let_go.nothing_freed', ['figure' => $this->done()->size->figure, 'unit' => __($this->done()->size->unit)]) }}</x-design::body>
        <x-operator::action :label="__('stacks.let_go.see_the_room')" :goes="$this->goes()->to(AStacksScreen::Room)" />
    @else
        <x-operator::emphasis>{{ __('stacks.let_go.let_go', ['download' => $this->done()->name]) }}</x-operator::emphasis>
        <x-design::body>{{ __('stacks.let_go.occupied', ['figure' => $this->done()->size->figure, 'unit' => __($this->done()->size->unit)]) }}</x-design::body>
        <x-operator::action :label="__('stacks.let_go.see_the_room')" :goes="$this->goes()->to(AStacksScreen::Room)" />
    @endif

    <x-operator::quiet-action :label="__('health.ask_again')" tap="askAgain()" />
@elseif ($this->answer()->stands->isWorking())
    {{-- The stack answers the question as work, so the offer may not be
         in yet. Said as that, and read again on the screen's cadence. --}}
    <x-operator::emphasis>{{ __('stacks.let_go.working_it_out', ['download' => $this->downloadNamed()]) }}</x-operator::emphasis>
    <x-operator::following-a-job :said="$this->whatItSays(TheOfferAndItsYes::TheOffer)" />
    <x-operator::quiet-action :label="__('health.ask_again')" tap="askAgain()" />
@elseif ($this->answer()->stands->hasEnded())
    <x-operator::why-it-ended :stands="$this->answer()->stands" />
    <x-operator::emphasis>{{ __('stacks.let_go.offer_ended', ['download' => $this->downloadNamed()]) }}</x-operator::emphasis>
    <x-operator::quiet-action :label="__('health.ask_again')" tap="askAgain()" />
@else
    {{-- The offer: its own act, and what it costs, all of it before the yes.
         Nothing below has happened, and nothing is worded as though it had. --}}
    <x-operator::heading>{{ __('stacks.let_go.what_it_costs') }}</x-operator::heading>
    <x-design::body>{{ __('stacks.let_go.its_own_act') }}</x-design::body>

    <x-operator::entry>
        <x-design::body>{{ $this->answer()->download->name }}</x-design::body>
        <x-operator::note>{{ __('stacks.room.takes', ['figure' => $this->answer()->download->size->figure, 'unit' => __($this->answer()->download->size->unit)]) }}</x-operator::note>
        <x-operator::note>{{ __($this->answer()->download->standingSaid) }}</x-operator::note>

        @if ($this->answer()->download->ratioSaid !== '')
            <x-operator::emphasis>{{ __($this->answer()->download->ratioSaid, ['ratio' => $this->answer()->download->ratio]) }}</x-operator::emphasis>
        @endif

        @if ($this->answer()->download->consequence !== '')
            <x-operator::emphasis>{{ $this->answer()->download->consequence }}</x-operator::emphasis>
        @endif
    </x-operator::entry>

    <x-design::body>{{ $this->answer()->goes }}</x-design::body>

    <x-operator::offered-action :label="__('stacks.let_go.stop_it')" tap="agree()" :offer="$this->offered(WhatToDoWithADownload::StopSeeding)" />
    <x-operator::quiet-action :label="__('health.ask_again')" tap="askAgain()" />
@endif
</x-operator::content>
@else
    {{-- The stack would not say what stopping would cost, so there is
         nothing to agree to and nothing is offered. --}}
    <x-operator::what-stopped-the-reading
        :settings-would-not-open="$this->theSettingsWouldNotOpen"
        :went="$this->answer()->stands->went"
        :goes="$this->goes()"
    />
@endif

<x-operator::screen-closes :goes="$this->goes()" :here="$this->itsTab()" :marks="$this->marks()" />
