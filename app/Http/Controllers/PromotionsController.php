<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AppliesPageSeo;
use App\Models\Motorcycle;
use App\Models\Promotion;
use Illuminate\View\View;

class PromotionsController extends Controller
{
    use AppliesPageSeo;

    public function index(): View
    {
        $this->applySeo('promotions');

        $promotions = Motorcycle::query()
            ->where('is_published', true)
            ->onActivePromotion()
            ->with([
                'colorVariants' => fn ($q) => $q->orderBy('sort_order'),
                'promotions' => fn ($q) => $q->published()->currentlyActive()->ordered(),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->filter(fn (Motorcycle $motorcycle) => $motorcycle->discountAmount() > 0)
            ->values();

        $brands = $promotions->pluck('brand')->filter()->unique()->sort()->values();

        $featured = $promotions
            ->sortByDesc(fn (Motorcycle $motorcycle) => $motorcycle->discountAmount())
            ->first();

        if ($featured) {
            $promotions = $promotions
                ->sortByDesc(fn (Motorcycle $motorcycle) => $motorcycle->id === $featured->id ? 1 : 0)
                ->values();
        }

        // Live campaigns that have at least one motorcycle on the page, each with
        // its own motorcycles (a motorcycle belongs to one promotion only).
        $campaigns = Promotion::groupLiveMotorcycles($promotions);

        // Campaign of the Month: the first featured campaign, otherwise the first one.
        $campaign = $campaigns->firstWhere('is_featured', true) ?? $campaigns->first();
        $campaignModels = $campaign?->liveMotorcycles ?? collect();
        $featured = $campaignModels->first() ?? $featured;

        $maxSave = $promotions->max(fn (Motorcycle $motorcycle) => $motorcycle->discountAmount()) ?: 0;
        $minPrice = $promotions->min(fn (Motorcycle $motorcycle) => $motorcycle->promotionalSalePrice()) ?: 0;
        $campaignMinPrice = $campaignModels->min(fn (Motorcycle $motorcycle) => $motorcycle->promotionalSalePrice()) ?: 0;

        $stats = [
            'campaignCount' => $campaigns->count(),
            'formattedCampaignMinPrice' => 'MVR ' . number_format($campaignMinPrice, 0),
            'maxSave' => $maxSave,
            'minPrice' => $minPrice,
            'formattedMaxSave' => 'MVR ' . number_format($maxSave, 0),
            'formattedMinPrice' => 'MVR ' . number_format($minPrice, 0),
        ];

        return view('promotions', compact('promotions', 'brands', 'featured', 'campaign', 'campaignModels', 'campaigns', 'stats'));
    }
}
