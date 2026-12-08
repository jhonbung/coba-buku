@extends('emails.layout', ['emailTitle' => 'Atur Ulang Kata Sandi'])

@section('content')
  <h2 style="margin: 0 0 10px; font-family: Georgia, serif; color: #172B49; font-size: 20px;">
    Halo {{ $recipientName }},
  </h2>
  <p style="margin: 0 0 16px;">
    Kami menerima permintaan untuk mengatur ulang kata sandi akun pembaca Anda di <strong>Bianca Veana Official Bookstore</strong>.
  </p>

  <div style="text-align: center; margin: 24px 0;">
    <a href="{{ $resetUrl }}" style="display: inline-block; background: #C6A16B; color: #0B1424; text-decoration: none; font-weight: 700; padding: 12px 26px; border-radius: 6px; font-size: 14px;">
      Atur Ulang Kata Sandi
    </a>
  </div>

  <p style="font-size: 13px; color: #475569; margin: 0 0 12px;">
    Tautan ini berlaku selama <strong>60 menit</strong>. Jika Anda tidak merasa meminta reset kata sandi, silakan abaikan email ini.
  </p>
  <p style="font-size: 11px; color: #94A3B8; word-break: break-all;">
    Jika tombol tidak berfungsi, salin dan buka tautan berikut di browser:<br>
    {{ $resetUrl }}
  </p>
@endsection
