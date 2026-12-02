<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Quote;
use App\Models\Review;
use App\Models\TeaserVideo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $notonegoroSeries = Product::where('category', 'novel')
            ->whereNull('parent_id')
            ->where('subcategory', 'notonegoro')
            ->with('novelSeries')
            ->orderBy('order_index')
            ->get();

        $standaloneNovel = Product::where('category', 'novel')
            ->whereNull('parent_id')
            ->where('subcategory', 'standalone')
            ->with('novelSeries')
            ->first();

        $newArrivals = Product::whereNull('parent_id')
            ->with('novelSeries')
            ->where(function ($q) {
                $q->where('is_preorder', true)
                  ->orWhere('is_featured', true);
            })
            ->take(4)
            ->get();

        $quotes = Quote::orderBy('order_index')->get();
        $reviews = Review::where('is_approved', true)->latest()->take(6)->get();

        $teaserVideos = TeaserVideo::where('is_active', true)->orderBy('order_index')->latest()->get();
        $teaserVideo = $teaserVideos->first();

        return view('home', compact(
            'notonegoroSeries',
            'standaloneNovel',
            'newArrivals',
            'quotes',
            'reviews',
            'teaserVideo',
            'teaserVideos'
        ));
    }
}
