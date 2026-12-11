@extends('layouts.app')

@php
  $author = $author ?? \App\Models\SiteSetting::defaultAuthorPage();
  $profileImgRaw = trim((string) ($author['profile_image'] ?? 'images/mantra_boxset.svg'));
  $profileImgSrc = (str_starts_with($profileImgRaw, 'http://') || str_starts_with($profileImgRaw, 'https://'))
    ? $profileImgRaw
    : asset(ltrim($profileImgRaw, '/'));
  $bioHtml = \App\Models\Product::sanitizeManuscriptContent((string) ($author['bio_content'] ?? ''));
@endphp

@section('title', $author['page_title'] ?? 'About the Author — BIANCA VEANA')
@section('meta_description', 'Mengenal Bianca Veana, penulis serial The Seven Notonegoro Series dan karya romansa eksklusif Bianca Veana Universe.')
@section('og_title', ($author['banner_title'] ?? 'BIANCA VEANA') . ' — Official Bookstore')
@section('og_description', 'Mengenal Bianca Veana dan seluruh koleksi novel cetak serta e-book resmi Bianca Veana Universe.')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container text-center" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-feather"></i> {{ $author['banner_badge'] ?? 'LITERARY CREATOR' }}</span>
    <h1 class="page-banner-title">{{ $author['banner_title'] ?? 'BIANCA VEANA' }} @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    @if(!empty($author['banner_quote']))
      <p style="max-width: 680px; margin: 0 auto; font-size: 1.1rem; font-style: italic;">
        {{ $author['banner_quote'] }}
      </p>
    @endif
  </div>
</div>

<div class="container" style="padding: 60px 24px;">
  <!-- Bio Grid -->
  <div class="bv-royal-panel" style="padding: 36px 32px; margin-bottom: 60px;">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <div class="product-detail-layout" style="align-items: center;">
    <div>
      <div style="background: var(--ocean-navy-deep); padding: 24px; border-radius: var(--radius-md); border: 2px solid var(--champagne-gold); box-shadow: var(--shadow-lg); text-align: center;">
        <img src="{{ $profileImgSrc }}" alt="{{ $author['banner_title'] ?? 'Bianca Veana Universe' }}" style="max-height: 480px; margin: 0 auto; border-radius: var(--radius-sm); object-fit: contain;" onerror="this.onerror=null; this.src='{{ asset('images/mantra_boxset.svg') }}';">
      </div>
      @if(!empty($author['instagram_url']) || !empty($author['instagram_handle']) || !empty($author['tiktok_url']) || !empty($author['tiktok_handle']))
        <div style="display: flex; justify-content: center; gap: 14px; margin-top: 24px; flex-wrap: wrap;">
          @if(!empty($author['instagram_url']) || !empty($author['instagram_handle']))
            @php
              $igLabel = $author['instagram_handle'] ?: '@Biancaveana';
              $igUrl = $author['instagram_url'] ?: 'https://instagram.com/' . ltrim($igLabel, '@');
            @endphp
            <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold" style="padding: 10px 20px; font-size: 0.78rem;">
              <i class="fa-brands fa-instagram"></i> {{ $igLabel }}
            </a>
          @endif
          @if(!empty($author['tiktok_url']) || !empty($author['tiktok_handle']))
            @php
              $ttLabel = $author['tiktok_handle'] ?: '@Biancaveana';
              $ttUrl = $author['tiktok_url'] ?: 'https://tiktok.com/@' . ltrim($ttLabel, '@');
            @endphp
            <a href="{{ $ttUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-gold" style="color: var(--ocean-navy); border-color: var(--ocean-navy); padding: 10px 20px; font-size: 0.78rem;">
              <i class="fa-brands fa-tiktok"></i> {{ $ttLabel }}
            </a>
          @endif
        </div>
      @endif
    </div>

    <div>
      <span class="section-tag">{{ $author['bio_tag'] ?? 'BIOGRAFI & PROFIL' }}</span>
      <h2 style="font-family: var(--font-serif); font-size: 2.4rem; color: var(--ocean-navy); margin-bottom: 20px;">
        {{ $author['bio_heading'] ?? 'Menghidupkan Kompleksitas Hati & Keagungan Royalti' }}
      </h2>
      <div class="author-bio-body" style="font-size: 1rem; line-height: 1.9; color: var(--text-dark);">
        {!! $bioHtml !!}
      </div>
    </div>
  </div>
  </div>

  @if(!empty($author['show_works']) && $books->isNotEmpty())
  <!-- Bibliography / List of Works -->
  <div class="novel-group-container">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <div class="section-header" style="margin-bottom: 34px;">
      <span class="section-tag">{{ $author['works_tag'] ?? 'BIBLIOGRAPHY & WORKS' }}</span>
      <h2 class="section-title">{{ $author['works_title'] ?? 'DAFTAR KARYA BIANCA VEANA' }} @include('partials.royal_ornament', ['variant' => 'flourish'])</h2>
      <div class="section-divider"></div>
    </div>

    <div class="series-grid">
    @foreach($books as $book)
      <div class="product-card" style="background: var(--white);">
        <div class="card-image-wrap">
          <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}">
        </div>
        <div class="card-details">
          <span class="product-series">{{ $book->series_name }}</span>
          <h3 class="product-title">{{ $book->title }}</h3>
          <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 16px;">{{ $book->genre }}</p>
          <div class="card-actions" style="margin-top: auto;">
            <a href="{{ route('novels.show', $book->slug) }}" class="btn-card btn-card-primary">
              Lihat Koleksi
            </a>
          </div>
        </div>
      </div>
    @endforeach
    </div>
  </div>
  @endif
</div>

<style>
  .author-bio-body p,
  .author-bio-body div {
    margin-bottom: 18px;
  }
  .author-bio-body p:last-child,
  .author-bio-body div:last-child {
    margin-bottom: 0;
  }
  .author-bio-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 12px 0;
  }
</style>
@endsection
