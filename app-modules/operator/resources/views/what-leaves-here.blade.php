@use('Modules\Operator\Internal\AGlossedWord')
@use('Modules\Stacks\Api\AStacksScreen')
<x-wayfinding::stack-opens :back="$this->hasAWayBack()" :title="$this->stack()->name()->shown()" :stacks="$this->stacksToChooseFrom()" :choosing="$this->choosingAStack" :words="$this->wordsOnThisScreen(AGlossedWord::Plugin)" />

@if ($this->answer()->went->cameBack())
<x-operator::content>
    {{-- What lemonfiber sends on its own account, first and under its own
         heading: these are the connections this product answers for, each
         with the setting that stops it. --}}
    <x-design::heading>{{ __('stacks.outbound.ours.heading') }}</x-design::heading>

    @forelse ($this->answer()->ours as $request)
        <x-design::card>
            <x-design::strong>{{ __($request->asksForSaid) }}</x-design::strong>
            <x-design::note>{{ $request->purpose }}</x-design::note>
            <x-design::body>{{ __('stacks.outbound.ours.sends', ['sends' => $request->sends]) }}</x-design::body>

            @forelse ($request->destinations as $destination)
                <x-design::note>{{ __('stacks.outbound.ours.goes_to', ['destination' => $destination]) }}</x-design::note>
            @empty
                {{-- Nowhere is configured to reach, which is not switched off:
                     the line below says that, separately. --}}
                <x-design::note>{{ __('stacks.outbound.ours.nowhere') }}</x-design::note>
            @endforelse

            <x-design::body>{{ __($request->allowedSaid) }}</x-design::body>
            <x-design::note>{{ __('stacks.outbound.ours.switch', ['switch' => $request->switch]) }}</x-design::note>
            {{-- The cost is on every card, because turning something off is the
                 decision this list exists to inform. --}}
            <x-design::note>{{ __('stacks.outbound.ours.cost', ['cost' => $request->cost]) }}</x-design::note>
        </x-design::card>
    @empty
        <x-design::body>{{ __('stacks.outbound.ours.none') }}</x-design::body>
    @endforelse

    {{-- What lemonfiber sends for an installed plugin, under a heading of
         its own: neither lemonfiber's own nor a service's, and each card
         names the plugin that asked for it. --}}
    <x-design::heading>{{ __('stacks.outbound.on_behalf.heading') }}</x-design::heading>

    @forelse ($this->answer()->onBehalf as $request)
        <x-design::card>
            <x-design::strong>{{ __('stacks.outbound.on_behalf.for', ['plugin' => $request->plugin]) }}</x-design::strong>
            <x-design::note>{{ $request->purpose }}</x-design::note>
            <x-design::note>{{ __('stacks.outbound.on_behalf.goes_to', ['destination' => $request->destination]) }}</x-design::note>
            <x-design::body>{{ __($request->allowedSaid) }}</x-design::body>
            <x-design::note>{{ __('stacks.outbound.on_behalf.switch', ['switch' => $request->switch]) }}</x-design::note>
            <x-design::note>{{ __('stacks.outbound.on_behalf.cost', ['cost' => $request->cost]) }}</x-design::note>
        </x-design::card>
    @empty
        <x-design::body>{{ __('stacks.outbound.on_behalf.none') }}</x-design::body>
    @endforelse

    {{-- What the services send, under a heading of their own and never mixed
         into the list above: none of these is lemonfiber's doing, and none is
         switched off from here. --}}
    <x-design::heading>{{ __('stacks.outbound.theirs.heading') }}</x-design::heading>

    @forelse ($this->answer()->theirs as $request)
        <x-design::card>
            <x-design::strong>{{ $request->service }}</x-design::strong>
            {{-- Who put the service on the stack, where that is not the stack
                 itself — the report's rule, for its reason: nearly every card is
                 the stack's own, and the list says once what an unmarked card
                 is. A plugin's service is the card this matters on, since it is
                 the one likeliest to arrive with no record of where it goes. --}}
            @unless ($request->from->isTheStacksOwn())
                <x-operator::came-from :from="$request->from" :said="$request->from->came->ofAService()" />
            @endunless
            {{-- One of three sentences — where it goes, that it goes nowhere,
                 or that nobody knows — chosen by the presenter from the arm the
                 service took, never from whether a destination is empty. --}}
            <x-design::body>{{ __($request->reachesSaid, ['destination' => $request->destination]) }}</x-design::body>

            @if ($request->purpose !== '')
                <x-design::note>{{ $request->purpose }}</x-design::note>
            @endif
        </x-design::card>
    @empty
        <x-design::body>{{ __('stacks.outbound.theirs.none') }}</x-design::body>
    @endforelse

    @if ($this->answer()->marksAnOrigin())
        <x-design::note>{{ __('stacks.outbound.theirs.origin.legend') }}</x-design::note>
    @endif

    <x-design::heading>{{ __('alerts.hosted.heading') }}</x-design::heading>

    @if ($this->hostedIsBeingRead())
        <x-design::the-next-frame />
    @elseif ($this->hosted()->went->cameBack())
        @forelse ($this->hosted()->hosts as $hosted)
            <x-design::card>
                <x-design::strong>{{ $hosted->host }}</x-design::strong>
                @forelse ($hosted->leaves as $leaves)
                    <x-design::note>{{ $leaves }}</x-design::note>
                @empty
                    <x-design::note>{{ __('alerts.hosted.sends_nothing') }}</x-design::note>
                @endforelse
            </x-design::card>
        @empty
            <x-design::body>{{ __('alerts.hosted.none') }}</x-design::body>
        @endforelse
    @elseif ($this->hosted()->went->isSignedIn)
        <x-design::body>{{ __('alerts.hosted.not_read', ['reason' => __($this->hosted()->went->met, $this->hosted()->went->filling())]) }}</x-design::body>
    @endif

    <x-design::action :label="__('health.ask_again')" tap="askAgain()" tone="tonal" />
</x-operator::content>
@else
    <x-operator::what-stopped-the-reading
        :settings-would-not-open="$this->theSettingsWouldNotOpen"
        :went="$this->answer()->went"
        :goes="$this->goes()"
    />
@endif

<x-operator::screen-closes :goes="$this->goes()" :here="$this->itsTab()" :marks="$this->marks()" />
