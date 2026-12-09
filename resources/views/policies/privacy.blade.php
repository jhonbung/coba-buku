@extends('layouts.app')

@section('title', 'Kebijakan Privasi — BIANCA VEANA')
@section('meta_description', 'Kebijakan Privasi perlindungan data pelanggan Bianca Veana Official Bookstore.')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-user-shield"></i> KEBIJAKAN RESMI</span>
    <h1 class="page-banner-title">KEBIJAKAN PRIVASI @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 620px; margin: 0 auto;">Komitmen keamanan data pribadi pembaca Bianca Veana Universe</p>
  </div>
</div>

<div class="container" style="padding: 50px 24px 80px; max-width: 860px;">
  <div class="bv-royal-panel" style="padding: 36px 32px; line-height: 1.85; color: var(--text-dark);">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 0 0 8px; font-size: 1.35rem;">1. Data yang Kami Kumpulkan</h2>
    <p>Saat Anda berbelanja, mendaftar akun, atau berlangganan info rilis buku, kami mengumpulkan nama, email aktif, nomor WhatsApp, serta alamat pengiriman (khusus pesanan fisik).</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">2. Penggunaan Data</h2>
    <p>Data digunakan untuk memproses invoice pembayaran, mengirimkan akses file PDF / Web Reader e-book ke email Anda, pengiriman resi ekspedisi fisik, serta notifikasi rilis karya terbaru apabila Anda mendaftar newsletter.</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">3. Perlindungan &amp; Pihak Ketiga</h2>
    <p>Kami tidak pernah menjual data pelanggan. Informasi hanya diteruskan seperlunya kepada penyedia gerbang pembayaran tepercaya (Duitku) dan mitra ekspedisi resmi (JNE, SiCepat, J&amp;T) untuk menyelesaikan pesanan Anda.</p>
  </div>
</div>
@endsection
