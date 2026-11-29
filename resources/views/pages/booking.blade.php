@extends('layouts.app')

@section('title', 'Booking — FotoKitaPhotobooth')
@section('description', 'Rencanakan sesi photobooth untuk acara spesialmu bersama FotoKitaPhotobooth.')
@section('page', 'booking')

@section('content')
    <section class="shell py-16 text-center sm:py-24">
        <p class="eyebrow text-sand">Booking</p>
        <h1 class="serif mx-auto mt-5 max-w-4xl text-4xl tracking-tight sm:text-6xl">Rencanakan sesi photobooth <em>di
                acaramu.</em></h1>
        <p class="muted mx-auto mt-6 max-w-2xl text-sm leading-7">
            Siapkan tanggal acara, jenis acara, dan lokasi untuk menanyakan paket serta ketersediaan jadwal kepada tim
            FotoKita.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <x-button :href="route('contact')">Hubungi Tim FotoKita <svg class="icon" aria-hidden="true">
                    <use href="#i-arrow" />
                </svg></x-button>
            <x-button :href="route('home')" variant="outline">Kembali ke beranda</x-button>
        </div>
    </section>
@endsection
