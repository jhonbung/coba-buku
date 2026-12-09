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
        <div class="product-card" style="background: var(--white); display: flex; flex-direction: column; min-width: 0;">
          <a href="{{ route('bundles.show', $bundle->slug) }}" class="card-image-wrap" style="aspect-ratio: 4/5; background: #FAF7F2; border: 1px solid #EFE5D5; display: block; margin-bottom: 14px;">
            <img src="{{ asset($bundle->cover_image) }}" alt="{{ $bundle->title }}" style="width: 100%; height: 100%; object-fit: contain;">
          </a>

          <div class="card-details" style="display: flex; flex-direction: column; flex: 1; min-width: 0;">
            <!-- Badge Meta Bar (Tidak Menutupi Cover) -->
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px; flex-wrap: wrap; margin-bottom: 10px;">
              <span style="background: #172B49; color: #EBD4B2; padding: 4px 10px; border-radius: 5px; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.4px; text-transform: uppercase; display: inline-flex; align-items: center; gap: 5px;">
                <i class="fa-solid fa-gift"></i> {{ $itemsList->count() > 0 ? $itemsList->count() . ' Produk dalam Paket' : 'Paket Bundle' }}
              </span>
              @if($savingsPercent > 0)
                <span style="background: #FFE4E6; color: #BE123C; border: 1px solid #FECDD3; padding: 3px 9px; border-radius: 5px; font-size: 0.68rem; font-weight: 800; letter-spacing: 0.4px;">
                  HEMAT {{ $savingsPercent }}%
                </span>
              @endif
            </div>

            <span class="product-series" style="margin-bottom: 4px;">{{ $bundle->series_name ?: 'OFFICIAL BUNDLE' }}</span>
            <h3 class="product-title" style="font-size: 1.2rem; line-height: 1.3; margin-bottom: 8px;">
              <a href="{{ route('bundles.show', $bundle->slug) }}" style="color: inherit; text-decoration: none;">{{ $bundle->title }}</a>
            </h3>

            @if($bundle->synopsis)
              <p style="font-size: 0.83rem; color: var(--text-muted); margin-bottom: 12px; line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                {{ $bundle->synopsis }}
              </p>
            @endif

            @if($itemsList->count() > 0)
              <div style="background: #FAF8F5; border: 1px solid var(--soft-beige); border-radius: 8px; padding: 10px 12px; margin-bottom: 14px; min-width: 0;">
                <div style="font-size: 0.69rem; text-transform: uppercase; font-weight: 700; color: var(--ocean-navy); letter-spacing: 0.6px; margin-bottom: 7px; display: flex; align-items: center; gap: 6px;">
                  <i class="fa-solid fa-layer-group" style="color: var(--champagne-gold);"></i> Isi Paket Bundle:
                </div>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px; min-width: 0;">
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
                      <li style="font-size: 0.77rem; color: var(--ocean-navy); display: flex; align-items: center; gap: 6px; min-width: 0;">
                        <span style="background: {{ $catLabel[1] }}; color: {{ $catLabel[2] }}; font-size: 0.63rem; font-weight: 700; padding: 2px 6px; border-radius: 4px; flex-shrink: 0;">{{ $catLabel[0] }}</span>
                        <span style="flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $bItem->quantity }}× {{ $bItem->product->title }}</span>
                      </li>
                    @endif
                  @endforeach
                  @if($itemsList->count() > 4)
                    <li style="font-size: 0.72rem; color: var(--champagne-gold); font-weight: 600;">+ {{ $itemsList->count() - 4 }} produk lainnya...</li>
                  @endif
                </ul>
              </div>
            @endif

            <div style="margin-top: auto; padding-top: 8px; border-top: 1px dashed #ECE4D8;">
              <div style="font-size: 0.78rem; color: {{ $bundle->stock > 0 ? '#15803D' : '#DC2626' }}; margin-bottom: 8px; font-weight: 600;">
                @if($bundle->stock > 0)
                  <i class="fa-solid fa-check"></i> Stok Paket Tersedia ({{ $bundle->stock }} paket)
                @else
                  <i class="fa-solid fa-circle-xmark"></i> Stok Habis
                @endif
              </div>

              <div class="product-price-row" style="margin-top: 0; margin-bottom: 12px;">
                <span class="price-current">{{ $bundle->display_price_label }}</span>
                @if($normalTotal > $bundle->price)
                  <span class="price-original">Rp {{ number_format($normalTotal, 0, ',', '.') }}</span>
                @endif
              </div>

              <div class="card-actions">
                <a href="{{ route('bundles.show', $bundle->slug) }}" class="btn-card btn-card-primary">
                  Lihat Isi Paket
                </a>
                @if((int) $bundle->price > 0 && ($bundle->is_preorder || (int) $bundle->stock > 0))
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
