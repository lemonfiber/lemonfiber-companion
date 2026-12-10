@use('Modules\Kernel\Api\FetchingSubtitles')
<x-wayfinding::stack-opens :back="$this->hasAWayBack()" :title="$this->stack()->name()->shown()" :stacks="$this->stacksToChooseFrom()" :choosing="$this->choosingAStack" />

@if ($this->answer()->went->cameBack())
<x-operator::content>
    <x-design::title>{{ __('subtitles.title') }}</x-design::title>
    <x-design::notice :tone="$this->answer()->tone">
        <x-design::strong>{{ __($this->answer()->stateSaid) }}</x-design::strong>
        @if ($this->answer()->finder !== '')
            <x-design::body>{{ __('subtitles.finder', ['finder' => $this->answer()->finder]) }}</x-design::body>
        @else
            <x-design::body>{{ __('subtitles.no_finder') }}</x-design::body>
        @endif
    </x-design::notice>
    @if ($this->answer()->proof !== null)
        <x-operator::its-proof :proof="$this->answer()->proof" />
    @endif

    @if ($this->howTheWorkGoes()->stands->went->cameBack())
        @if ($this->howTheWorkGoes()->stands->isWorking())
            <x-design::standing :said="$this->asked === FetchingSubtitles::Prove->value ? __('subtitles.now.running.subtitles-prove') : __('subtitles.now.running.subtitles-fetch')" tone="working" />
            <x-operator::following-a-job :said="$this->whatItSays()" />
        @elseif ($this->howTheWorkGoes()->stands->hasEnded())
            <x-operator::why-it-ended :stands="$this->howTheWorkGoes()->stands" />
            <x-design::notice tone="unknown">
                <x-design::strong>{{ __('subtitles.now.no_outcome') }}</x-design::strong>
            </x-design::notice>
        @elseif ($this->howTheWorkGoes()->refused !== null)
            <x-design::notice>
                <x-design::strong>{{ __('subtitles.now.refused') }}</x-design::strong>
                <x-operator::refused-in-its-words :refused="$this->howTheWorkGoes()->refused" />
            </x-design::notice>
        @endif
    @else
        <x-operator::what-stood-in-the-way
            :settings-would-not-open="$this->theSettingsWouldNotOpen"
            :went="$this->howTheWorkGoes()->stands->went"
            :goes="$this->goes()"
        />
    @endif

    @forelse ($this->answer()->fetched as $fetch)
        <x-design::section :label="__($fetch->item->said, ['id' => $fetch->item->id, 'season' => $fetch->item->season, 'episode' => $fetch->item->episode])">
            <x-design::notice :tone="$fetch->tone">
                <x-design::strong>{{ __($fetch->wentSaid) }}</x-design::strong>
                @if ($fetch->why !== '')
                    <x-operator::emphasis>{{ $fetch->why }}</x-operator::emphasis>
                @endif
            </x-design::notice>
            @forelse ($fetch->languages as $language)
                @if ($language->placed)
                    <x-design::body>{{ __('subtitles.fetch.placed', ['language' => $language->language, 'provider' => $language->provider, 'file' => $language->file]) }}</x-design::body>
                @else
                    <x-design::body>{{ __('subtitles.fetch.unfound', ['language' => $language->language, 'why' => $language->why]) }}</x-design::body>
                @endif
            @empty
                <x-design::body>{{ __('subtitles.fetch.no_languages') }}</x-design::body>
            @endforelse
        </x-design::section>
    @empty
        @if ($this->howTheWorkGoes()->answered && $this->asked === FetchingSubtitles::Fetch->value)
            <x-design::notice tone="quiet">
                <x-design::strong>{{ __('subtitles.fetch.nothing') }}</x-design::strong>
            </x-design::notice>
        @endif
    @endforelse

    <x-design::section :label="__('subtitles.languages')">
        @if ($this->answer()->languages === [])
            <x-design::body>{{ __('subtitles.no_languages') }}</x-design::body>
        @else
            <x-design::body>{{ implode(', ', $this->answer()->languages) }}</x-design::body>
        @endif
    </x-design::section>

    <x-design::section :label="__('subtitles.providers')">
        @forelse ($this->answer()->providers as $provider)
            <x-design::notice :tone="$provider->tone">
                <x-design::strong>{{ $provider->name }}</x-design::strong>
                <x-design::body>{{ __($provider->stateSaid) }}</x-design::body>
                @if ($provider->until->said !== '')
                    <x-design::body>{{ __('subtitles.provider.until', ['when' => trans_choice($provider->until->said, $provider->until->count)]) }}</x-design::body>
                @endif
                @if ($provider->why !== '')
                    <x-operator::emphasis>{{ $provider->why }}</x-operator::emphasis>
                @endif
                <x-design::body>{{ __($provider->inUse ? 'subtitles.provider.in_use' : 'subtitles.provider.not_in_use') }}</x-design::body>
                <x-design::body>{{ __($provider->paid ? 'subtitles.provider.paid' : 'subtitles.provider.free') }}</x-design::body>
                <x-design::body>{{ __($provider->account ? 'subtitles.provider.account' : 'subtitles.provider.no_account') }}</x-design::body>
            </x-design::notice>
        @empty
            <x-design::row :headline="__('subtitles.no_providers')" />
        @endforelse
    </x-design::section>

    @if ($this->answer()->missing !== [] && ! $this->howTheWorkGoes()->stands->isWorking())
        <x-design::note>{{ __('subtitles.now.fetching_has_no_bound') }}</x-design::note>
    @endif
    <x-design::section :label="__('subtitles.missing')">
        @forelse ($this->answer()->missing as $missing)
            <x-design::row :headline="__($missing->item->said, ['id' => $missing->item->id, 'season' => $missing->item->season, 'episode' => $missing->item->episode])" :supporting="__('subtitles.misses', ['languages' => implode(', ', $missing->languages)])" />
            @unless ($this->howTheWorkGoes()->stands->isWorking())
                <x-operator::offered-action :label="__('subtitles.now.fetch_one')" :answers-to="__('subtitles.now.fetch_for', ['item' => __($missing->item->said, ['id' => $missing->item->id, 'season' => $missing->item->season, 'episode' => $missing->item->episode])])" :tap="$this->tapping('fetchFor', $missing->item->key)" tone="tonal" :offer="$this->offered(FetchingSubtitles::Fetch)" />
            @endunless
        @empty
            <x-design::row :headline="__('subtitles.none_missing')" />
        @endforelse
    </x-design::section>

    @unless ($this->howTheWorkGoes()->stands->isWorking())
        @if ($this->answer()->missing !== [])
            <x-operator::offered-action :label="__('subtitles.now.fetch_all')" tap="fetchEveryMissing()" :offer="$this->offered(FetchingSubtitles::Fetch)" />
        @endif
        <x-design::note>{{ __('subtitles.now.the_proof_is_one_fetch') }}</x-design::note>
        <x-operator::offered-action :label="__('subtitles.now.prove')" tap="prove()" tone="tonal" :offer="$this->offered(FetchingSubtitles::Prove)" />
    @endunless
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
