<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class BranchLocationController extends Controller
{
    public function index(): View
    {
        $branches = $this->activeBranches();

        return view('pages.location', [
            'branches' => $branches,
            'initialGeoJson' => $this->buildFeatureCollection($branches),
        ]);
    }

    public function geojson(): JsonResponse
    {
        $branches = $this->activeBranches();

        return response()->json($this->buildFeatureCollection($branches));
    }

    /**
     * @return Collection<int, Branch>
     */
    private function activeBranches(): Collection
    {
        if (!Schema::hasTable('branches')) {
            return collect();
        }

        return Branch::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
    }

    /**
     * @param Collection<int, Branch> $branches
     */
    private function buildFeatureCollection(Collection $branches): array
    {
        return [
            'type' => 'FeatureCollection',
            'features' => $branches
                ->map(fn (Branch $branch): array => $branch->toGeoJsonFeature())
                ->values()
                ->all(),
        ];
    }
}
