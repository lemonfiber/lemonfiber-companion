@use('Modules\Kernel\Api\WhatToDoAboutQuality')
<x-wayfinding::stack-opens :back="$this->hasAWayBack()" :title="$this->stack()->name()->shown()" :stacks="$this->stacksToChooseFrom()" :choosing="$this->choosingAStack" />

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

            @foreach ($curator->formatsCreated as $format)
                <x-design::body>{{ __('automations.sync.format_created', ['format' => $format]) }}</x-design::body>
            @endforeach
            @foreach ($curator->formatsRemoved as $format)
                <x-design::body>{{ __('automations.sync.format_removed', ['format' => $format]) }}</x-design::body>
            @endforeach
            @foreach ($curator->profilesCreated as $profile)
                <x-design::body>{{ __('automations.sync.profile_created', ['profile' => $profile]) }}</x-design::body>
            @endforeach
            @foreach ($curator->scores as $score)
                @if ($score->from === null)
                    <x-design::body>{{ __('automations.sync.score_new', ['profile' => $score->profile, 'format' => $score->format, 'to' => $score->to]) }}</x-design::body>
                @else
                    <x-design::body>{{ __('automations.sync.score', ['profile' => $score->profile, 'format' => $score->format, 'from' => $score->from, 'to' => $score->to]) }}</x-design::body>
                @endif
            @endforeach
            @foreach ($curator->limits as $limit)
                <x-design::body>{{ __('automations.sync.limit_changed', ['profile' => $limit->profile, 'limit' => __($limit->limitSaid), 'from' => $limit->from, 'to' => $limit->to]) }}</x-design::body>
            @endforeach
            @foreach ($curator->differences as $difference)
                <x-design::note>{{ $difference }}</x-design::note>
            @endforeach
        </x-design::section>
    @empty
        <x-design::row :headline="__('automations.sync.none')" />
    @endforelse

    @if ($this->mayApply())
        <x-operator::offered-action :label="__('automations.sync.apply')" tap="apply()" :offer="$this->offered(WhatToDoAboutQuality::Sync)" />
    @endif
    <x-operator::offered-action :label="__('automations.sync.preview')" tap="preview()" tone="tonal" :offer="$this->offered(WhatToDoAboutQuality::Sync)" />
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
                <x-design::action :label="__('automations.sync.open')" tap="openTheSync()" tone="tonal" />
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
