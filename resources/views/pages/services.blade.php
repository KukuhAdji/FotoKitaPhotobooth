@extends('layouts.app')

@section('title', 'Services — FotoKitaPhotobooth')
@section('description', 'Layanan FotoKitaPhotobooth: self photobooth di outlet dan event photobooth untuk wedding, corporate, graduation, dan acara spesial.')
@section('page', 'services')

@section('content')
    <section class="shell py-16 text-center sm:py-24">
        <p class="eyebrow text-sand">Services</p>
        <h1 class="serif mx-auto mt-5 max-w-4xl text-4xl tracking-tight sm:text-6xl">Detail kecil yang membuat momen
            <em>lebih berarti.</em>
        </h1>
        <p class="muted mx-auto mt-6 max-w-2xl text-sm leading-7">
            Dari foto yang bisa langsung dibawa pulang sampai pengalaman berpose bersama orang-orang tersayang, pilih
            kebutuhan yang ingin kamu hadirkan di acaramu.
        </p>
    </section>

    {{-- 01 · Self Photobooth: layanan foto mandiri di outlet FotoKita. --}}
    <section id="self-photobooth" class="border-y border-accent/15 py-14 sm:py-20" aria-labelledby="self-photobooth-title">
        <div class="shell grid items-center gap-10 lg:grid-cols-[1.05fr_1fr] lg:gap-16">
            <div>
                <div class="flex items-center gap-4">
                    <span class="serif text-5xl text-accent/80 sm:text-6xl">01</span>
                    <span class="h-px flex-1 bg-accent/20" aria-hidden="true"></span>
                    <span class="rounded-full border border-accent/30 px-3 py-1 text-[10px] tracking-[.14em] text-sand">DI OUTLET</span>
                </div>
                <p class="eyebrow mt-8 text-sand">Self Photobooth</p>
                <h2 id="self-photobooth-title" class="serif mt-4 text-3xl tracking-tight sm:text-5xl">
                    Datang, berpose, <em>bawa pulang ceritanya.</em>
                </h2>
                <p class="muted mt-5 max-w-xl text-sm leading-7">
                    Kunjungi outlet FotoKita dan nikmati sesi foto mandiri di studio kami. Ajak pasangan, sahabat,
                    atau keluarga, atur pose sesukamu, lalu hasil fotonya langsung dicetak untuk dibawa pulang.
                </p>
                <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <a class="pill" href="{{ route('location') }}">Lihat lokasi outlet <svg class="icon" aria-hidden="true">
                            <use href="#i-arrow" />
                        </svg></a>
                    <span class="text-[11px] text-muted">Tersedia di outlet Ponorogo &amp; Jember</span>
                </div>
            </div>

            <ul class="grid gap-3 sm:grid-cols-2" aria-label="Keunggulan Self Photobooth">
                <li class="service rounded-xl p-5">
                    <svg class="icon !h-6 !w-6 text-accent" aria-hidden="true"><use href="#i-camera" /></svg>
                    <h3 class="mt-4 text-sm font-semibold">Foto sepuasnya, tanpa canggung</h3>
                    <p class="muted mt-2 text-xs leading-6">Kamu yang pegang kendali, jadi bebas berekspresi tanpa
                        diarahkan fotografer.</p>
                </li>
                <li class="service rounded-xl bg-surface/45 p-5">
                    <svg class="icon !h-6 !w-6 text-accent" aria-hidden="true"><use href="#i-print" /></svg>
                    <h3 class="mt-4 text-sm font-semibold">Cetak langsung di tempat</h3>
                    <p class="muted mt-2 text-xs leading-6">Selesai berfoto, hasilnya bisa langsung kamu pegang dan
                        simpan sebagai kenang-kenangan.</p>
                </li>
                <li class="service rounded-xl bg-surface/45 p-5">
                    <svg class="icon !h-6 !w-6 text-accent" aria-hidden="true"><use href="#i-frame" /></svg>
                    <h3 class="mt-4 text-sm font-semibold">Pilihan frame menarik</h3>
                    <p class="muted mt-2 text-xs leading-6">Pilih bingkai foto yang paling pas dengan gaya dan
                        suasana hatimu.</p>
                </li>
                <li class="service rounded-xl p-5">
                    <svg class="icon !h-6 !w-6 text-accent" aria-hidden="true"><use href="#i-spark" /></svg>
                    <h3 class="mt-4 text-sm font-semibold">Seru untuk segala momen</h3>
                    <p class="muted mt-2 text-xs leading-6">Cocok untuk date, hangout bareng teman, sampai foto
                        keluarga di akhir pekan.</p>
                </li>
            </ul>
        </div>
    </section>

    {{-- 02 · Event Photobooth: tim FotoKita datang ke lokasi acara. --}}
    <section id="event-photobooth" class="bg-chocolate-soft/60 py-14 sm:py-20" aria-labelledby="event-photobooth-title">
        <div class="shell grid items-center gap-10 lg:grid-cols-[1fr_1.05fr] lg:gap-16">
            <div class="lg:order-2">
                <div class="flex items-center gap-4">
                    <span class="serif text-5xl text-accent/80 sm:text-6xl">02</span>
                    <span class="h-px flex-1 bg-accent/20" aria-hidden="true"></span>
                    <span class="rounded-full border border-accent/30 px-3 py-1 text-[10px] tracking-[.14em] text-sand">KAMI YANG DATANG</span>
                </div>
                <p class="eyebrow mt-8 text-sand">Event Photobooth</p>
                <h2 id="event-photobooth-title" class="serif mt-4 text-3xl tracking-tight sm:text-5xl">
                    Photobooth hadir <em>di acaramu.</em>
                </h2>
                <p class="muted mt-5 max-w-xl text-sm leading-7">
                    Tim FotoKita datang langsung ke lokasi acara lengkap dengan booth, perlengkapan, dan cetak foto
                    instan. Tamu bisa berfoto bersama, membawa pulang kenang-kenangan, dan momen acaramu jadi lebih
                    hidup.
                </p>
                <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <a class="pill" href="{{ route('booking') }}">Cek jadwal &amp; booking <svg class="icon" aria-hidden="true">
                            <use href="#i-arrow" />
                        </svg></a>
                    <span class="text-[11px] text-muted">Paket disesuaikan dengan kebutuhan acara</span>
                </div>
            </div>

            <div class="lg:order-1">
                <p class="eyebrow text-sand">Cocok untuk berbagai acara</p>
                <ul class="mt-5 grid grid-cols-2 gap-3" aria-label="Jenis acara Event Photobooth">
                    @foreach ([
                        ['Wedding', 'Akad, resepsi, hingga engagement.'],
                        ['Corporate', 'Gathering, launching, dan seminar.'],
                        ['Graduation', 'Wisuda dan perpisahan sekolah.'],
                        ['Birthday', 'Ulang tahun anak sampai dewasa.'],
                        ['Community', 'Bazar, festival, dan pameran.'],
                        ['Private Party', 'Arisan, reuni, dan syukuran.'],
                    ] as $index => [$event, $desc])
                        <li class="service rounded-xl p-4 sm:p-5 {{ in_array($index, [1, 2, 5]) ? 'bg-surface/45' : '' }}">
                            <h3 class="text-sm font-semibold">{{ $event }}</h3>
                            <p class="muted mt-1.5 text-[11px] leading-5">{{ $desc }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-4 text-[11px] text-muted">…dan acara spesial lainnya. Ceritakan rencanamu ke tim kami.</p>
            </div>
        </div>
    </section>

    <section class="shell flex flex-col items-start justify-between gap-6 py-16 sm:flex-row sm:items-center sm:py-20">
        <div>
            <p class="eyebrow text-sand">Plan your event</p>
            <h2 class="serif mt-3 text-3xl sm:text-4xl">Paket dan ketersediaan dibicarakan sesuai kebutuhan acara.</h2>
        </div>
        <a class="pill" href="{{ route('contact') }}">Hubungi kami <svg class="icon" aria-hidden="true">
                <use href="#i-arrow" />
            </svg></a>
    </section>
@endsection
