@use('Modules\Operator\Internal\AGlossedWord')
@use('Modules\Kernel\Api\WhatToDoAboutQuality')
<x-wayfinding::stack-opens :back="$this->hasAWayBack()" :title="$this->stack()->name()->shown()" :stacks="$this->stacksToChooseFrom()" :choosing="$this->choosingAStack" :words="$this->wordsOnThisScreen(AGlossedWord::Curator, AGlossedWord::CustomFormat, AGlossedWord::Grab, AGlossedWord::Indexer, AGlossedWord::Quality)" />

@if ($this->answer()->went->cameBack())
<x-operator::content>
@if ($this->syncOpen)
    @if ($this->theSync()->went->cameBack())
    <x-design::title>{{ __('automations.sync.title') }}</x-design::title>
    <x-design::body>{{ __('automations.sync.read_back') }}</x-design::body>

    @if ($this->theSync()->previewed)
        <x-design::notice tone="attention">
            <x-design::strong>{{ __($this->theSync()->wouldWrite ? 'automations.sync.previewed' : 'automations.sync.nothing_to_write') }}</x-design::strong>
        </x-design::notice>
    @endif

    @forelse ($this->theSync()->curators as $curator)
        <x-design::section :label="__('automations.sync.curator', ['curator' => $curator->curator, 'media' => $curator->mediaType])">
            <x-design::notice :tone="$curator->tone">
                <x-design::strong>{{ __($curator->stateSaid) }}</x-design::strong>
                @if ($curator->applied->said !== '')
                    <x-design::body>{{ __($curator->applied->said, ['said' => $curator->applied->detail]) }}</x-design::body>
                @endif
            </x-design::notice>
            <x-operator::its-proof :proof="$curator->proof" />

            @forelse ($curator->changes as $change)
                <x-design::body>{{ __($change->said, $change->limitSaid === '' ? $change->with : [...$change->with, 'limit' => __($change->limitSaid)]) }}</x-design::body>
            @empty
                <x-design::body>{{ __('automations.sync.writes_nothing') }}</x-design::body>
            @endforelse
            @forelse ($curator->differences as $difference)
                <x-design::note>{{ $difference }}</x-design::note>
            @empty
                <x-design::note>{{ __('automations.sync.no_differences') }}</x-design::note>
            @endforelse
        </x-design::section>
    @empty
        <x-design::row :headline="__('automations.sync.none')" />
    @endforelse

    @if ($this->mayApply())
        <x-operator::offered-action :label="__('automations.sync.apply')" tap="apply()" :offer="$this->offered(WhatToDoAboutQuality::Sync)" />
    @endif
    <x-operator::offered-action :label="__('automations.sync.preview')" tap="preview()" tone="tonal" :offer="$this->offered(WhatToDoAboutQuality::Sync)" />

    <x-design::section :label="__('automations.explain.title')">
        <x-design::body>{{ __('automations.explain.intro') }}</x-design::body>
        <native:outlined-text-input
            native:model="release"
            label="{{ __('automations.explain.release_label') }}"
            placeholder="{{ __('automations.explain.release_placeholder') }}"
        />
        <x-design::chips>
            @forelse ($this->kindsToExplainAs() as $kind)
                <x-design::chip :label="__($kind->said)" :tap="$this->tapping('explainAs', $kind->word)" :chosen="$kind->chosen" />
            @empty
                <x-design::note>{{ __('automations.explain.no_kinds') }}</x-design::note>
            @endforelse
        </x-design::chips>
        <x-design::action :label="__('automations.explain.ask')" tap="explain()" tone="tonal" :disabled="! $this->mayExplain()" />
        @isset ($this->explained)
            @if ($this->explained->went->cameBack())
                <x-design::strong>{{ $this->explained->release }}</x-design::strong>
                <x-design::notice :tone="$this->explained->tone">
                    <x-design::strong>{{ __($this->explained->standingSaid) }}</x-design::strong>
                    <x-design::body>{{ __($this->explained->scorer->key, $this->explained->scorer->filling) }}</x-design::body>
                    @if ($this->explained->why !== '')
                        <x-operator::emphasis>{{ $this->explained->why }}</x-operator::emphasis>
                    @endif
                </x-design::notice>
                @if ($this->explained->matched)
                    @forelse ($this->explained->formats as $format)
                        @if ($this->explained->scored)
                            <x-design::body>{{ __('automations.explain.format_scores', ['format' => $format->format, 'score' => $format->score]) }}</x-design::body>
                        @else
                            <x-design::body>{{ __('automations.explain.format_matched', ['format' => $format->format]) }}</x-design::body>
                        @endif
                    @empty
                        <x-design::body>{{ __('automations.explain.no_formats') }}</x-design::body>
                    @endforelse
                @endif
                @if ($this->explained->scored)
                    <x-design::strong>{{ __('automations.explain.total', ['total' => $this->explained->total]) }}</x-design::strong>
                @endif
            @else
                <x-operator::what-stood-in-the-way
                    :settings-would-not-open="$this->theSettingsWouldNotOpen"
                    :went="$this->explained->went"
                    :goes="$this->goes()"
                />
            @endif
        @endisset
    </x-design::section>
    @else
        <x-operator::what-stood-in-the-way
            :settings-would-not-open="$this->theSettingsWouldNotOpen"
            :went="$this->theSync()->went"
            :goes="$this->goes()"
        />
    @endif
    <x-design::action :label="__('automations.sync.back')" tap="closeTheSync()" tone="tonal" />
@else
    <x-design::title>{{ __('automations.title') }}</x-design::title>
    <x-design::body>{{ __('automations.proof_not_running') }}</x-design::body>

    @forelse ($this->answer()->automations as $automation)
        <x-design::section :label="$automation->name">
            <x-design::body>{{ __($automation->kindSaid) }}</x-design::body>
            <x-operator::its-proof :proof="$automation->proof" />
            @if ($automation->opensTheSync)
                <x-design::action :label="__('automations.sync.open')" :answers-to="__('automations.sync.open_for', ['name' => $automation->name])" tap="openTheSync()" tone="tonal" />
            @endif
        </x-design::section>
    @empty
        <x-design::row :headline="__('automations.nothing')" />
    @endforelse

    <x-design::action :label="__('health.ask_again')" tap="askAgain()" tone="tonal" />
@endif
</x-operator::content>
@else
    <x-operator::what-stopped-the-reading
        :settings-would-not-open="$this->theSettingsWouldNotOpen"
        :went="$this->answer()->went"
        :goes="$this->goes()"
    />
@endif

<x-operator::screen-closes :goes="$this->goes()" :here="$this->itsTab()" :marks="$this->marks()" />
