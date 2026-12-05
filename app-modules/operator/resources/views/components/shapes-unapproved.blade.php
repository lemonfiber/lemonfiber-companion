{{-- Each service a yes did not allow to take its privileged shape, with why
     it needs it. --}}
@forelse ($shapes as $shape)
    <x-operator::entry>
        <x-operator::emphasis>{{ __('plugins.shape_unapproved', ['service' => $shape->service]) }}</x-operator::emphasis>
        <x-design::body>{{ __($shape->neededFor) }}</x-design::body>
    </x-operator::entry>
@empty
    {{-- Every service taking a shape was allowed it, or none takes one. --}}
@endforelse
