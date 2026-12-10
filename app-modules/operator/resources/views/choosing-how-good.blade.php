@use('Modules\Operator\Internal\AGlossedWord')
@use('Modules\Kernel\Api\WhatToDoAboutQuality')
@use('Modules\Stacks\Api\AStacksScreen')
<x-wayfinding::stack-opens :back="$this->hasAWayBack()" :title="$this->stack()->name()->shown()" :stacks="$this->stacksToChooseFrom()" :choosing="$this->choosingAStack" :words="$this->wordsOnThisScreen(AGlossedWord::Configuration, AGlossedWord::Quality, AGlossedWord::Transcode)" />

@if ($this->answer()->went->cameBack())
<x-operator::content>
    {{-- What became of the choice, first: a rehearsal and a held choice each
         say so in words of their own, so neither reads as recorded. --}}
    <x-design::heading>{{ __($this->answer()->becameSaid) }}</x-design::heading>
    {{-- What a choice changes, as the stack says it, under what became of it. --}}
    @if ($this->answer()->changes !== '')
        <x-design::body>{{ $this->answer()->changes }}</x-design::body>
    @endif

    @if ($this->mayConfirm())
        {{-- Why it was held is what the stack said playing each held preset
             costs here. The yes is a tap of its own, under the reason. --}}
        <x-design::notice>
            @forelse ($this->answer()->heldBecause as $because)
                <x-design::body>{{ $because }}</x-design::body>
            @empty
                <x-design::body>{{ __('quality.held_unexplained') }}</x-design::body>
            @endforelse
        </x-design::notice>
        <x-operator::offered-action :label="__('quality.confirm')" tap="confirm()" :offer="$this->offered(WhatToDoAboutQuality::Choose)" />
    @endif

    {{-- A hand-edit is respected, and putting the preset back over it is not
         offered: its whole effect is overwriting what the operator changed. --}}
    @if ($this->answer()->customised)
        <x-design::notice>
            <x-design::body>{{ __('quality.customised') }}</x-design::body>
            <x-design::note>{{ __('quality.not_put_back') }}</x-design::note>
        </x-design::notice>
    @endif

    {{-- The presets in force, the overall choice first, each in the stack's
         words with what an hour of it costs. --}}
    @forelse ($this->answer()->presets as $inForce)
        <x-design::card>
            <x-design::strong>{{ $inForce->preset }}</x-design::strong>
            <x-design::note>{{ __('quality.for', ['scope' => $inForce->scope]) }}</x-design::note>
            <x-design::body>{{ $inForce->means }}</x-design::body>
            <x-design::body>{{ $inForce->resolution }}</x-design::body>
            <x-design::body>{{ __('quality.per_hour', ['size' => $inForce->sizePerHour]) }}</x-design::body>
            <x-design::note>{{ $inForce->transcoding }}</x-design::note>
            {{-- A property of this machine, not of the preset. --}}
            @if ($inForce->transcodesHere)
                <x-design::strong>{{ __('quality.transcodes_here') }}</x-design::strong>
            @endif
        </x-design::card>
    @empty
        <x-design::body>{{ __('quality.no_presets') }}</x-design::body>
    @endforelse

    {{-- Music has no resolution, so it is drawn by its format and never in a
         resolution's place. --}}
    <x-design::heading>{{ __('quality.music.heading') }}</x-design::heading>
    @if ($this->answer()->music->format !== '')
        <x-design::card>
            <x-design::strong>{{ $this->answer()->music->format }}</x-design::strong>
            <x-design::note>{{ __('quality.for', ['scope' => $this->answer()->music->scope]) }}</x-design::note>
            <x-design::body>{{ $this->answer()->music->means }}</x-design::body>
            <x-design::body>{{ __('quality.music.targets', ['targets' => $this->answer()->music->targets]) }}</x-design::body>
            <x-design::body>{{ __('quality.per_hour', ['size' => $this->answer()->music->sizePerHour]) }}</x-design::body>
            <x-design::note>{{ $this->answer()->music->note }}</x-design::note>
        </x-design::card>
    @else
        <x-design::body>{{ __('quality.music.unset') }}</x-design::body>
    @endif

    @if ($this->music !== null)
        {{-- What choosing a format for music did, and what its service made
             of it. --}}
        <x-design::card>
            <x-design::strong>{{ __($this->music->becameSaid) }}</x-design::strong>
            <x-design::body>{{ $this->music->format->format }}</x-design::body>
            <x-design::note>{{ __($this->music->appliedSaid) }}</x-design::note>
            <x-design::body>{{ $this->music->changes }}</x-design::body>
            @if ($this->music->detail !== '')
                <x-design::note>{{ $this->music->detail }}</x-design::note>
            @endif
        </x-design::card>
    @endif

    {{-- Choosing, out of the stack's own words: a kind, then a preset or a
         format, each a chip of what it offered. Which kind takes a format
         is the stack's to say, and a pair it does not take comes back as
         its refusal. --}}
    <x-design::heading>{{ __('quality.choose.heading') }}</x-design::heading>
    <x-design::card>
        <x-design::strong>{{ __('quality.choose.kind') }}</x-design::strong>
        <x-design::chips>
            <x-design::chip :label="__('quality.choose.everything')" :tap="$this->tapping('kindIs', '')" :chosen="$this->choosesForEverything()" />
            @forelse ($this->kindsToChooseFrom() as $chip)
                <x-design::chip :label="$chip->word" :tap="$this->tapping('kindIs', $chip->word)" :chosen="$chip->chosen" />
            @empty
                {{-- Nothing: everything is always offered, on the chip above. --}}
            @endforelse
        </x-design::chips>

        <x-design::strong>{{ __('quality.choose.preset') }}</x-design::strong>
        <x-design::chips>
            @forelse ($this->presetsToChooseFrom() as $chip)
                <x-design::chip :label="$chip->word" :tap="$this->tapping('presetIs', $chip->word)" :chosen="$chip->chosen" />
            @empty
                <x-design::note>{{ __('quality.choose.none_offered') }}</x-design::note>
            @endforelse
        </x-design::chips>

        <x-design::strong>{{ __('quality.choose.format') }}</x-design::strong>
        <x-design::chips>
            @forelse ($this->formatsToChooseFrom() as $chip)
                <x-design::chip :label="$chip->word" :tap="$this->tapping('presetIs', $chip->word)" :chosen="$chip->chosen" />
            @empty
                <x-design::note>{{ __('quality.choose.none_offered') }}</x-design::note>
            @endforelse
        </x-design::chips>

        <x-operator::offered-action :label="__('quality.choose.act')" tap="choose()" :offer="$this->offered(WhatToDoAboutQuality::Choose)" />
    </x-design::card>

    {{-- Upgrading what is already here is its own act, described kind by
         kind before anything is fetched. --}}
    <x-design::heading>{{ __('quality.upgrade.heading') }}</x-design::heading>
    <x-design::note>{{ __('quality.upgrade.apart') }}</x-design::note>

    @if ($this->upgrading !== null)
        {{-- What stood in the way is drawn here, under the upgrade, so what
             is in force stays on the screen above it. --}}
        @if ($this->upgrading->went->cameBack())
            <x-design::body>{{ __($this->upgrading->headingSaid) }}</x-design::body>
            {{-- Kind by kind, each at its own preset with what it takes in total. --}}
            @forelse ($this->upgrading->kinds as $covered)
                <x-design::card>
                    <x-design::strong>{{ __('quality.upgrade.kind', ['kind' => $covered->kind, 'preset' => $covered->preset]) }}</x-design::strong>
                    <x-design::body>{{ __($covered->totalSaid, ['figure' => $covered->figure, 'unit' => $covered->unit === '' ? '' : __($covered->unit), 'why' => $covered->why]) }}</x-design::body>
                    <x-design::note>{{ __($covered->askingSaid) }}</x-design::note>
                    @if ($covered->detail !== '')
                        <x-design::note>{{ $covered->detail }}</x-design::note>
                    @endif
                </x-design::card>
            @empty
                <x-design::body>{{ __('quality.upgrade.nothing') }}</x-design::body>
            @endforelse
        @elseif ($this->upgrading->went->isSignedIn)
            <x-design::notice tone="unknown">
                <x-design::strong>{{ __($this->upgrading->went->met, $this->upgrading->went->filling()) }}</x-design::strong>
                <x-design::body>{{ __($this->upgrading->went->remedy, $this->upgrading->went->filling()) }}</x-design::body>
            </x-design::notice>
            @if ($this->upgrading->went->isPutRightInTheAppsSettings())
                <x-design::action :label="__('connection.open_settings')" tap="openTheAppsSettings()" />
                @if ($this->theSettingsWouldNotOpen)
                    <x-design::note>{{ __('connection.settings_would_not_open') }}</x-design::note>
                @endif
            @endif
        @else
            <x-design::notice tone="unknown">
                <x-design::body>{{ __('connection.session_has_ended') }}</x-design::body>
            </x-design::notice>
        @endif
    @endif

    @if ($this->mayUpgrade())
        <x-operator::offered-action :label="__('quality.upgrade.agree')" tap="upgrade()" :offer="$this->offered(WhatToDoAboutQuality::Upgrade)" />
    @else
        <x-operator::offered-action :label="__('quality.upgrade.describe')" tap="describe()" :offer="$this->offered(WhatToDoAboutQuality::Upgrade)" tone="tonal" />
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
