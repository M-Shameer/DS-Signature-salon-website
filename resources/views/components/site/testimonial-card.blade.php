{{-- One review with stars. $review has: customer_name, text, rating (1-5). --}}
@props(['review'])

{{-- figcaption must be a direct child of figure, so the figure itself is the card body --}}
<figure class="card card-body testimonial-card h-100">
    <i class="bi bi-quote testimonial-quote" aria-hidden="true"></i>
    <div class="stars" aria-hidden="true">
        @for ($i = 1; $i <= 5; $i++)
            @if ($i <= $review->rating)
                <i class="bi bi-star-fill"></i>
            @else
                <i class="bi bi-star"></i>
            @endif
        @endfor
    </div>
    <p class="visually-hidden">Rated {{ $review->rating }} out of 5</p>

    <blockquote class="testimonial-text">
        <p>{{ $review->text }}</p>
    </blockquote>
    <figcaption class="testimonial-name">{{ $review->customer_name }}</figcaption>
</figure>
