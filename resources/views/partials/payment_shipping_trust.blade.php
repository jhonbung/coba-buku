@php
  $isDigitalOnly = $isDigitalOnly ?? false;
@endphp
<div style="background: #FAF8F5; border: 1px solid var(--soft-beige); border-radius: 8px; padding: 14px 16px; margin-top: 14px; font-size: 0.78rem; color: var(--text-dark);">
  <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: {{ $isDigitalOnly ? '4px' : '8px' }};">
    <strong style="color: var(--ocean-navy); display: inline-flex; align-items: center; gap: 6px;">
      <i class="fa-solid fa-shield-halved" style="color: var(--champagne-gold);"></i> Metode Pembayaran Resmi (Duitku):
    </strong>
    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
      <span style="background: #FFF; border: 1px solid #CBD5E1; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 700; color: #0F172A;">QRIS</span>
      <span style="background: #FFF; border: 1px solid #CBD5E1; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 700; color: #0F172A;">BCA / Mandiri / BNI / BRI VA</span>
      <span style="background: #FFF; border: 1px solid #CBD5E1; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 700; color: #0F172A;">OVO / DANA / ShopeePay</span>
    </div>
  </div>
  @if($isDigitalOnly)
    <div style="color: #15803D; font-weight: 600;">
      <i class="fa-solid fa-bolt"></i> Pengiriman Digital Instan (Rp 0 Ongkir) — otomatis aktif setelah pembayaran terverifikasi.
    </div>
  @else
    <div style="color: var(--text-muted); line-height: 1.5;">
      <i class="fa-solid fa-truck-fast" style="color: var(--champagne-gold);"></i>
      Estimasi ongkir dari <strong>Cinere, Depok</strong> via <strong>JNE, SiCepat, &amp; J&amp;T</strong>: Jabodetabek mulai <strong>Rp 8.500–Rp 12.000/kg</strong>, luar Jabodetabek dihitung otomatis di checkout. <a href="{{ route('faq') }}" style="color: var(--ocean-navy); font-weight: 600; text-decoration: underline;">Lihat FAQ Pengiriman</a>
    </div>
  @endif
</div>
