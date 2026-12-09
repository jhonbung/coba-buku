@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan (404) — BIANCA VEANA')

@section('content')
<div class="container" style="padding: 80px 24px 100px; max-width: 680px; margin: 0 auto; text-align: center;">
  <div class="bv-royal-panel" style="padding: 50px 32px;">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <div style="width: 78px; height: 78px; border-radius: 50%; background: var(--ocean-navy); color: var(--champagne-gold); display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; margin-bottom: 20px; border: 2px solid var(--champagne-gold); box-shadow: var(--shadow-md);">
      <i class="fa-solid fa-compass"></i>
    </div>
    <div style="font-size: 0.78rem; letter-spacing: 3px; color: var(--gold-text); font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">
      KESALAHAN 404
    </div>
    <h1 style="font-family: var(--font-serif); font-size: clamp(1.75rem, 4vw, 2.3rem); color: var(--ocean-navy); margin: 0 0 14px;">
      Halaman Tidak Ditemukan
    </h1>
    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.7; max-width: 500px; margin: 0 auto 28px;">
      Maaf, halaman atau produk yang Anda cari mungkin telah dipindahkan, belum dipublikasikan, atau tautannya keliru.
    </p>

    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="btn btn-gold" style="padding: 12px 24px; font-weight: 700;">
        <i class="fa-solid fa-house"></i> Kembali ke Beranda
      </a>
      <a href="{{ route('novels.index') }}" class="btn btn-outline-gold" style="padding: 12px 22px; font-weight: 700;">
        <i class="fa-solid fa-book-open"></i> Jelajahi Novel
      </a>
      <a href="{{ route('ebooks.index') }}" class="btn btn-outline-gold" style="padding: 12px 22px; font-weight: 700;">
        <i class="fa-solid fa-tablet-screen-button"></i> Lihat E-Book
      </a>
    </div>
  </div>
</div>
@endsection
