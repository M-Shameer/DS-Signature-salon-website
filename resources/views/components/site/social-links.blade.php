{{-- Social icons. The component class has already removed empty links. --}}
<ul {{ $attributes->merge(['class' => 'list-inline social-links mb-0']) }}>
    @foreach ($links as $link)
        <li class="list-inline-item">
            <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
               aria-label="{{ config('salon.name') }} on {{ $link['name'] }} (opens in a new tab)">
                <i class="bi bi-{{ $link['icon'] }}" aria-hidden="true"></i>
            </a>
        </li>
    @endforeach
</ul>
