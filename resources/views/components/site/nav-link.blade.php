{{-- One navbar link. "route" is the route name; "active" is the pattern that marks it active (defaults to the route).
     Extra attributes (e.g. class="d-xl-none") go on the <li>. --}}
@props(['route', 'active' => null])

<li {{ $attributes->merge(['class' => 'nav-item']) }}>
    <a href="{{ route($route) }}"
       @class(['nav-link', 'active' => request()->routeIs($active ?? $route)])
       @if (request()->routeIs($active ?? $route)) aria-current="page" @endif>{{ $slot }}</a>
</li>
