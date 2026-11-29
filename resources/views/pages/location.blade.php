@extends('layouts.app')

@section('title', 'Our Location — FotoKitaPhotobooth')
@section('description', 'Temukan lokasi outlet studio permanen dan pop-up booth FotoKitaPhotobooth di Ponorogo dan Jember melalui peta interaktif.')
@section('page', 'location')

@section('content')
    <section class="shell border-y border-accent/15 py-14 sm:py-20" aria-labelledby="our-location-heading"
        data-location-section
        data-geojson-url="{{ route('branches.geojson') }}">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow text-sand">Our Studio Location</p>
            <h2 id="our-location-heading" class="serif mt-4 text-3xl tracking-tight sm:text-5xl">
                Abadikan Momenmu, di <em>FotoKita.</em>
            </h2>
            <p class="muted mx-auto mt-4 max-w-xl text-xs leading-6 sm:text-sm">
                Temukan titik outlet resmi FotoKitaPhotobooth di Jawa Timur. Jelajahi peta interaktif di bawah untuk melihat
                alamat lengkap, jam operasional, hari buka, serta rute langsung menuju studio kami.
            </p>
        </div>

        <div class="gis-stage mx-auto mt-10 max-w-5xl">
            <div class="gis-toolbar" role="toolbar" aria-label="Kontrol peta lokasi outlet FotoKita">
                <div class="gis-branch-pills" role="group" aria-label="Pilih lokasi cabang">
                    <button type="button" class="gis-chip is-active" data-branch-reset aria-pressed="true">
                        Semua Outlet ({{ $branches->count() }})
                    </button>
                    @foreach ($branches as $branch)
                        <button type="button" class="gis-chip" data-branch-focus="{{ $branch->id }}" aria-pressed="false">
                            <span class="gis-chip-dot {{ $branch->type === 'popup' ? 'is-popup' : 'is-permanent' }}"
                                aria-hidden="true"></span>
                            <span>{{ $branch->city }}</span>
                            <span class="gis-chip-distance" data-branch-distance="{{ $branch->id }}" hidden></span>
                        </button>
                    @endforeach
                </div>

                <div class="gis-actions">
                    <button type="button" class="gis-tool-btn" id="gis-locate-btn">
                        <svg class="icon !h-3.5 !w-3.5" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="3.5" />
                            <path d="M12 2v3m0 14v3M2 12h3m14 0h3" />
                            <circle cx="12" cy="12" r="8" />
                        </svg>
                        <span>Terdekat dari saya</span>
                    </button>

                    <div class="gis-basemap-switch" role="group" aria-label="Tema peta dasar">
                        <button type="button" class="gis-basemap-btn is-active" data-basemap="dark" aria-pressed="true">
                            Dark
                        </button>
                        <button type="button" class="gis-basemap-btn" data-basemap="street" aria-pressed="false">
                            Street
                        </button>
                    </div>
                </div>
            </div>

            <p id="gis-status" class="gis-status" role="status" aria-live="polite" hidden></p>

            <div class="gis-map-frame">
                <div id="branch-map" class="gis-map-canvas" role="region"
                    aria-label="Peta interaktif lokasi outlet FotoKitaPhotobooth di Ponorogo dan Jember">
                    <div class="gis-map-loading" id="gis-map-loading">
                        <span class="gis-spinner" aria-hidden="true"></span>
                        <span>Memuat peta lokasi FotoKita…</span>
                    </div>
                </div>

                <div class="gis-legend" aria-label="Keterangan penanda lokasi">
                    <div class="gis-legend-items">
                        <span class="gis-legend-item">
                            <span class="gis-chip-dot is-permanent" aria-hidden="true"></span>
                            Studio Permanen
                        </span>
                        <span class="gis-legend-item">
                            <span class="gis-chip-dot is-popup" aria-hidden="true"></span>
                            Pop-Up Booth
                        </span>
                    </div>
                    <p class="gis-legend-hint">Klik penanda lokasi pada peta untuk detail lengkap &amp; kontak outlet.</p>
                </div>
            </div>

            <script type="application/json" id="gis-initial-geojson">
                {!! json_encode($initialGeoJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>

            <noscript>
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    @forelse ($branches as $branch)
                        <article class="rounded-2xl border border-accent/20 bg-surface/40 p-6">
                            <p class="eyebrow text-sand">{{ $branch->typeLabel() }} · {{ $branch->city }}</p>
                            <h3 class="serif mt-2 text-2xl">{{ $branch->name }}</h3>
                            <p class="muted mt-3 text-xs leading-6">{{ $branch->address }}</p>
                            <dl class="mt-4 space-y-1.5 text-xs">
                                <div><dt class="inline text-sand">Jam Operasional:</dt> <dd class="inline">{{ $branch->hoursLabel() }}</dd></div>
                                <div><dt class="inline text-sand">Hari Buka:</dt> <dd class="inline">{{ $branch->open_days }}</dd></div>
                                <div><dt class="inline text-sand">Hari Libur:</dt> <dd class="inline">{{ $branch->closed_days }}</dd></div>
                            </dl>
                            <div class="mt-5 flex flex-wrap gap-3">
                                <a class="pill !min-h-10 !px-4 !py-2 !text-xs" href="{{ $branch->googleMapsUrl() }}"
                                    target="_blank" rel="noopener noreferrer">Google Maps</a>
                                @if ($branch->whatsappUrl())
                                    <a class="pill pill-outline !min-h-10 !px-4 !py-2 !text-xs"
                                        href="{{ $branch->whatsappUrl() }}" target="_blank"
                                        rel="noopener noreferrer">WhatsApp</a>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="muted text-center text-xs">Data lokasi outlet belum tersedia.</p>
                    @endforelse
                </div>
            </noscript>
        </div>
    </section>
@endsection
