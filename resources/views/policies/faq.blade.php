@extends('layouts.app')

@section('title', 'FAQ & Bantuan Pembeli — BIANCA VEANA')
@section('meta_description', 'Pertanyaan yang sering diajukan seputar pemesanan novel fisik, estimasi pre-order, metode pembayaran, dan akses e-book Bianca Veana.')

@section('content')
<div class="bv-page-banner">
  @include('partials.royal_ornament', ['variant' => 'card'])
  <div class="container" style="text-align: center; position: relative; z-index: 2;">
    <span class="hero-subtitle" style="justify-content: center;"><i class="fa-solid fa-circle-question"></i> PUSAT BANTUAN</span>
    <h1 class="page-banner-title">PERTANYAAN UMUM (FAQ) @include('partials.royal_ornament', ['variant' => 'flourish'])</h1>
    <p style="max-width: 640px; margin: 0 auto;">Semua jawaban seputar pembelian buku cetak, pre-order, metode bayar, dan akses e-book digital</p>
  </div>
</div>

<div class="container" style="padding: 50px 24px 80px; max-width: 880px;">
  <div style="display: flex; flex-direction: column; gap: 18px;">
    @php
      $faqs = [
        [
          'q' => 'Apakah saya harus membuat akun dulu untuk membeli buku atau e-book?',
          'a' => 'Tidak wajib! Anda bisa langsung memasukkan buku ke keranjang dan checkout sebagai tamu. Namun jika Anda membuat akun, seluruh riwayat pesanan dan perpustakaan e-book Anda akan tersimpan rapi sehingga mudah dibuka kapan saja dari perangkat mana pun.'
        ],
        [
          'q' => 'Metode pembayaran apa saja yang tersedia?',
          'a' => 'Pembayaran diproses otomatis via Duitku Payment Gateway: mendukung QRIS (semua e-wallet & m-banking), Virtual Account BCA, Mandiri, BNI, BRI, serta OVO, DANA, dan ShopeePay.'
        ],
        [
          'q' => 'Berapa lama proses pengiriman produk Pre-Order (PO)?',
          'a' => 'Produk bertanda Pre-Order diproduksi eksklusif sesuai pesanan dengan estimasi waktu pengerjaan sesuai keterangan pada masing-masing halaman produk (umumnya berkisar 14 – 60 hari kerja tergantung edisi) setelah pembayaran terkonfirmasi. Nomor resi otomatis dikirimkan ke email Anda saat paket dikirim.'
        ],
        [
          'q' => 'Bagaimana cara mendapatkan e-book setelah membayar?',
          'a' => 'Begitu pembayaran lunas, tombol "Baca Sekarang di Web" dan tautan Google Drive langsung muncul di halaman Invoice Sukses serta dikirim otomatis ke alamat email yang Anda isi saat checkout.'
        ],
        [
          'q' => 'Bagaimana syarat pengembalian jika buku fisik rusak saat tiba?',
          'a' => 'Jika terdapat cacat cetak berat, hubungi WhatsApp CS 0817752901 maksimal 3 × 24 jam setelah barang tiba dengan menyertakan video unboxing lengkap tanpa terputus sejak paket masih tersegel.'
        ],
      ];
    @endphp

    @foreach($faqs as $faq)
      <div class="bv-royal-panel" style="padding: 22px 26px;">
        <h2 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--ocean-navy); margin: 0 0 8px;">
          {{ $faq['q'] }}
        </h2>
        <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.7; margin: 0;">
          {{ $faq['a'] }}
        </p>
      </div>
    @endforeach
  </div>
</div>
@endsection
