@extends('layouts.app')

@section('title', 'Hak Cipta & Lisensi — BIANCA VEANA')
@section('meta_description', 'Ketentuan Hak Cipta karya sastra, karakter, naskah digital, dan ilustrasi resmi Bianca Veana Universe.')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-copyright"></i> HAK KEKAYAAN INTELEKTUAL</span>
    <h1 class="page-banner-title">HAK CIPTA &amp; LISENSI @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 620px; margin: 0 auto;">Perlindungan karya asli Bianca Veana Universe</p>
  </div>
</div>

<div class="container" style="padding: 50px 24px 80px; max-width: 860px;">
  <div class="bv-royal-panel" style="padding: 36px 32px; line-height: 1.85; color: var(--text-dark);">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <p>Seluruh karya yang diterbitkan dalam Bianca Veana Universe, termasuk namun tidak terbatas pada seri <em>The Seven Notonegoro Series</em> (<em>Mantra, Hierarchy, Fate, Serenity</em>), novel standalone, karakter, naskah, ilustrasi, desain sampul, serta aset visual dilindungi oleh Undang-Undang Hak Cipta.</p>
    <p style="margin-top: 14px;">Dilarang keras menyalin, mereproduksi, memperjualbelikan ulang file PDF/e-book bajakan, atau mendistribusikan konten berbayar tanpa izin tertulis resmi dari Bianca Veana Publishing.</p>
  </div>
</div>
@endsection
