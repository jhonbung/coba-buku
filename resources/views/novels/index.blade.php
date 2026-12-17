@extends('layouts.app')

@section('title', 'Katalog Novel Cetak Fisik — BIANCA VEANA')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container text-center" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-book"></i> OFFICIAL PHYSICAL NOVELS CATALOG</span>
    <h1 class="page-banner-title">KATALOG NOVEL CETAK FISIK @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 650px; margin: 0 auto; line-height: 1.8;">
      Jelajahi seluruh karya novel cetak fisik eksklusif Bianca Veana berdasarkan <strong>Seri & Semesta Cerita</strong>. Dikemas premium dengan kualitas cetak resmi dan bertandatangan asli penulis.
    </p>
  </div>
</div>

<div class="container" style="padding: 50px 24px;">
  <!-- Filter & Search Toolbar -->
  <div class="bv-royal-panel" style="padding: 22px 28px; margin-bottom: 40px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--soft-beige);">
      <!-- Series Group Tabs -->
      <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
        <span style="font-size: 0.78rem; font-weight: 700; color: var(--ocean-navy); text-transform: uppercase; margin-right: 4px; display: inline-flex; align-items: center; gap: 4px;">
          <img src="{{ asset('images/logo.png') }}" alt="BV" style="height: 14px; width: auto; object-fit: contain; vertical-align: middle;"> Seri:
        </span>
        <a href="{{ route('novels.index', array_merge(request()->except('category', 'page'))) }}" 
           class="btn {{ !request('category') ? 'btn-gold' : 'btn-outline-gold' }}" 
           style="padding: 6px 14px; font-size: 0.76rem; {{ request('category') ? 'color: var(--ocean-navy); border-color: var(--soft-beige);' : '' }}">
          Semua Seri (Tampilan Grup)
        </a>
        <a href="{{ route('novels.index', array_merge(request()->except('page'), ['category' => 'notonegoro'])) }}" 
           class="btn {{ request('category') === 'notonegoro' ? 'btn-gold' : 'btn-outline-gold' }}" 
           style="padding: 6px 14px; font-size: 0.76rem; {{ request('category') !== 'notonegoro' ? 'color: var(--ocean-navy); border-color: var(--soft-beige);' : '' }}">
          The Seven Notonegoro Series
        </a>
        <a href="{{ route('novels.index', array_merge(request()->except('page'), ['category' => 'standalone'])) }}" 
           class="btn {{ request('category') === 'standalone' ? 'btn-gold' : 'btn-outline-gold' }}" 
           style="padding: 6px 14px; font-size: 0.76rem; {{ request('category') !== 'standalone' ? 'color: var(--ocean-navy); border-color: var(--soft-beige);' : '' }}">
          Standalone Novels
        </a>
        <a href="{{ route('novels.index', array_merge(request()->except('page'), ['category' => 'limited'])) }}" 
           class="btn {{ request('category') === 'limited' ? 'btn-gold' : 'btn-outline-gold' }}" 
           style="padding: 6px 14px; font-size: 0.76rem; {{ request('category') !== 'limited' ? 'color: var(--ocean-navy); border-color: var(--soft-beige);' : '' }}">
          Limited Edition Boxset
        </a>
      </div>

      <div style="font-size: 0.8rem; color: var(--ocean-navy); font-weight: 600; display: flex; align-items: center; gap: 6px;">
        <i class="fa-solid fa-box-archive" style="color: var(--champagne-gold);"></i> Edisi Fisik & Kolektor
      </div>
    </div>

    <!-- Search & Sort Row -->
    <form action="{{ route('novels.index') }}" method="GET" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
      @if(request('category'))
        <input type="hidden" name="category" value="{{ request('category') }}">
      @endif

      <div style="position: relative; flex: 1; max-width: 420px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul novel fisik, seri, atau tokoh..." style="width: 100%; padding: 10px 16px 10px 38px; border: 1px solid var(--soft-beige); border-radius: var(--radius-sm); font-size: 0.85rem;">
        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 12px; color: #8E9BAE; font-size: 0.85rem;"></i>
      </div>

      <div style="display: flex; gap: 10px; align-items: center;">
        <select name="sort" onchange="this.form.submit()" style="padding: 10px 14px; border: 1px solid var(--soft-beige); border-radius: var(--radius-sm); font-size: 0.85rem; background: var(--white); color: var(--text-dark);">
          <option value="">Urutkan: Sesuai Urutan Seri</option>
          <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga: Termurah</option>
          <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga: Tertinggi</option>
        </select>
        @if(request('search') || request('category') || request('sort'))
          <a href="{{ route('novels.index') }}" style="font-size: 0.8rem; color: #B91C1C; text-decoration: underline;">
            <i class="fa-solid fa-rotate-left"></i> Reset Filter
          </a>
        @endif
      </div>
    </form>
  </div>

  @if($isGroupedView)
    <!-- =========================================================================
         GROUPED BY SERIES DISPLAY (Default View: Structured & Grouped)
         ========================================================================= -->

    <!-- GROUP 1: THE SEVEN NOTONEGORO SERIES -->
    @if(isset($notonegoroNovels) && $notonegoroNovels->count() > 0)
      <div class="novel-group-container">
        @include('partials.royal_ornament', ['variant' => 'card'])
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
          <div>
            <span style="background: linear-gradient(135deg, #172B49, #203A5E); color: var(--champagne-gold); padding: 4px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px;">
              <img src="{{ asset('images/logo.png') }}" alt="BV" style="height: 15px; width: auto; object-fit: contain; vertical-align: middle;"> SERIAL UTAMA TRAH NOTONEGORO (KRONOLOGIS SERI 1 – 7)
            </span>
            <h2 style="font-family: var(--font-serif); font-size: 2.1rem; color: var(--ocean-navy); margin: 10px 0 6px; display: flex; align-items: center; flex-wrap: wrap;">
              The Seven Notonegoro Series @include('partials.royal_ornament', ['variant' => 'flourish'])
            </h2>
            <p style="color: var(--text-muted); font-size: 0.92rem; margin: 0; max-width: 720px; line-height: 1.6;">
              Kisah kemegahan dinasti, intrik kekuasaan, dan pengorbanan cinta sejati tujuh keturunan trah Notonegoro. Tersedia dalam edisi buku cetak fisik resmi ber-ISBN.
            </p>
          </div>
          <span style="font-size: 0.82rem; background: var(--ivory); color: var(--ocean-navy); padding: 8px 14px; border-radius: 6px; border: 1px solid var(--soft-beige); font-weight: 600;">
            <i class="fa-solid fa-layer-group" style="color: var(--champagne-gold);"></i> {{ $notonegoroNovels->count() }} Koleksi Tersedia
          </span>
        </div>

        <div class="novel-slider-container">
          <button type="button" class="slider-arrow-btn prev" onclick="slideNovelTrack('track-notonegoro', -1)" aria-label="Geser ke kiri" title="Buku Sebelumnya">
            <i class="fa-solid fa-chevron-left"></i>
          </button>

          <div class="novel-slider-track" id="track-notonegoro">
            @foreach($notonegoroNovels as $book)
              <div class="product-card novel-slide-card" style="border: 1px solid var(--soft-beige); display: flex; flex-direction: column; justify-content: space-between;">
                <div class="card-image-wrap" style="aspect-ratio: 4/5;">
                  <img src="{{ asset($book->cover_image) }}" alt="Cover {{ $book->title }}" loading="lazy">
                  <div class="card-badge-bar">
                    <span class="badge-series" style="background: var(--ocean-navy); color: var(--champagne-gold); font-weight: 700;">
                      {{ $book->series_number ?? $book->subtitle }}
                    </span>
                    @if($book->is_preorder)
                      <span class="badge-preorder" style="background: #F59E0B; color: #0F172A; font-weight: 800; font-size: 0.65rem; padding: 4px 8px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.15);" title="Estimasi Pengiriman {{ $book->preorder_estimate }}">
                        <i class="fa-solid fa-clock"></i> {{ $book->preorder_badge_label }}
                      </span>
                    @endif
                  </div>
                </div>
                <div class="card-details" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                  <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                      <span class="product-series" style="font-size: 0.75rem; color: var(--champagne-gold); font-weight: 700;">
                        {{ $book->series_number }}
                      </span>
                      <span style="background: #ECFDF5; color: #065F46; padding: 2px 8px; border-radius: 3px; font-size: 0.68rem; font-weight: 700;">
                        <i class="fa-solid fa-book-open"></i> Novel Cetak Fisik
                      </span>
                    </div>
                    <h3 class="product-title" style="font-size: 1.05rem; line-height: 1.3;">{{ $book->title }}</h3>
                    <span class="product-author" style="font-size: 0.75rem;">Author {{ $book->author }}</span>
                    @if($book->is_preorder)
                      <div style="margin-top: 5px;">
                        <span style="background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; padding: 2px 7px; border-radius: 4px; font-size: 0.68rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                          <i class="fa-solid fa-clock-rotate-left"></i> Pre-Order: {{ $book->preorder_estimate }}
                        </span>
                      </div>
                    @endif
                  </div>

                  <div style="margin-top: 14px;">
                    @if($book->hasNovelSeries())
                      <div style="margin-bottom: 6px;">
                        <span style="font-size: 0.68rem; background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; padding: 2px 7px; border-radius: 4px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                          <i class="fa-solid fa-layer-group"></i> {{ $book->novelSeries->count() }} Pilihan Seri Tersedia
                        </span>
                      </div>
                    @endif
                    <div class="product-price-row">
                      <span class="price-current" style="font-size: 1.15rem;">{{ $book->display_price_label }}</span>
                      @if(!$book->hasNovelSeries() && $book->original_price)
                        <span class="price-original" style="font-size: 0.85rem;">{{ $book->formatted_original_price }}</span>
                      @endif
                    </div>
                    <div class="card-actions" style="margin-top: 10px;">
                      <a href="{{ route('novels.show', $book->slug) }}" class="btn-card btn-card-primary" style="flex: 1; text-align: center; padding: 10px 8px; font-size: 0.78rem;">
                        <i class="fa-solid fa-{{ $book->hasNovelSeries() ? 'layer-group' : 'eye' }}"></i> {{ $book->hasNovelSeries() ? 'Pilih Seri Novel' : 'Detail Novel' }}
                      </a>
                      @if(!$book->hasNovelSeries())
                        <form action="{{ route('cart.add') }}" method="POST" style="display: inline;">
                          @csrf
                          <input type="hidden" name="product_id" value="{{ $book->id }}">
                          <input type="hidden" name="quantity" value="1">
                          <button type="submit" class="btn-wishlist" title="Beli Buku Ini">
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

          <button type="button" class="slider-arrow-btn next" onclick="slideNovelTrack('track-notonegoro', 1)" aria-label="Geser ke kanan" title="Buku Berikutnya">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>
    @endif

    <!-- GROUP 2: STANDALONE NOVELS -->
    @if(isset($standaloneNovels) && $standaloneNovels->count() > 0)
      <div class="novel-group-container">
        @include('partials.royal_ornament', ['variant' => 'card'])
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
          <div>
            <span style="background: rgba(233, 211, 210, 0.55); color: var(--ocean-navy); padding: 5px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px; border: 1px solid rgba(216, 183, 126, 0.45);">
              <i class="fa-solid fa-bookmark" style="color: var(--champagne-gold);"></i> KARYA MANDIRI / CERITA TUNGGAL
            </span>
            <h2 style="font-family: var(--font-serif); font-size: 2.1rem; color: var(--ocean-navy); margin: 10px 0 6px; display: flex; align-items: center; flex-wrap: wrap;">
              Standalone Novels @include('partials.royal_ornament', ['variant' => 'flourish'])
            </h2>
            <p style="color: var(--text-muted); font-size: 0.92rem; margin: 0; max-width: 720px; line-height: 1.6;">
              Karya novel yang berdiri sendiri dan dapat dinikmati secara utuh tanpa terikat dengan rangkaian seri Notonegoro.
            </p>
          </div>
          <span style="font-size: 0.82rem; background: var(--ivory); color: var(--ocean-navy); padding: 8px 14px; border-radius: 6px; border: 1px solid var(--soft-beige); font-weight: 600;">
            {{ $standaloneNovels->count() }} Judul Standalone
          </span>
        </div>

        <div class="novel-slider-container">
          <button type="button" class="slider-arrow-btn prev" onclick="slideNovelTrack('track-standalone', -1)" aria-label="Geser ke kiri" title="Buku Sebelumnya">
            <i class="fa-solid fa-chevron-left"></i>
          </button>

          <div class="novel-slider-track" id="track-standalone">
            @foreach($standaloneNovels as $book)
              <div class="product-card novel-slide-card" style="border: 1px solid var(--soft-beige); display: flex; flex-direction: column; justify-content: space-between;">
                <div class="card-image-wrap" style="aspect-ratio: 4/5;">
                  <img src="{{ asset($book->cover_image) }}" alt="Cover {{ $book->title }}">
                  <span class="badge-series">STANDALONE NOVEL</span>
                </div>
                <div class="card-details" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                  <div>
                    <h3 class="product-title" style="font-size: 1.1rem; line-height: 1.3;">{{ $book->title }}</h3>
                    <span class="product-author" style="font-size: 0.75rem;">Author {{ $book->author }}</span>
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 6px; line-height: 1.5;">
                      {{ Str::limit($book->synopsis, 95) }}
                    </p>
                  </div>

                  <div style="margin-top: 14px;">
                    @if($book->hasNovelSeries())
                      <div style="margin-bottom: 6px;">
                        <span style="font-size: 0.68rem; background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; padding: 2px 7px; border-radius: 4px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                          <i class="fa-solid fa-layer-group"></i> {{ $book->novelSeries->count() }} Pilihan Seri Tersedia
                        </span>
                      </div>
                    @endif
                    <div class="product-price-row">
                      <span class="price-current" style="font-size: 1.15rem;">{{ $book->display_price_label }}</span>
                      @if(!$book->hasNovelSeries() && $book->original_price)
                        <span class="price-original" style="font-size: 0.85rem;">{{ $book->formatted_original_price }}</span>
                      @endif
                    </div>
                    <div class="card-actions" style="margin-top: 10px;">
                      <a href="{{ route('novels.show', $book->slug) }}" class="btn-card btn-card-primary" style="flex: 1; text-align: center; padding: 10px 8px; font-size: 0.78rem;">
                        <i class="fa-solid fa-{{ $book->hasNovelSeries() ? 'layer-group' : 'eye' }}"></i> {{ $book->hasNovelSeries() ? 'Pilih Seri Novel' : 'Detail Novel' }}
                      </a>
                      @if(!$book->hasNovelSeries())
                        <form action="{{ route('cart.add') }}" method="POST" style="display: inline;">
                          @csrf
                          <input type="hidden" name="product_id" value="{{ $book->id }}">
                          <input type="hidden" name="quantity" value="1">
                          <button type="submit" class="btn-wishlist" title="Beli Buku Ini">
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

          <button type="button" class="slider-arrow-btn next" onclick="slideNovelTrack('track-standalone', 1)" aria-label="Geser ke kanan" title="Buku Berikutnya">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>
    @endif

    <!-- GROUP 3: LIMITED EDITION BOXSETS -->
    @if(isset($limitedNovels) && $limitedNovels->count() > 0)
      <div class="novel-group-container bv-royal-panel-dark" style="color: var(--ivory); padding: 36px 32px;">
        @include('partials.royal_ornament', ['variant' => 'card', 'dark' => true])
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
          <div>
            <span style="background: var(--champagne-gold); color: #0F172A; padding: 4px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px;">
              <i class="fa-solid fa-gem"></i> EDISI KOLEKTOR TERBATAS (LUXURY BOXSET)
            </span>
            <h2 style="font-family: var(--font-serif); font-size: 2.1rem; color: var(--ivory); margin: 10px 0 6px; display: flex; align-items: center; flex-wrap: wrap;">
              Royal Collector's Editions & Hardcover Boxsets @include('partials.royal_ornament', ['variant' => 'flourish', 'dark' => true])
            </h2>
            <p style="color: #BAC7D7; font-size: 0.92rem; margin: 0; max-width: 720px; line-height: 1.6;">
              Dicetak dengan sampul beludru hardcover, tepian emas (gilded edges), bertandatangan asli penulis, dan disertai sertifikat keaslian bernomor seri.
            </p>
          </div>
          <span style="font-size: 0.82rem; background: rgba(255,255,255,0.1); color: var(--champagne-gold); padding: 8px 14px; border-radius: 6px; border: 1px solid rgba(198,161,107,0.4); font-weight: 600;">
            {{ $limitedNovels->count() }} Edisi Mewah
          </span>
        </div>

        <div class="novel-slider-container dark-theme">
          <button type="button" class="slider-arrow-btn prev" onclick="slideNovelTrack('track-limited', -1)" aria-label="Geser ke kiri" title="Buku Sebelumnya">
            <i class="fa-solid fa-chevron-left"></i>
          </button>

          <div class="novel-slider-track" id="track-limited">
            @foreach($limitedNovels as $book)
              <div class="product-card novel-slide-card" style="background: #FFFFFF; border: 1px solid var(--champagne-gold); display: flex; flex-direction: column; justify-content: space-between;">
                <div class="card-image-wrap" style="aspect-ratio: 4/5;">
                  <img src="{{ asset($book->cover_image) }}" alt="Cover {{ $book->title }}">
                  <span class="badge-series" style="background: #B45309; color: #FFF;">LIMITED LUXURY BOXSET</span>
                </div>
                <div class="card-details" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                  <div>
                    <h3 class="product-title" style="font-size: 1.1rem; line-height: 1.3;">{{ $book->title }}</h3>
                    <span class="product-author" style="font-size: 0.75rem;">Author {{ $book->author }}</span>
                    <div style="background: #FEF3C7; color: #92400E; padding: 6px 10px; border-radius: 4px; font-size: 0.75rem; margin-top: 8px; font-weight: 600;">
                      <i class="fa-solid fa-certificate"></i> Termasuk Box Beludru & Gilded Edges
                    </div>
                  </div>

                  <div style="margin-top: 14px;">
                    @if($book->hasNovelSeries())
                      <div style="margin-bottom: 6px;">
                        <span style="font-size: 0.68rem; background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; padding: 2px 7px; border-radius: 4px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                          <i class="fa-solid fa-layer-group"></i> {{ $book->novelSeries->count() }} Pilihan Seri
                        </span>
                      </div>
                    @endif
                    <div class="product-price-row">
                      <span class="price-current" style="font-size: 1.25rem;">{{ $book->display_price_label }}</span>
                      @if(!$book->hasNovelSeries() && $book->original_price)
                        <span class="price-original" style="font-size: 0.85rem;">{{ $book->formatted_original_price }}</span>
                      @endif
                    </div>
                    <div class="card-actions" style="margin-top: 10px;">
                      <a href="{{ route('novels.show', $book->slug) }}" class="btn-card btn-card-primary" style="flex: 1; text-align: center; padding: 10px 8px; font-size: 0.78rem;">
                        <i class="fa-solid fa-{{ $book->hasNovelSeries() ? 'layer-group' : 'eye' }}"></i> {{ $book->hasNovelSeries() ? 'Pilih Seri Edisi' : 'Detail Edisi Boxset' }}
                      </a>
                      @if(!$book->hasNovelSeries())
                        <form action="{{ route('cart.add') }}" method="POST" style="display: inline;">
                          @csrf
                          <input type="hidden" name="product_id" value="{{ $book->id }}">
                          <input type="hidden" name="quantity" value="1">
                          <button type="submit" class="btn-wishlist" title="Beli Boxset Ini">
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

          <button type="button" class="slider-arrow-btn next" onclick="slideNovelTrack('track-limited', 1)" aria-label="Geser ke kanan" title="Buku Berikutnya">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>
    @endif

  @else
    <!-- =========================================================================
         FILTERED / SEARCH VIEW (When User Selects a Filter Tab or Searches)
         ========================================================================= -->
    <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
      <h3 style="font-family: var(--font-serif); font-size: 1.35rem; color: var(--ocean-navy); margin: 0;">
        Hasil Pencarian / Filter: <span style="color: var(--champagne-gold);">{{ $novels->total() }} Produk Ditemukan</span>
      </h3>
      <a href="{{ route('novels.index') }}" class="btn btn-outline-gold" style="padding: 6px 14px; font-size: 0.78rem;">
        <i class="fa-solid fa-layer-group"></i> Kembali ke Tampilan Pengelompokan Seri
      </a>
    </div>

    @if($novels->count() > 0)
      <div class="series-grid">
        @foreach($novels as $novel)
          <div class="product-card" style="border: 1px solid var(--soft-beige); display: flex; flex-direction: column; justify-content: space-between;">
            <div class="card-image-wrap">
              <img src="{{ asset($novel->cover_image) }}" alt="Cover {{ $novel->title }}" loading="lazy">
              <div class="card-badge-bar">
                <span class="badge-series">{{ $novel->series_number ?? $novel->subtitle }}</span>
                @if($novel->is_preorder)
                  <span class="badge-preorder" style="background: #F59E0B; color: #0F172A; font-weight: 800; font-size: 0.65rem; padding: 4px 8px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.15);" title="Estimasi Pengiriman {{ $novel->preorder_estimate }}">
                    <i class="fa-solid fa-clock"></i> {{ $novel->preorder_badge_label }}
                  </span>
                @endif
              </div>
            </div>
            <div class="card-details" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
              <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                  <span class="product-series" style="font-size: 0.72rem; color: var(--champagne-gold); font-weight: 700;">
                    {{ $novel->series_name }}
                  </span>
                  <span style="background: #ECFDF5; color: #065F46; padding: 2px 8px; border-radius: 3px; font-size: 0.68rem; font-weight: 700;">
                    <i class="fa-solid fa-book-open"></i> Novel Cetak Fisik
                  </span>
                </div>
                <h3 class="product-title" style="font-size: 1.05rem;">{{ $novel->title }}</h3>
                <span class="product-author" style="font-size: 0.75rem;">Author {{ $novel->author }}</span>
                @if($novel->is_preorder)
                  <div style="margin-top: 5px;">
                    <span style="background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; padding: 2px 7px; border-radius: 4px; font-size: 0.68rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                      <i class="fa-solid fa-clock-rotate-left"></i> Pre-Order: {{ $novel->preorder_estimate }}
                    </span>
                  </div>
                @endif
              </div>

              <div style="margin-top: 14px;">
                @if($novel->hasNovelSeries())
                  <div style="margin-bottom: 6px;">
                    <span style="font-size: 0.68rem; background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; padding: 2px 7px; border-radius: 4px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                      <i class="fa-solid fa-layer-group"></i> {{ $novel->novelSeries->count() }} Pilihan Seri
                    </span>
                  </div>
                @endif
                <div class="product-price-row">
                  <span class="price-current">{{ $novel->display_price_label }}</span>
                  @if(!$novel->hasNovelSeries() && $novel->original_price)
                    <span class="price-original">{{ $novel->formatted_original_price }}</span>
                  @endif
                </div>
                <div class="card-actions" style="margin-top: 10px;">
                  <a href="{{ route('novels.show', $novel->slug) }}" class="btn-card btn-card-primary" style="flex: 1; text-align: center; font-size: 0.78rem;">
                    <i class="fa-solid fa-{{ $novel->hasNovelSeries() ? 'layer-group' : 'eye' }}"></i> {{ $novel->hasNovelSeries() ? 'Pilih Seri Novel' : 'Detail Novel' }}
                  </a>
                  @if(!$novel->hasNovelSeries())
                    <form action="{{ route('cart.add') }}" method="POST" style="display: inline;">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $novel->id }}">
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
      
      <div style="margin-top: 40px;">
        {{ $novels->links() }}
      </div>
    @else
      <div style="text-align: center; padding: 60px 20px; background: var(--white); border-radius: var(--radius-md); border: 1px solid var(--soft-beige);">
        <i class="fa-solid fa-book-open" style="font-size: 3rem; color: var(--champagne-gold); margin-bottom: 16px;"></i>
        <h3 style="color: var(--ocean-navy);">Buku Tidak Ditemukan</h3>
        <p style="color: var(--text-muted); margin-top: 6px;">Silakan coba kata kunci lain atau pilih seri yang berbeda.</p>
        <a href="{{ route('novels.index') }}" class="btn btn-gold" style="margin-top: 20px;">Lihat Semua Koleksi</a>
      </div>
    @endif
  @endif
</div>
@endsection
