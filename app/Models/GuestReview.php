<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GuestReview extends Model
{
    protected $fillable = ['submission_id', 'name', 'body', 'rating', 'sentiment', 'photo_path'];

    protected $casts = [
        'rating' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $review): void {
            if ($review->rating !== null) {
                $rating = max(1, min(5, (int) $review->rating));
                $review->rating = $rating;
                $review->sentiment = $rating >= 4 ? 'positive' : 'negative';
            } elseif ($review->sentiment !== null) {
                $review->rating = $review->sentiment === 'negative' ? 2 : 5;
            } else {
                $review->rating = 5;
                $review->sentiment = 'positive';
            }
        });
    }

    public static function ratingLabel(int $rating): string
    {
        return match ($rating) {
            5 => 'Luar biasa',
            4 => 'Sangat puas',
            3 => 'Baik',
            2 => 'Cukup',
            default => 'Kurang puas',
        };
    }

    // Hanya field publik ini yang dikirim ke browser. Tidak ada akun/email/IP yang disimpan.
    public function toPublicArray(): array
    {
        $rating = max(1, min(5, (int) ($this->rating ?? ($this->sentiment === 'negative' ? 2 : 5))));
        $sentiment = $rating >= 4 ? 'positive' : 'negative';

        return [
            'id' => $this->id,
            'name' => $this->name,
            'initial' => Str::upper(Str::substr($this->name, 0, 1)),
            'body' => $this->body,
            'rating' => $rating,
            'rating_label' => static::ratingLabel($rating),
            'stars_text' => str_repeat('★', $rating) . str_repeat('☆', 5 - $rating),
            'sentiment' => $sentiment,
            'sentiment_label' => $rating . '/5 · ' . static::ratingLabel($rating),
            'photo_url' => $this->photo_path ? Storage::disk('public')->url($this->photo_path) : null,
            'created_at' => $this->created_at->toIso8601String(),
            'date_label' => $this->created_at->locale('id')->translatedFormat('d M Y'),
        ];
    }

    public static function reviewSummary(): array
    {
        $row = static::query()->selectRaw(
            "COUNT(*) AS total,
             COALESCE(AVG(rating), 0) AS average_rating,
             COALESCE(SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END), 0) AS star_5,
             COALESCE(SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END), 0) AS star_4,
             COALESCE(SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END), 0) AS star_3,
             COALESCE(SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END), 0) AS star_2,
             COALESCE(SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END), 0) AS star_1,
             COALESCE(SUM(CASE WHEN rating >= 4 THEN 1 ELSE 0 END), 0) AS positive,
             COALESCE(SUM(CASE WHEN rating <= 3 THEN 1 ELSE 0 END), 0) AS negative"
        )->first();

        $total = (int) ($row->total ?? 0);
        $average = $total > 0 ? round((float) $row->average_rating, 1) : 0.0;
        $positive = (int) ($row->positive ?? 0);
        $fiveStar = (int) ($row->star_5 ?? 0);

        return [
            'total' => $total,
            'average' => $average,
            'average_label' => number_format($average, 1, ',', '.'),
            'five_star' => $fiveStar,
            'rating_percentage' => $total > 0 ? (int) round(($average / 5) * 100) : 0,
            'positive' => $positive,
            'negative' => (int) ($row->negative ?? 0),
            'positive_percentage' => $total > 0 ? (int) round($positive / $total * 100) : 0,
            'stars' => [
                5 => $fiveStar,
                4 => (int) ($row->star_4 ?? 0),
                3 => (int) ($row->star_3 ?? 0),
                2 => (int) ($row->star_2 ?? 0),
                1 => (int) ($row->star_1 ?? 0),
            ],
        ];
    }

    public static function reviewFeed(string $filter = 'all', int $page = 1): array
    {
        $reviews = static::query()
            ->when(in_array((string) $filter, ['1', '2', '3', '4', '5'], true), fn ($query) => $query->where('rating', (int) $filter))
            ->when($filter === 'positive', fn ($query) => $query->where('rating', '>=', 4))
            ->when($filter === 'negative', fn ($query) => $query->where('rating', '<=', 3))
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(6, ['*'], 'page', max(1, $page));

        return [
            'data' => $reviews->getCollection()->map(fn (self $review) => $review->toPublicArray())->values()->all(),
            // Summary selalu menghitung seluruh tabel, bukan hanya enam kartu/hasil filter.
            'summary' => static::reviewSummary(),
            'meta' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'has_more' => $reviews->hasMorePages(),
                'total' => $reviews->total(),
            ],
        ];
    }
}
