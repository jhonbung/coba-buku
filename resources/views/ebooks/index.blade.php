@extends('layouts.app')

@section('title', 'Katalog E-Books & Bab Digital — BIANCA VEANA')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-tablet-screen-button"></i> DIGITAL BOOKSTORE</span>
    <h1 class="page-banner-title">E-BOOKS BIANCA VEANA UNIVERSE @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 680px; margin: 0 auto; line-height: 1.8;">
      Nikmati kemudahan membaca kisah-kisah Notonegoro kapan saja dan di mana saja. Pembeli akan menerima link Google Drive dan file PDF resmi secara instan ke email setelah pembayaran terkonfirmasi.
    </p>
  </div>
</div>

<div class="container" style="padding: 40px 16px;">
  <div class="novel-group-container">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <!-- Section Title & Explanation -->
    <div class="section-header" style="text-align: left; margin-bottom: 30px;">
      <span class="section-tag"><i class="fa-solid fa-tablet-screen-button"></i> DIGITAL UNIVERSE BOOKSTORE</span>
      <h2 class="section-title" style="font-size: 2.1rem; line-height: 1.25;">KATALOG E-BOOKS & SERIAL BAB @include('partials.royal_ornament', ['variant' => 'flourish'])</h2>
      <p style="color: var(--text-muted); font-size: 0.95rem; max-width: 720px; line-height: 1.7;">
        Pilih judul buku favorit Anda di bawah ini untuk melihat dan membeli <strong>Part E-Book</strong> (baca bertahap per bab hemat) atau <strong>E-Book Lengkap</strong>. Akses PDF & tautan Google Drive langsung dikirim instan tanpa biaya ongkir.
      </p>
    </div>

    <!-- Outer 1-Title-Per-Book Slider / Track: Mantra, Hierarchy, Fate, Serenity -->
    <div class="novel-slider-container" style="margin-bottom: 10px;">
    <button type="button" class="slider-arrow-btn prev" onclick="slideNovelTrack('track-ebooks', -1)" aria-label="Geser ke kiri" title="Buku Sebelumnya">
      <i class="fa-solid fa-chevron-left"></i>
    </button>

    <div class="novel-slider-track" id="track-ebooks">
      @foreach($ebookTitles as $book)
        @php
          $parts = $book->ebookParts->filter(fn ($p) => ($p->is_published ?? true) && (int) $p->price > 0)->values();
          $chaptersOnly = $parts->whereNotNull('part_number');
          $chapterCount = $chaptersOnly->count();
          $hasFull = $parts->whereNull('part_number')->count() > 0;
          $minPrice = $parts->min('price') ?: 0;
        @endphp
        <div class="product-card novel-slide-card" style="border: 1.5px solid var(--soft-beige); background: var(--white); display: flex; flex-direction: column; justify-content: space-between; transition: all 0.25s ease;">
          <div class="card-image-wrap" style="aspect-ratio: 4/5;">
            <img src="{{ asset($book->effective_ebook_cover) }}" alt="Cover E-Book {{ $book->title }}" loading="lazy">
            <div class="card-badge-bar">
              <span class="badge-series" style="background: var(--ocean-navy); color: var(--champagne-gold); font-weight: 700;">
                {{ $book->series_number ?? 'SERI NOTONEGORO' }}
              </span>
              @if($book->is_preorder)
                <span class="badge-preorder">DIGITAL PO</span>
              @endif
            </div>
          </div>

          <div class="card-details" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <span class="product-series" style="color: var(--champagne-gold); font-weight: 700; font-size: 0.74rem;">
                {{ $book->series_name }}
              </span>
              <h3 class="product-title" style="font-size: 1.25rem; line-height: 1.2; margin: 6px 0 8px;">
                {{ $book->title }}
              </h3>
              
              <p style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 14px; line-height: 1.5;">
                {{ Str::limit($book->synopsis, 85) }}
              </p>

              <!-- Parts Summary Badge -->
              <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 6px; padding: 10px 12px; margin-bottom: 16px;">
                <div style="font-size: 0.75rem; font-weight: 700; color: #1E40AF; display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                  <i class="fa-solid fa-tablet-screen-button" style="color: #2563EB;"></i> Pilihan Digital Tersedia:
                </div>
                <div style="font-size: 0.74rem; color: #1E40AF; line-height: 1.45;">
                  @if($chapterCount > 0)
                    • {{ $chapterCount }} Part Serial Bab Tersedia<br>
                  @endif
                  @if($hasFull)
                    • 1 E-Book Edisi Lengkap
                  @elseif($chapterCount === 0)
                    • Segera Hadir
                  @endif
                </div>
              </div>
            </div>

            <div>
              <div class="product-price-row" style="margin-bottom: 12px;">
                <div>
                  <span style="font-size: 0.72rem; color: var(--text-muted); display: block;">{{ $minPrice > 0 ? 'Mulai dari:' : 'Status:' }}</span>
                  @if($minPrice > 0)
                    <span class="price-current" style="font-size: 1.15rem; color: #15803D;">Rp {{ number_format($minPrice, 0, ',', '.') }}</span>
                  @else
                    <span class="price-current" style="font-size: 0.98rem; color: var(--text-muted);">Segera Hadir</span>
                  @endif
                </div>
                <span style="font-size: 0.68rem; font-weight: 700; color: #15803D; background: #DCFCE7; padding: 2px 6px; border-radius: 4px;">
                  <i class="fa-solid fa-check"></i> Bebas Ongkir
                </span>
              </div>

              <a href="{{ route('ebooks.show', $book->slug) }}" class="btn-card btn-card-primary" style="width: 100%; text-align: center; padding: 12px 10px; font-size: 0.85rem; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;">
                <span>Buka & Pilih Bab E-Book</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <button type="button" class="slider-arrow-btn next" onclick="slideNovelTrack('track-ebooks', 1)" aria-label="Geser ke kanan" title="Buku Berikutnya">
      <i class="fa-solid fa-chevron-right"></i>
    </button>
  </div>
  </div>

  <!-- Notice switch to physical -->
  <div class="ebook-switch-banner bv-royal-panel" style="padding: 22px 28px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 40px;">
    <div style="display: flex; align-items: center; gap: 16px;">
      <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--ivory); color: var(--champagne-gold); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
        <i class="fa-solid fa-book-open"></i>
      </div>
      <div>
        <strong style="color: var(--ocean-navy); font-size: 1rem; display: block; margin-bottom: 2px;">Lebih Suka Membaca Buku Cetak Fisik?</strong>
        <span style="font-size: 0.85rem; color: var(--text-muted);">
          Judul-judul di atas juga tersedia dalam bentuk novel cetak resmi bertandatangan dengan dust jacket & photocard eksklusif.
        </span>
      </div>
    </div>
    <a href="{{ route('novels.index') }}" class="btn btn-gold ebook-switch-btn" style="padding: 12px 22px; font-size: 0.82rem; white-space: nowrap;">
      <i class="fa-solid fa-layer-group"></i> Katalog Novel Cetak Fisik
    </a>
  </div>

  <!-- How E-Book Works Guide -->
  <div class="ebook-guide-card bv-royal-panel" style="padding: 36px 28px;">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <h3 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--ocean-navy); margin-bottom: 20px; text-align: center;">
      <i class="fa-solid fa-circle-question" style="color: var(--champagne-gold);"></i> Bagaimana Cara Kerja Pembelian E-Book?
    </h3>
    <div class="ebook-steps-grid" style="margin-top: 30px;">
      <div style="text-align: center;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--ivory); color: var(--champagne-gold); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 700; margin: 0 auto 16px; border: 1px solid var(--champagne-gold);">1</div>
        <h4 style="color: var(--ocean-navy); margin-bottom: 8px;">Pilih & Checkout</h4>
        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6;">Pilih judul e-book atau bab, masukkan email aktif Anda pada saat pembayaran.</p>
      </div>

      <div style="text-align: center;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--ivory); color: var(--champagne-gold); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 700; margin: 0 auto 16px; border: 1px solid var(--champagne-gold);">2</div>
        <h4 style="color: var(--ocean-navy); margin-bottom: 8px;">Bayar via QRIS / VA</h4>
        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6;">Sistem kami memverifikasi pembayaran Anda secara instan dan tanpa biaya kirim.</p>
      </div>

      <div style="text-align: center;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--ivory); color: var(--champagne-gold); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 700; margin: 0 auto 16px; border: 1px solid var(--champagne-gold);">3</div>
        <h4 style="color: var(--ocean-navy); margin-bottom: 8px;">Akses File Otomatis</h4>
        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6;">File PDF resolusi tinggi dan tautan Google Drive langsung terbuka di layar & dikirim ke email Anda.</p>
      </div>
    </div>
  </div>
</div>
@endsection
