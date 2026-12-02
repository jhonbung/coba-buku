<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::saving(function ($product) {
            if (empty($product->publisher)) {
                $product->publisher = match ($product->category) {
                    'merchandise' => 'Official Merchandise',
                    'bundle' => 'Bianca Veana Official Bundle',
                    default => 'Bianca Veana Publishing',
                };
            }
            if (empty($product->genre)) {
                $product->genre = match ($product->category) {
                    'merchandise' => 'Exclusive Merchandise',
                    'bundle' => 'Paket Bundle Koleksi',
                    default => 'Royal Romance, Drama',
                };
            }
            if (empty($product->author)) {
                $product->author = 'Bianca Veana';
            }
            if ($product->weight_grams === null || $product->weight_grams === '') {
                $product->weight_grams = ($product->category === 'ebook') ? 0 : 250;
            }
        });
    }

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'series_name',
        'category',
        'subcategory',
        'parent_id',
        'part_number',
        'author',
        'price',
        'original_price',
        'stock',
        'cover_image',
        'gallery_images',
        'synopsis',
        'content',
        'genre',
        'pages',
        'weight_grams',
        'dimensions',
        'publisher',
        'isbn',
        'collectors_items',
        'digital_file_type',
        'digital_file_url',
        'is_featured',
        'is_preorder',
        'order_index',
    ];

    protected $casts = [
        'collectors_items' => 'array',
        'gallery_images' => 'array',
        'is_featured' => 'boolean',
        'is_preorder' => 'boolean',
        'price' => 'integer',
        'original_price' => 'integer',
    ];

    public function getAllImagesAttribute(): array
    {
        $images = [];
        if (!empty($this->cover_image)) {
            $images[] = $this->cover_image;
        }
        if (!empty($this->gallery_images) && is_array($this->gallery_images)) {
            foreach ($this->gallery_images as $img) {
                if (!empty($img) && !in_array($img, $images)) {
                    $images[] = $img;
                }
            }
        }
        return !empty($images) ? $images : ['/images/mantra.svg'];
    }

    public function parent()
    {
        return $this->belongsTo(Product::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Product::class, 'parent_id');
    }

    public function ebookParts()
    {
        return $this->hasMany(Product::class, 'parent_id')
            ->where('category', 'ebook')
            ->orderByRaw('CASE WHEN part_number IS NULL THEN 999 ELSE part_number END ASC')
            ->orderBy('order_index');
    }

    public function novelSeries()
    {
        return $this->hasMany(Product::class, 'parent_id')
            ->where('category', 'novel')
            ->orderBy('order_index')
            ->orderByRaw('CASE WHEN part_number IS NULL THEN 999 ELSE part_number END ASC')
            ->orderBy('id');
    }

    public function hasNovelSeries(): bool
    {
        if ($this->category !== 'novel' || !empty($this->parent_id)) {
            return false;
        }

        $series = $this->relationLoaded('novelSeries') ? $this->novelSeries : $this->novelSeries()->get();
        return $series->isNotEmpty();
    }

    public function getSeriesMinPriceAttribute(): int
    {
        $series = $this->relationLoaded('novelSeries') ? $this->novelSeries : $this->novelSeries()->get();
        if ($series->isEmpty()) {
            return (int) $this->price;
        }

        return (int) $series->min('price');
    }

    public function getSeriesMaxPriceAttribute(): int
    {
        $series = $this->relationLoaded('novelSeries') ? $this->novelSeries : $this->novelSeries()->get();
        if ($series->isEmpty()) {
            return (int) $this->price;
        }

        return (int) $series->max('price');
    }

    public function getDisplayPriceLabelAttribute(): string
    {
        if ($this->hasNovelSeries()) {
            $min = $this->series_min_price;
            $max = $this->series_max_price;
            if ($min === $max) {
                return 'Rp ' . number_format($min, 0, ',', '.');
            }
            return 'Mulai Rp ' . number_format($min, 0, ',', '.');
        }

        return $this->formatted_price;
    }

    public function bundleItems()
    {
        return $this->hasMany(BundleItem::class, 'bundle_id')->with('product');
    }

    public function safeBundleItems()
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('bundle_items')) {
            return collect();
        }

        return $this->relationLoaded('bundleItems') ? $this->bundleItems : $this->bundleItems()->get();
    }

    public function hasPhysicalContent(): bool
    {
        if (in_array($this->category, ['novel', 'merchandise'], true)) {
            return true;
        }

        if ($this->category === 'ebook') {
            return false;
        }

        if ($this->category === 'bundle') {
            $items = $this->safeBundleItems();
            if ($items->isEmpty()) {
                return (int) $this->weight_grams > 0;
            }

            return $items->contains(function ($item) {
                return $item->product && in_array($item->product->category, ['novel', 'merchandise'], true);
            });
        }

        return false;
    }

    public function getBundleEbooks()
    {
        if ($this->category !== 'bundle') {
            return collect();
        }

        return $this->safeBundleItems()->map(fn ($item) => $item->product)
            ->filter(fn ($p) => $p && $p->category === 'ebook')
            ->values();
    }

    public function getBundleNormalTotalAttribute(): int
    {
        if ($this->category !== 'bundle') {
            return (int) ($this->original_price ?: $this->price);
        }

        $sum = $this->safeBundleItems()->sum(fn ($item) => $item->product ? ((int) $item->product->price * (int) $item->quantity) : 0);

        return max($sum, (int) ($this->original_price ?? 0));
    }

    /**
     * Build a consistent cart item array shared by CartController and CheckoutController.
     */
    public function toCartItemArray(int $quantity): array
    {
        $hasPhysical = $this->hasPhysicalContent();

        if (!$hasPhysical) {
            $weight = 0;
        } elseif ($this->category === 'bundle' && (int) $this->weight_grams <= 0) {
            $sumWeight = $this->safeBundleItems()->sum(function ($item) {
                if (!$item->product || $item->product->category === 'ebook') {
                    return 0;
                }
                return ((int) ($item->product->weight_grams ?: 250)) * (int) $item->quantity;
            });
            $weight = $sumWeight > 0 ? $sumWeight : 350;
        } else {
            $weight = $this->weight_grams ?: 350;
        }

        $bundleItemsSummary = [];
        if ($this->category === 'bundle') {
            foreach ($this->safeBundleItems() as $bItem) {
                if ($bItem->product) {
                    $bundleItemsSummary[] = [
                        'id' => $bItem->product->id,
                        'title' => $bItem->product->title,
                        'category' => $bItem->product->category,
                        'quantity' => (int) $bItem->quantity,
                    ];
                }
            }
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'series_name' => $this->series_name,
            'category' => $this->category,
            'price' => $this->price,
            'cover_image' => $this->cover_image,
            'quantity' => $quantity,
            'weight_grams' => $weight,
            'has_physical' => $hasPhysical,
            'is_preorder' => (bool) $this->is_preorder,
            'bundle_items' => $bundleItemsSummary,
        ];
    }

    /**
     * Expand purchased product IDs to include any child products inside purchased bundles.
     */
    public static function expandBundleProductIds(array $productIds): array
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $productIds))));
        if (empty($cleanIds) || !\Illuminate\Support\Facades\Schema::hasTable('bundle_items')) {
            return $cleanIds;
        }

        $bundleChildIds = BundleItem::whereIn('bundle_id', $cleanIds)
            ->pluck('item_product_id')
            ->toArray();

        return array_values(array_unique(array_merge($cleanIds, $bundleChildIds)));
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        return $this->original_price ? 'Rp ' . number_format($this->original_price, 0, ',', '.') : null;
    }

    public function getBaseTitleAttribute(): string
    {
        $title = $this->title;
        if (preg_match('/(Mantra|Hierarchy|Fate|Serenity|Beauty in Madness)/i', $title, $matches)) {
            return ucfirst(strtolower($matches[1]));
        }
        $clean = preg_replace('/^(E-Book|Merchandise)\s+/i', '', $title);
        $clean = explode('—', $clean)[0];
        $clean = explode('(', $clean)[0];
        return trim($clean);
    }

    public function getSeriesGroupAttribute(): string
    {
        if ($this->subcategory === 'notonegoro' || str_contains($this->series_name ?? '', 'Notonegoro')) {
            return 'The Seven Notonegoro Series';
        }
        if ($this->subcategory === 'standalone' || str_contains($this->series_name ?? '', 'Standalone')) {
            return 'Standalone Novels';
        }
        if ($this->subcategory === 'limited' || str_contains($this->series_name ?? '', 'Limited')) {
            return 'Limited Editions & Boxsets';
        }
        return $this->series_name ?: 'Koleksi Lainnya';
    }

    public function getSeriesNumberAttribute(): ?string
    {
        if (preg_match('/Series\s+([IVXLCDM\d]+)/i', $this->series_name ?? '', $matches)) {
            return 'Seri ' . $matches[1];
        }
        $t = strtolower($this->title);
        if (str_contains($t, 'mantra')) return 'Seri I';
        if (str_contains($t, 'hierarchy')) return 'Seri II';
        if (str_contains($t, 'fate')) return 'Seri III';
        if (str_contains($t, 'serenity')) return 'Seri IV';
        return null;
    }

    public function getOtherEditionsAttribute()
    {
        $base = $this->base_title;
        return Product::where('id', '!=', $this->id)
            ->whereNull('parent_id')
            ->where(function ($q) use ($base) {
                $q->where('title', 'like', "%{$base}%")
                  ->orWhere('series_name', 'like', "%{$base}%");
            })
            ->orderBy('category')
            ->orderBy('order_index')
            ->get();
    }

    public function getAllPartsAttribute()
    {
        $target = $this->parent_id ? $this->parent : $this;
        if (!$target) return collect();
        return $target->ebookParts;
    }

    public function getSeriesSiblingsAttribute()
    {
        if ($this->series_group === 'The Seven Notonegoro Series') {
            return Product::where('category', 'novel')
                ->whereNull('parent_id')
                ->where('subcategory', 'notonegoro')
                ->with('novelSeries')
                ->orderBy('order_index')
                ->get();
        }
        return collect();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function allReviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute(): float
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? round($avg, 1) : 5.0;
    }

    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }
}
