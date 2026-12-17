@extends('layouts.app')

@section('title', ($q ? 'Pencarian: ' . $q : 'Cari Koleksi') . ' — BIANCA VEANA')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-magnifying-glass"></i> PENCARIAN KATALOG</span>
    <h1 class="page-banner-title">CARI KOLEKSI BIANCA VEANA @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <form action="{{ route('search.global') }}" method="GET" style="display: flex; gap: 10px; max-width: 560px; margin: 18px auto 0; flex-wrap: wrap;">
      <input type="text" name="q" value="{{ $q }}" placeholder="Ketik judul buku, seri, e-book, atau merchandise..." style="flex: 1; min-width: 220px; padding: 12px 16px; border: 1.5px solid var(--champagne-gold); border-radius: 6px; font-size: 0.92rem; background: #FFFFFF; color: var(--ocean-navy);">
      <button type="submit" class="btn btn-gold" style="padding: 12px 24px; font-weight: 700;">
        <i class="fa-solid fa-magnifying-glass"></i> Cari
      </button>
    </form>
  </div>
</div>

<div class="container" style="padding: 46px 24px 80px;">
  @if($q !== '')
    <p style="color: var(--text-muted); margin-bottom: 24px; font-size: 0.92rem;">
      Menampilkan <strong>{{ $products->count() }}</strong> hasil untuk kata kunci "<strong>{{ $q }}</strong>".
    </p>
  @endif

  @if($products->count() > 0)
    <div class="merchandise-grid">
      @foreach($products as $item)
        @php
          $detailUrl = match($item->category) {
            'novel' => route('novels.show', $item->slug),
            'ebook' => route('ebooks.show', $item->parent ? $item->parent->slug : $item->slug),
            'bundle' => route('bundles.show', $item->slug),
            default => route('merchandise.show', $item->slug),
          };
          $catLabel = match($item->category) {
            'novel' => 'Novel Cetak',
            'ebook' => 'E-Book',
            'bundle' => 'Paket Bundle',
            default => 'Merchandise',
          };
        @endphp
        <div class="product-card" style="background: var(--white);">
          <div class="card-image-wrap" style="aspect-ratio: 4/5;">
            <img src="{{ asset($item->display_cover) }}" alt="{{ $item->title }}" loading="lazy">
            <div class="card-badge-bar">
              <span class="badge-series">{{ $catLabel }}</span>
              @if($item->is_preorder)
                <span class="badge-preorder" title="Estimasi Pengiriman {{ $item->preorder_estimate }}">{{ $item->preorder_badge_label }}</span>
              @endif
            </div>
          </div>
          <div class="card-details">
            <span class="product-series">{{ $item->series_name }}</span>
            <h3 class="product-title">{{ $item->title }}</h3>
            <p style="font-size: 0.82rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 12px;">
              {{ Str::limit($item->synopsis, 90) }}
            </p>
            <div class="product-price-row">
              <span class="price-current">{{ $item->display_price_label }}</span>
            </div>
            <div class="card-actions" style="margin-top: auto;">
              <a href="{{ $detailUrl }}" class="btn-card btn-card-primary">Lihat Produk</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="bv-royal-panel" style="padding: 50px 24px; text-align: center; max-width: 600px; margin: 0 auto;">
      <i class="fa-solid fa-book-open" style="font-size: 2.6rem; color: var(--champagne-gold); margin-bottom: 14px;"></i>
      <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin-bottom: 8px;">Produk Tidak Ditemukan</h2>
      <p style="color: var(--text-muted); margin-bottom: 22px; font-size: 0.92rem;">
        Coba kata kunci lain atau jelajahi katalog utama kami di bawah ini.
      </p>
      <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('novels.index') }}" class="btn btn-gold">Katalog Novel</a>
        <a href="{{ route('ebooks.index') }}" class="btn btn-outline-gold">Katalog E-Book</a>
      </div>
    </div>
  @endif
</div>
@endsection
