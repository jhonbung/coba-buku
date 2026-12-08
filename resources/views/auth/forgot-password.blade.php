@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — BIANCA VEANA')

@section('content')
<div style="background: radial-gradient(circle at 50% 50%, #1c365d 0%, #172B49 100%); color: var(--ivory); padding: 50px 0; border-bottom: 2px solid var(--champagne-gold);">
  <div class="container" style="text-align: center;">
    <span class="hero-subtitle" style="justify-content: center;">PEMULIHAN AKUN PEMBACA</span>
    <h1 class="page-banner-title" style="margin: 8px 0;">LUPA KATA SANDI</h1>
    <p style="color: #BAC7D7; max-width: 580px; margin: 0 auto; font-size: 0.92rem;">
      Masukkan alamat email yang terdaftar untuk menerima tautan pengaturan ulang kata sandi akun Anda.
    </p>
  </div>
</div>

<div class="container" style="padding: 60px 24px 90px; max-width: 520px; margin: 0 auto;">
  <div style="background: var(--white); border: 1.5px solid var(--champagne-gold); border-radius: var(--radius-md); padding: 36px 32px; box-shadow: var(--shadow-md);">

    <div style="text-align: center; margin-bottom: 24px;">
      <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--ivory); color: var(--champagne-gold); display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin: 0 auto 12px; border: 1px solid var(--soft-beige);">
        <i class="fa-solid fa-key"></i>
      </div>
      <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--ocean-navy); margin: 0 0 4px;">Atur Ulang Kata Sandi</h2>
      <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0;">Kami akan mengirimkan tautan pemulihan ke kotak masuk email Anda.</p>
    </div>

    @if(session('success'))
      <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 22px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check" style="font-size: 1.1rem; color: #10B981;"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if($errors->any())
      <div style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 12px 16px; border-radius: 6px; font-size: 0.82rem; margin-bottom: 22px;">
        <ul style="margin: 0; padding-left: 18px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
      @csrf
      <div style="margin-bottom: 22px;">
        <label for="email" style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
          Alamat Email Terdaftar *
        </label>
        <div style="position: relative;">
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="contoh: pembaca@gmail.com" style="width: 100%; padding: 12px 14px 12px 40px; border: 1.5px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem; box-sizing: border-box;">
          <i class="fa-solid fa-envelope" style="position: absolute; left: 14px; top: 15px; color: #94A3B8; font-size: 0.95rem;"></i>
        </div>
      </div>

      <button type="submit" class="btn btn-gold" style="width: 100%; padding: 14px; font-size: 0.92rem; font-weight: 700; letter-spacing: 0.5px; border-radius: 6px;">
        <i class="fa-solid fa-paper-plane"></i> KIRIM TAUTAN RESET PASSWORD
      </button>
    </form>

    <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--soft-beige); text-align: center; font-size: 0.84rem; color: var(--text-muted);">
      Ingat kata sandi Anda?
      <a href="{{ route('login') }}" style="color: var(--ocean-navy); font-weight: 700; text-decoration: underline;">
        Kembali ke Halaman Login
      </a>
    </div>
  </div>
</div>
@endsection
