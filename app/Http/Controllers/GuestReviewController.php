<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestReviewRequest;
use App\Models\GuestReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class GuestReviewController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $allowedFilters = ['all', '1', '2', '3', '4', '5', 1, 2, 3, 4, 5, 'positive', 'negative'];

        $data = $request->validate([
            'rating' => ['sometimes', Rule::in($allowedFilters)],
            'sentiment' => ['sometimes', Rule::in($allowedFilters)],
            'page' => ['sometimes', 'integer', 'min:1', 'max:10000'],
        ]);

        $filter = (string) ($data['rating'] ?? $data['sentiment'] ?? 'all');

        return response()->json(GuestReview::reviewFeed($filter, (int) ($data['page'] ?? 1)));
    }

    public function show(GuestReview $review): JsonResponse
    {
        return response()->json([
            'data' => $review->toPublicArray(),
        ]);
    }

    public function store(StoreGuestReviewRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $review = GuestReview::where('submission_id', $data['submission_id'])->first();

        if (!$review) {
            $photoPath = null;
            try {
                if ($request->hasFile('photo')) {
                    $photoPath = $request->file('photo')->store('reviews', 'public');
                    if (!$photoPath) {
                        throw new RuntimeException('Foto ulasan tidak dapat disimpan.');
                    }
                }

                $rating = (int) $data['rating'];

                // UUID unik mencegah duplikasi ketika tombol diklik ulang / respons jaringan terputus.
                $review = GuestReview::firstOrCreate(
                    ['submission_id' => $data['submission_id']],
                    [
                        'name' => $data['name'],
                        'body' => $data['body'],
                        'rating' => $rating,
                        'sentiment' => $rating >= 4 ? 'positive' : 'negative',
                        'photo_path' => $photoPath,
                    ]
                );

                if (!$review->wasRecentlyCreated && $photoPath) {
                    Storage::disk('public')->delete($photoPath);
                }
            } catch (Throwable $exception) {
                if ($photoPath) {
                    Storage::disk('public')->delete($photoPath);
                }
                throw $exception;
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                ...GuestReview::reviewFeed(),
                'message' => 'Terima kasih! Ulasan bintang ' . $review->rating . ' darimu sudah tersimpan dan tampil untuk semua pengunjung.',
                'next_submission_id' => (string) Str::uuid(),
            ], $review->wasRecentlyCreated ? 201 : 200);
        }

        return redirect()->to(route('home') . '#reviews')
            ->with('review_success', 'Terima kasih! Ulasanmu sudah tersimpan dan ditampilkan.');
    }
}
