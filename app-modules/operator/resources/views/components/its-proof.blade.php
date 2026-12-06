<x-design::notice :tone="$proof->tone">
    <x-design::strong>{{ __($proof->said) }}</x-design::strong>
    <x-design::body>{{ __('automations.against', ['against' => $proof->against]) }}</x-design::body>
    @if ($proof->checked->said !== '')
        <x-design::body>{{ __('automations.checked', ['ago' => trans_choice($proof->checked->said, $proof->checked->count)]) }}</x-design::body>
    @else
        <x-design::body>{{ __('automations.never_checked') }}</x-design::body>
    @endif
    @if ($proof->why !== '')
        <x-operator::emphasis>{{ $proof->why }}</x-operator::emphasis>
    @endif
</x-design::notice>
