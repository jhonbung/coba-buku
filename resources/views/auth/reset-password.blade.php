@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru — BIANCA VEANA')

@section('content')
<div style="background: radial-gradient(circle at 50% 50%, #1c365d 0%, #172B49 100%); color: var(--ivory); padding: 50px 0; border-bottom: 2px solid var(--champagne-gold);">
  <div class="container" style="text-align: center;">
    <span class="hero-subtitle" style="justify-content: center;">PEMULIHAN AKUN PEMBACA</span>
    <h1 class="page-banner-title" style="margin: 8px 0;">BUAT KATA SANDI BARU</h1>
    <p style="color: #BAC7D7; max-width: 580px; margin: 0 auto; font-size: 0.92rem;">
      Silakan buat kata sandi baru minimal 6 karakter untuk mengamankan akun dan koleksi e-book Anda.
    </p>
  </div>
</div>

<div class="container" style="padding: 60px 24px 90px; max-width: 520px; margin: 0 auto;">
  <div style="background: var(--white); border: 1.5px solid var(--champagne-gold); border-radius: var(--radius-md); padding: 36px 32px; box-shadow: var(--shadow-md);">

    @if($errors->any())
      <div style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 12px 16px; border-radius: 6px; font-size: 0.82rem; margin-bottom: 22px;">
        <ul style="margin: 0; padding-left: 18px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">

      <div style="margin-bottom: 18px;">
        <label for="email" style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
          Alamat Email *
        </label>
        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required style="width: 100%; padding: 12px 14px; border: 1.5px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem; box-sizing: border-box;">
      </div>

      <div style="margin-bottom: 18px;">
        <label for="password" style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
          Kata Sandi Baru (Min. 6 Karakter) *
        </label>
        <div style="position: relative;">
          <input type="password" id="password" name="password" required minlength="6" placeholder="Masukkan kata sandi baru" style="width: 100%; padding: 12px 44px 12px 14px; border: 1.5px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem; box-sizing: border-box;">
          <button type="button" onclick="togglePasswordField('password', this)" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: #94A3B8; cursor: pointer; padding: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>

      <div style="margin-bottom: 24px;">
        <label for="password_confirmation" style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
          Konfirmasi Kata Sandi Baru *
        </label>
        <div style="position: relative;">
          <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" placeholder="Ulangi kata sandi baru" style="width: 100%; padding: 12px 44px 12px 14px; border: 1.5px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem; box-sizing: border-box;">
          <button type="button" onclick="togglePasswordField('password_confirmation', this)" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: #94A3B8; cursor: pointer; padding: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-gold" style="width: 100%; padding: 14px; font-size: 0.92rem; font-weight: 700; letter-spacing: 0.5px; border-radius: 6px;">
        <i class="fa-solid fa-check"></i> SIMPAN KATA SANDI BARU
      </button>
    </form>
  </div>
</div>
@endsection
