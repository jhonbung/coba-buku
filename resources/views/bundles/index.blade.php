@extends('layouts.app')

@section('title', 'Paket Bundle Spesial — BIANCA VEANA')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container text-center" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-boxes-packing"></i> CURATED COLLECTOR PACKAGES</span>
    <h1 class="page-banner-title">PAKET BUNDLE BIANCA VEANA @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 680px; margin: 0 auto;">
      Kombinasi lengkap novel cetak, e-book digital, dan merchandise eksklusif dalam satu paket hemat resmi The Seven Notonegoro & Bianca Veana Universe.
    </p>
  </div>
</div>

<div class="container" style="padding: 50px 24px;">
  @if($bundles->count() > 0)
    <div class="novel-group-container">
      @include('partials.royal_ornament', ['variant' => 'card'])
      <div class="merchandise-grid">
      @foreach($bundles as $bundle)
        @php
          $normalTotal = $bundle->bundle_normal_total;
          $savingsPercent = ($normalTotal > $bundle->price && $normalTotal > 0)
            ? round((($normalTotal - $bundle->price) / $normalTotal) * 100)
            : 0;
          $itemsList = $bundle->bundleItems ?? collect();
        @endphp
        <div class="product-card" style="background: var(--white); display: flex; flex-direction: column;">
          <div class="card-image-wrap" style="aspect-ratio: 1/1;">
            <img src="{{ asset($bundle->cover_image) }}" alt="{{ $bundle->title }}">
            <span class="badge-series">
              <i class="fa-solid fa-gift"></i> {{ $itemsList->count() > 0 ? $itemsList->count() . ' Produk dalam Paket' : ($bundle->series_name ?: 'Paket Bundle') }}
            </span>
            @if($savingsPercent > 0)
              <span style="position: absolute; top: 12px; right: 12px; background: #E11D48; color: #FFFFFF; padding: 4px 10px; border-radius: 4px; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(225, 29, 72, 0.35);">
                HEMAT {{ $savingsPercent }}%
              </span>
            @endif
          </div>

          <div class="card-details" style="display: flex; flex-direction: column; flex: 1;">
            <span class="product-series">{{ $bundle->series_name ?: 'OFFICIAL BUNDLE' }}</span>
            <h3 class="product-title">{{ $bundle->title }}</h3>

            @if($bundle->synopsis)
              <p style="font-size: 0.84rem; color: var(--text-muted); margin-bottom: 12px; line-height: 1.55;">
                {{ Str::limit($bundle->synopsis, 110) }}
              </p>
            @endif

            @if($itemsList->count() > 0)
              <div style="background: #FAF8F5; border: 1px solid var(--soft-beige); border-radius: 6px; padding: 10px 12px; margin-bottom: 14px;">
                <div style="font-size: 0.7rem; text-transform: uppercase; font-weight: 700; color: var(--ocean-navy); letter-spacing: 0.6px; margin-bottom: 6px;">
                  <i class="fa-solid fa-layer-group" style="color: var(--champagne-gold);"></i> Isi Paket Bundle:
                </div>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 5px;">
                  @foreach($itemsList->take(4) as $bItem)
                    @if($bItem->product)
                      @php
                        $catLabel = match($bItem->product->category) {
                          'novel' => ['Buku', '#EFF6FF', '#1D4ED8'],
                          'ebook' => ['E-Book', '#ECFDF5', '#047857'],
                          'merchandise' => ['Merch', '#FAF5FF', '#7E22CE'],
                          default => ['Item', '#F1F5F9', '#334155'],
                        };
                      @endphp
                      <li style="font-size: 0.78rem; color: var(--ocean-navy); display: flex; align-items: center; gap: 6px;">
                        <span style="background: {{ $catLabel[1] }}; color: {{ $catLabel[2] }}; font-size: 0.64rem; font-weight: 700; padding: 1px 6px; border-radius: 3px; flex-shrink: 0;">{{ $catLabel[0] }}</span>
                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $bItem->quantity }}× {{ $bItem->product->title }}</span>
                      </li>
                    @endif
                  @endforeach
                  @if($itemsList->count() > 4)
                    <li style="font-size: 0.72rem; color: var(--champagne-gold); font-weight: 600;">+ {{ $itemsList->count() - 4 }} produk lainnya...</li>
                  @endif
                </ul>
              </div>
            @endif

            <div style="margin-top: auto;">
              <div style="font-size: 0.8rem; color: {{ $bundle->stock > 0 ? '#15803D' : '#DC2626' }}; margin-bottom: 10px; font-weight: 600;">
                @if($bundle->stock > 0)
                  <i class="fa-solid fa-check"></i> Stok Paket Tersedia ({{ $bundle->stock }} paket)
                @else
                  <i class="fa-solid fa-circle-xmark"></i> Stok Habis
                @endif
              </div>

              <div class="product-price-row">
                <span class="price-current">{{ $bundle->formatted_price }}</span>
                @if($normalTotal > $bundle->price)
                  <span class="price-old">Rp {{ number_format($normalTotal, 0, ',', '.') }}</span>
                @endif
              </div>

              <div class="card-actions">
                <a href="{{ route('bundles.show', $bundle->slug) }}" class="btn-card btn-card-primary">
                  Lihat Isi Paket
                </a>
                @if($bundle->stock > 0)
                  <form action="{{ route('cart.add') }}" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $bundle->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-wishlist" title="Tambah ke Keranjang">
                      <i class="fa-solid fa-cart-plus"></i>
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        </div>
      @endforeach
      </div>
    </div>
  @else
    <div class="bv-royal-panel" style="padding: 60px 24px; text-align: center; max-width: 620px; margin: 0 auto;">
      @include('partials.royal_ornament', ['variant' => 'card'])
      <div style="width: 68px; height: 68px; border-radius: 50%; background: var(--ivory); color: var(--champagne-gold); display: inline-flex; align-items: center; justify-content: center; font-size: 1.9rem; margin-bottom: 16px; border: 1px solid var(--soft-beige);">
        <i class="fa-solid fa-boxes-packing"></i>
      </div>
      <h3 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--ocean-navy); margin-bottom: 8px;">
        Paket Bundle Segera Hadir
      </h3>
      <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.65; margin-bottom: 24px;">
        Saat ini paket bundling kombinasi novel, e-book, dan merchandise sedang disiapkan. Anda tetap dapat melihat koleksi satuan kami di katalog.
      </p>
      <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('novels.index') }}" class="btn btn-gold">Lihat Novel Cetak</a>
        <a href="{{ route('merchandise.index') }}" class="btn btn-outline-gold" style="color: var(--ocean-navy); border-color: var(--champagne-gold);">Lihat Merchandise</a>
      </div>
    </div>
  @endif
</div>
@endsection
