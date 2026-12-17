{{-- Decorative rose-gold line with a small flower in the middle, between two sections.
     Only decoration, so screen readers skip it. Usage: <x-site.divider /> --}}
<div {{ $attributes->merge(['class' => 'divider']) }} aria-hidden="true">
    <span class="divider-line"></span>
    <i class="bi bi-flower3"></i>
    <span class="divider-line"></span>
</div>
