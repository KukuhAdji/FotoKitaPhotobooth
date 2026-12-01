@extends('layouts.app')

@section('title', 'Gallery — FotoKitaPhotobooth')
@section('description', 'Jelajahi koleksi momen seru dari sesi self photobooth dan event photobooth bersama FotoKitaPhotobooth.')
@section('page', 'gallery')

@section('content')
    @php
        $galleryItems = config('fotokita.gallery_photos', []);
        if (empty($galleryItems)) {
            $galleryItems = [
                ['src' => 'assets/images/photo-couple.jpg', 'alt' => 'Momen berdua di photobooth', 'category' => 'studio', 'tag' => 'Self Photobooth', 'ratio' => 'tall'],
                ['src' => 'assets/images/photo-group.jpg', 'alt' => 'Foto bersama sahabat', 'category' => 'friends', 'tag' => 'Bestie & Group', 'ratio' => 'medium'],
                ['src' => 'assets/images/photo-celebration.jpg', 'alt' => 'Momen perayaan kebersamaan', 'category' => 'event', 'tag' => 'Event Photobooth', 'ratio' => 'classic'],
            ];
        }

        $totalCount = count($galleryItems);
        $studioCount = count(array_filter($galleryItems, fn ($item) => ($item['category'] ?? '') === 'studio'));
        $eventCount = count(array_filter($galleryItems, fn ($item) => ($item['category'] ?? '') === 'event'));
        $friendsCount = count(array_filter($galleryItems, fn ($item) => ($item['category'] ?? '') === 'friends'));
    @endphp

    <section class="shell py-14 text-center sm:py-20">
        <p class="eyebrow inline-flex items-center gap-3 text-sand">
            <span class="h-1 w-1 rounded-full bg-accent" aria-hidden="true"></span>
            Gallery
            <span class="h-1 w-1 rounded-full bg-accent" aria-hidden="true"></span>
        </p>
        <h1 class="serif mx-auto mt-5 max-w-4xl text-4xl tracking-tight sm:text-6xl">
            Your people. <em>Your moments.</em>
        </h1>
        <p class="muted mx-auto mt-5 max-w-2xl text-sm leading-7">
            Tawa spontan, gaya bebas di studio, hingga kemeriahan pesta bersama orang-orang tersayang—semuanya terekam
            dalam setiap jepretan FotoKita.
        </p>
    </section>

    <section class="gallery-showcase border-y border-accent/15 py-12 sm:py-16" aria-label="Galeri foto FotoKita"
        data-gallery-section>
        <div class="shell">
            <div class="gallery-filters" role="group" aria-label="Filter kategori galeri foto">
                <button type="button" class="gallery-filter-btn" data-gallery-filter="all" aria-pressed="true">
                    <span>Semua Momen</span>
                    <span class="gallery-filter-count">({{ $totalCount }})</span>
                </button>
                <button type="button" class="gallery-filter-btn" data-gallery-filter="studio" aria-pressed="false">
                    <span>Self Photobooth</span>
                    <span class="gallery-filter-count">({{ $studioCount }})</span>
                </button>
                <button type="button" class="gallery-filter-btn" data-gallery-filter="event" aria-pressed="false">
                    <span>Event Photobooth</span>
                    <span class="gallery-filter-count">({{ $eventCount }})</span>
                </button>
                <button type="button" class="gallery-filter-btn" data-gallery-filter="friends" aria-pressed="false">
                    <span>Bestie &amp; Couple</span>
                    <span class="gallery-filter-count">({{ $friendsCount }})</span>
                </button>
            </div>

            <div class="gallery-masonry">
                @foreach ($galleryItems as $index => $item)
                    @php
                        $imageUrl = asset($item['src']);
                        $ratio = $item['ratio'] ?? ($index % 3 === 0 ? 'tall' : ($index % 2 === 0 ? 'medium' : 'classic'));
                        $category = $item['category'] ?? 'studio';
                        $tag = $item['tag'] ?? 'FotoKita';
                        $alt = $item['alt'] ?? 'Dokumentasi momen FotoKitaPhotobooth';
                    @endphp
                    <a href="{{ $imageUrl }}" target="_blank" rel="noopener noreferrer"
                        class="gallery-tile"
                        data-gallery-tile
                        data-category="{{ $category }}"
                        data-ratio="{{ $ratio }}"
                        data-tag="{{ $tag }}"
                        data-full-src="{{ $imageUrl }}"
                        aria-label="Perbesar foto: {{ $alt }}">
                        <img src="{{ $imageUrl }}" alt="{{ $alt }}"
                            class="gallery-tile-img"
                            width="600" height="750"
                            @if ($index >= 4) loading="lazy" @endif
                            decoding="async">
                        <span class="gallery-tile-overlay" aria-hidden="true">
                            <span class="gallery-tile-tag">{{ $tag }}</span>
                            <span class="gallery-tile-zoom">
                                <svg class="icon !h-4 !w-4" viewBox="0 0 24 24">
                                    <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                                </svg>
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <dialog id="gallery-lightbox" class="gallery-lightbox" aria-label="Pratinjau foto galeri">
            <div class="mb-3 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span id="gallery-lightbox-tag" class="eyebrow text-accent">FotoKita</span>
                    <span id="gallery-lightbox-count" class="text-[11px] text-muted">01 / {{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <button type="button" id="gallery-lightbox-close"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-accent/30 text-lg text-cream transition hover:bg-accent hover:text-chocolate"
                    aria-label="Tutup pratinjau foto">×</button>
            </div>
            <div class="gallery-lightbox-stage">
                <button type="button" id="gallery-lightbox-prev" class="gallery-lightbox-nav is-prev"
                    aria-label="Foto sebelumnya">
                    <svg class="icon !h-4 !w-4 rotate-180" aria-hidden="true"><use href="#i-arrow" /></svg>
                </button>
                <img id="gallery-lightbox-img" class="gallery-lightbox-img" alt="">
                <button type="button" id="gallery-lightbox-next" class="gallery-lightbox-nav is-next"
                    aria-label="Foto berikutnya">
                    <svg class="icon !h-4 !w-4" aria-hidden="true"><use href="#i-arrow" /></svg>
                </button>
            </div>
            <p id="gallery-lightbox-caption" class="muted mt-3 text-center text-xs leading-6"></p>
        </dialog>
    </section>

    <section class="shell py-16 text-center sm:py-20">
        <p class="eyebrow text-sand">Ready for your turn?</p>
        <h2 class="serif mx-auto mt-3 max-w-xl text-3xl sm:text-4xl">Siap mengabadikan momen seru versi kamu?</h2>
        <p class="muted mx-auto mt-4 max-w-xl text-xs leading-6 sm:text-sm">
            Datang langsung ke outlet Self Photobooth kami atau hadirkan Event Photobooth FotoKita di hari spesialmu.
        </p>
        <div class="mt-7 flex flex-wrap items-center justify-center gap-4">
            <a class="pill" href="{{ route('booking') }}">Cek jadwal &amp; Book <svg class="icon" aria-hidden="true">
                    <use href="#i-arrow" />
                </svg></a>
            <a class="pill pill-outline" href="{{ route('location') }}">Lihat lokasi studio</a>
        </div>
    </section>
@endsection
