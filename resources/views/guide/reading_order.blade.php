@extends('layouts.app')

@section('title', 'Panduan Urutan Baca (Mulai dari Sini) — BIANCA VEANA')
@section('meta_description', 'Bingung mulai membaca karya Bianca Veana dari mana? Ikuti panduan kronologis The Seven Notonegoro Series, novel standalone, dan pilihan format cetak vs e-book.')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-compass"></i> PANDUAN PEMBACA BARU</span>
    <h1 class="page-banner-title">MULAI DARI SINI: URUTAN BACA @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 680px; margin: 0 auto; line-height: 1.8;">
      Ikuti urutan kronologis semesta <strong>The Seven Notonegoro Series</strong> dan karya standalone Bianca Veana agar Anda menikmati setiap keterkaitan alur cerita secara utuh.
    </p>
  </div>
</div>

<div class="container" style="padding: 50px 24px 80px; max-width: 1020px;">
  <div class="bv-royal-panel" style="padding: 34px 28px; margin-bottom: 36px;">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <div style="margin-bottom: 24px;">
      <span class="section-tag">RANGKAIAN UTAMA</span>
      <h2 style="font-family: var(--font-serif); font-size: 1.9rem; color: var(--ocean-navy); margin: 6px 0;">
        Urutan Baca The Seven Notonegoro Series
      </h2>
      <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.65; margin: 0;">
        Setiap seri mengangkat kisah penerus keluarga Notonegoro yang saling bersinggungan. Disarankan membaca berurutan dari Seri I:
      </p>
    </div>

    <div style="display: flex; flex-direction: column; gap: 16px;">
      @forelse($seriesBooks as $idx => $book)
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 20px; background: #FFFDF9; border: 1px solid var(--soft-beige); border-radius: 10px; padding: 18px 20px; flex-wrap: wrap;">
          <div style="display: flex; align-items: center; gap: 16px; flex: 1; min-width: 240px;">
            <div style="width: 42px; height: 42px; border-radius: 50%; background: var(--ocean-navy); color: var(--champagne-gold); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; flex-shrink: 0; border: 1.5px solid var(--champagne-gold);">
              {{ $idx + 1 }}
            </div>
            <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}" loading="lazy" style="width: 56px; height: 74px; object-fit: cover; border-radius: 5px; border: 1px solid var(--soft-beige); flex-shrink: 0;">
            <div>
              <div style="font-size: 0.72rem; font-weight: 700; color: var(--gold-text); text-transform: uppercase; letter-spacing: 0.8px;">
                {{ $book->series_number ?? ('URUTAN KE-' . ($idx + 1)) }}
              </div>
              <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ocean-navy); margin: 2px 0 4px;">
                {{ $book->title }}
              </h3>
              <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0; line-height: 1.5;">
                {{ Str::limit($book->synopsis, 130) }}
              </p>
            </div>
          </div>

          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('novels.show', $book->slug) }}" class="btn btn-gold" style="padding: 9px 16px; font-size: 0.8rem; font-weight: 700;">
              <i class="fa-solid fa-book"></i> Novel Cetak
            </a>
            <a href="{{ route('ebooks.show', $book->slug) }}" class="btn btn-outline-gold" style="padding: 9px 16px; font-size: 0.8rem; font-weight: 700;">
              <i class="fa-solid fa-tablet-screen-button"></i> E-Book &amp; Bab
            </a>
          </div>
        </div>
      @empty
        <p style="color: var(--text-muted);">Koleksi seri sedang diperbarui.</p>
      @endforelse
    </div>
  </div>

  @if($standaloneBooks->count() > 0)
    <div class="bv-royal-panel" style="padding: 32px 28px; margin-bottom: 36px;">
      @include('partials.royal_ornament', ['variant' => 'card'])
      <span class="section-tag">DAPAT DIBACA KAPAN SAJA</span>
      <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--ocean-navy); margin: 6px 0 10px;">
        Novel Mandiri (Standalone Novels)
      </h2>
      <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">
        Ingin langsung membaca satu kisah utuh tanpa harus mengikuti seri? Judul berikut berdiri sendiri dan tamat dalam satu buku:
      </p>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px;">
        @foreach($standaloneBooks as $sBook)
          <div style="background: #FFFDF9; border: 1px solid var(--soft-beige); border-radius: 10px; padding: 18px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px;">
            <div>
              <h3 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--ocean-navy); margin: 0 0 6px;">{{ $sBook->title }}</h3>
              <p style="font-size: 0.82rem; color: var(--text-muted); line-height: 1.55; margin: 0;">{{ Str::limit($sBook->synopsis, 115) }}</p>
            </div>
            <a href="{{ route('novels.show', $sBook->slug) }}" class="btn btn-gold" style="padding: 9px 16px; font-size: 0.8rem; font-weight: 700; text-align: center;">
              Lihat Detail Novel
            </a>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <div class="bv-royal-panel" style="padding: 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
    <div>
      <strong style="color: var(--ocean-navy); font-size: 1.05rem; display: block; margin-bottom: 4px;">Masih bingung memilih antara Buku Cetak atau E-Book?</strong>
      <span style="font-size: 0.86rem; color: var(--text-muted);">Cek jawaban lengkap seputar pengiriman, estimasi pre-order 45–60 hari, dan pengiriman e-book instan.</span>
    </div>
    <a href="{{ route('faq') }}" class="btn btn-outline-gold" style="padding: 10px 20px; font-weight: 700;">
      <i class="fa-solid fa-circle-question"></i> Baca FAQ Resmi
    </a>
  </div>
</div>
@endsection
