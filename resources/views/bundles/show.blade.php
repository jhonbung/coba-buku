@extends('layouts.app')

@section('title', $bundle->title . ' — Paket Bundle Resmi Bianca Veana')

@section('content')
@php
  $itemsList = $bundle->bundleItems ?? collect();
  $normalTotal = $bundle->bundle_normal_total;
  $savingsAmount = max(0, $normalTotal - $bundle->price);
  $savingsPercent = ($normalTotal > $bundle->price && $normalTotal > 0)
    ? round(($savingsAmount / $normalTotal) * 100)
    : 0;
  $hasPhysical = $bundle->hasPhysicalContent();
  $hasEbook = $bundle->getBundleEbooks()->count() > 0;
@endphp

<!-- Breadcrumbs -->
<div style="background: var(--ivory); padding: 14px 0; border-bottom: 1px solid var(--soft-beige); font-size: 0.82rem;">
  <div class="container">
    <a href="{{ route('home') }}" style="color: var(--text-muted);">Home</a>
    <span style="margin: 0 8px; color: var(--champagne-gold);">/</span>
    <a href="{{ route('bundles.index') }}" style="color: var(--text-muted);">Paket Bundle</a>
    <span style="margin: 0 8px; color: var(--champagne-gold);">/</span>
    <span style="color: var(--ocean-navy); font-weight: 600;">{{ $bundle->title }}</span>
  </div>
</div>

<div class="container" style="padding: 60px 24px;">
  <div class="product-detail-layout">

    <!-- LEFT: MULTI-IMAGE BUNDLE GALLERY -->
    <div class="product-detail-sticky">
      <div style="background: var(--ocean-navy-deep); padding: 24px; border-radius: var(--radius-md); border: 2px solid var(--champagne-gold); box-shadow: var(--shadow-lg); text-align: center; position: relative;">
        <img id="mainBundleImage" src="{{ asset($bundle->cover_image) }}" alt="{{ $bundle->title }}" style="max-height: 480px; max-width: 100%; margin: 0 auto; border-radius: var(--radius-sm); box-shadow: 0 10px 25px rgba(0,0,0,0.4); display: block; transition: opacity 0.25s ease;">
        @if($savingsPercent > 0)
          <span style="position: absolute; top: 18px; right: 18px; background: #E11D48; color: #FFFFFF; padding: 6px 14px; border-radius: 6px; font-size: 0.8rem; font-weight: 800; letter-spacing: 0.5px;">
            HEMAT {{ $savingsPercent }}%
          </span>
        @endif
      </div>

      @php $allImages = $bundle->all_images; @endphp
      @if(count($allImages) > 1)
        <div style="display: flex; gap: 12px; margin-top: 14px; justify-content: center; align-items: center; flex-wrap: wrap;">
          @foreach($allImages as $idx => $img)
            @php
              $label = $idx === 0 ? 'Foto Paket' : ($idx === 1 ? 'Isi Paket' : 'Kemasan Box');
            @endphp
            <button type="button" class="bundle-thumb-btn {{ $idx === 0 ? 'active' : '' }}" onclick="changeBundleImage('{{ asset($img) }}', this)" style="border: 2px solid {{ $idx === 0 ? 'var(--champagne-gold)' : 'var(--soft-beige)' }}; border-radius: 6px; padding: 3px; background: #FFFFFF; cursor: pointer; transition: all 0.2s ease; width: 76px; height: 96px; overflow: hidden; display: flex; flex-direction: column; align-items: center; justify-content: space-between; box-shadow: {{ $idx === 0 ? '0 0 10px rgba(198, 161, 107, 0.4)' : 'none' }};">
              <img src="{{ asset($img) }}" alt="{{ $label }}" style="width: 100%; height: 72px; object-fit: contain; border-radius: 3px;">
              <span style="font-size: 0.6rem; font-weight: 700; color: var(--ocean-navy); letter-spacing: 0.5px; white-space: nowrap;">{{ $label }}</span>
            </button>
          @endforeach
        </div>
      @endif

      <div style="display: flex; gap: 12px; margin-top: 20px; justify-content: center; flex-wrap: wrap;">
        <span style="font-size: 0.74rem; letter-spacing: 1px; text-transform: uppercase; color: var(--ocean-navy); background: var(--ivory); padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid var(--soft-beige); font-weight: 600;">
          <i class="fa-solid fa-boxes-packing" style="color: var(--champagne-gold);"></i> {{ $itemsList->count() }} Produk Resmi
        </span>
        @if($hasPhysical)
          <span style="font-size: 0.74rem; letter-spacing: 1px; text-transform: uppercase; color: #4338CA; background: #EEF2FF; padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid #C7D2FE; font-weight: 600;">
            <i class="fa-solid fa-truck-fast"></i> Kirim dari Cinere, Depok
          </span>
        @endif
        @if($hasEbook)
          <span style="font-size: 0.74rem; letter-spacing: 1px; text-transform: uppercase; color: #047857; background: #ECFDF5; padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid #A7F3D0; font-weight: 600;">
            <i class="fa-solid fa-bolt"></i> Termasuk Akses E-Book Instan
          </span>
        @endif
      </div>
    </div>

    <!-- RIGHT: BUNDLE DETAILS, ITEMS INCLUDED & ADD TO CART -->
    <div>
      <span style="font-size: 0.8rem; letter-spacing: 3px; color: var(--champagne-gold); text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 8px;">
        {{ $bundle->series_name ?: 'BIANCA VEANA OFFICIAL BUNDLE' }}
      </span>

      <h1 class="product-detail-title">
        {{ $bundle->title }}
      </h1>

      @if($bundle->subtitle)
        <div style="font-size: 1rem; color: var(--champagne-gold); font-weight: 600; margin-bottom: 12px;">
          {{ $bundle->subtitle }}
        </div>
      @endif

      <!-- Rating Snippet -->
      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 22px; flex-wrap: wrap;">
        <a href="#reviews-section" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; background: #FFFBEB; border: 1px solid #FDE68A; padding: 4px 12px; border-radius: 999px;">
          <span style="color: #F59E0B; font-size: 0.88rem; font-weight: 700;"><i class="fa-solid fa-star"></i> {{ number_format($avgRating, 1) }}</span>
          <span style="color: #92400E; font-size: 0.78rem; font-weight: 600;">({{ $totalReviews }} Ulasan)</span>
        </a>
        @if($bundle->is_preorder)
          <span style="background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; padding: 4px 12px; border-radius: 999px; font-size: 0.76rem; font-weight: 700;">
            <i class="fa-solid fa-clock-rotate-left"></i> PRE-ORDER (45 - 60 Hari)
          </span>
        @endif
      </div>

      <!-- Price Box -->
      <div style="background: var(--white); padding: 20px 28px; border-radius: var(--radius-md); border: 1px solid var(--soft-beige); margin-bottom: 24px;">
        <div style="display: flex; align-items: baseline; gap: 16px; flex-wrap: wrap;">
          <span class="product-price-amount">
            {{ $bundle->formatted_price }}
          </span>
          @if($normalTotal > $bundle->price)
            <span style="font-size: 1.15rem; color: #9AA5B8; text-decoration: line-through;">
              Rp {{ number_format($normalTotal, 0, ',', '.') }}
            </span>
            <span style="background: #FFE4E6; color: #E11D48; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 700;">
              HEMAT Rp {{ number_format($savingsAmount, 0, ',', '.') }} ({{ $savingsPercent }}%)
            </span>
          @endif
        </div>
      </div>

      <!-- Included Products List -->
      @if($itemsList->count() > 0)
        <div style="background: #FAF8F5; border: 1.5px solid var(--champagne-gold); border-radius: var(--radius-md); padding: 22px 24px; margin-bottom: 24px;">
          <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ocean-navy); margin: 0 0 14px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-boxes-stacked" style="color: var(--champagne-gold);"></i> Isi Produk dalam Paket Ini ({{ $itemsList->count() }} Item):
          </h3>

          <div style="display: flex; flex-direction: column; gap: 10px;">
            @foreach($itemsList as $bItem)
              @php $sub = $bItem->product; @endphp
              @if($sub)
                @php
                  $badgeStyle = match($sub->category) {
                    'novel' => ['Buku Cetak', '#EFF6FF', '#1D4ED8', 'fa-book-open'],
                    'ebook' => ['E-Book Digital', '#ECFDF5', '#047857', 'fa-tablet-screen-button'],
                    'merchandise' => ['Merchandise', '#FAF5FF', '#7E22CE', 'fa-gem'],
                    default => ['Produk', '#F1F5F9', '#334155', 'fa-box'],
                  };
                  $itemUrl = match($sub->category) {
                    'novel' => route('novels.show', $sub->slug),
                    'ebook' => route('ebooks.show', $sub->parent ? $sub->parent->slug : $sub->slug),
                    'merchandise' => route('merchandise.show', $sub->slug),
                    default => '#',
                  };
                @endphp
                <div style="background: #FFFFFF; border: 1px solid var(--soft-beige); border-radius: 8px; padding: 12px 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                  <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                    <img src="{{ asset($sub->cover_image) }}" alt="{{ $sub->title }}" style="width: 44px; height: 58px; object-fit: cover; border-radius: 4px; border: 1px solid var(--soft-beige); flex-shrink: 0;">
                    <div style="min-width: 0;">
                      <span style="display: inline-flex; align-items: center; gap: 4px; background: {{ $badgeStyle[1] }}; color: {{ $badgeStyle[2] }}; font-size: 0.66rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; text-transform: uppercase; margin-bottom: 4px;">
                        <i class="fa-solid {{ $badgeStyle[3] }}"></i> {{ $badgeStyle[0] }}
                      </span>
                      <a href="{{ $itemUrl }}" style="display: block; font-weight: 700; color: var(--ocean-navy); font-size: 0.92rem; text-decoration: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        {{ $bItem->quantity }}× {{ $sub->title }}
                      </a>
                      <span style="font-size: 0.74rem; color: var(--text-muted);">
                        Nilai satuan: Rp {{ number_format($sub->price * $bItem->quantity, 0, ',', '.') }}
                      </span>
                    </div>
                  </div>
                  <a href="{{ $itemUrl }}" style="font-size: 0.76rem; color: var(--champagne-gold); font-weight: 700; white-space: nowrap; text-decoration: none;">
                    Lihat <i class="fa-solid fa-arrow-right"></i>
                  </a>
                </div>
              @endif
            @endforeach
          </div>

          @if($hasPhysical)
            <div style="margin-top: 12px; padding-top: 10px; border-top: 1px dashed rgba(198, 161, 107, 0.45); display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--ocean-navy);">
              <span>Berat Total Paket Pengiriman:</span>
              <strong>{{ number_format($bundle->weight_grams ?: 300) }} Gram</strong>
            </div>
          @else
            <div style="margin-top: 12px; padding-top: 10px; border-top: 1px dashed rgba(198, 161, 107, 0.45); font-size: 0.82rem; color: #047857; font-weight: 600;">
              <i class="fa-solid fa-bolt"></i> Paket 100% Digital — Bebas Ongkos Kirim (Rp 0)
            </div>
          @endif
        </div>
      @endif

      <!-- Description -->
      @if($bundle->synopsis)
        <div style="margin-bottom: 24px;">
          <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ocean-navy); margin-bottom: 10px;">Deskripsi Paket Bundle</h3>
          <div style="font-size: 0.95rem; line-height: 1.8; color: var(--text-dark); background: var(--white); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--soft-beige);">
            {!! nl2br(e($bundle->synopsis)) !!}
          </div>
        </div>
      @endif

      <!-- Collector Bonus Items -->
      @if($bundle->collectors_items && count($bundle->collectors_items) > 0)
        <div style="background: #FAF8F5; border: 1px solid var(--soft-beige); border-radius: var(--radius-md); padding: 18px 22px; margin-bottom: 24px;">
          <h4 style="font-family: var(--font-serif); font-size: 1.05rem; color: var(--ocean-navy); margin: 0 0 10px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-sparkles" style="color: var(--champagne-gold);"></i> Bonus & Kelengkapan Tambahan:
          </h4>
          <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
            @foreach($bundle->collectors_items as $cItem)
              <li style="font-size: 0.86rem; color: var(--ocean-navy); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-check" style="color: var(--champagne-gold); font-size: 0.75rem;"></i> {{ $cItem }}
              </li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Stock Status & Add to Cart -->
      <div style="margin-bottom: 20px; font-size: 0.88rem; color: {{ $bundle->stock > 0 ? '#15803D' : '#DC2626' }}; font-weight: 600;">
        @if($bundle->stock > 0)
          <i class="fa-solid fa-circle-check"></i> Stok Tersedia: <strong>{{ $bundle->stock }} paket</strong> siap diproses
        @else
          <i class="fa-solid fa-circle-xmark"></i> Stok paket sedang habis
        @endif
      </div>

      @if($bundle->stock > 0)
        <form action="{{ route('cart.add') }}" method="POST" style="background: var(--white); padding: 24px; border-radius: var(--radius-md); border: 1px solid var(--soft-beige);">
          @csrf
          <input type="hidden" name="product_id" value="{{ $bundle->id }}">
          <div style="display: flex; gap: 16px;">
            <input type="number" name="quantity" value="1" min="1" max="{{ $bundle->stock }}" style="width: 70px; text-align: center; border: 1px solid var(--soft-beige); border-radius: var(--radius-sm); font-size: 1rem; font-weight: 600;">
            <button type="submit" class="btn btn-gold" style="flex: 1; padding: 14px 24px; font-weight: 700;">
              <i class="fa-solid fa-cart-shopping"></i> BELI PAKET BUNDLE INI
            </button>
          </div>
        </form>
      @endif
    </div>
  </div>

  <!-- Related Bundles -->
  @if($relatedBundles->count() > 0)
    <div style="margin-top: 64px; padding-top: 40px; border-top: 1px solid var(--soft-beige);">
      <h3 style="font-family: var(--font-serif); font-size: 1.6rem; color: var(--ocean-navy); margin-bottom: 24px; text-align: center;">
        Paket Bundle Lainnya
      </h3>
      <div class="merchandise-grid">
        @foreach($relatedBundles as $rel)
          <div class="product-card" style="background: var(--white);">
            <div class="card-image-wrap" style="aspect-ratio: 1/1;">
              <img src="{{ asset($rel->cover_image) }}" alt="{{ $rel->title }}">
              <span class="badge-series">BUNDLE</span>
            </div>
            <div class="card-details">
              <span class="product-series">{{ $rel->series_name ?: 'OFFICIAL BUNDLE' }}</span>
              <h3 class="product-title">{{ $rel->title }}</h3>
              <div class="product-price-row">
                <span class="price-current">{{ $rel->formatted_price }}</span>
              </div>
              <div class="card-actions">
                <a href="{{ route('bundles.show', $rel->slug) }}" class="btn-card btn-card-primary">Lihat Isi Paket</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <!-- Customer Reviews Section -->
  <x-product_reviews
    :product="$bundle"
    :reviews="$reviews"
    :avgRating="$avgRating"
    :totalReviews="$totalReviews"
    :starBreakdown="$starBreakdown"
    :userCanReview="$userCanReview"
    :userExistingReview="$userExistingReview"
  />
</div>
@endsection

@push('scripts')
<script>
  function changeBundleImage(src, btn) {
    const mainImg = document.getElementById('mainBundleImage');
    if (!mainImg) return;
    mainImg.style.opacity = '0.3';
    setTimeout(() => {
      mainImg.src = src;
      mainImg.style.opacity = '1';
    }, 150);

    document.querySelectorAll('.bundle-thumb-btn').forEach(b => {
      b.style.borderColor = 'var(--soft-beige)';
      b.style.boxShadow = 'none';
      b.classList.remove('active');
    });

    btn.style.borderColor = 'var(--champagne-gold)';
    btn.style.boxShadow = '0 0 10px rgba(198, 161, 107, 0.4)';
    btn.classList.add('active');
  }
</script>
@endpush
