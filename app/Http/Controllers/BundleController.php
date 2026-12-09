<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Schema;

class BundleController extends Controller
{
    public function index()
    {
        $hasBundleTable = Schema::hasTable('bundle_items');

        $query = Product::where('category', 'bundle')
            ->published()
            ->where('price', '>', 0)
            ->orderBy('order_index')
            ->latest();
        if ($hasBundleTable) {
            $query->with('bundleItems.product');
        }

        $bundles = $query->get();

        return view('bundles.index', compact('bundles', 'hasBundleTable'));
    }

    public function show(string $slug)
    {
        $hasBundleTable = Schema::hasTable('bundle_items');

        $query = Product::where('category', 'bundle')->published()->where('slug', $slug);
        if ($hasBundleTable) {
            $query->with('bundleItems.product');
        }

        $bundle = $query->firstOrFail();

        $relatedBundlesQuery = Product::where('category', 'bundle')
            ->published()
            ->where('price', '>', 0)
            ->where('id', '!=', $bundle->id)
            ->take(3);
        if ($hasBundleTable) {
            $relatedBundlesQuery->with('bundleItems.product');
        }
        $relatedBundles = $relatedBundlesQuery->get();

        $reviews = Review::where('product_id', $bundle->id)
            ->where('is_approved', true)
            ->latest()
            ->get();

        $totalReviews = $reviews->count();
        $avgRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;
        $starBreakdown = [
            5 => $reviews->where('rating', 5)->count(),
            4 => $reviews->where('rating', 4)->count(),
            3 => $reviews->where('rating', 3)->count(),
            2 => $reviews->where('rating', 2)->count(),
            1 => $reviews->where('rating', 1)->count(),
        ];

        $userCanReview = false;
        $userExistingReview = null;

        if (auth()->guard('web')->check()) {
            $userId = auth()->guard('web')->id();

            $userExistingReview = Review::where('product_id', $bundle->id)
                ->where('user_id', $userId)
                ->first();

            $userCanReview = OrderItem::whereHas('order', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                  ->where('payment_status', 'paid');
            })->where('product_id', $bundle->id)->exists();
        }

        return view('bundles.show', compact(
            'bundle',
            'relatedBundles',
            'reviews',
            'avgRating',
            'totalReviews',
            'starBreakdown',
            'userCanReview',
            'userExistingReview'
        ));
    }
}
