{{-- Bootstrap alert. Usage: <x-site.alert type="info">Text</x-site.alert>
     Extra attributes (class, hidden, role) are passed through. --}}
@props(['type' => 'info'])

<div {{ $attributes->merge(['class' => 'alert alert-'.$type]) }}>
    {{ $slot }}
</div>
