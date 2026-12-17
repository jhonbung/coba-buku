<?php

namespace App\Http\Controllers;

use App\Models\BundleItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\TeaserVideo;
use App\Services\DuitkuService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $totalSales = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $lowStockCount = Product::where('stock', '<', 20)->where('category', '!=', 'ebook')->count();

        // Breakdown Penjualan per Kategori (Buku Fisik, E-Book Digital, Merchandise)
        $paidOrderIds = Order::where('payment_status', 'paid')->pluck('id');

        $paidItems = OrderItem::with(['product', 'order'])
            ->whereIn('order_id', $paidOrderIds)
            ->get();

        $categorySales = [
            'novel' => [
                'name' => 'Buku Fisik (Novel)',
                'badge' => 'Novel Cetak & Boxset',
                'icon' => 'fa-book-open',
                'color' => '#1D4ED8',
                'bg' => '#EFF6FF',
                'border' => '#BFDBFE',
                'bar_color' => '#3B82F6',
                'total' => 0,
                'qty' => 0,
                'items_count' => 0,
            ],
            'ebook' => [
                'name' => 'E-Book & Bab Digital',
                'badge' => 'Full E-Book & Serial Part',
                'icon' => 'fa-book-bookmark',
                'color' => '#15803D',
                'bg' => '#F0FDF4',
                'border' => '#BBF7D0',
                'bar_color' => '#10B981',
                'total' => 0,
                'qty' => 0,
                'items_count' => 0,
            ],
            'merchandise' => [
                'name' => 'Merchandise Resmi',
                'badge' => 'Aksesoris & Edisi Kolektor',
                'icon' => 'fa-crown',
                'color' => '#7E22CE',
                'bg' => '#FAF5FF',
                'border' => '#E9D5FF',
                'bar_color' => '#A855F7',
                'total' => 0,
                'qty' => 0,
                'items_count' => 0,
            ],
            'bundle' => [
                'name' => 'Paket Bundle Hemat',
                'badge' => 'Kombinasi Multi-Produk',
                'icon' => 'fa-boxes-packing',
                'color' => '#B45309',
                'bg' => '#FFFBEB',
                'border' => '#FDE68A',
                'bar_color' => '#F59E0B',
                'total' => 0,
                'qty' => 0,
                'items_count' => 0,
            ],
        ];

        foreach ($paidItems as $item) {
            $cat = $item->resolveCategory();
            if (!isset($categorySales[$cat])) {
                $cat = 'novel';
            }
            $categorySales[$cat]['total'] += (int) $item->subtotal;
            $categorySales[$cat]['qty'] += (int) $item->quantity;
            $categorySales[$cat]['items_count']++;
        }

        $totalItemsRevenue = array_sum(array_column($categorySales, 'total')) ?: 1;
        foreach ($categorySales as $key => &$catData) {
            $catData['percentage'] = round(($catData['total'] / $totalItemsRevenue) * 100);
        }
        unset($catData);

        return view('admin.index', compact(
            'totalSales',
            'totalOrders',
            'totalProducts',
            'lowStockCount',
            'categorySales'
        ));
    }

    public function orders(Request $request)
    {
        // Otomatis batalkan pesanan pending yang sudah lewat 24 jam
        Order::cancelAllExpired();

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $selectedCategory = $request->query('category', 'all');
        $statusFilter = $request->query('status', 'all');
        $search = $request->query('search');
        $userIdFilter = $request->query('user_id');
        $filteredCustomer = $userIdFilter ? \App\Models\User::find($userIdFilter) : null;

        // Query base untuk pesanan
        $query = Order::with(['items.product', 'user'])->latest();

        if ($filteredCustomer) {
            $query->where(function ($q) use ($filteredCustomer) {
                $q->where('user_id', $filteredCustomer->id)
                  ->orWhereRaw('LOWER(customer_email) = ?', [strtolower((string) $filteredCustomer->email)]);
            });
        }

        // 1. Filter Tanggal (WIB)
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // 2. Filter Status Pembayaran / Pengiriman
        if ($statusFilter && $statusFilter !== 'all') {
            if (in_array($statusFilter, ['paid', 'pending', 'failed'])) {
                $query->where('payment_status', $statusFilter);
            } else {
                $query->where('order_status', $statusFilter);
            }
        }

        // 3. Filter Pencarian Teks
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('tracking_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // 4. Filter Kategori Produk (Novel Fisik, Serial E-Book, Merchandise, Bundle)
        if ($selectedCategory && $selectedCategory !== 'all') {
            $hasOrderItemCatCol = Schema::hasColumn('order_items', 'category');
            $query->where(function ($catQuery) use ($selectedCategory, $hasOrderItemCatCol) {
                $catQuery->whereHas('items.product', function ($q) use ($selectedCategory) {
                    $q->where('category', $selectedCategory);
                });

                if ($hasOrderItemCatCol) {
                    $catQuery->orWhereHas('items', function ($q) use ($selectedCategory) {
                        $q->where('category', $selectedCategory);
                    });
                }

                if ($selectedCategory === 'ebook') {
                    $catQuery->orWhere('courier', 'Digital Delivery (Email Langsung)')
                        ->orWhere('shipping_address', 'like', '%Digital%')
                        ->orWhereHas('items', function ($q) {
                            $q->whereNotNull('digital_access_url')
                              ->orWhere('product_title', 'like', '%— Part%')
                              ->orWhere('product_title', 'like', '%E-Book%');
                        });
                }
            });
        }

        // 5. Hitung Statistik & Monitoring Pendapatan Berdasarkan Tanggal yang Dipilih
        $statsQuery = Order::with('items.product')->where('payment_status', 'paid');
        if ($startDate) {
            $statsQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $statsQuery->whereDate('created_at', '<=', $endDate);
        }

        $paidOrdersInPeriod = $statsQuery->get();
        $totalPeriodRevenue = $paidOrdersInPeriod->sum('total_amount');
        $totalPeriodOrdersCount = $paidOrdersInPeriod->count();

        // Breakdown Pendapatan per Kategori (Novel, E-Book, Merchandise)
        $categoryBreakdown = [
            'novel' => [
                'name' => 'Buku Fisik (Novel)',
                'badge' => 'Novel & Boxset Cetak',
                'icon' => 'fa-book-open',
                'color' => '#1D4ED8',
                'bg' => '#EFF6FF',
                'border' => '#BFDBFE',
                'bar_color' => '#3B82F6',
                'revenue' => 0,
                'items_sold' => 0,
                'orders_count' => 0,
            ],
            'ebook' => [
                'name' => 'Serial E-Book (Digital)',
                'badge' => 'Full E-Book & Bab Digital',
                'icon' => 'fa-book-bookmark',
                'color' => '#15803D',
                'bg' => '#F0FDF4',
                'border' => '#BBF7D0',
                'bar_color' => '#10B981',
                'revenue' => 0,
                'items_sold' => 0,
                'orders_count' => 0,
            ],
            'merchandise' => [
                'name' => 'Merchandise Resmi',
                'badge' => 'Aksesoris & Edisi Kolektor',
                'icon' => 'fa-crown',
                'color' => '#7E22CE',
                'bg' => '#FAF5FF',
                'border' => '#E9D5FF',
                'bar_color' => '#A855F7',
                'revenue' => 0,
                'items_sold' => 0,
                'orders_count' => 0,
            ],
            'bundle' => [
                'name' => 'Paket Bundle Hemat',
                'badge' => 'Kombinasi Multi-Produk',
                'icon' => 'fa-boxes-packing',
                'color' => '#B45309',
                'bg' => '#FFFBEB',
                'border' => '#FDE68A',
                'bar_color' => '#F59E0B',
                'revenue' => 0,
                'items_sold' => 0,
                'orders_count' => 0,
            ],
        ];

        foreach ($paidOrdersInPeriod as $pOrder) {
            $countedCatsInOrder = [];
            foreach ($pOrder->items as $item) {
                $cat = $item->resolveCategory($pOrder);
                if (!isset($categoryBreakdown[$cat])) {
                    $cat = 'novel';
                }
                $categoryBreakdown[$cat]['revenue'] += (int) $item->subtotal;
                $categoryBreakdown[$cat]['items_sold'] += (int) $item->quantity;
                if (!isset($countedCatsInOrder[$cat])) {
                    $categoryBreakdown[$cat]['orders_count']++;
                    $countedCatsInOrder[$cat] = true;
                }
            }
        }

        // Pagination pesanan dengan query string
        $orders = $query->paginate(15)->withQueryString();

        // Cocokkan email pesanan yang user_id-nya kosong ke akun terdaftar (jika pembeli punya akun namun checkout tanpa login)
        $orphanEmails = $orders->getCollection()
            ->filter(fn ($o) => !$o->user && !empty($o->customer_email))
            ->map(fn ($o) => strtolower(trim((string) $o->customer_email)))
            ->unique()
            ->values();

        $usersByEmail = $orphanEmails->isNotEmpty()
            ? \App\Models\User::where('is_admin', false)
                ->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(email)'), $orphanEmails->all())
                ->get()
                ->keyBy(fn ($u) => strtolower(trim((string) $u->email)))
            : collect();

        // Backfill channel/bank VA dari Duitku untuk pesanan lunas yang masih generik (maks. 3 per muat halaman)
        $duitkuService = app(DuitkuService::class);
        if ($duitkuService->isConfigured()) {
            $syncedAttempts = 0;
            foreach ($orders as $ord) {
                if ($syncedAttempts >= 3) {
                    break;
                }
                if ($duitkuService->syncOrderPaymentMethod($ord)) {
                    $syncedAttempts++;
                }
            }
        }

        return view('admin.orders', compact(
            'orders',
            'usersByEmail',
            'startDate',
            'endDate',
            'selectedCategory',
            'statusFilter',
            'search',
            'filteredCustomer',
            'totalPeriodRevenue',
            'totalPeriodOrdersCount',
            'categoryBreakdown'
        ));
    }

    public function printResi(string $order_number, DuitkuService $duitkuService)
    {
        $order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();
        $duitkuService->syncOrderPaymentMethod($order);
        return view('admin.resi', compact('order'));
    }

    public function updateOrderStatus(Request $request, string $order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();
        $previousStatus = strtolower((string) $order->order_status);
        $previousTracking = (string) $order->tracking_number;

        $updateData = [
            'order_status' => $request->input('order_status', $order->order_status),
        ];

        if ($request->filled('tracking_number')) {
            $updateData['tracking_number'] = trim($request->input('tracking_number'));
        }

        if ($request->filled('courier')) {
            $updateData['courier'] = trim($request->input('courier'));
        }

        $order->update($updateData);
        $order->refresh();

        $newStatus = strtolower((string) $order->order_status);
        if ($newStatus === 'shipped' && ($previousStatus !== 'shipped' || ($request->filled('tracking_number') && $order->tracking_number !== $previousTracking))) {
            \App\Services\OrderMailService::sendOrderShipped($order);
        }

        return back()->with('success', "Status dan resi pesanan #{$order->order_number} berhasil diperbarui!");
    }

    public function novels()
    {
        return $this->renderCatalogScope('novel');
    }

    public function merchandise()
    {
        return $this->renderCatalogScope('merchandise');
    }

    public function products()
    {
        return $this->renderCatalogScope('all');
    }

    protected function renderCatalogScope(string $scope)
    {
        $with = Schema::hasTable('bundle_items')
            ? ['ebookParts', 'novelSeries', 'bundleItems.product']
            : ['ebookParts', 'novelSeries'];
        $query = Product::whereNull('parent_id')->with($with);

        if (in_array($scope, ['novel', 'merchandise'], true)) {
            $query->where('category', $scope);
        }

        $products = $query->orderBy('category')
            ->orderBy('order_index')
            ->get();

        return view('admin.products', compact('products', 'scope'));
    }

    protected function redirectToCategoryList(string $category, string $message)
    {
        return match ($category) {
            'merchandise' => redirect()->route('admin.merchandise.index')->with('success', $message),
            'bundle' => redirect()->route('admin.bundles.index')->with('success', $message),
            'ebook' => redirect()->route('admin.ebook_parts.hub')->with('success', $message),
            default => redirect()->route('admin.novels.index')->with('success', $message),
        };
    }

    protected function getBundleSelectableProducts()
    {
        return Product::with('parent')
            ->whereIn('category', ['novel', 'ebook', 'merchandise'])
            ->orderBy('category')
            ->orderBy('title')
            ->get();
    }

    protected function ensureEbookCoverColumn(): void
    {
        if (!Schema::hasColumn('products', 'ebook_cover_image')) {
            try {
                Schema::table('products', function (Blueprint $table) {
                    $table->string('ebook_cover_image')->nullable()->after('cover_image');
                });
            } catch (\Throwable $e) {
                // Handled gracefully by column whitelist filter
            }
        }
    }

    protected function ensurePublishedColumn(): void
    {
        if (!Schema::hasColumn('products', 'is_published')) {
            try {
                Schema::table('products', function (Blueprint $table) {
                    $table->boolean('is_published')->default(true)->after('is_preorder');
                });
            } catch (\Throwable $e) {
                // Handled gracefully by column whitelist filter
            }
        }
    }

    protected function ensurePreorderDaysColumn(): void
    {
        if (!Schema::hasColumn('products', 'preorder_days')) {
            try {
                Schema::table('products', function (Blueprint $table) {
                    $table->string('preorder_days', 80)->nullable()->after('is_preorder');
                });
            } catch (\Throwable $e) {
                // Handled gracefully by column whitelist filter
            }
        }
    }

    protected function normalizePreorderDaysInput(?string $raw): ?string
    {
        $val = trim((string) ($raw ?? ''));
        return $val !== '' ? mb_substr($val, 0, 80, 'UTF-8') : null;
    }

    protected function storeUploadedProductImage(\Illuminate\Http\UploadedFile $file, string $title, string $prefix = ''): string
    {
        $targetDir = public_path('images');
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }

        $safeSlug = Str::slug($title) ?: 'product';
        $fileName = time() . '_' . ($prefix !== '' ? $prefix . '_' : '') . $safeSlug . '.' . $file->getClientOriginalExtension();
        $file->move($targetDir, $fileName);

        return '/images/' . $fileName;
    }

    protected function syncChildEbookCovers(Product $parent, ?string $newEbookCover, ?string $previousEbookCover): void
    {
        if ($parent->category !== 'novel' || !empty($parent->parent_id)) {
            return;
        }

        $targetCover = !empty($newEbookCover) ? $newEbookCover : ($parent->cover_image ?: '/images/mantra.svg');
        $hasEbookCol = Schema::hasColumn('products', 'ebook_cover_image');

        $parts = Product::where('parent_id', $parent->id)->where('category', 'ebook')->get();
        foreach ($parts as $part) {
            if ($hasEbookCol && !empty($part->ebook_cover_image)) {
                continue;
            }
            if (empty($part->cover_image) || $part->cover_image === $parent->cover_image || ($previousEbookCover && $part->cover_image === $previousEbookCover)) {
                $part->update(['cover_image' => $targetCover]);
            }
        }
    }

    public function createProduct()
    {
        $bundleCatalog = $this->getBundleSelectableProducts();
        return view('admin.products_create', compact('bundleCatalog'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:novel,ebook,merchandise,bundle',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'cover_image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'ebook_cover_image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'preorder_days' => 'nullable|string|max:80',
            'series_options' => 'nullable|array',
            'series_options.*.name' => 'nullable|string|max:255',
            'series_options.*.price' => 'nullable|numeric|min:0',
            'series_options.*.original_price' => 'nullable|numeric|min:0',
            'series_options.*.stock' => 'nullable|integer|min:0',
            'series_options.*.weight_grams' => 'nullable|integer|min:0',
            'series_options.*.pages' => 'nullable|integer|min:1',
            'series_cover_files.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        if ($request->input('category') === 'bundle' && empty($request->input('bundle_selected', []))) {
            return back()->withInput()->withErrors(['bundle_selected' => 'Pilih minimal 1 produk untuk dimasukkan ke dalam paket bundle.']);
        }

        $data = $request->except([
            '_token',
            'cover_image_file',
            'cover_image_url',
            'ebook_cover_image_file',
            'ebook_cover_image_url',
            'reset_ebook_cover',
            'collectors_items_text',
            'bundle_selected',
            'bundle_quantities',
            'series_options',
            'series_cover_files',
            'has_novel_series_builder',
        ]);
        $data['author'] = $request->input('author', 'Bianca Veana') ?: 'Bianca Veana';
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_preorder'] = $request->boolean('is_preorder');
        $this->ensurePreorderDaysColumn();
        $data['preorder_days'] = $this->normalizePreorderDaysInput($request->input('preorder_days'));
        $this->ensurePublishedColumn();
        $data['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : false;

        if ($data['is_published'] && (int) $request->input('price', 0) <= 0 && !$request->boolean('has_novel_series_builder')) {
            return back()->withInput()->withErrors([
                'price' => 'Produk yang dipublikasikan tidak boleh berharga Rp 0. Isi harga yang benar atau matikan centang "Publikasikan ke Toko (Live)" untuk menyimpannya sebagai Draft.',
            ]);
        }

        // Normalize Bundle vs Merchandise vs Novel/E-Book fields
        if ($request->input('category') === 'bundle') {
            $data['subcategory'] = $request->input('subcategory') ?: 'bundle';
            $data['publisher'] = $request->input('publisher') ?: 'Bianca Veana Official Bundle';
            $data['genre'] = $request->input('genre') ?: 'Paket Bundle Koleksi';
            $data['pages'] = null;
            $data['isbn'] = $request->input('isbn') ?: null;
            $data['digital_file_type'] = null;
            $data['digital_file_url'] = null;
            $data['weight_grams'] = $this->resolveBundleWeight($request);
        } elseif ($request->input('category') === 'merchandise') {
            $data['publisher'] = $request->input('publisher') ?: 'Official Merchandise';
            $data['genre'] = $request->input('genre') ?: 'Exclusive Merchandise';
            $data['pages'] = null;
            $data['isbn'] = $request->input('isbn') ?: null;
            $data['digital_file_type'] = null;
            $data['digital_file_url'] = null;
            $data['weight_grams'] = (int) ($request->input('weight_grams') ?: 150);
        } else {
            $data['genre'] = $request->input('book_genre') ?: $request->input('genre') ?: 'Royal Romance, Drama';
            $data['publisher'] = $request->input('book_publisher') ?: $request->input('publisher') ?: 'Bianca Veana Publishing';
            if ($request->filled('book_isbn')) $data['isbn'] = $request->input('book_isbn');
            if ($request->filled('book_dimensions')) $data['dimensions'] = $request->input('book_dimensions');
            if ($request->filled('book_weight_grams')) $data['weight_grams'] = (int) $request->input('book_weight_grams');
            
            if ($request->input('category') === 'ebook') {
                $data['weight_grams'] = 0;
                $data['dimensions'] = null;
            }
        }

        // Guarantee essential non-null defaults to prevent SQL constraint errors
        $data['publisher'] = !empty($data['publisher']) ? $data['publisher'] : 'Bianca Veana Publishing';
        $data['genre'] = !empty($data['genre']) ? $data['genre'] : 'Exclusive Merchandise';
        $data['author'] = !empty($data['author']) ? $data['author'] : 'Bianca Veana';
        $data['weight_grams'] = isset($data['weight_grams']) ? (int) $data['weight_grams'] : 150;
        unset(
            $data['book_genre'], $data['book_publisher'], $data['book_isbn'], 
            $data['book_dimensions'], $data['book_weight_grams'],
            $data['gallery_image_2'], $data['gallery_image_3'],
            $data['gallery_url_2'], $data['gallery_url_3'],
            $data['remove_gallery_2'], $data['remove_gallery_3']
        );

        // Generate Unique Slug
        $slug = Str::slug($request->input('title'));
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }
        $data['slug'] = $slug;

        // Handle Image
        if ($request->hasFile('cover_image_file')) {
            $data['cover_image'] = $this->storeUploadedProductImage($request->file('cover_image_file'), $request->input('title'));
        } elseif ($request->filled('cover_image_url')) {
            $data['cover_image'] = trim($request->input('cover_image_url'));
        } else {
            $data['cover_image'] = '/images/mantra.svg';
        }

        // Handle separate E-Book Cover Image
        $this->ensureEbookCoverColumn();
        if ($request->input('category') === 'novel') {
            if ($request->hasFile('ebook_cover_image_file')) {
                $data['ebook_cover_image'] = $this->storeUploadedProductImage($request->file('ebook_cover_image_file'), $request->input('title'), 'ebook');
            } elseif ($request->filled('ebook_cover_image_url')) {
                $ebookUrl = trim($request->input('ebook_cover_image_url'));
                $data['ebook_cover_image'] = $ebookUrl !== $data['cover_image'] ? $ebookUrl : null;
            }
        } elseif ($request->input('category') === 'ebook') {
            $data['ebook_cover_image'] = $data['cover_image'];
        }

        // Handle Collectors Items array
        if ($request->filled('collectors_items_text')) {
            $items = preg_split('/[\r\n,]+/', $request->input('collectors_items_text'));
            $data['collectors_items'] = array_values(array_filter(array_map('trim', $items)));
        } else {
            $data['collectors_items'] = null;
        }

        // Handle Physical Book Extra Gallery Images (up to 3 images total)
        $gallery = [];
        if ($request->hasFile('gallery_image_2')) {
            $f2 = $request->file('gallery_image_2');
            $fn2 = time() . '_2_' . Str::slug($request->input('title')) . '.' . $f2->getClientOriginalExtension();
            $f2->move(public_path('images'), $fn2);
            $gallery[] = '/images/' . $fn2;
        } elseif ($request->filled('gallery_url_2')) {
            $gallery[] = $request->input('gallery_url_2');
        }

        if ($request->hasFile('gallery_image_3')) {
            $f3 = $request->file('gallery_image_3');
            $fn3 = time() . '_3_' . Str::slug($request->input('title')) . '.' . $f3->getClientOriginalExtension();
            $f3->move(public_path('images'), $fn3);
            $gallery[] = '/images/' . $fn3;
        } elseif ($request->filled('gallery_url_3')) {
            $gallery[] = $request->input('gallery_url_3');
        }

        $data['gallery_images'] = !empty($gallery) ? $gallery : null;

        if (array_key_exists('content', $data)) {
            $data['content'] = Product::sanitizeManuscriptContent($data['content']);
        }

        // Auto-check and create 'content' column if missing on server
        if (array_key_exists('content', $data) && !Schema::hasColumn('products', 'content')) {
            try {
                Schema::table('products', function (Blueprint $table) {
                    $table->longText('content')->nullable()->after('synopsis');
                });
            } catch (\Throwable $e) {
                unset($data['content']);
            }
        }

        // Safety filter: strip any fields that don't exist in the database table to prevent 42S22 SQL error
        $existingCols = Schema::getColumnListing('products');
        $data = array_intersect_key($data, array_flip($existingCols));

        $created = Product::create($data);
        $this->syncBundleItems($created, $request);
        $this->syncNovelSeries($created, $request);

        return $this->redirectToCategoryList($created->category, 'Produk baru "' . $request->title . '" berhasil ditambahkan ke katalog!');
    }

    public function editProduct(int $id)
    {
        $query = Product::with('novelSeries');
        if (Schema::hasTable('bundle_items')) {
            $query->with('bundleItems.product');
        }
        $product = $query->findOrFail($id);
        $bundleCatalog = $this->getBundleSelectableProducts();
        return view('admin.products_edit', compact('product', 'bundleCatalog'));
    }

    public function updateProduct(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:novel,ebook,merchandise,bundle',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'cover_image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'ebook_cover_image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'preorder_days' => 'nullable|string|max:80',
            'series_options' => 'nullable|array',
            'series_options.*.name' => 'nullable|string|max:255',
            'series_options.*.price' => 'nullable|numeric|min:0',
            'series_options.*.original_price' => 'nullable|numeric|min:0',
            'series_options.*.stock' => 'nullable|integer|min:0',
            'series_options.*.weight_grams' => 'nullable|integer|min:0',
            'series_options.*.pages' => 'nullable|integer|min:1',
            'series_cover_files.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        if ($request->input('category') === 'bundle' && empty($request->input('bundle_selected', []))) {
            return back()->withInput()->withErrors(['bundle_selected' => 'Pilih minimal 1 produk untuk dimasukkan ke dalam paket bundle.']);
        }

        $previousPhysicalCover = $product->cover_image;
        $previousEbookCover = $product->ebook_cover_image;

        $data = $request->except([
            '_token',
            '_method',
            'cover_image_file',
            'cover_image_url',
            'ebook_cover_image_file',
            'ebook_cover_image_url',
            'reset_ebook_cover',
            'collectors_items_text',
            'bundle_selected',
            'bundle_quantities',
            'series_options',
            'series_cover_files',
            'has_novel_series_builder',
        ]);
        $data['author'] = $request->input('author', 'Bianca Veana') ?: 'Bianca Veana';
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_preorder'] = $request->boolean('is_preorder');
        $this->ensurePreorderDaysColumn();
        $data['preorder_days'] = $this->normalizePreorderDaysInput($request->input('preorder_days'));
        $this->ensurePublishedColumn();
        $data['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : false;

        if ($data['is_published'] && (int) $request->input('price', 0) <= 0 && !$request->boolean('has_novel_series_builder')) {
            return back()->withInput()->withErrors([
                'price' => 'Produk yang dipublikasikan tidak boleh berharga Rp 0. Isi harga yang benar atau matikan centang "Publikasikan ke Toko (Live)" untuk menyimpannya sebagai Draft.',
            ]);
        }

        // Normalize Bundle vs Merchandise vs Novel/E-Book fields
        if ($request->input('category') === 'bundle') {
            $data['subcategory'] = $request->input('subcategory') ?: 'bundle';
            $data['publisher'] = $request->input('publisher') ?: 'Bianca Veana Official Bundle';
            $data['genre'] = $request->input('genre') ?: 'Paket Bundle Koleksi';
            $data['pages'] = null;
            $data['isbn'] = $request->input('isbn') ?: null;
            $data['digital_file_type'] = null;
            $data['digital_file_url'] = null;
            $data['weight_grams'] = $this->resolveBundleWeight($request);
        } elseif ($request->input('category') === 'merchandise') {
            $data['publisher'] = $request->input('publisher') ?: 'Official Merchandise';
            $data['genre'] = $request->input('genre') ?: 'Exclusive Merchandise';
            $data['pages'] = null;
            $data['isbn'] = $request->input('isbn') ?: null;
            $data['digital_file_type'] = null;
            $data['digital_file_url'] = null;
            $data['weight_grams'] = (int) ($request->input('weight_grams') ?: 150);
        } else {
            $data['genre'] = $request->input('book_genre') ?: $request->input('genre') ?: 'Royal Romance, Drama';
            $data['publisher'] = $request->input('book_publisher') ?: $request->input('publisher') ?: 'Bianca Veana Publishing';
            if ($request->filled('book_isbn')) $data['isbn'] = $request->input('book_isbn');
            if ($request->filled('book_dimensions')) $data['dimensions'] = $request->input('book_dimensions');
            if ($request->filled('book_weight_grams')) $data['weight_grams'] = (int) $request->input('book_weight_grams');
            
            if ($request->input('category') === 'ebook') {
                $data['weight_grams'] = 0;
                $data['dimensions'] = null;
            }
        }

        // Guarantee essential non-null defaults to prevent SQL constraint errors
        $data['publisher'] = !empty($data['publisher']) ? $data['publisher'] : 'Bianca Veana Publishing';
        $data['genre'] = !empty($data['genre']) ? $data['genre'] : 'Exclusive Merchandise';
        $data['author'] = !empty($data['author']) ? $data['author'] : 'Bianca Veana';
        $data['weight_grams'] = isset($data['weight_grams']) ? (int) $data['weight_grams'] : 150;
        unset(
            $data['book_genre'], $data['book_publisher'], $data['book_isbn'], 
            $data['book_dimensions'], $data['book_weight_grams'],
            $data['gallery_image_2'], $data['gallery_image_3'],
            $data['gallery_url_2'], $data['gallery_url_3'],
            $data['remove_gallery_2'], $data['remove_gallery_3']
        );

        // Update Slug if title changed
        if ($request->input('title') !== $product->title) {
            $slug = Str::slug($request->input('title'));
            if (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug .= '-' . time();
            }
            $data['slug'] = $slug;
        }

        // Handle Image update
        if ($request->hasFile('cover_image_file')) {
            $data['cover_image'] = $this->storeUploadedProductImage($request->file('cover_image_file'), $request->input('title'));
        } elseif ($request->filled('cover_image_url')) {
            $data['cover_image'] = trim($request->input('cover_image_url'));
        }

        // Handle separate E-Book Cover Image update
        $this->ensureEbookCoverColumn();
        if ($request->input('category') === 'novel') {
            $effectivePhysical = $data['cover_image'] ?? $product->cover_image;
            if ($request->boolean('reset_ebook_cover')) {
                $data['ebook_cover_image'] = null;
            } elseif ($request->hasFile('ebook_cover_image_file')) {
                $data['ebook_cover_image'] = $this->storeUploadedProductImage($request->file('ebook_cover_image_file'), $request->input('title'), 'ebook');
            } elseif ($request->has('ebook_cover_image_url')) {
                $ebookUrl = trim((string) $request->input('ebook_cover_image_url'));
                $data['ebook_cover_image'] = ($ebookUrl !== '' && $ebookUrl !== $effectivePhysical) ? $ebookUrl : null;
            }
        } elseif ($request->input('category') === 'ebook') {
            if ($request->boolean('reset_ebook_cover') && $product->parent) {
                $data['ebook_cover_image'] = null;
                $data['cover_image'] = $product->parent->effective_ebook_cover;
            } elseif (!empty($data['cover_image'])) {
                $data['ebook_cover_image'] = $data['cover_image'];
            }
        }

        // Handle Collectors Items array
        if ($request->filled('collectors_items_text')) {
            $items = preg_split('/[\r\n,]+/', $request->input('collectors_items_text'));
            $data['collectors_items'] = array_values(array_filter(array_map('trim', $items)));
        } else {
            $data['collectors_items'] = null;
        }

        // Handle Physical Book Extra Gallery Images
        $existingGallery = is_array($product->gallery_images) ? $product->gallery_images : [];
        $img2 = $existingGallery[0] ?? null;
        $img3 = $existingGallery[1] ?? null;

        if ($request->boolean('remove_gallery_2')) {
            $img2 = null;
        } elseif ($request->hasFile('gallery_image_2')) {
            $f2 = $request->file('gallery_image_2');
            $fn2 = time() . '_2_' . Str::slug($request->input('title')) . '.' . $f2->getClientOriginalExtension();
            $f2->move(public_path('images'), $fn2);
            $img2 = '/images/' . $fn2;
        } elseif ($request->filled('gallery_url_2')) {
            $img2 = $request->input('gallery_url_2');
        }

        if ($request->boolean('remove_gallery_3')) {
            $img3 = null;
        } elseif ($request->hasFile('gallery_image_3')) {
            $f3 = $request->file('gallery_image_3');
            $fn3 = time() . '_3_' . Str::slug($request->input('title')) . '.' . $f3->getClientOriginalExtension();
            $f3->move(public_path('images'), $fn3);
            $img3 = '/images/' . $fn3;
        } elseif ($request->filled('gallery_url_3')) {
            $img3 = $request->input('gallery_url_3');
        }

        $newGallery = array_values(array_filter([$img2, $img3]));
        $data['gallery_images'] = !empty($newGallery) ? $newGallery : null;

        if (array_key_exists('content', $data)) {
            $data['content'] = Product::sanitizeManuscriptContent($data['content']);
        }

        // Auto-check and create 'content' column if missing on server
        if (array_key_exists('content', $data) && !Schema::hasColumn('products', 'content')) {
            try {
                Schema::table('products', function (Blueprint $table) {
                    $table->longText('content')->nullable()->after('synopsis');
                });
            } catch (\Throwable $e) {
                unset($data['content']);
            }
        }

        // Safety filter: strip any fields that don't exist in the database table to prevent 42S22 SQL error
        $existingCols = Schema::getColumnListing('products');
        $data = array_intersect_key($data, array_flip($existingCols));

        $product->update($data);
        $this->syncBundleItems($product, $request);
        $this->syncNovelSeries($product, $request);
        if ($product->category === 'novel' && empty($product->parent_id)) {
            $this->syncChildEbookCovers($product, $product->ebook_cover_image, $previousEbookCover ?: $previousPhysicalCover);
        }

        return $this->redirectToCategoryList($product->category, 'Produk "' . $product->title . '" berhasil diperbarui!');
    }

    protected function resolveBundleWeight(Request $request): int
    {
        $rawWeight = $request->input('weight_grams');
        if ($rawWeight !== null && $rawWeight !== '' && (int) $rawWeight > 0) {
            return (int) $rawWeight;
        }

        $selectedIds = array_map('intval', (array) $request->input('bundle_selected', []));
        $quantities = (array) $request->input('bundle_quantities', []);
        if (empty($selectedIds)) {
            return 0;
        }

        $items = Product::whereIn('id', $selectedIds)->get();
        $totalWeight = 0;
        foreach ($items as $item) {
            if ($item->category === 'ebook') {
                continue;
            }
            $qty = max(1, (int) ($quantities[$item->id] ?? 1));
            $totalWeight += ((int) ($item->weight_grams ?: 250)) * $qty;
        }

        return $totalWeight;
    }

    protected function syncBundleItems(Product $product, Request $request): void
    {
        if (!Schema::hasTable('bundle_items')) {
            return;
        }

        $product->bundleItems()->delete();
        if ($product->category !== 'bundle') {
            return;
        }

        $selectedIds = array_unique(array_map('intval', (array) $request->input('bundle_selected', [])));
        $quantities = (array) $request->input('bundle_quantities', []);

        foreach ($selectedIds as $itemId) {
            if ($itemId <= 0 || $itemId === (int) $product->id) {
                continue;
            }
            BundleItem::create([
                'bundle_id' => $product->id,
                'item_product_id' => $itemId,
                'quantity' => max(1, (int) ($quantities[$itemId] ?? 1)),
            ]);
        }
    }

    protected function syncNovelSeries(Product $novel, Request $request): void
    {
        if ($novel->category !== 'novel' || !empty($novel->parent_id)) {
            return;
        }

        if (!$request->boolean('has_novel_series_builder')) {
            return;
        }

        $rows = (array) $request->input('series_options', []);
        $coverFiles = (array) $request->file('series_cover_files', []);
        $existingCols = Schema::getColumnListing('products');
        $keptIds = [];
        $orderPos = 0;

        foreach ($rows as $rowKey => $row) {
            $optionName = trim((string) ($row['name'] ?? ''));
            if ($optionName === '') {
                continue;
            }

            $orderPos++;
            $existingId = !empty($row['id']) ? (int) $row['id'] : null;
            $existingChild = $existingId
                ? Product::where('id', $existingId)->where('parent_id', $novel->id)->where('category', 'novel')->first()
                : null;

            $fullTitle = Str::startsWith(mb_strtolower($optionName), mb_strtolower($novel->title))
                ? $optionName
                : ($novel->title . ' — ' . $optionName);

            $coverImage = $existingChild ? $existingChild->cover_image : $novel->cover_image;
            if (isset($coverFiles[$rowKey]) && $coverFiles[$rowKey]->isValid()) {
                $file = $coverFiles[$rowKey];
                $fileName = time() . '_seri_' . $orderPos . '_' . Str::slug($optionName) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images'), $fileName);
                $coverImage = '/images/' . $fileName;
            } elseif (!empty(trim((string) ($row['cover_url'] ?? '')))) {
                $coverImage = trim((string) $row['cover_url']);
            }

            $slug = Str::slug($fullTitle);
            if (empty($slug)) {
                $slug = 'seri-' . $novel->id . '-' . $orderPos;
            }
            $slugQuery = Product::where('slug', $slug);
            if ($existingChild) {
                $slugQuery->where('id', '!=', $existingChild->id);
            }
            if ($slugQuery->exists()) {
                $slug .= '-' . $novel->id . '-' . $orderPos . '-' . substr((string) time(), -4);
            }

            $price = max(0, (int) ($row['price'] ?? $novel->price));
            $origRaw = $row['original_price'] ?? null;
            $origPrice = ($origRaw !== null && $origRaw !== '' && (int) $origRaw > 0) ? (int) $origRaw : null;
            $stock = max(0, (int) ($row['stock'] ?? $novel->stock));
            $weightRaw = $row['weight_grams'] ?? null;
            $weight = ($weightRaw !== null && $weightRaw !== '' && (int) $weightRaw > 0)
                ? (int) $weightRaw
                : (int) ($novel->weight_grams ?: 350);
            $pagesRaw = $row['pages'] ?? null;
            $pages = ($pagesRaw !== null && $pagesRaw !== '' && (int) $pagesRaw > 0)
                ? (int) $pagesRaw
                : $novel->pages;
            $synopsis = trim((string) ($row['synopsis'] ?? ''));

            $childData = [
                'parent_id' => $novel->id,
                'part_number' => $orderPos,
                'title' => $fullTitle,
                'slug' => $slug,
                'subtitle' => $optionName,
                'series_name' => $novel->series_name ?: $novel->title,
                'category' => 'novel',
                'subcategory' => $novel->subcategory ?: 'notonegoro',
                'author' => $novel->author ?: 'Bianca Veana',
                'price' => $price,
                'original_price' => $origPrice,
                'stock' => $stock,
                'cover_image' => $coverImage ?: '/images/mantra.svg',
                'synopsis' => $synopsis !== '' ? $synopsis : $novel->synopsis,
                'genre' => $novel->genre ?: 'Royal Romance, Drama',
                'pages' => $pages,
                'weight_grams' => $weight,
                'dimensions' => $novel->dimensions,
                'publisher' => $novel->publisher ?: 'Bianca Veana Publishing',
                'isbn' => $novel->isbn,
                'is_featured' => false,
                'is_preorder' => !empty($row['is_preorder']),
                'preorder_days' => $this->normalizePreorderDaysInput($row['preorder_days'] ?? null) ?: ($novel->preorder_days ?: null),
                'order_index' => $orderPos,
            ];

            $childData = array_intersect_key($childData, array_flip($existingCols));

            if ($existingChild) {
                $existingChild->update($childData);
                $keptIds[] = $existingChild->id;
            } else {
                $createdChild = Product::create($childData);
                $keptIds[] = $createdChild->id;
            }
        }

        $deleteQuery = Product::where('parent_id', $novel->id)->where('category', 'novel');
        if (!empty($keptIds)) {
            $deleteQuery->whereNotIn('id', $keptIds);
        }
        $deleteQuery->delete();
    }

    public function destroyProduct(int $id)
    {
        $product = Product::findOrFail($id);
        $title = $product->title;
        $category = $product->category;
        Product::where('parent_id', $product->id)->delete();
        $product->delete();

        return $this->redirectToCategoryList($category, 'Produk "' . $title . '" berhasil dihapus dari sistem.');
    }

    public function updateStock(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $newPrice = max(0, (int) $request->input('price'));
        $update = [
            'stock' => max(0, (int) $request->input('stock')),
            'price' => $newPrice,
        ];
        if ($newPrice <= 0 && Product::hasPublishedColumn()) {
            $update['is_published'] = false;
        }
        $product->update($update);

        $msg = "Stok & harga {$product->title} berhasil diperbarui.";
        if ($newPrice <= 0) {
            $msg .= ' Karena harga Rp 0, produk otomatis disetel ke Draft (disembunyikan dari pembeli).';
        }

        return back()->with('success', $msg);
    }

    public function togglePublish(int $id)
    {
        $this->ensurePublishedColumn();
        $product = Product::findOrFail($id);
        $nextState = !((bool) ($product->is_published ?? true));

        if ($nextState && (int) $product->price <= 0 && !$product->hasNovelSeries()) {
            return back()->with('error', "Produk \"{$product->title}\" masih berharga Rp 0. Isi harga terlebih dahulu sebelum mempublikasikannya ke toko.");
        }

        $product->update(['is_published' => $nextState]);
        $statusLabel = $nextState ? 'Dipublikasikan (Live di Toko)' : 'Draft (Disembunyikan dari Pembeli)';

        return back()->with('success', "Status \"{$product->title}\" diubah menjadi: {$statusLabel}.");
    }

    // ==========================================
    // 10B. BUNDLE MONITORING & CONTROL CENTER
    // ==========================================

    public function bundles()
    {
        $hasBundleTable = Schema::hasTable('bundle_items');
        $query = Product::where('category', 'bundle')->orderBy('order_index')->latest();
        if ($hasBundleTable) {
            $query->with('bundleItems.product');
        }
        $bundles = $query->get();

        $bundleIds = $bundles->pluck('id')->toArray();

        $paidSales = OrderItem::whereIn('product_id', $bundleIds)
            ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
            ->get()
            ->groupBy('product_id');

        $pendingSales = OrderItem::whereIn('product_id', $bundleIds)
            ->whereHas('order', fn ($q) => $q->where('payment_status', 'pending')->where('order_status', '!=', 'cancelled'))
            ->get()
            ->groupBy('product_id');

        $bundleStats = [];
        $totalUnitsSold = 0;
        $totalBundleRevenue = 0;
        $lowStockCount = 0;

        foreach ($bundles as $bundle) {
            $paidGroup = $paidSales->get($bundle->id, collect());
            $pendingGroup = $pendingSales->get($bundle->id, collect());

            $unitsSold = (int) $paidGroup->sum('quantity');
            $revenue = (int) $paidGroup->sum('subtotal');
            $pendingQty = (int) $pendingGroup->sum('quantity');

            $totalUnitsSold += $unitsSold;
            $totalBundleRevenue += $revenue;

            $items = $bundle->safeBundleItems();
            $hasLowComponent = $items->contains(function ($bi) {
                return $bi->product && $bi->product->category !== 'ebook' && (int) $bi->product->stock < 5;
            });

            if ((int) $bundle->stock < 10 || $hasLowComponent) {
                $lowStockCount++;
            }

            $bundleStats[$bundle->id] = [
                'units_sold' => $unitsSold,
                'revenue' => $revenue,
                'pending_qty' => $pendingQty,
                'has_low_component' => $hasLowComponent,
            ];
        }

        $bundleCatalog = $this->getBundleSelectableProducts();

        return view('admin.bundles', compact(
            'bundles',
            'bundleStats',
            'totalUnitsSold',
            'totalBundleRevenue',
            'lowStockCount',
            'bundleCatalog'
        ));
    }

    public function quickUpdateBundle(Request $request, int $id)
    {
        $bundle = Product::where('category', 'bundle')->findOrFail($id);

        $request->validate([
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight_grams' => 'required|integer|min:0',
            'preorder_days' => 'nullable|string|max:80',
        ]);

        $this->ensurePreorderDaysColumn();

        $bundle->update([
            'price' => (int) $request->input('price'),
            'original_price' => $request->filled('original_price') ? (int) $request->input('original_price') : null,
            'stock' => (int) $request->input('stock'),
            'weight_grams' => (int) $request->input('weight_grams'),
            'is_featured' => $request->boolean('is_featured'),
            'is_preorder' => $request->boolean('is_preorder'),
            'preorder_days' => $this->normalizePreorderDaysInput($request->input('preorder_days')),
        ]);

        return back()->with('success', "Kontrol & stok paket bundle \"{$bundle->title}\" berhasil diperbarui.");
    }

    public function updateBundleItemsQuick(Request $request, int $id)
    {
        $bundle = Product::where('category', 'bundle')->findOrFail($id);

        if (empty($request->input('bundle_selected', []))) {
            return back()->with('error', 'Pilih minimal 1 produk untuk disimpan dalam paket bundle.');
        }

        $this->syncBundleItems($bundle, $request);

        if ($request->boolean('auto_sync_weight')) {
            $request->merge(['weight_grams' => null]);
            $bundle->update(['weight_grams' => $this->resolveBundleWeight($request)]);
        }

        return back()->with('success', "Komposisi produk dalam bundle \"{$bundle->title}\" berhasil diperbarui.");
    }

    // ==========================================
    // 11. TEASER VIDEO MANAGEMENT
    // ==========================================

    public function videos()
    {
        $videos = TeaserVideo::latest()->get();
        return view('admin.videos', compact('videos'));
    }

    public function createVideo()
    {
        return view('admin.videos_create');
    }

    public function storeVideo(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'video_type' => 'required|in:file,youtube,url',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        if ($request->input('video_type') === 'youtube') {
            $rules['youtube_url'] = 'required|string';
        } elseif ($request->input('video_type') === 'url') {
            $rules['video_url'] = 'required|string';
        } else {
            $rules['video_file'] = 'nullable|file|mimes:mp4,webm,ogg,mov,mkv|max:204800';
        }

        $request->validate($rules);

        $data = [
            'title' => $request->input('title'),
            'tagline' => $request->input('tagline', 'OFFICIAL CINEMATIC TRAILER'),
            'subtitle' => $request->input('subtitle'),
            'video_type' => $request->input('video_type', 'file'),
            'badge_1' => $request->input('badge_1', '1080p Full HD'),
            'badge_2' => $request->input('badge_2', 'Original Soundtrack'),
            'badge_3' => $request->input('badge_3', 'Official Universe'),
            'cta_text' => $request->input('cta_text', 'Beli Seri Novel'),
            'cta_link' => $request->input('cta_link', '#notonegoro-series'),
            'is_active' => $request->boolean('is_active'),
        ];

        // Handle Video Type
        if ($data['video_type'] === 'file') {
            if ($request->hasFile('video_file')) {
                $file = $request->file('video_file');
                $filename = 'teaser_' . time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('videos'), $filename);
                $data['video_path'] = '/videos/' . $filename;
            } elseif (file_exists(public_path('videos/teaser.mp4'))) {
                $data['video_path'] = '/videos/teaser.mp4';
            }
        } elseif ($data['video_type'] === 'youtube') {
            $data['youtube_url'] = $request->input('youtube_url');
        } elseif ($data['video_type'] === 'url') {
            $data['video_path'] = $request->input('video_url');
        }

        // Handle Thumbnail Poster
        if ($request->hasFile('thumbnail_file')) {
            $thumb = $request->file('thumbnail_file');
            $thumbName = 'poster_' . time() . '.' . $thumb->getClientOriginalExtension();
            $thumb->move(public_path('images'), $thumbName);
            $data['thumbnail_path'] = '/images/' . $thumbName;
        } elseif ($request->filled('thumbnail_url')) {
            $data['thumbnail_path'] = $request->input('thumbnail_url');
        } else {
            $data['thumbnail_path'] = '/images/hero-slide-1.jpg';
        }

        // Create video without deactivating other videos (multiple videos can be active)
        TeaserVideo::create($data);

        return redirect()->route('admin.videos')->with('success', 'Video Teaser "' . $request->title . '" berhasil ditambahkan!');
    }

    public function editVideo(int $id)
    {
        $video = TeaserVideo::findOrFail($id);
        return view('admin.videos_edit', compact('video'));
    }

    public function updateVideo(Request $request, int $id)
    {
        $video = TeaserVideo::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:255',
            'video_type' => 'required|in:file,youtube,url',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        if ($request->input('video_type') === 'youtube') {
            $rules['youtube_url'] = 'required|string';
        } elseif ($request->input('video_type') === 'url') {
            $rules['video_url'] = 'required|string';
        } else {
            $rules['video_file'] = 'nullable|file|mimes:mp4,webm,ogg,mov,mkv|max:204800';
        }

        $request->validate($rules);

        $data = [
            'title' => $request->input('title'),
            'tagline' => $request->input('tagline'),
            'subtitle' => $request->input('subtitle'),
            'video_type' => $request->input('video_type', 'file'),
            'badge_1' => $request->input('badge_1'),
            'badge_2' => $request->input('badge_2'),
            'badge_3' => $request->input('badge_3'),
            'cta_text' => $request->input('cta_text'),
            'cta_link' => $request->input('cta_link'),
            'is_active' => $request->boolean('is_active'),
        ];

        // Handle Video Replacement
        if ($data['video_type'] === 'file') {
            if ($request->hasFile('video_file')) {
                if ($video->video_path && str_starts_with($video->video_path, '/videos/teaser_') && file_exists(public_path($video->video_path))) {
                    @unlink(public_path($video->video_path));
                }
                $file = $request->file('video_file');
                $filename = 'teaser_' . time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('videos'), $filename);
                $data['video_path'] = '/videos/' . $filename;
            }
        } elseif ($data['video_type'] === 'youtube') {
            $data['youtube_url'] = $request->input('youtube_url');
        } elseif ($data['video_type'] === 'url') {
            $data['video_path'] = $request->input('video_url');
        }

        // Handle Thumbnail Replacement
        if ($request->hasFile('thumbnail_file')) {
            $thumb = $request->file('thumbnail_file');
            $thumbName = 'poster_' . time() . '.' . $thumb->getClientOriginalExtension();
            $thumb->move(public_path('images'), $thumbName);
            $data['thumbnail_path'] = '/images/' . $thumbName;
        } elseif ($request->filled('thumbnail_url')) {
            $data['thumbnail_path'] = $request->input('thumbnail_url');
        }

        $video->update($data);

        return redirect()->route('admin.videos')->with('success', 'Video Teaser "' . $video->title . '" berhasil diperbarui!');
    }

    public function destroyVideo(int $id)
    {
        $video = TeaserVideo::findOrFail($id);
        $title = $video->title;

        if ($video->video_path && str_starts_with($video->video_path, '/videos/teaser_') && file_exists(public_path($video->video_path))) {
            @unlink(public_path($video->video_path));
        }

        $video->delete();

        return redirect()->route('admin.videos')->with('success', 'Video Teaser "' . $title . '" berhasil dihapus.');
    }

    public function activateVideo(int $id)
    {
        $video = TeaserVideo::findOrFail($id);
        $video->update(['is_active' => !$video->is_active]);

        $statusMsg = $video->is_active ? 'kini AKTIF ditayangkan' : 'kini DI-NON-AKTIFKAN';
        return back()->with('success', "Video Teaser \"{$video->title}\" {$statusMsg} di website!");
    }

    // ==========================================
    // 12. E-BOOK PARTS MANAGEMENT (PART 1, 2, ...)
    // ==========================================

    public function ebookPartsHub()
    {
        $notonegoroTitles = Product::with('ebookParts')
            ->whereNull('parent_id')
            ->where('category', 'novel')
            ->where('subcategory', 'notonegoro')
            ->orderBy('order_index')
            ->get();

        $standaloneTitles = Product::with('ebookParts')
            ->whereNull('parent_id')
            ->where('category', 'novel')
            ->where('subcategory', 'standalone')
            ->orderBy('order_index')
            ->get();

        $allParentTitles = Product::whereNull('parent_id')
            ->where('category', 'novel')
            ->orderBy('order_index')
            ->get();

        $totalParts = Product::whereNotNull('parent_id')->where('category', 'ebook')->count();

        return view('admin.ebook_parts_hub', compact('notonegoroTitles', 'standaloneTitles', 'allParentTitles', 'totalParts'));
    }

    public function parts(int $id)
    {
        $product = Product::with('ebookParts')->findOrFail($id);
        $parts = $product->ebookParts;
        return view('admin.parts', compact('product', 'parts'));
    }

    public function updateEbookCover(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'ebook_cover_image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'ebook_cover_image_url' => 'nullable|string|max:500',
            'reset_ebook_cover' => 'nullable|boolean',
        ]);

        $this->ensureEbookCoverColumn();
        $previousEbookCover = $product->ebook_cover_image ?: $product->cover_image;

        if ($request->boolean('reset_ebook_cover')) {
            $product->update(['ebook_cover_image' => null]);
            $this->syncChildEbookCovers($product, null, $previousEbookCover);

            return back()->with('success', "Cover e-book untuk \"{$product->title}\" dikembalikan mengikuti cover buku fisik.");
        }

        $newEbookCover = null;
        if ($request->hasFile('ebook_cover_image_file')) {
            $newEbookCover = $this->storeUploadedProductImage($request->file('ebook_cover_image_file'), $product->title, 'ebook');
        } elseif ($request->filled('ebook_cover_image_url')) {
            $newEbookCover = trim((string) $request->input('ebook_cover_image_url'));
        }

        if (empty($newEbookCover)) {
            return back()->withErrors(['ebook_cover_image_file' => 'Silakan pilih file gambar cover e-book atau masukkan URL gambar.']);
        }

        $product->update(['ebook_cover_image' => $newEbookCover]);
        $this->syncChildEbookCovers($product, $newEbookCover, $previousEbookCover);

        return back()->with('success', "Cover khusus E-Book untuk \"{$product->title}\" berhasil diperbarui! Cover buku cetak fisik tetap terpisah.");
    }

    public function storePart(Request $request, int $id)
    {
        $parent = Product::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'part_number' => 'nullable|integer|min:1',
            'price' => 'required|numeric|min:0',
            'digital_file_url' => 'nullable|string',
            'ebook_file' => 'nullable|file|mimes:pdf,epub,zip|max:51200',
            'synopsis' => 'nullable|string',
            'content' => 'nullable|string',
        ]);

        $fileUrl = $request->input('digital_file_url');
        $fileType = 'gdrive';

        if ($request->hasFile('ebook_file')) {
            $file = $request->file('ebook_file');
            $filename = 'part_' . time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/ebooks'), $filename);
            $fileUrl = '/uploads/ebooks/' . $filename;
            $fileType = $file->getClientOriginalExtension();
        }

        $partNum = $request->input('part_number') ? (int) $request->input('part_number') : null;
        $orderIndex = $partNum ? (10 + $partNum) : 99;

        $slug = Str::slug($request->input('title'));
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $partData = [
            'parent_id' => $parent->id,
            'part_number' => $partNum,
            'title' => $request->input('title'),
            'slug' => $slug,
            'subtitle' => $parent->title . ($partNum ? " — Part {$partNum}" : " — Edisi Lengkap"),
            'series_name' => $parent->series_name,
            'category' => 'ebook',
            'subcategory' => $partNum ? 'chapter' : 'ebook',
            'author' => $parent->author,
            'price' => (int) $request->input('price'),
            'stock' => 9999,
            'cover_image' => $parent->effective_ebook_cover,
            'synopsis' => $request->filled('synopsis') ? trim($request->input('synopsis')) : "Part serial digital untuk judul {$parent->title}",
            'content' => Product::sanitizeManuscriptContent($request->input('content')),
            'genre' => $parent->genre,
            'digital_file_type' => $fileType,
            'digital_file_url' => $fileUrl,
            'order_index' => $orderIndex,
        ];

        // Auto-check and create 'content' column if missing on server
        if (array_key_exists('content', $partData) && !Schema::hasColumn('products', 'content')) {
            try {
                Schema::table('products', function (Blueprint $table) {
                    $table->longText('content')->nullable()->after('synopsis');
                });
            } catch (\Throwable $e) {
                unset($partData['content']);
            }
        }

        $existingCols = Schema::getColumnListing('products');
        $partData = array_intersect_key($partData, array_flip($existingCols));

        Product::create($partData);

        return back()->with('success', "Part e-book \"{$request->title}\" berhasil ditambahkan untuk {$parent->title}!");
    }

    public function destroyPart(int $part_id)
    {
        $part = Product::findOrFail($part_id);
        $title = $part->title;

        if ($part->digital_file_url && (str_starts_with($part->digital_file_url, '/uploads/ebooks/') || str_starts_with($part->digital_file_url, '/ebooks/')) && file_exists(public_path($part->digital_file_url))) {
            @unlink(public_path($part->digital_file_url));
        }

        $part->delete();

        return back()->with('success', "Part e-book \"{$title}\" berhasil dihapus.");
    }

    public function uploadManuscriptImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $file = $request->file('image');
        $targetDir = public_path('images');
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }

        $filename = 'manuscript_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($targetDir, $filename);

        return response()->json([
            'url' => '/images/' . $filename,
        ]);
    }

    // =========================================================================
    // AUTHOR PAGE ("TENTANG PENULIS") CMS MANAGEMENT
    // =========================================================================

    public function editAuthorPage()
    {
        $author = SiteSetting::getAuthorPage();

        return view('admin.author_edit', compact('author'));
    }

    public function updateAuthorPage(Request $request)
    {
        $validated = $request->validate([
            'banner_badge' => 'required|string|max:80',
            'banner_title' => 'required|string|max:120',
            'banner_quote' => 'nullable|string|max:400',
            'profile_image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'profile_image_url' => 'nullable|string|max:500',
            'reset_profile_image' => 'nullable|boolean',
            'instagram_handle' => 'nullable|string|max:80',
            'instagram_url' => 'nullable|string|max:300',
            'tiktok_handle' => 'nullable|string|max:80',
            'tiktok_url' => 'nullable|string|max:300',
            'bio_tag' => 'required|string|max:80',
            'bio_heading' => 'required|string|max:180',
            'bio_content' => 'required|string|max:30000',
            'works_tag' => 'nullable|string|max:80',
            'works_title' => 'nullable|string|max:120',
            'show_works' => 'nullable|boolean',
        ]);

        $current = SiteSetting::getAuthorPage();
        $defaults = SiteSetting::defaultAuthorPage();
        $profileImage = $current['profile_image'] ?? $defaults['profile_image'];

        $deleteOldAuthorUpload = function (string $path) {
            $normalized = '/' . ltrim($path, '/');
            if (str_starts_with($normalized, '/images/author_profile_') && file_exists(public_path($normalized))) {
                @unlink(public_path($normalized));
            }
        };

        if ($request->boolean('reset_profile_image')) {
            $deleteOldAuthorUpload((string) $profileImage);
            $profileImage = $defaults['profile_image'];
        } elseif ($request->hasFile('profile_image_file')) {
            $deleteOldAuthorUpload((string) $profileImage);
            $file = $request->file('profile_image_file');
            $targetDir = public_path('images');
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0755, true);
            }
            $filename = 'author_profile_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            $profileImage = 'images/' . $filename;
        } elseif ($request->filled('profile_image_url')) {
            $urlInput = trim((string) $request->input('profile_image_url'));
            if (preg_match('/^(https?:\/\/|\/|images\/)/i', $urlInput)) {
                $profileImage = ltrim($urlInput, '/');
                if (str_starts_with($urlInput, 'http://') || str_starts_with($urlInput, 'https://')) {
                    $profileImage = $urlInput;
                }
            }
        }

        $sanitizedBio = Product::sanitizeManuscriptContent($validated['bio_content']);

        $payload = [
            'page_title' => trim($validated['banner_title']) . ' — Official Author BIANCA VEANA',
            'banner_badge' => trim($validated['banner_badge']),
            'banner_title' => trim($validated['banner_title']),
            'banner_quote' => trim((string) ($validated['banner_quote'] ?? '')),
            'profile_image' => $profileImage,
            'instagram_handle' => trim((string) ($validated['instagram_handle'] ?? '')),
            'instagram_url' => $this->normalizeSafeExternalUrl($validated['instagram_url'] ?? null),
            'tiktok_handle' => trim((string) ($validated['tiktok_handle'] ?? '')),
            'tiktok_url' => $this->normalizeSafeExternalUrl($validated['tiktok_url'] ?? null),
            'bio_tag' => trim($validated['bio_tag']),
            'bio_heading' => trim($validated['bio_heading']),
            'bio_content' => $sanitizedBio ?: $defaults['bio_content'],
            'works_tag' => trim((string) ($validated['works_tag'] ?? '')) ?: $defaults['works_tag'],
            'works_title' => trim((string) ($validated['works_title'] ?? '')) ?: $defaults['works_title'],
            'show_works' => $request->boolean('show_works'),
        ];

        SiteSetting::setJson('author_page', $payload);

        return redirect()
            ->route('admin.author.edit')
            ->with('success', 'Halaman Tentang Penulis (/about-author) berhasil diperbarui dan langsung aktif di website!');
    }

    protected function normalizeSafeExternalUrl(?string $raw): string
    {
        $url = trim((string) ($raw ?? ''));
        if ($url === '') {
            return '';
        }

        if (preg_match('/^(javascript|data|vbscript):/i', $url)) {
            return '';
        }

        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
    }
}
