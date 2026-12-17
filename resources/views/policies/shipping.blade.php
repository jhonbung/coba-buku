@extends('layouts.app')

@section('title', 'Pengiriman & Pengembalian — BIANCA VEANA')
@section('meta_description', 'Informasi jadwal pre-order, pengemasan, tarif ongkir, pengiriman e-book, dan syarat pengembalian barang Bianca Veana Bookstore.')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-truck-fast"></i> INFORMASI PESANAN</span>
    <h1 class="page-banner-title">PENGIRIMAN &amp; PENGEMBALIAN @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 640px; margin: 0 auto;">Panduan pengiriman buku fisik dari Cinere, Depok dan aktivasi e-book instan</p>
  </div>
</div>

<div class="container" style="padding: 50px 24px 80px; max-width: 860px;">
  <div class="bv-royal-panel" style="padding: 36px 32px; line-height: 1.85; color: var(--text-dark);">
    @include('partials.royal_ornament', ['variant' => 'card'])
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 0 0 8px; font-size: 1.35rem;">1. Pengiriman Buku Fisik &amp; Merchandise</h2>
    <p>Pesanan fisik dikirim dari gudang resmi kami di <strong>Jl. Lawu No. 284, Mega Metropolitan Cinere, Kota Depok</strong> menggunakan ekspedisi <strong>JNE, SiCepat, dan J&amp;T Express</strong>. Setiap paket dilapisi bubble wrap tebal dan kardus pelindung.</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">2. Estimasi Produk Pre-Order (PO)</h2>
    <p>Produk bertanda <strong>Pre-Order (PO)</strong> diproduksi khusus secara eksklusif di percetakan dengan estimasi proses produksi dan pengiriman <strong>sesuai keterangan hari yang tertera pada masing-masing produk</strong> sejak pembayaran terkonfirmasi.</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">3. Pengiriman E-Book Digital (Instan &amp; Rp 0 Ongkir)</h2>
    <p>Pembelian e-book atau serial bab tidak dikenakan biaya pengiriman. Setelah pembayaran lunas, Anda langsung dapat membaca di <strong>Web Novel Reader</strong> dan menerima tautan Google Drive / PDF ke email yang didaftarkan saat checkout.</p>
    <h2 style="font-family: var(--font-serif); color: var(--ocean-navy); margin: 22px 0 8px; font-size: 1.35rem;">4. Ketentuan Penukaran &amp; Retur</h2>
    <p>Penukaran buku hanya berlaku untuk cacat cetak/produksi berat (halaman hilang, terbalik, atau sobek dari pabrik). Pembeli wajib melampirkan <strong>video unboxing utuh tanpa jeda</strong> sejak paket tersegel, maksimal <strong>3 × 24 jam</strong> setelah paket diterima ke WhatsApp <strong>0817752901</strong>.</p>
  </div>
</div>
@endsection
