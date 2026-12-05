{{-- Section heading: small uppercase "eyebrow" line, main <h2> title, optional intro text.
     Usage: <x-site.section-title eyebrow="What we do" title="Our Services" text="..." /> --}}
@props(['title', 'eyebrow' => null, 'text' => null, 'align' => 'center'])

<div @class(['section-title', 'text-center' => $align === 'center'])>
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif

    <h2>{{ $title }}</h2>

    @if ($text)
        <p class="section-title-text">{{ $text }}</p>
    @endif
</div>
