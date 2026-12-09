@extends('layouts.app')

@section('title', 'Syarat & Ketentuan — BIANCA VEANA')
@section('meta_description', 'Syarat dan Ketentuan resmi penggunaan website dan pembelian produk di Bianca Veana Official Bookstore.')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-scale-balanced"></i> KEBIJAKAN RESMI</span>
    <h1 class="page-banner-title">SYARAT &amp; KETENTUAN @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 620px; margin: 0 auto;">Bianca Veana Universe — Terakhir diperbarui: Desember 2026</p>
  </div>
</div>

<div class="container" style="padding: 50px 24px 80px; max-width: 860px;">
  <div class="bv-royal-panel" style="padding: 36px 32px; line-height: 1.85; color: var(--text-dark);">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <p>Selamat datang di Bianca Veana Universe, situs web resmi Bianca Veana Bookstore. Dengan mengakses situs web ini dan melakukan pemesanan, Anda menyetujui syarat dan ketentuan berikut:</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">1. Penggunaan Situs Web</h2>
    <p>Situs web ini menyediakan informasi dan penjualan resmi karya novel cetak, e-book digital, paket bundle, dan merchandise resmi Bianca Veana. Pengguna dilarang menyalahgunakan situs untuk spam, penipuan transaksi, atau distribusi ilegal.</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">2. Pemesanan, Harga &amp; Pembayaran</h2>
    <p>Harga produk dinyatakan dalam Rupiah (IDR). Pembayaran diproses secara resmi melalui gerbang pembayaran Duitku (QRIS, Virtual Account Bank, E-Wallet). Pesanan yang belum dibayar akan kedaluwarsa otomatis setelah 24 jam.</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">3. Kekayaan Intelektual &amp; Lisensi E-Book</h2>
    <p>Pembelian novel cetak maupun e-book digital memberikan hak baca pribadi bagi pembeli, bukan hak penggandaan atau penyebaran ulang secara komersial maupun gratis.</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">4. Kontak Resmi</h2>
    <p>Pertanyaan terkait pesanan dapat disampaikan melalui WhatsApp Customer Care <strong>0817752901</strong> atau email <strong>biancanovelbook@gmail.com</strong>.</p>
  </div>
</div>
@endsection
