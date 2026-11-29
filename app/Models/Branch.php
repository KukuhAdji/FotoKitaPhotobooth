<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'city',
        'type',
        'address',
        'open_time',
        'close_time',
        'open_days',
        'closed_days',
        'operating_hours',
        'whatsapp_number',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
    ];

    public function typeLabel(): string
    {
        return $this->type === 'popup' ? 'Pop-Up Booth' : 'Studio Permanen';
    }

    public function hoursLabel(): string
    {
        if ($this->open_time && $this->close_time) {
            return "{$this->open_time} – {$this->close_time}";
        }

        return $this->operating_hours ?: '10.00 – 21.00 WIB';
    }

    public function googleMapsUrl(): string
    {
        return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
    }

    public function normalizedWhatsappNumber(): string
    {
        $raw = (string) ($this->whatsapp_number ?: config('fotokita.whatsapp', ''));
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return $digits;
    }

    public function whatsappUrl(): ?string
    {
        $digits = $this->normalizedWhatsappNumber();
        if ($digits === '') {
            return null;
        }

        $greeting = rawurlencode("Halo FotoKita ({$this->name}), saya ingin menanyakan informasi outlet dan ketersediaan jadwal.");

        return "https://wa.me/{$digits}?text={$greeting}";
    }

    public function toGeoJsonFeature(): array
    {
        return [
            'type' => 'Feature',
            'geometry' => [
                'type' => 'Point',
                // Standar GeoJSON RFC 7946 wajib menggunakan urutan [longitude, latitude]
                'coordinates' => [(float) $this->longitude, (float) $this->latitude],
            ],
            'properties' => [
                'id' => $this->id,
                'name' => $this->name,
                'city' => $this->city,
                'type' => $this->type,
                'type_label' => $this->typeLabel(),
                'address' => $this->address,
                'open_time' => $this->open_time ?: '10.00 WIB',
                'close_time' => $this->close_time ?: '21.00 WIB',
                'hours_label' => $this->hoursLabel(),
                'open_days' => $this->open_days ?: 'Senin – Minggu',
                'closed_days' => $this->closed_days ?: 'Tidak ada (Buka setiap hari)',
                'operating_hours' => $this->operating_hours ?: $this->hoursLabel(),
                'whatsapp_number' => $this->normalizedWhatsappNumber(),
                'whatsapp_url' => $this->whatsappUrl(),
                'google_maps_url' => $this->googleMapsUrl(),
            ],
        ];
    }
}
