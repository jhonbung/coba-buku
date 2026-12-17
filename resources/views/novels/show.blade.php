@extends('layouts.app')

@section('title', $novel->title . ' — Bianca Veana Official')
@section('meta_description', Str::limit(strip_tags((string) $novel->synopsis), 155))
@section('og_title', $novel->title . ' (' . $novel->display_price_label . ') — Bianca Veana Official')
@section('og_description', Str::limit(strip_tags((string) $novel->synopsis), 155))
@section('og_image', asset($novel->cover_image ?: 'images/hero-slide-1.jpg'))
@section('og_type', 'book')

@push('styles')
<style>
  .novel-detail-container {
    padding: 60px 24px;
  }
  .series-progression-shelf {
    margin-top: 70px;
    background: var(--white);
    border-radius: var(--radius-md);
    border: 1.5px solid var(--champagne-gold);
    padding: 36px 32px;
    box-shadow: var(--shadow-sm);
  }
  .series-shelf-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 26px;
    flex-wrap: wrap;
    gap: 16px;
  }
  .series-shelf-title {
    font-family: var(--font-serif);
    font-size: 1.85rem;
    color: var(--ocean-navy);
    margin: 10px 0 6px;
  }
  .series-shelf-desc {
    color: var(--text-muted);
    font-size: 0.9rem;
    margin: 0;
    max-width: 700px;
    line-height: 1.6;
  }
  .series-shelf-btn {
    padding: 8px 18px;
    font-size: 0.78rem;
    white-space: nowrap;
  }
  .novel-series-picker-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
    gap: 10px;
    margin-bottom: 16px;
  }
  .novel-series-opt-btn {
    text-align: left;
    background: #FFFFFF;
    border: 1.5px solid var(--soft-beige);
    border-radius: 8px;
    padding: 12px 14px;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 6px;
  }
  .novel-series-opt-btn:hover {
    border-color: var(--champagne-gold);
    background: #FFFDF8;
    transform: translateY(-1px);
  }
  .novel-series-opt-btn.active {
    border: 2px solid var(--champagne-gold);
    background: linear-gradient(135deg, #FFFDF7 0%, #FAF3E3 100%);
    box-shadow: 0 4px 14px rgba(198, 161, 107, 0.25);
  }
  .novel-series-opt-check {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--champagne-gold);
    color: #FFFFFF;
    font-size: 0.65rem;
    display: none;
    align-items: center;
    justify-content: center;
  }
  .novel-series-opt-btn.active .novel-series-opt-check {
    display: inline-flex;
  }

  @media (max-width: 768px) {
    .novel-detail-container {
      padding: 24px 14px !important;
    }
    .series-progression-shelf {
      margin-top: 36px;
      padding: 18px 12px;
      border-radius: 12px;
    }
    .series-shelf-header {
      flex-direction: column;
      align-items: stretch !important;
      gap: 14px;
      margin-bottom: 18px;
    }
    .series-shelf-title {
      font-size: 1.25rem !important;
      line-height: 1.35;
      margin: 8px 0 6px;
    }
    .series-shelf-desc {
      font-size: 0.84rem;
      line-height: 1.5;
    }
    .series-shelf-btn {
      width: 100%;
      text-align: center;
      justify-content: center;
      padding: 10px 16px;
      font-size: 0.82rem;
    }
    #track-series-siblings,
    #track-related-novels {
      gap: 14px !important;
      padding: 6px 4px 16px !important;
    }
    #track-series-siblings .novel-slide-card,
    #track-related-novels .novel-slide-card {
      flex: 0 0 240px !important;
      min-width: 240px !important;
      max-width: 75vw !important;
    }
  }
</style>
@endpush

@section('content')
@php
  $hasSubSeries = isset($novelSeries) && $novelSeries->count() > 0;
  $activeProduct = ($hasSubSeries && !empty($selectedSeries)) ? $selectedSeries : $novel;
  $activeDiscountPct = ($activeProduct->original_price && $activeProduct->original_price > $activeProduct->price)
    ? round((($activeProduct->original_price - $activeProduct->price) / $activeProduct->original_price) * 100)
    : 0;
  $activeIsOutOfStock = (!$activeProduct->is_preorder && (int) $activeProduct->stock <= 0) || (int) $activeProduct->price <= 0;
  $activeCoverImage = $activeProduct->cover_image ?: $novel->cover_image;
@endphp
<!-- Breadcrumbs -->
<div style="background: var(--ivory); padding: 14px 0; border-bottom: 1px solid var(--soft-beige); font-size: 0.82rem;">
  <div class="container">
    <a href="{{ route('home') }}" style="color: var(--text-muted);">Home</a>
    <span style="margin: 0 8px; color: var(--champagne-gold);">/</span>
    <a href="{{ route('novels.index') }}" style="color: var(--text-muted);">Novels</a>
    <span style="margin: 0 8px; color: var(--champagne-gold);">/</span>
    <span style="color: var(--ocean-navy); font-weight: 600;">{{ $novel->title }}</span>
  </div>
</div>

<div class="container novel-detail-container">
  <div class="product-detail-layout">
    <!-- Left: Book Cover Carousel & Badges -->
    <div class="product-detail-sticky">
      @php
        $carouselImages = array_merge(
          [$activeCoverImage],
          $novel->all_images,
          $hasSubSeries ? $novelSeries->pluck('cover_image')->filter()->toArray() : []
        );
      @endphp

      @include('partials.product_image_carousel', [
        'carouselId' => 'novelGalleryCarousel',
        'mainImageId' => 'mainBookImage',
        'images' => $carouselImages,
        'altText' => 'Cover ' . $novel->title,
        'maxHeight' => '520px',
      ])

      <div style="display: flex; gap: 14px; margin-top: 20px; justify-content: center;">
        <span style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--ocean-navy); background: var(--ivory); padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid var(--soft-beige); font-weight: 600;">
          <i class="fa-solid fa-shield-halved" style="color: var(--champagne-gold);"></i> 100% Original
        </span>
        <span style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--ocean-navy); background: var(--ivory); padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid var(--soft-beige); font-weight: 600;">
          <i class="fa-solid fa-box" style="color: var(--champagne-gold);"></i> Box & Bubble Safe
        </span>
      </div>
    </div>

    <!-- Right: Book Details & Actions -->
    <div>
      <span style="font-size: 0.8rem; letter-spacing: 3px; color: var(--champagne-gold); text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 8px;">
        {{ $novel->series_name }}
      </span>
      <h1 class="product-detail-title">
        {{ $novel->title }}
      </h1>
      <div style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 12px;">
        Author: <strong style="color: var(--ocean-navy);">{{ $novel->author }}</strong> · Genre: <strong style="color: var(--ocean-navy);">{{ $novel->genre }}</strong>
      </div>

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
          <i class="fa-solid fa-circle-check"></i> 100% Ulasan Pembeli Terverifikasi
        </span>
      </div>

      <!-- Price Box -->
      <div style="background: var(--white); padding: 22px 28px; border-radius: var(--radius-md); border: 1.5px solid var(--champagne-gold); margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
        <div style="display: flex; align-items: baseline; gap: 14px; flex-wrap: wrap;">
          <span class="product-price-amount" id="novel-price-display">
            {{ $activeProduct->display_price_label }}
          </span>
          <span id="novel-original-price-display" style="font-size: 1.15rem; color: #9AA5B8; text-decoration: line-through; {{ $activeProduct->original_price ? '' : 'display: none;' }}">
            {{ $activeProduct->formatted_original_price ?? '' }}
          </span>
          <span id="novel-discount-badge" style="background: #FFE4E6; color: #E11D48; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; {{ $activeDiscountPct > 0 ? '' : 'display: none;' }}">
            HEMAT {{ $activeDiscountPct }}%
          </span>
        </div>
        <span id="novel-edition-label" style="background: #ECFDF5; color: #065F46; padding: 6px 14px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; border: 1px solid #A7F3D0;">
          <i class="fa-solid fa-book-open"></i> {{ $hasSubSeries ? ($activeProduct->subtitle ?: $activeProduct->title) : 'Edisi Buku Cetak Fisik' }}
        </span>
      </div>

      <!-- Stock & Delivery Status -->
      <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 24px; flex-wrap: wrap;">
        <div id="novel-stock-status-wrap" style="display: inline-flex;">
          @if($activeProduct->is_preorder)
            <span style="color: #92400E; background: #FEF3C7; padding: 8px 16px; border-radius: 6px; font-weight: 700; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 8px; border: 1.5px solid #FDE68A; box-shadow: 0 1px 3px rgba(217, 119, 6, 0.1);">
              <i class="fa-solid fa-clock-rotate-left" style="color: #D97706;"></i> SISTEM PRE-ORDER (Estimasi Pengiriman {{ $activeProduct->preorder_estimate }})
            </span>
          @elseif($activeProduct->stock > 0)
            <span style="color: #15803D; background: #DCFCE7; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #86EFAC;">
              <i class="fa-solid fa-circle-check"></i> Stok Tersedia ({{ $activeProduct->stock }} eksemplar fisik siap kirim)
            </span>
          @else
            <span style="color: #B91C1C; background: #FEE2E2; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #FCA5A5;">
              <i class="fa-solid fa-circle-xmark"></i> Stok Habis
            </span>
          @endif
        </div>

        <span style="color: #4338CA; background: #EEF2FF; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #C7D2FE;">
          <i class="fa-solid fa-truck-fast"></i> Pengiriman Langsung dari Cinere, Kota Depok
        </span>
      </div>

      <!-- Add to Cart & Buy Physical Novel Form -->
      <form action="{{ route('cart.add') }}" method="POST" style="background: var(--white); padding: 24px 28px; border-radius: var(--radius-md); border: 1.5px solid var(--champagne-gold); margin-bottom: 30px; box-shadow: var(--shadow-sm);">
        @csrf
        <input type="hidden" name="product_id" id="selected-product-id" value="{{ $activeProduct->id }}">

        @if($hasSubSeries)
          <div style="margin-bottom: 18px; padding-bottom: 16px; border-bottom: 1px dashed var(--soft-beige);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 10px;">
              <label style="display: block; font-size: 0.9rem; font-weight: 700; color: var(--ocean-navy); margin: 0;">
                <i class="fa-solid fa-layer-group" style="color: var(--champagne-gold);"></i> Pilih Seri di Dalam "{{ $novel->title }}" ({{ $novelSeries->count() }} Pilihan):
              </label>
              <span id="selected-series-label-pill" style="font-size: 0.74rem; background: #FAF3E3; color: #92400E; border: 1px solid var(--champagne-gold); padding: 3px 10px; border-radius: 999px; font-weight: 700;">
                Terpilih: {{ $activeProduct->subtitle ?: $activeProduct->title }}
              </span>
            </div>

            <div class="novel-series-picker-grid">
              @foreach($novelSeries as $opt)
                @php
                  $isOptActive = $opt->id === $activeProduct->id;
                  $isOptSoldOut = !$opt->is_preorder && (int) $opt->stock <= 0;
                @endphp
                <button type="button"
                        class="novel-series-opt-btn {{ $isOptActive ? 'active' : '' }}"
                        data-series-id="{{ $opt->id }}"
                        onclick="selectNovelSeries({{ $opt->id }})">
                  <span class="novel-series-opt-check"><i class="fa-solid fa-check"></i></span>
                  <div>
                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--ocean-navy); padding-right: 20px; line-height: 1.3;">
                      {{ $opt->subtitle ?: $opt->title }}
                    </div>
                  </div>
                  <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 6px; flex-wrap: wrap; margin-top: 2px;">
                    <div>
                      <span style="font-size: 0.95rem; font-weight: 800; color: #15803D;">{{ $opt->formatted_price }}</span>
                      @if($opt->original_price)
                        <span style="font-size: 0.72rem; color: #94A3B8; text-decoration: line-through; margin-left: 4px;">{{ $opt->formatted_original_price }}</span>
                      @endif
                    </div>
                    @if($opt->is_preorder)
                      <span style="font-size: 0.65rem; background: #FEF3C7; color: #92400E; padding: 2px 6px; border-radius: 4px; font-weight: 700;">PO</span>
                    @elseif($isOptSoldOut)
                      <span style="font-size: 0.65rem; background: #FEE2E2; color: #B91C1C; padding: 2px 6px; border-radius: 4px; font-weight: 700;">Habis</span>
                    @else
                      <span style="font-size: 0.65rem; color: #64748B; font-weight: 600;">Stok: {{ $opt->stock }}</span>
                    @endif
                  </div>
                </button>
              @endforeach
            </div>

            <div id="selected-series-note" style="{{ ($activeProduct->synopsis && $activeProduct->synopsis !== $novel->synopsis) ? '' : 'display: none;' }} background: #FAF7F2; border-left: 3px solid var(--champagne-gold); padding: 10px 14px; border-radius: 0 6px 6px 0; font-size: 0.82rem; color: var(--text-dark); line-height: 1.55;">
              {{ ($activeProduct->synopsis && $activeProduct->synopsis !== $novel->synopsis) ? $activeProduct->synopsis : '' }}
            </div>
          </div>
        @endif

        <label style="display: block; font-size: 0.88rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 12px;">
          <i class="fa-solid fa-box"></i> Pesan Buku Cetak Fisik "<span id="order-form-product-title">{{ $activeProduct->title }}</span>":
        </label>

        <div id="novel-preorder-notice" style="{{ $activeProduct->is_preorder ? 'display: flex;' : 'display: none;' }} background: #FFFBEB; border: 1.5px solid #FDE68A; border-radius: 8px; padding: 14px 18px; margin-bottom: 16px; align-items: flex-start; gap: 12px;">
          <i class="fa-solid fa-calendar-days" style="color: #D97706; font-size: 1.25rem; margin-top: 2px;"></i>
          <div style="font-size: 0.84rem; color: #92400E; line-height: 1.5;">
            <strong style="color: #78350F; font-size: 0.9rem; display: block; margin-bottom: 2px;">Keterangan Status Pre-Order (PO)</strong>
            Buku ini sedang dalam tahap proses produksi percetakan eksklusif. Estimasi waktu proses produksi dan pengiriman pesanan Anda adalah sekitar <strong id="novel-preorder-days-text">{{ $activeProduct->preorder_estimate }}</strong> setelah pembayaran terkonfirmasi.
          </div>
        </div>

        <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
          <div style="display: flex; align-items: center; border: 1.5px solid var(--soft-beige); border-radius: 6px; overflow: hidden; background: #FFFFFF;">
            <button type="button" onclick="decrementQty()" style="background: var(--ivory); border: none; padding: 12px 18px; cursor: pointer; font-size: 1.1rem; color: var(--ocean-navy); font-weight: 700; transition: background 0.2s;">-</button>
            <input type="number" id="qty-input" name="quantity" value="1" min="1" max="{{ max(1, (int) $activeProduct->stock) }}" style="width: 55px; text-align: center; border: none; font-size: 1.05rem; font-weight: 700; padding: 10px 0; color: var(--ocean-navy);">
            <button type="button" onclick="incrementQty()" style="background: var(--ivory); border: none; padding: 12px 18px; cursor: pointer; font-size: 1.1rem; color: var(--ocean-navy); font-weight: 700; transition: background 0.2s;">+</button>
          </div>

          <button type="submit" id="add-to-cart-btn" class="btn btn-gold" {{ $activeIsOutOfStock ? 'disabled' : '' }} style="flex: 1; padding: 16px 28px; font-size: 0.95rem; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(198, 161, 107, 0.4); {{ $activeIsOutOfStock ? 'opacity: 0.55; cursor: not-allowed;' : '' }}">
            @if((int) $activeProduct->price <= 0)
              <i class="fa-solid fa-clock"></i> HARGA BELUM TERSEDIA
            @elseif($activeIsOutOfStock)
              <i class="fa-solid fa-circle-xmark"></i> STOK HABIS
            @elseif($activeProduct->is_preorder)
              <i class="fa-solid fa-cart-shopping"></i> PRE-ORDER SEKARANG (ESTIMASI {{ strtoupper($activeProduct->preorder_estimate) }})
            @else
              <i class="fa-solid fa-cart-shopping"></i> TAMBAH NOVEL FISIK KE KERANJANG
            @endif
          </button>
        </div>
        <div style="font-size: 0.74rem; color: var(--text-muted); margin-top: 10px;">
          <i class="fa-solid fa-shield-halved" style="color: var(--champagne-gold);"></i> Setiap pembelian buku cetak fisik dikemas aman dengan bubble wrap berlapis tebal dan boks pelindung.
        </div>
        @include('partials.payment_shipping_trust', ['isDigitalOnly' => false])
      </form>

      <!-- Synopsis & Baca Cuplikan Bab 1 Gratis -->
      @php
        $sampleChapter = $novel->ebookParts->filter(fn ($p) => ($p->is_published ?? true))->sortBy('part_number')->first();
        $sampleRawText = $sampleChapter && !empty($sampleChapter->content)
          ? Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) \App\Models\Product::sanitizeManuscriptContent($sampleChapter->content)))), 1200)
          : $novel->synopsis;
      @endphp
      <div style="margin-bottom: 32px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
          <h3 style="font-family: var(--font-serif); font-size: 1.3rem; color: var(--ocean-navy); margin: 0;">Sinopsis Buku</h3>
          <button type="button" onclick="openModal('modal-sample-chapter')" class="btn btn-outline-gold" style="padding: 7px 14px; font-size: 0.78rem; font-weight: 700;">
            <i class="fa-solid fa-book-open-reader"></i> Baca Cuplikan Bab 1 Gratis
          </button>
        </div>
        <p style="font-size: 0.98rem; line-height: 1.9; color: var(--text-dark); background: var(--white); padding: 24px; border-radius: var(--radius-md); border: 1px solid var(--soft-beige);">
          {{ $novel->synopsis }}
        </p>
      </div>

      <!-- Modal Cuplikan Bab 1 Gratis -->
      <div class="modal-overlay" id="modal-sample-chapter">
        <div class="modal-dialog" style="max-width: 680px;">
          <div class="modal-header">
            <h3 class="modal-title">CUPLIKAN PEMBUKA: {{ strtoupper($novel->title) }}</h3>
            <button type="button" class="modal-close" onclick="closeModal('modal-sample-chapter')">&times;</button>
          </div>
          <div class="modal-body" style="line-height: 1.9; font-size: 0.96rem; color: var(--text-dark);">
            <div style="font-size: 0.76rem; text-transform: uppercase; letter-spacing: 1.5px; color: var(--gold-text); font-weight: 700; margin-bottom: 10px;">
              Pratinjau Pembaca Resmi (Gratis)
            </div>
            <p style="margin-bottom: 18px;">{{ $sampleRawText }}</p>
            <div style="background: #FAF7F2; border: 1px solid var(--champagne-gold); border-radius: 8px; padding: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
              <div style="font-size: 0.84rem; color: var(--ocean-navy); font-weight: 600;">
                Ingin melanjutkan kisah {{ $novel->title }} sampai tuntas?
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('ebooks.show', $novel->slug) }}" class="btn btn-gold" style="padding: 8px 16px; font-size: 0.8rem; font-weight: 700;">
                  Lihat E-Book &amp; Serial Bab
                </a>
                <button type="button" onclick="closeModal('modal-sample-chapter')" class="btn btn-outline-gold" style="padding: 8px 14px; font-size: 0.8rem;">
                  Tutup
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Collector's Edition Bonus Showcase -->
      @if($novel->collectors_items)
        <div style="background: linear-gradient(135deg, #FAF6F0 0%, #F4EBDD 100%); border: 1px solid var(--champagne-gold); border-radius: var(--radius-md); padding: 24px; margin-bottom: 32px;">
          <h4 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--ocean-navy); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
            <img src="{{ asset('images/logo.png') }}" alt="BV" style="height: 18px; width: auto; object-fit: contain; vertical-align: middle;"> Bonus Edisi Spesial & Collector’s Keepsake:
          </h4>
          <ul class="collectors-bonus-grid" style="list-style: none; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; padding: 0; margin: 0;">
            @foreach($novel->collectors_items as $item)
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.88rem; color: var(--ocean-navy);">
                <i class="fa-solid fa-check" style="color: var(--champagne-gold); font-size: 0.8rem; background: var(--white); width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm);"></i>
                <span>{{ $item }}</span>
              </li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Physical Book Specifications Table -->
      <div style="background: var(--white); border-radius: var(--radius-md); border: 1px solid var(--soft-beige); overflow: hidden;">
        <div style="background: var(--ivory); padding: 14px 20px; font-weight: 700; color: var(--ocean-navy); font-size: 0.95rem; border-bottom: 1px solid var(--soft-beige);">
          <i class="fa-solid fa-list-check" style="color: var(--champagne-gold); margin-right: 8px;"></i> Spesifikasi Fisik Buku
        </div>
        <table style="width: 100%; border-collapse: collapse; font-size: 0.88rem;">
          <tbody>
            <tr style="border-bottom: 1px solid #F0EAE1;">
              <td style="padding: 12px 20px; color: var(--text-muted); width: 35%;">Jumlah Halaman</td>
              <td id="spec-pages-value" style="padding: 12px 20px; font-weight: 600; color: var(--text-dark);">{{ $activeProduct->pages ?? $novel->pages ?? 450 }} Halaman (Bookpaper Premium)</td>
            </tr>
            <tr style="border-bottom: 1px solid #F0EAE1;">
              <td style="padding: 12px 20px; color: var(--text-muted);">Berat Buku</td>
              <td id="spec-weight-value" style="padding: 12px 20px; font-weight: 600; color: var(--text-dark);">{{ $activeProduct->weight_grams ?? $novel->weight_grams ?? 400 }} gram</td>
            </tr>
            <tr style="border-bottom: 1px solid #F0EAE1;">
              <td style="padding: 12px 20px; color: var(--text-muted);">Dimensi</td>
              <td style="padding: 12px 20px; font-weight: 600; color: var(--text-dark);">{{ $novel->dimensions ?? '14 x 20.5 cm' }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #F0EAE1;">
              <td style="padding: 12px 20px; color: var(--text-muted);">Penerbit</td>
              <td style="padding: 12px 20px; font-weight: 600; color: var(--text-dark);">{{ $novel->publisher }}</td>
            </tr>
            <tr>
              <td style="padding: 12px 20px; color: var(--text-muted);">Nomor ISBN</td>
              <td style="padding: 12px 20px; font-weight: 600; color: var(--text-dark);">{{ $novel->isbn ?? '978-623-99101' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Customer Reviews Section (Verified Buyers Only) -->
  <x-product_reviews 
    :product="$novel" 
    :reviews="$reviews" 
    :avgRating="$avgRating" 
    :totalReviews="$totalReviews" 
    :starBreakdown="$starBreakdown" 
    :userCanReview="$userCanReview" 
    :userExistingReview="$userExistingReview" 
  />

  <!-- Chronological Series Progression Shelf (The Seven Notonegoro Series or other multi-book series) -->
  @if(isset($seriesSiblings) && $seriesSiblings->count() > 0)
    <div class="series-progression-shelf bv-royal-panel">
      @include('partials.royal_ornament', ['variant' => 'card'])
      <div class="series-shelf-header">
        <div>
          <span style="background: linear-gradient(135deg, #172B49, #203A5E); color: var(--champagne-gold); padding: 4px 12px; border-radius: 4px; font-size: 0.72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px;">
            <img src="{{ asset('images/logo.png') }}" alt="BV" style="height: 14px; width: auto; object-fit: contain; vertical-align: middle;"> URUTAN LENGKAP SERIAL NOTONEGORO
          </span>
          <h3 class="series-shelf-title">
            The Seven Notonegoro Series (Kronologis Jilid 1 – 4) @include('partials.royal_ornament', ['variant' => 'flourish'])
          </h3>
          <p class="series-shelf-desc">
            Kisah silsilah tujuh keturunan Notonegoro dapat Anda baca dan koleksi secara berurutan. Klik jilid di bawah untuk melihat atau langsung beli buku dalam seri ini:
          </p>
        </div>
        <a href="{{ route('novels.index', ['category' => 'notonegoro']) }}" class="btn btn-outline-gold series-shelf-btn" style="color: var(--ocean-navy);">
          <i class="fa-solid fa-layer-group"></i> Katalog Seri Lengkap
        </a>
      </div>

      <div class="novel-slider-container">
        <button type="button" class="slider-arrow-btn prev" onclick="slideNovelTrack('track-series-siblings', -1)" aria-label="Geser ke kiri" title="Buku Sebelumnya">
          <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="novel-slider-track" id="track-series-siblings">
          @foreach($seriesSiblings as $sib)
            @php
              $isCurrent = $sib->id === $novel->id;
            @endphp
            <div class="product-card novel-slide-card" style="background: {{ $isCurrent ? '#FDFBF7' : '#FFFFFF' }}; border: {{ $isCurrent ? '2px solid var(--champagne-gold)' : '1px solid var(--soft-beige)' }}; border-radius: 8px; padding: 14px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: {{ $isCurrent ? '0 4px 16px rgba(198,161,107,0.25)' : 'none' }}; transition: all 0.25s ease;">
              <div>
                <div style="position: relative; margin-bottom: 12px; border-radius: 6px; overflow: hidden; aspect-ratio: 4/5;">
                  <img src="{{ asset($sib->cover_image) }}" alt="Cover {{ $sib->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                  <span style="position: absolute; top: 8px; left: 8px; background: rgba(23,43,73,0.92); color: var(--champagne-gold); padding: 3px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 700; z-index: 2;">
                    {{ $sib->series_number }}
                  </span>
                  @if($isCurrent)
                    <span style="position: absolute; bottom: 8px; right: 8px; background: #15803D; color: #FFF; padding: 3px 8px; border-radius: 4px; font-size: 0.68rem; font-weight: 700; z-index: 2;">
                      <i class="fa-solid fa-check"></i> BUKU INI
                    </span>
                  @endif
                </div>
                <span style="font-size: 0.72rem; color: var(--champagne-gold); font-weight: 700; display: block; margin-bottom: 2px;">
                  {{ $sib->series_number }}
                </span>
                <h4 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--ocean-navy); margin: 0 0 4px; line-height: 1.25;">
                  {{ $sib->title }}
                </h4>
                <span style="font-size: 0.75rem; color: var(--text-muted); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">
                  {{ $sib->subtitle ?? Str::limit($sib->synopsis, 75) }}
                </span>
              </div>

              <div style="margin-top: 14px; padding-top: 12px; border-top: 1px dashed var(--soft-beige);">
                <div style="font-size: 1rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 10px;">
                  {{ $sib->display_price_label }}
                </div>
                @if($isCurrent)
                  <div style="width: 100%; padding: 9px; border-radius: 4px; background: #E2E8F0; color: #475569; font-size: 0.78rem; font-weight: 700; text-align: center;">
                    <i class="fa-solid fa-book-open"></i> Sedang Dibuka
                  </div>
                @elseif($sib->hasNovelSeries())
                  <a href="{{ route('novels.show', $sib->slug) }}" class="btn btn-gold" style="width: 100%; padding: 9px 10px; font-size: 0.75rem; text-align: center; text-decoration: none; border-radius: 4px; font-weight: 700; display: block;">
                    <i class="fa-solid fa-layer-group"></i> Pilih Seri ({{ $sib->novelSeries->count() }})
                  </a>
                @else
                  <div style="display: flex; gap: 8px;">
                    <a href="{{ route('novels.show', $sib->slug) }}" class="btn btn-outline-gold" style="flex: 1; padding: 9px 8px; font-size: 0.75rem; text-align: center; text-decoration: none; border-radius: 4px; font-weight: 600;">
                      Lihat Seri
                    </a>
                    <form action="{{ route('cart.add') }}" method="POST" style="margin: 0;">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $sib->id }}">
                      <input type="hidden" name="quantity" value="1">
                      <button type="submit" class="btn btn-gold" style="padding: 9px 12px; font-size: 0.75rem; border-radius: 4px;" title="Beli {{ $sib->title }}">
                        <i class="fa-solid fa-cart-plus"></i>
                      </button>
                    </form>
                  </div>
                @endif
              </div>
            </div>
          @endforeach
        </div>

        <button type="button" class="slider-arrow-btn next" onclick="slideNovelTrack('track-series-siblings', 1)" aria-label="Geser ke kanan" title="Buku Berikutnya">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </div>
    </div>
  @endif

  <!-- Related Novels Section -->
  @if($relatedNovels->count() > 0)
    <div style="margin-top: 70px;">
      <div class="section-header" style="margin-bottom: 30px; text-align: center;">
        <span class="section-tag">REKOMENDASI KOLEKSI LAINNYA</span>
        <h2 class="section-title" style="font-size: clamp(1.4rem, 4vw, 1.8rem); margin: 6px 0;">KARYA TERKAIT DARI BIANCA VEANA</h2>
        <div class="section-divider"></div>
      </div>

      <div class="novel-slider-container">
        <button type="button" class="slider-arrow-btn prev" onclick="slideNovelTrack('track-related-novels', -1)" aria-label="Geser ke kiri" title="Buku Sebelumnya">
          <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="novel-slider-track" id="track-related-novels">
          @foreach($relatedNovels as $rel)
            <div class="product-card novel-slide-card" style="border: 1px solid var(--soft-beige); display: flex; flex-direction: column; justify-content: space-between;">
              <div class="card-image-wrap" style="aspect-ratio: 4/5;">
                <img src="{{ asset($rel->cover_image) }}" alt="Cover {{ $rel->title }}">
              </div>
              <div class="card-details" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; padding: 16px;">
                <div>
                  <span class="product-series" style="font-size: 0.72rem; color: var(--champagne-gold); font-weight: 700; display: block; margin-bottom: 2px;">{{ $rel->series_name }}</span>
                  <h3 class="product-title" style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--ocean-navy); margin: 0 0 6px;">{{ $rel->title }}</h3>
                  <div class="product-price-row" style="margin-bottom: 12px;">
                    <span class="price-current" style="font-size: 1rem; font-weight: 700; color: var(--ocean-navy);">{{ $rel->display_price_label }}</span>
                  </div>
                </div>
                <a href="{{ route('novels.show', $rel->slug) }}" class="btn-card btn-card-primary" style="text-align: center; display: block; text-decoration: none; padding: 9px; font-size: 0.82rem; font-weight: 700;">Lihat Buku</a>
              </div>
            </div>
          @endforeach
        </div>

        <button type="button" class="slider-arrow-btn next" onclick="slideNovelTrack('track-related-novels', 1)" aria-label="Geser ke kanan" title="Buku Berikutnya">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </div>
    </div>
  @endif
</div>
@endsection

@push('scripts')
@php
  $seriesJsMap = [];
  if ($hasSubSeries) {
    foreach ($novelSeries as $sOpt) {
      $seriesJsMap[$sOpt->id] = [
        'id' => $sOpt->id,
        'slug' => $sOpt->slug,
        'label' => $sOpt->subtitle ?: $sOpt->title,
        'title' => $sOpt->title,
        'price' => (int) $sOpt->price,
        'formatted_price' => $sOpt->formatted_price,
        'original_price' => $sOpt->original_price ? (int) $sOpt->original_price : null,
        'formatted_original_price' => $sOpt->formatted_original_price,
        'discount_pct' => ($sOpt->original_price && $sOpt->original_price > $sOpt->price)
          ? (int) round((($sOpt->original_price - $sOpt->price) / $sOpt->original_price) * 100)
          : 0,
        'stock' => (int) $sOpt->stock,
        'is_preorder' => (bool) $sOpt->is_preorder,
        'preorder_estimate' => $sOpt->preorder_estimate,
        'weight_grams' => (int) ($sOpt->weight_grams ?: $novel->weight_grams ?: 400),
        'pages' => (int) ($sOpt->pages ?: $novel->pages ?: 450),
        'cover_url' => asset($sOpt->cover_image ?: $novel->cover_image),
        'note' => ($sOpt->synopsis && $sOpt->synopsis !== $novel->synopsis) ? $sOpt->synopsis : '',
      ];
    }
  }
@endphp
<script>
  const NOVEL_SERIES_MAP = @json($seriesJsMap);

  function selectNovelSeries(seriesId) {
    const opt = NOVEL_SERIES_MAP[seriesId];
    if (!opt) return;

    document.querySelectorAll('.novel-series-opt-btn').forEach(btn => {
      const btnId = parseInt(btn.getAttribute('data-series-id'), 10);
      btn.classList.toggle('active', btnId === seriesId);
    });

    const priceEl = document.getElementById('novel-price-display');
    const origEl = document.getElementById('novel-original-price-display');
    const discEl = document.getElementById('novel-discount-badge');
    const editionEl = document.getElementById('novel-edition-label');
    const stockWrap = document.getElementById('novel-stock-status-wrap');
    const poNotice = document.getElementById('novel-preorder-notice');
    const prodIdInput = document.getElementById('selected-product-id');
    const qtyInput = document.getElementById('qty-input');
    const submitBtn = document.getElementById('add-to-cart-btn');
    const formTitleEl = document.getElementById('order-form-product-title');
    const selectedPill = document.getElementById('selected-series-label-pill');
    const noteEl = document.getElementById('selected-series-note');
    const weightEl = document.getElementById('spec-weight-value');
    const pagesEl = document.getElementById('spec-pages-value');
    const mainImg = document.getElementById('mainBookImage');

    if (priceEl) priceEl.textContent = opt.formatted_price;

    if (origEl) {
      if (opt.original_price && opt.formatted_original_price) {
        origEl.textContent = opt.formatted_original_price;
        origEl.style.display = 'inline';
      } else {
        origEl.textContent = '';
        origEl.style.display = 'none';
      }
    }

    if (discEl) {
      if (opt.discount_pct > 0) {
        discEl.textContent = 'HEMAT ' + opt.discount_pct + '%';
        discEl.style.display = 'inline-block';
      } else {
        discEl.style.display = 'none';
      }
    }

    if (editionEl) editionEl.innerHTML = '<i class="fa-solid fa-book-open"></i> ' + escapeNovelHtml(opt.label);
    if (selectedPill) selectedPill.textContent = 'Terpilih: ' + opt.label;
    if (formTitleEl) formTitleEl.textContent = opt.title;
    if (prodIdInput) prodIdInput.value = opt.id;

    if (stockWrap) {
      if (opt.is_preorder) {
        stockWrap.innerHTML = '<span style="color: #92400E; background: #FEF3C7; padding: 8px 16px; border-radius: 6px; font-weight: 700; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 8px; border: 1.5px solid #FDE68A; box-shadow: 0 1px 3px rgba(217, 119, 6, 0.1);"><i class="fa-solid fa-clock-rotate-left" style="color: #D97706;"></i> SISTEM PRE-ORDER (Estimasi Pengiriman ' + escapeNovelHtml(opt.preorder_estimate || '45 - 60 Hari') + ')</span>';
      } else if (opt.stock > 0) {
        stockWrap.innerHTML = '<span style="color: #15803D; background: #DCFCE7; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #86EFAC;"><i class="fa-solid fa-circle-check"></i> Stok Tersedia (' + opt.stock + ' eksemplar fisik siap kirim)</span>';
      } else {
        stockWrap.innerHTML = '<span style="color: #B91C1C; background: #FEE2E2; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #FCA5A5;"><i class="fa-solid fa-circle-xmark"></i> Stok Habis</span>';
      }
    }

    if (poNotice) {
      poNotice.style.display = opt.is_preorder ? 'flex' : 'none';
      const poDaysEl = document.getElementById('novel-preorder-days-text');
      if (poDaysEl) {
        poDaysEl.textContent = opt.preorder_estimate || '45 - 60 Hari';
      }
    }

    const hasZeroPrice = !opt.price || opt.price <= 0;
    const isOutOfStock = (!opt.is_preorder && opt.stock <= 0) || hasZeroPrice;
    if (qtyInput) {
      const maxQty = Math.max(1, opt.stock);
      qtyInput.setAttribute('max', maxQty);
      if (parseInt(qtyInput.value, 10) > maxQty) {
        qtyInput.value = maxQty;
      }
      if (parseInt(qtyInput.value, 10) < 1 || isNaN(parseInt(qtyInput.value, 10))) {
        qtyInput.value = 1;
      }
    }

    if (submitBtn) {
      submitBtn.disabled = isOutOfStock;
      submitBtn.style.opacity = isOutOfStock ? '0.55' : '1';
      submitBtn.style.cursor = isOutOfStock ? 'not-allowed' : 'pointer';
      if (hasZeroPrice) {
        submitBtn.innerHTML = '<i class="fa-solid fa-clock"></i> HARGA BELUM TERSEDIA';
      } else if (isOutOfStock) {
        submitBtn.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> STOK HABIS';
      } else if (opt.is_preorder) {
        const poUpper = escapeNovelHtml((opt.preorder_estimate || '45 - 60 HARI').toUpperCase());
        submitBtn.innerHTML = '<i class="fa-solid fa-cart-shopping"></i> PRE-ORDER SEKARANG (ESTIMASI ' + poUpper + ')';
      } else {
        submitBtn.innerHTML = '<i class="fa-solid fa-cart-shopping"></i> TAMBAH NOVEL FISIK KE KERANJANG';
      }
    }

    if (noteEl) {
      if (opt.note) {
        noteEl.textContent = opt.note;
        noteEl.style.display = 'block';
      } else {
        noteEl.textContent = '';
        noteEl.style.display = 'none';
      }
    }

    if (weightEl) weightEl.textContent = opt.weight_grams + ' gram';
    if (pagesEl) pagesEl.textContent = opt.pages + ' Halaman (Bookpaper Premium)';

    if (opt.cover_url && typeof bvSetCarouselImage === 'function') {
      bvSetCarouselImage('novelGalleryCarousel', opt.cover_url, 'mainBookImage');
    } else if (mainImg && opt.cover_url && mainImg.src !== opt.cover_url) {
      mainImg.src = opt.cover_url;
    }

    if (window.history && window.history.replaceState) {
      const url = new URL(window.location.href);
      url.searchParams.set('seri', opt.slug);
      window.history.replaceState({}, '', url.toString());
    }
  }

  function escapeNovelHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  function incrementQty() {
    const input = document.getElementById('qty-input');
    const max = parseInt(input.getAttribute('max')) || 99;
    if (parseInt(input.value) < max) {
      input.value = parseInt(input.value) + 1;
    }
  }

  function decrementQty() {
    const input = document.getElementById('qty-input');
    if (parseInt(input.value) > 1) {
      input.value = parseInt(input.value) - 1;
    }
  }
</script>
@endpush
