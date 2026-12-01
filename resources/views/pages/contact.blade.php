@extends('layouts.app')

@section('title', 'Contact — FotoKitaPhotobooth')
@section('description', 'Hubungi FotoKitaPhotobooth via WhatsApp untuk pemesanan dan layanan, atau via email untuk kerja sama, serta cek portofolio di Instagram dan TikTok.')
@section('page', 'contact')

@section('content')
    @php
        $rawWhatsapp = (string) config('fotokita.contact.whatsapp', config('fotokita.whatsapp', '6281234567890'));
        $whatsappDigits = preg_replace('/\D+/', '', $rawWhatsapp) ?? '';
        if (str_starts_with($whatsappDigits, '0')) {
            $whatsappDigits = '62' . substr($whatsappDigits, 1);
        }
        if ($whatsappDigits === '') {
            $whatsappDigits = '6281234567890';
        }

        $whatsappDisplay = (string) config('fotokita.contact.whatsapp_display', '0812-3456-7890');
        $whatsappMessage = rawurlencode(
            "Halo FotoKitaPhotobooth, saya ingin menanyakan paket, layanan, dan ketersediaan jadwal acara.\n\n- Tanggal acara:\n- Jenis acara:\n- Nama venue / lokasi:"
        );
        $whatsappUrl = "https://wa.me/{$whatsappDigits}?text={$whatsappMessage}";

        $emailAddress = trim((string) config('fotokita.contact.email', 'kerjasama@fotokitaphotobooth.id'));
        $emailSubject = rawurlencode('Pengajuan Kerja Sama — FotoKitaPhotobooth');
        $emailBody = rawurlencode(
            "Halo Tim FotoKitaPhotobooth,\n\nKami ingin mengajukan kerja sama / kemitraan bersama FotoKitaPhotobooth.\n\nNama / Instansi:\nRencana Kerja Sama / Event:\nTanggal / Perkiraan Waktu:\nKontak yang dapat dihubungi:\n\nTerima kasih."
        );
        $mailtoUrl = "mailto:{$emailAddress}?subject={$emailSubject}&body={$emailBody}";

        $instagramHandle = (string) config('fotokita.contact.instagram.handle', '@fotokitaphotobooth');
        $instagramUrl = (string) config('fotokita.contact.instagram.url', 'https://www.instagram.com/fotokitaphotobooth/');
        $tiktokHandle = (string) config('fotokita.contact.tiktok.handle', '@fotokitaphotobooth');
        $tiktokUrl = (string) config('fotokita.contact.tiktok.url', 'https://www.tiktok.com/@fotokitaphotobooth');

        $activeTab = request()->query('tab') === 'email' ? 'email' : 'whatsapp';
    @endphp

    <section class="shell py-16 text-center sm:py-24" data-contact-section>
        <p class="eyebrow text-sand">Contact</p>
        <h1 class="serif mx-auto mt-5 max-w-4xl text-4xl tracking-tight sm:text-6xl">Momen berikutnya, <em>bareng
                FotoKita.</em></h1>
        <p class="muted mx-auto mt-6 max-w-2xl text-sm leading-7">
            Pilih kebutuhanmu di bawah: gunakan <strong>WhatsApp</strong> untuk pemesanan &amp; tanya layanan, atau buka
            tab <strong>Email Kerja Sama</strong> untuk keperluan kemitraan.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-4" role="tablist" aria-label="Pilih jalur kontak">
            <button type="button" role="tab" id="contact-tab-whatsapp" data-contact-tab="whatsapp"
                aria-selected="{{ $activeTab === 'whatsapp' ? 'true' : 'false' }}"
                aria-controls="contact-panel-whatsapp"
                class="{{ $activeTab === 'whatsapp' ? 'pill' : 'pill pill-outline' }}">
                WhatsApp (Pemesanan &amp; Layanan)
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" />
                </svg>
            </button>
            <button type="button" role="tab" id="contact-tab-email" data-contact-tab="email"
                aria-selected="{{ $activeTab === 'email' ? 'true' : 'false' }}"
                aria-controls="contact-panel-email"
                class="{{ $activeTab === 'email' ? 'pill' : 'pill pill-outline' }}">
                Email Kerja Sama
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="m3 7 9 6 9-6" />
                </svg>
            </button>
        </div>

        <noscript>
            <p class="muted mt-4 text-xs">
                Mode tanpa JavaScript:
                <a class="text-accent underline" href="{{ route('contact') }}">Lihat WhatsApp</a> ·
                <a class="text-accent underline" href="{{ route('contact', ['tab' => 'email']) }}">Lihat Email Kerja Sama</a>
            </p>
        </noscript>
    </section>

    <section class="shell border-y border-accent/15 py-12 sm:py-16" aria-label="Detail kontak aktif">
        <div class="mx-auto max-w-3xl">
            <article id="contact-panel-whatsapp" role="tabpanel" aria-labelledby="contact-tab-whatsapp"
                data-contact-panel="whatsapp"
                class="service flex flex-col justify-between rounded-2xl border border-accent/15 bg-surface/45 p-7 sm:p-9"
                @if ($activeTab !== 'whatsapp') hidden @endif>
                <div>
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <span class="eyebrow text-sand">01 / Pemesanan &amp; Layanan</span>
                        <svg class="icon !h-6 !w-6 text-accent" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" />
                        </svg>
                    </div>
                    <h2 class="serif text-3xl sm:text-4xl">Pemesanan &amp; Tanya Layanan</h2>
                    <p class="muted mt-3 text-xs leading-6 sm:text-sm sm:leading-7">
                        Untuk cek ketersediaan tanggal, konsultasi paket photobooth, desain frame, dan pemesanan acara,
                        hubungi admin kami langsung lewat WhatsApp.
                    </p>
                    <div class="mt-6 border-t border-accent/15 pt-5 text-xs leading-6">
                        <p class="eyebrow text-sand">Info yang disiapkan</p>
                        <p class="muted mt-2">Tanggal acara (When) · Jenis acara (What) · Nama venue atau alamat (Where)</p>
                    </div>
                </div>
                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-accent/15 pt-6">
                    <div>
                        <p class="eyebrow text-sand">WhatsApp Admin</p>
                        <p class="mt-1 text-sm font-semibold text-accent">{{ $whatsappDisplay }}</p>
                    </div>
                    <x-button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" class="min-h-11! px-6! py-2.5!">
                        Direct WhatsApp <svg class="icon !h-4 !w-4" aria-hidden="true">
                            <use href="#i-up-right" />
                        </svg>
                    </x-button>
                </div>
            </article>

            <article id="contact-panel-email" role="tabpanel" aria-labelledby="contact-tab-email"
                data-contact-panel="email"
                class="service flex flex-col justify-between rounded-2xl border border-accent/15 bg-surface/45 p-7 sm:p-9"
                @if ($activeTab !== 'email') hidden @endif>
                <div>
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <span class="eyebrow text-sand">02 / Kerja Sama</span>
                        <svg class="icon !h-6 !w-6 text-accent" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                    </div>
                    <h2 class="serif text-3xl sm:text-4xl">Kerja Sama &amp; Kemitraan</h2>
                    <p class="muted mt-3 text-xs leading-6 sm:text-sm sm:leading-7">
                        Khusus pengajuan kerja sama event, partnership vendor, sponsorship kampus atau komunitas, serta
                        kolaborasi brand dan korporat bersama FotoKita.
                    </p>
                    <div class="mt-6 border-t border-accent/15 pt-5 text-xs leading-6">
                        <p class="eyebrow text-sand">Kelengkapan pengajuan</p>
                        <p class="muted mt-2">Sertakan profil singkat instansi, proposal acara, dan kontak PIC yang dapat dihubungi.</p>
                    </div>
                </div>
                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-accent/15 pt-6">
                    <div class="min-w-0">
                        <p class="eyebrow text-sand">Email Resmi</p>
                        <p class="mt-1 truncate text-sm font-semibold text-accent">{{ $emailAddress }}</p>
                    </div>
                    <x-button :href="$mailtoUrl" class="min-h-11! px-6! py-2.5!">
                        Direct Email <svg class="icon !h-4 !w-4" aria-hidden="true">
                            <use href="#i-up-right" />
                        </svg>
                    </x-button>
                </div>
            </article>
        </div>
    </section>

    <section class="shell py-14 sm:py-20" aria-labelledby="social-portfolio-heading">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow text-sand">03 / Social Portfolio</p>
            <h2 id="social-portfolio-heading" class="serif mt-4 text-3xl tracking-tight sm:text-4xl">
                Check our portfolio on <em>Instagram &amp; TikTok.</em>
            </h2>
            <p class="muted mt-4 text-xs leading-6 sm:text-sm sm:leading-7">
                Lihat keseruan hasil jepretan, inspirasi bingkai personal, dan cuplikan acara FotoKita di akun media
                sosial kami.
            </p>
        </div>

        <div class="mx-auto mt-9 grid max-w-3xl gap-4 sm:grid-cols-2">
            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer"
                class="service flex items-center justify-between gap-4 rounded-2xl border border-accent/15 bg-surface/35 p-5 sm:p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-accent/25 text-accent">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <path d="M17.5 6.5h.01" />
                        </svg>
                    </span>
                    <div>
                        <p class="eyebrow text-sand">Instagram</p>
                        <p class="mt-1 text-sm font-semibold">{{ $instagramHandle }}</p>
                    </div>
                </div>
                <svg class="icon text-accent" aria-hidden="true">
                    <use href="#i-up-right" />
                </svg>
            </a>

            <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer"
                class="service flex items-center justify-between gap-4 rounded-2xl border border-accent/15 bg-surface/35 p-5 sm:p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-accent/25 text-accent">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5" />
                        </svg>
                    </span>
                    <div>
                        <p class="eyebrow text-sand">TikTok</p>
                        <p class="mt-1 text-sm font-semibold">{{ $tiktokHandle }}</p>
                    </div>
                </div>
                <svg class="icon text-accent" aria-hidden="true">
                    <use href="#i-up-right" />
                </svg>
            </a>
        </div>
    </section>
@endsection
