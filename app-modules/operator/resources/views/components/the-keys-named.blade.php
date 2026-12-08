<x-operator::heading>{{ __('plugins.keys.heading') }}</x-operator::heading>
<x-operator::note>{{ __('plugins.keys.why') }}</x-operator::note>
@forelse ($keys as $key)
    <x-design::body>{{ __($key->said, $key->filling) }}</x-design::body>
    <x-operator::quiet-action :label="__('plugins.keys.forget')" :tap="$key->forget" />
@empty
    <x-operator::note>{{ __('plugins.keys.none') }}</x-operator::note>
@endforelse
<native:outlined-text-input native:model="pastedKey" label="{{ __('plugins.keys.pasted') }}" supporting="{{ __('plugins.keys.pasted_is') }}" />
<native:outlined-text-input native:model="keyIssuer" label="{{ __('plugins.keys.issuer') }}" supporting="{{ __('plugins.keys.issuer_is') }}" />
<native:outlined-text-input native:model="keySubject" label="{{ __('plugins.keys.subject') }}" supporting="{{ __('plugins.keys.subject_is') }}" />
<native:outlined-text-input native:model="keyRepository" label="{{ __('plugins.keys.repository') }}" supporting="{{ __('plugins.keys.repository_is') }}" />
<x-design::action :label="__('plugins.keys.name')" tap="nameAKey()" tone="tonal" />
