{{-- Navbar logo: round badge image + two-line text logo.
     The image has an empty alt because the text next to it already names the link.
     $badgeUrl, $name and $sub come from App\View\Components\Site\Logo
     (badge: admin upload or the badge file; text: config('salon.name') split in two lines). --}}
<img src="{{ $badgeUrl }}" alt=""
     class="site-logo-img" width="56" height="56">
<span class="site-logo-text">
    <span class="site-logo-name">{{ $name }}</span>
    @if ($sub !== '')
        <span class="site-logo-sub">{{ $sub }}</span>
    @endif
</span>
