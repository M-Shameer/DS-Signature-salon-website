{{-- Header of every inner page: breadcrumb, <h1> and optional intro text.
     "crumbs" is an optional list of middle links: [['label' => 'Services', 'url' => route('services.index')]] --}}
@props(['title', 'text' => null, 'crumbs' => []])

<section class="page-header">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                @foreach ($crumbs as $crumb)
                    <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                @endforeach
                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <h1>{{ $title }}</h1>

        @if ($text)
            <p class="lead mb-0">{{ $text }}</p>
        @endif
    </div>
</section>
