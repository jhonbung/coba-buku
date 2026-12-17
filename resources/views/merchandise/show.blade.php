@extends('layouts.app')

@section('title', $product->title . ' — Merchandise Resmi Bianca Veana')
@section('meta_description', Str::limit(strip_tags((string) $product->synopsis), 155))
@section('og_title', $product->title . ' (' . $product->formatted_price . ') — Merchandise Resmi Bianca Veana')
@section('og_description', Str::limit(strip_tags((string) $product->synopsis), 155))
@section('og_image', asset($product->cover_image ?: 'images/hero-slide-1.jpg'))
@section('og_type', 'product')

@section('content')
<!-- Breadcrumbs -->
<div style="background: var(--ivory); padding: 14px 0; border-bottom: 1px solid var(--soft-beige); font-size: 0.82rem;">
  <div class="container">
    <a href="{{ route('home') }}" style="color: var(--text-muted);">Home</a>
    <span style="margin: 0 8px; color: var(--champagne-gold);">/</span>
    <a href="{{ route('merchandise.index') }}" style="color: var(--text-muted);">Merchandise</a>
    <span style="margin: 0 8px; color: var(--champagne-gold);">/</span>
    <span style="color: var(--ocean-navy); font-weight: 600;">{{ $product->title }}</span>
  </div>
</div>

<div class="container" style="padding: 60px 24px;">
  <div class="product-detail-layout">
    
    <!-- LEFT: MULTI-IMAGE MERCHANDISE CAROUSEL -->
    <div class="product-detail-sticky">
      @include('partials.product_image_carousel', [
        'carouselId' => 'merchGalleryCarousel',
        'mainImageId' => 'mainMerchImage',
        'images' => $product->all_images,
        'altText' => $product->title,
        'maxHeight' => '480px',
      ])

      <div style="display: flex; gap: 14px; margin-top: 20px; justify-content: center; flex-wrap: wrap;">
        <span style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--ocean-navy); background: var(--ivory); padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid var(--soft-beige); font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
          <img src="{{ asset('images/logo.png') }}" alt="BV" style="height: 14px; width: auto; object-fit: contain; vertical-align: middle;"> Official Merchandise
        </span>
        <span style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--ocean-navy); background: var(--ivory); padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid var(--soft-beige); font-weight: 600;">
          <i class="fa-solid fa-box-open" style="color: var(--champagne-gold);"></i> Exclusive Packaging
        </span>
        <span style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--ocean-navy); background: var(--ivory); padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid var(--soft-beige); font-weight: 600;">
          <i class="fa-solid fa-shield-halved" style="color: var(--champagne-gold);"></i> 100% Authentic
        </span>
      </div>
    </div>

    <!-- RIGHT: PRODUCT DETAILS & PURCHASE -->
    <div>
      <span style="font-size: 0.8rem; letter-spacing: 3px; color: var(--champagne-gold); text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 8px;">
        {{ $product->series_name ?: 'BIANCA VEANA OFFICIAL MERCHANDISE' }}
      </span>

      <h1 class="product-detail-title">
        {{ $product->title }}
      </h1>

      @if($product->subtitle)
        <div style="font-size: 1rem; color: var(--champagne-gold); font-weight: 600; margin-bottom: 12px;">
          {{ $product->subtitle }}
        </div>
      @endif

      <!-- Rating Snippet (Clickable to jump to reviews) -->
      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 22px; flex-wrap: wrap;">
        <a href="#reviews-section" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; background: {{ $totalReviews > 0 ? '#FFFBEB' : '#F8FAFC' }}; border: 1px solid {{ $totalReviews > 0 ? '#FDE68A' : '#E2E8F0' }}; padding: 4px 12px; border-radius: 999px; transition: transform 0.15s ease;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
          @if($totalReviews > 0)
            <span style="color: #F59E0B; font-size: 0.88rem; font-weight: 700;"><i class="fa-solid fa-star"></i> {{ number_format($avgRating, 1) }}</span>
            <span style="color: #92400E; font-size: 0.78rem; font-weight: 600;">({{ $totalReviews }} Ulasan)</span>
          @else
            <span style="color: #64748B; font-size: 0.78rem; font-weight: 600;"><i class="fa-regular fa-star"></i> Belum ada ulasan</span>
          @endif
        </a>
        <span style="font-size: 0.75rem; color: #16A34A; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
          <i class="fa-solid fa-circle-check"></i> 100% Pembeli Terverifikasi
        </span>
      </div>

      <!-- Price Box -->
      <div style="background: var(--white); padding: 20px 28px; border-radius: var(--radius-md); border: 1px solid var(--soft-beige); margin-bottom: 24px; display: flex; align-items: baseline; gap: 16px;">
        <span class="product-price-amount">
          {{ $product->display_price_label }}
        </span>
        @if($product->original_price)
          <span style="font-size: 1.15rem; color: #9AA5B8; text-decoration: line-through;">
            {{ $product->formatted_original_price }}
          </span>
          <span style="background: #FFE4E6; color: #E11D48; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 700;">
            HEMAT {{ round((($product->original_price - $product->price) / $product->original_price) * 100) }}%
          </span>
        @endif
      </div>

      <!-- Description Box -->
      <div style="margin-bottom: 24px;">
        <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ocean-navy); margin-bottom: 10px;">Deskripsi Merchandise</h3>
        <div style="font-size: 0.95rem; line-height: 1.8; color: var(--text-dark); background: var(--white); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--soft-beige);">
          {{ $product->synopsis }}
        </div>
      </div>

      <!-- MERCHANDISE SPECIFICATIONS TABLE -->
      <div style="background: #FAF8F5; border: 1px solid var(--champagne-gold); border-radius: var(--radius-md); padding: 20px 24px; margin-bottom: 24px;">
        <h4 style="font-family: var(--font-serif); font-size: 1.1rem; color: var(--ocean-navy); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
          <i class="fa-solid fa-list-check" style="color: var(--champagne-gold);"></i> Spesifikasi Detail Merchandise:
        </h4>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 0.88rem;">
          @if($product->publisher && !str_contains(strtolower($product->publisher), 'publishing'))
            <div>
              <span style="color: var(--text-muted); font-size: 0.78rem; display: block;">Material / Bahan:</span>
              <strong style="color: var(--ocean-navy);">{{ $product->publisher }}</strong>
            </div>
          @endif

          @if($product->genre)
            <div>
              <span style="color: var(--text-muted); font-size: 0.78rem; display: block;">Varian / Tipe:</span>
              <strong style="color: var(--ocean-navy);">{{ $product->genre }}</strong>
            </div>
          @endif

          @if($product->dimensions)
            <div>
              <span style="color: var(--text-muted); font-size: 0.78rem; display: block;">Dimensi Ukuran:</span>
              <strong style="color: var(--ocean-navy);">{{ $product->dimensions }}</strong>
            </div>
          @endif

          <div>
            <span style="color: var(--text-muted); font-size: 0.78rem; display: block;">Berat Pengiriman:</span>
            <strong style="color: var(--ocean-navy);">{{ $product->weight_grams ?: 120 }} Gram</strong>
          </div>
        </div>

        @if($product->collectors_items && count($product->collectors_items) > 0)
          <div style="margin-top: 14px; padding-top: 12px; border-top: 1px dashed rgba(198, 161, 107, 0.4);">
            <span style="color: var(--text-muted); font-size: 0.78rem; display: block; margin-bottom: 6px;">Kelengkapan Kemasan / Isi Paket:</span>
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 4px;">
              @foreach($product->collectors_items as $item)
                <li style="font-size: 0.85rem; color: var(--ocean-navy); display: flex; align-items: center; gap: 8px;">
                  <i class="fa-solid fa-check" style="color: var(--champagne-gold); font-size: 0.75rem;"></i> {{ $item }}
                </li>
              @endforeach
            </ul>
          </div>
        @endif
      </div>

      <!-- Stock Status -->
      @if($product->is_preorder)
        <div style="margin-bottom: 24px;">
          <span style="color: #92400E; background: #FEF3C7; padding: 8px 16px; border-radius: 6px; font-weight: 700; font-size: 0.84rem; display: inline-flex; align-items: center; gap: 8px; border: 1.5px solid #FDE68A;">
            <i class="fa-solid fa-clock-rotate-left" style="color: #D97706;"></i> SISTEM PRE-ORDER (Estimasi Pengiriman {{ $product->preorder_estimate }})
          </span>
        </div>
      @else
        <div style="margin-bottom: 24px; font-size: 0.88rem; color: #15803D;">
          <i class="fa-solid fa-circle-check"></i> Stok Tersedia: <strong>{{ $product->stock }} buah</strong> siap dikirim
        </div>
      @endif

      <!-- Add to Cart Form -->
      @if((int) $product->price > 0 && ($product->is_preorder || (int) $product->stock > 0))
        <form action="{{ route('cart.add') }}" method="POST" style="background: var(--white); padding: 24px; border-radius: var(--radius-md); border: 1px solid var(--soft-beige);">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">
          <div style="display: flex; gap: 16px;">
            <input type="number" name="quantity" value="1" min="1" max="{{ max(1, (int) $product->stock) }}" style="width: 70px; text-align: center; border: 1px solid var(--soft-beige); border-radius: var(--radius-sm); font-size: 1rem; font-weight: 600;">
            <button type="submit" class="btn btn-gold" style="flex: 1; padding: 14px 24px; font-weight: 700;">
              <i class="fa-solid fa-cart-shopping"></i> TAMBAH KE KERANJANG
            </button>
          </div>
          @include('partials.payment_shipping_trust', ['isDigitalOnly' => false])
        </form>
      @else
        <div style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 18px 22px; border-radius: var(--radius-md); font-weight: 600; font-size: 0.9rem;">
          <i class="fa-solid fa-circle-info"></i> {{ (int) $product->price <= 0 ? 'Produk ini belum memiliki harga aktif dan belum dapat dibeli saat ini.' : 'Maaf, stok merchandise ini sedang habis.' }}
        </div>
      @endif

    </div>
  </div>

  <!-- Customer Reviews Section (Verified Buyers Only) -->
  <x-product_reviews 
    :product="$product" 
    :reviews="$reviews" 
    :avgRating="$avgRating" 
    :totalReviews="$totalReviews" 
    :starBreakdown="$starBreakdown" 
    :userCanReview="$userCanReview" 
    :userExistingReview="$userExistingReview" 
  />
</div>
@endsection
