@use('Modules\Operator\Internal\AGlossedWord')
@use('Modules\Operator\Internal\ViewModels\TheReleaseNotesAsShown')
@use('Modules\Stacks\Api\AStacksScreen')
<x-wayfinding::stack-opens :back="$this->hasAWayBack()" :title="$this->stack()->name()->shown()" :stacks="$this->stacksToChooseFrom()" :choosing="$this->choosingAStack" :words="$this->wordsOnThisScreen(AGlossedWord::Container, AGlossedWord::Engine)" />

@if ($this->answer()->went->cameBack())
<x-operator::content>
    <x-design::title>{{ __('stacks.versions.title') }}</x-design::title>

    {{-- Each version with what it is, since none of the three names says
         what it does for the machine. --}}
    <x-design::card>
        <x-design::strong>{{ __('stacks.versions.lemonfiber', ['version' => $this->answer()->read->lemonfiber]) }}</x-design::strong>
        <x-design::note>{{ __('stacks.versions.lemonfiber_means') }}</x-design::note>
    </x-design::card>
    <x-design::card>
        <x-design::strong>{{ __('stacks.versions.stack', ['version' => $this->answer()->read->stack]) }}</x-design::strong>
        <x-design::note>{{ __('stacks.versions.stack_means') }}</x-design::note>
    </x-design::card>
    <x-design::card>
        @if ($this->answer()->read->engine !== '')
            <x-design::strong>{{ __('stacks.versions.engine', ['version' => $this->answer()->read->engine]) }}</x-design::strong>
        @else
            <x-design::strong>{{ __('stacks.versions.engine_unknown') }}</x-design::strong>
        @endif
        <x-design::note>{{ __('stacks.versions.engine_means') }}</x-design::note>
    </x-design::card>

    {{-- The running release's notes where they describe this copy, and
         otherwise what stands in their place: neither a lag nor a record out
         of step is ever drawn as current. --}}
    @if ($this->answer()->read->notes instanceof TheReleaseNotesAsShown)
        <x-design::heading>{{ __('updates.what_it_changed', ['version' => $this->answer()->read->notes->release]) }}</x-design::heading>
        @if ($this->answer()->read->notes->withdrawn)
            <x-design::notice>
                <x-design::strong>{{ __('updates.running_withdrawn') }}</x-design::strong>
            </x-design::notice>
        @endif
        <x-design::note>{{ __($this->answer()->read->notes->noticedSaid) }}</x-design::note>
        <x-design::card>
            @forelse ($this->answer()->read->notes->groups as $group)
                <x-design::strong>{{ $group->title }}</x-design::strong>
                @forelse ($group->changes as $change)
                    <x-design::body>{{ $change }}</x-design::body>
                @empty
                    {{-- Nothing: the release named the group and listed no change under it. --}}
                @endforelse
            @empty
                <x-design::note>{{ __('updates.delivers_unsaid') }}</x-design::note>
            @endforelse
        </x-design::card>
    @else
        <x-design::heading>{{ __($this->answer()->read->notes->said) }}</x-design::heading>
        <x-design::note>{{ __($this->answer()->read->notes->meansSaid) }}</x-design::note>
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
