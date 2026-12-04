{{-- One navbar link. "route" is the route name; "active" is the pattern that marks it active (defaults to the route). --}}
@props(['route', 'active' => null])

<li class="nav-item">
    <a href="{{ route($route) }}"
       @class(['nav-link', 'active' => request()->routeIs($active ?? $route)])
       @if (request()->routeIs($active ?? $route)) aria-current="page" @endif>{{ $slot }}</a>
</li>
