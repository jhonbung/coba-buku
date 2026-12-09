<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class EbookController extends Controller
{
    public function index()
    {
        // 1 judul tampilan luar (Mantra, Hierarchy, Fate, Serenity)
        $ebookTitles = Product::with('ebookParts')
            ->published()
            ->whereNull('parent_id')
            ->where('category', 'novel')
            ->where('subcategory', 'notonegoro')
            ->orderBy('order_index')
            ->get();

        return view('ebooks.index', compact('ebookTitles'));
    }

    public function show(Request $request, string $slug)
    {
        // 1. Cari produk berdasarkan slug
        $item = Product::published()->where('slug', $slug)->firstOrFail();

        // 2. Jika slug yang diakses adalah bagian digital dari sebuah buku, gunakan parent-nya sebagai fokus utama
        if ($item->parent_id) {
            $book = Product::published()->with('ebookParts')->findOrFail($item->parent_id);
        } else {
            $book = $item->load('ebookParts');
        }

        // 3. Pisahkan antara Full E-Book Complete Edition dan Serial Bab Digital (Parts) yang dipublikasikan
        $allParts = $book->ebookParts->filter(fn ($p) => ($p->is_published ?? true) && (int) $p->price > 0)->values();
        $fullEdition = $allParts->first(function ($p) {
            return $p->subcategory === 'ebook' || empty($p->part_number);
        });

        $chapterParts = $allParts->filter(function ($p) {
            return $p->subcategory === 'chapter' || !empty($p->part_number);
        })->sortBy('part_number');

        // 4. Koleksi judul e-book lainnya di Bianca Veana Universe
        $otherEbooks = Product::published()
            ->whereNull('parent_id')
            ->where('category', 'novel')
            ->where('subcategory', 'notonegoro')
            ->where('id', '!=', $book->id)
            ->orderBy('order_index')
            ->get();

        // 5. Cek kepemilikan part/e-book yang sudah DIBELI & LUNAS (payment_status = 'paid')
        $purchasedProductIds = [];
        if (auth()->guard('web')->check()) {
            $webUser = auth()->guard('web')->user();
            $purchasedProductIds = \App\Models\OrderItem::whereHas('order', function ($q) use ($webUser) {
                $q->where(function ($oq) use ($webUser) {
                    $oq->where('user_id', $webUser->id)
                       ->orWhereRaw('LOWER(customer_email) = ?', [strtolower((string) $webUser->email)]);
                })->where('payment_status', 'paid');
            })->pluck('product_id')->toArray();
        }

        // Cek parameter ?order=BV-... untuk pemilik akun login ATAU pembeli tamu yang baru checkout di sesi ini
        if ($request->filled('order')) {
            $orderNumParam = (string) $request->query('order');
            $guestOrders = session()->get('guest_order_numbers', []);
            $isGuestSessionOrder = in_array($orderNumParam, is_array($guestOrders) ? $guestOrders : [], true);

            if (auth()->guard('web')->check() || $isGuestSessionOrder) {
                $paidOrderQuery = \App\Models\Order::with('items')
                    ->where('order_number', $orderNumParam)
                    ->where('payment_status', 'paid');

                if (!$isGuestSessionOrder && auth()->guard('web')->check()) {
                    $webUser = auth()->guard('web')->user();
                    $paidOrderQuery->where(function ($q) use ($webUser) {
                        $q->where('user_id', $webUser->id)
                          ->orWhereRaw('LOWER(customer_email) = ?', [strtolower((string) $webUser->email)]);
                    });
                }

                $paidOrder = $paidOrderQuery->first();
                if ($paidOrder) {
                    $orderProductIds = $paidOrder->items->pluck('product_id')->toArray();
                    $purchasedProductIds = array_unique(array_merge($purchasedProductIds, $orderProductIds));
                }
            }
        }

        $purchasedProductIds = Product::expandBundleProductIds($purchasedProductIds);

        // 6. Ulasan KHUSUS E-Book & Serial Part (eksklusif category = ebook, bukan novel fisik)
        $ebookProductIds = $book->ebookParts()->pluck('id')->toArray();
        $reviewTargetProduct = $fullEdition ?: ($chapterParts->first() ?: $book);

        $reviews = \App\Models\Review::whereIn('product_id', $ebookProductIds)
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

            $userExistingReview = \App\Models\Review::whereIn('product_id', $ebookProductIds)
                ->where('user_id', $userId)
                ->first();

            $userCanReview = \App\Models\OrderItem::whereHas('order', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                  ->where('payment_status', 'paid');
            })->whereIn('product_id', $ebookProductIds)->exists();
        }

        return view('ebooks.show', compact(
            'book', 'fullEdition', 'chapterParts', 'otherEbooks', 'item', 
            'purchasedProductIds', 'reviews', 'avgRating', 'totalReviews', 
            'starBreakdown', 'userCanReview', 'userExistingReview', 'reviewTargetProduct'
        ));
    }

    public function downloadDemo(int $id)
    {
        $ebook = Product::where('category', 'ebook')->findOrFail($id);

        $isFreeDemo = (int) $ebook->price <= 0;
        $hasPaidAccess = $isFreeDemo || auth()->guard('admin')->check();

        if (!$hasPaidAccess && auth()->guard('web')->check()) {
            $webUser = auth()->guard('web')->user();
            $validIds = array_values(array_filter([
                $ebook->id,
                $ebook->parent_id
                    ? Product::where('parent_id', $ebook->parent_id)
                        ->where('category', 'ebook')
                        ->where(fn ($q) => $q->where('subcategory', 'ebook')->orWhereNull('part_number'))
                        ->value('id')
                    : null,
            ]));

            $paidOrders = \App\Models\Order::with('items')
                ->where(function ($q) use ($webUser) {
                    $q->where('user_id', $webUser->id)
                      ->orWhereRaw('LOWER(customer_email) = ?', [strtolower((string) $webUser->email)]);
                })
                ->where('payment_status', 'paid')
                ->get();

            foreach ($paidOrders as $pOrder) {
                $ownedIds = Product::expandBundleProductIds($pOrder->items->pluck('product_id')->toArray());
                if (count(array_intersect($ownedIds, $validIds)) > 0) {
                    $hasPaidAccess = true;
                    break;
                }
            }
        }

        if (!$hasPaidAccess) {
            return redirect()->route('ebooks.index')
                ->with('error', 'Akses unduhan terkunci. Silakan beli dan selesaikan pembayaran e-book ini terlebih dahulu.');
        }

        if ($ebook->digital_file_url) {
            return redirect()->away($ebook->digital_file_url);
        }

        return back()->with('success', 'Akses unduhan digital dikirimkan ke email Anda!');
    }

    /**
     * Web Novel Reader (Opsi B: Baca Langsung di Web)
     */
    public function reader(Request $request, string $slug)
    {
        // 1. Cari part atau novel berdasarkan slug
        $part = Product::where('slug', $slug)->firstOrFail();

        // 2. Tentukan buku induk (parent novel)
        if ($part->parent_id) {
            $parent = Product::with('ebookParts')->findOrFail($part->parent_id);
        } else {
            $parent = $part->load('ebookParts');
        }

        // Semua part terkait untuk navigasi bab
        $allParts = $parent->ebookParts->sortBy('part_number')->values();
        
        $currentPartNumber = $part->part_number;
        $prevPart = null;
        $nextPart = null;

        if ($currentPartNumber) {
            $prevPart = $allParts->filter(function($p) use ($currentPartNumber) {
                return $p->part_number && $p->part_number < $currentPartNumber;
            })->last();

            $nextPart = $allParts->filter(function($p) use ($currentPartNumber) {
                return $p->part_number && $p->part_number > $currentPartNumber;
            })->first();
        }

        // 3. Verifikasi Hak Akses Membaca (Wajib Payment Status Paid)
        $hasAccess = false;
        $order = null;

        // Admin mode preview: HANYA jika login sebagai admin DAN membuka tautan preview dari dashboard admin (?preview=admin)
        $isAdminPreview = auth()->guard('admin')->check() && $request->query('preview') === 'admin';
        if ($isAdminPreview) {
            $hasAccess = true;
        }

        // Cari ID e-book lengkap dari buku ini (jika user membeli e-book lengkap, semua part otomatis terbuka)
        // PENTING: Hanya ID produk berkategori 'ebook' yang sah membuka akses baca (pembelian buku cetak fisik tidak membuka e-book)
        $fullEditionPart = $allParts->first(function ($p) {
            return $p->subcategory === 'ebook' || empty($p->part_number);
        });
        $validProductIds = array_values(array_unique(array_filter([
            $part->category === 'ebook' ? $part->id : null,
            ($fullEditionPart && $fullEditionPart->category === 'ebook') ? $fullEditionPart->id : null,
        ])));

        // Cek jika ada parameter nomor pesanan (?order=BV-...) untuk pemilik login ATAU sesi tamu yang baru checkout
        $orderNumber = $request->query('order');
        $guestOrders = session()->get('guest_order_numbers', []);
        $isGuestSessionOrder = $orderNumber && in_array($orderNumber, is_array($guestOrders) ? $guestOrders : [], true);
        if (!$hasAccess && $orderNumber && !empty($validProductIds) && (auth()->guard('web')->check() || $isGuestSessionOrder)) {
            $matchedOrderQuery = \App\Models\Order::with('items')
                ->where('order_number', $orderNumber)
                ->where('payment_status', 'paid');

            if (!$isGuestSessionOrder && auth()->guard('web')->check()) {
                $webUser = auth()->guard('web')->user();
                $matchedOrderQuery->where(function ($q) use ($webUser) {
                    $q->where('user_id', $webUser->id)
                      ->orWhereRaw('LOWER(customer_email) = ?', [strtolower((string) $webUser->email)]);
                });
            }

            $matchedOrder = $matchedOrderQuery->first();

            if ($matchedOrder) {
                $ownedIds = Product::expandBundleProductIds($matchedOrder->items->pluck('product_id')->toArray());
                $itemMatches = count(array_intersect($ownedIds, $validProductIds)) > 0;
                if ($itemMatches) {
                    $hasAccess = true;
                    $order = $matchedOrder;
                }
            }
        }

        // Cek jika customer login memiliki pesanan berstatus paid untuk part e-book ini, full e-book, atau paket bundle berisi e-book
        if (!$hasAccess && auth()->guard('web')->check() && !empty($validProductIds)) {
            $webUser = auth()->guard('web')->user();
            $userOrders = \App\Models\Order::with('items')
                ->where(function ($q) use ($webUser) {
                    $q->where('user_id', $webUser->id)
                      ->orWhereRaw('LOWER(customer_email) = ?', [strtolower((string) $webUser->email)]);
                })
                ->where('payment_status', 'paid')
                ->get();

            foreach ($userOrders as $uOrder) {
                $ownedIds = Product::expandBundleProductIds($uOrder->items->pluck('product_id')->toArray());
                if (count(array_intersect($ownedIds, $validProductIds)) > 0) {
                    $hasAccess = true;
                    $order = $uOrder;
                    break;
                }
            }
        }

        return view('reader.show', compact('part', 'parent', 'allParts', 'prevPart', 'nextPart', 'hasAccess', 'order', 'isAdminPreview'));
    }
}
