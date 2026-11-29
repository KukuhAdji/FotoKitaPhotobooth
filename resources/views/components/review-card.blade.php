@props(['review' => null])
@php
    $rating = (int) ($review['rating'] ?? 5);
    $starsText = $review['stars_text'] ?? (str_repeat('★', $rating) . str_repeat('☆', 5 - $rating));
    $ratingLabel = $review['rating_label'] ?? \App\Models\GuestReview::ratingLabel($rating);
@endphp

{{-- Kartu ulasan publik: hanya untuk dibaca. Edit/hapus ulasan hanya tersedia di dashboard admin. --}}
<article class="review-card" role="group" aria-roledescription="slide" data-review-card
    data-review-id="{{ $review['id'] ?? '' }}"
    data-review-rating="{{ $rating }}">
    <header class="review-card-header">
        <span class="review-avatar" data-review-initial aria-hidden="true">{{ $review['initial'] ?? '' }}</span>
        <div class="min-w-0 flex-1">
            <h3 class="review-author" data-review-name>{{ $review['name'] ?? '' }}</h3>
            <p class="review-date"><time data-review-date
                    datetime="{{ $review['created_at'] ?? '' }}">{{ $review['date_label'] ?? '' }}</time> · Ulasan tamu
            </p>
        </div>
        <span class="review-badge" data-review-badge
            data-rating="{{ $rating }}"
            data-sentiment="{{ $review['sentiment'] ?? ($rating >= 4 ? 'positive' : 'negative') }}"
            aria-label="Rating {{ $rating }} dari 5 bintang ({{ $ratingLabel }})">
            <span class="review-badge-stars" data-review-stars aria-hidden="true">{{ $starsText }}</span>
            <span class="review-badge-score" data-review-score>{{ $rating }}/5</span>
        </span>
    </header>
    <span class="review-quote" aria-hidden="true">“</span>
    <p class="review-body" data-review-body>{{ $review['body'] ?? '' }}</p>
    <button type="button" class="review-read-more" data-review-expand aria-expanded="false" hidden>Baca
        selengkapnya</button>
    <a class="review-photo-link" data-review-photo-link target="_blank" rel="noopener noreferrer"
        @if (!empty($review['photo_url'])) href="{{ $review['photo_url'] }}" @else hidden @endif
        aria-label="Lihat foto ulasan dari {{ $review['name'] ?? '' }}">
        <img class="review-photo" data-review-photo width="640" height="400" loading="lazy" decoding="async"
            @if (!empty($review['photo_url'])) src="{{ $review['photo_url'] }}" @endif
            alt="Foto yang dilampirkan {{ $review['name'] ?? '' }} pada ulasannya">
    </a>
</article>
