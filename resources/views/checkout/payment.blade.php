@extends('layouts.app')

@section('title', 'Pembayaran QRIS — ' . $order->order_number . ' — BIANCA VEANA')

@section('content')
<div class="container" style="padding: 60px 20px; max-width: 860px;">
  
  <div style="text-align: center; margin-bottom: 36px;">
    <span class="section-label">GERBANG PEMBAYARAN RESMI</span>
    <h1 style="font-family: var(--font-serif); font-size: 2.2rem; color: var(--ocean-navy); margin: 6px 0 10px;">
      Selesaikan Pembayaran QRIS
    </h1>
    <p style="color: var(--text-muted); font-size: 0.95rem;">
      Pesanan <strong style="color: var(--ocean-navy);">#{{ $order->order_number }}</strong> siap diproses secara instan melalui <strong>KiPay QRIS</strong> (Semua Bank & E-Wallet).
    </p>
  </div>

  <div style="background: var(--white); border-radius: var(--radius-lg); border: 1.5px solid var(--champagne-gold); padding: 40px; box-shadow: var(--shadow-md); margin-bottom: 30px;">
    
    <!-- Total Amount Spotlight -->
    <div style="background: linear-gradient(135deg, #0F1E36 0%, #1A3258 100%); color: #FDFBF7; border-radius: 8px; padding: 26px 30px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
      <div>
        <span style="font-size: 0.78rem; letter-spacing: 1.5px; color: var(--champagne-gold); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">
          TOTAL TAGIHAN PEMBAYARAN
        </span>
        <div style="font-size: 2.1rem; font-weight: 700; color: #FFFFFF; font-family: var(--font-serif);">
          {{ $order->formatted_total }}
        </div>
        <div style="font-size: 0.8rem; color: #CBD5E1; margin-top: 4px;">
          Nomor Pesanan: <strong>#{{ $order->order_number }}</strong>
        </div>
      </div>

      <div style="text-align: right;">
        @if($order->payment_status === 'expired')
          <span style="background: rgba(239, 68, 68, 0.2); color: #EF4444; border: 1px solid #EF4444; padding: 6px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-clock-rotate-left"></i> WAKTU PEMBAYARAN HABIS
          </span>
        @elseif($order->order_status === 'cancelled')
          <span style="background: rgba(239, 68, 68, 0.2); color: #EF4444; border: 1px solid #EF4444; padding: 6px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-ban"></i> PESANAN DIBATALKAN
          </span>
        @else
          <span id="payment-status-badge" style="background: rgba(198, 161, 107, 0.2); color: var(--champagne-gold); border: 1px solid var(--champagne-gold); padding: 6px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-spinner fa-spin"></i> MENUNGGU PEMBAYARAN
          </span>
          @if($order->remaining_time)
            <div style="font-size: 0.74rem; color: #F59E0B; margin-top: 5px; font-weight: 600;">
              <i class="fa-regular fa-hourglass-half"></i> Sisa Waktu: {{ $order->remaining_time }}
            </div>
          @endif
          <div style="font-size: 0.68rem; color: #94A3B8; margin-top: 2px;">
            Batas: {{ $order->formatted_expires_at }}
          </div>
        @endif
      </div>
    </div>

    @if($order->order_status === 'cancelled' || in_array($order->payment_status, ['cancelled', 'expired']))
      <!-- Cancelled or Expired State -->
      <div style="background: #FEF2F2; border: 1.5px solid #FCA5A5; border-radius: 8px; padding: 26px 20px; text-align: center; margin-bottom: 20px;">
        <div style="width: 56px; height: 56px; border-radius: 50%; background: #FEE2E2; color: #DC2626; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 14px;">
          <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <h3 style="font-family: var(--font-serif); color: #991B1B; font-size: 1.35rem; margin: 0 0 8px;">
          {{ $order->payment_status === 'expired' ? 'Batas Waktu Pembayaran Telah Habis' : 'Pesanan Ini Telah Dibatalkan' }}
        </h3>
        <p style="color: #7F1D1D; font-size: 0.88rem; margin: 0 auto 20px; max-width: 500px; line-height: 1.6;">
          {{ $order->payment_status === 'expired' ? 'Tagihan pesanan ini kedaluwarsa secara otomatis karena melewati batas waktu 24 jam. Stok buku telah dipulihkan kembali ke toko.' : 'Pesanan ini sudah dibatalkan sehingga proses pembayaran tidak dapat dilanjutkan.' }}
        </p>
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
          <a href="{{ route('novels.index') }}" class="btn btn-gold" style="font-size: 0.85rem; padding: 11px 24px; font-weight: 700; text-decoration: none;">
            <i class="fa-solid fa-book"></i> Buat Pesanan Baru
          </a>
          @auth('web')
            <a href="{{ route('account.orders') }}" class="btn btn-outline" style="font-size: 0.85rem; padding: 11px 20px; text-decoration: none;">
              <i class="fa-solid fa-list-check"></i> Riwayat Pesanan
            </a>
          @endauth
        </div>
      </div>
    @else
      <!-- Active Payment State: Display KiPay QRIS -->
      <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 30px;">
        
        <!-- QRIS Container Card -->
        <div style="background: #FFFFFF; border: 2px solid #E2E8F0; border-radius: 16px; padding: 24px; max-width: 360px; width: 100%; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08); text-align: center;">
          
          <!-- QRIS Header Banner -->
          <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #CBD5E1; padding-bottom: 12px; margin-bottom: 16px;">
            <div style="font-weight: 800; font-size: 1.15rem; letter-spacing: 1px; color: #DC2626; display: flex; align-items: center; gap: 6px;">
              <span style="background: #DC2626; color: #FFFFFF; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; font-weight: 900;">QRIS</span>
            </div>
            <div style="font-size: 0.72rem; color: #64748B; font-weight: 600; text-align: right;">
              STANDAR NASIONAL<br>PEMBAYARAN DIGITAL
            </div>
          </div>

          <div style="font-size: 0.85rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 14px;">
            BIANCA VEANA OFFICIAL
          </div>

          <!-- QR Code Image -->
          <div style="background: #F8FAFC; border: 1.5px dashed #CBD5E1; border-radius: 12px; padding: 14px; display: inline-block; margin-bottom: 16px; position: relative;">
            <div id="qris-container" style="width: 250px; height: 250px; display: flex; align-items: center; justify-content: center; margin: 0 auto; overflow: hidden; background: #FFFFFF; border-radius: 6px;">
              <img id="qris-img" src="{{ route('checkout.payment.qr', $order->order_number) }}" alt="QRIS KiPay - Scan untuk Membayar" style="width: 250px; height: 250px; max-width: 100%; object-fit: contain; display: block; border-radius: 6px;">
            </div>
          </div>

          <!-- Live Polling Indicator -->
          <div id="polling-indicator" style="display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 0.78rem; color: #0284C7; background: #F0F9FF; border: 1px solid #BAE6FD; padding: 8px 14px; border-radius: 20px; margin-bottom: 12px;">
            <span style="width: 8px; height: 8px; border-radius: 50%; background: #0284C7; animation: pulseDot 1.5s infinite;"></span>
            <span>Mengecek status pembayaran otomatis...</span>
          </div>

          <div style="font-size: 0.75rem; color: #64748B; line-height: 1.4;">
            Scan QRIS dengan aplikasi <strong>BCA, Mandiri, BRI, BNI, GoPay, OVO, ShopeePay, DANA</strong>, atau mobile banking lainnya.
          </div>
        </div>

        <!-- How to Pay Guide -->
        <div style="background: var(--ivory); border: 1px solid var(--soft-beige); border-radius: 8px; padding: 22px 26px; margin-top: 28px; width: 100%; max-width: 580px;">
          <h4 style="font-family: var(--font-serif); font-size: 1rem; color: var(--ocean-navy); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-question" style="color: var(--champagne-gold);"></i> Panduan Pembayaran Cepat
          </h4>
          <ol style="margin: 0; padding-left: 20px; font-size: 0.84rem; color: var(--text-dark); line-height: 1.7;">
            <li>Buka aplikasi <strong>m-Banking</strong> atau <strong>E-Wallet</strong> favorit Anda di smartphone.</li>
            <li>Pilih ikon menu <strong>Scan QR / QRIS</strong>.</li>
            <li>Arahkan kamera ke kode QRIS di atas hingga terdeteksi.</li>
            <li>Periksa kecocokan nominal tagihan: <strong>{{ $order->formatted_total }}</strong>.</li>
            <li>Konfirmasi pembayaran & masukkan PIN Anda. Halaman ini akan <strong>otomatis berpindah</strong> dalam beberapa detik setelah pembayaran selesai.</li>
          </ol>
        </div>

        <!-- Sandbox Simulation Tool (Visible in Sandbox / Test Mode) -->
        @if(!$isProduction || !$isConfigured)
          <div style="margin-top: 24px; background: #FEF3C7; border: 1px dashed #F59E0B; border-radius: 8px; padding: 18px 24px; max-width: 580px; text-align: center; width: 100%;">
            <div style="font-size: 0.85rem; font-weight: 700; color: #92400E; margin-bottom: 6px;">
              <i class="fa-solid fa-flask"></i> Mode Sandbox KiPay (Uji Coba Pengembang)
            </div>
            <p style="font-size: 0.78rem; color: #78350F; margin: 0 0 12px; line-height: 1.5;">
              Sistem saat ini terhubung ke Sandbox KiPay. Anda dapat menguji alur pembayaran berhasil secara instan menggunakan tombol simulasi berikut:
            </p>
            <form action="{{ route('checkout.finish', $order->order_number) }}" method="POST" style="margin: 0;">
              @csrf
              <button type="submit" style="background: #15803D; color: #FFFFFF; border: none; padding: 10px 22px; border-radius: 6px; font-weight: 700; font-size: 0.84rem; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                <i class="fa-solid fa-circle-check"></i> Simulasi Bayar Berhasil (Instant Test)
              </button>
            </form>
          </div>
        @endif

        <div style="display: flex; gap: 14px; align-items: center; justify-content: center; flex-wrap: wrap; margin-top: 24px;">
          <a href="{{ route('home') }}" style="color: var(--text-muted); font-size: 0.82rem; text-decoration: underline;">
            Kembali ke Beranda (Pembayaran dapat diselesaikan nanti)
          </a>
          <span style="color: #CBD5E1;">•</span>
          <form action="{{ route('checkout.order.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan #{{ $order->order_number }}?');" style="margin: 0; display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; padding: 0; font-size: 0.82rem; color: #DC2626; cursor: pointer; text-decoration: underline;">
              Batalkan Pesanan Ini
            </button>
          </form>
        </div>

      </div>
    @endif

    <!-- Order Item Summary -->
    <div style="background: var(--ivory); border-radius: 6px; border: 1px solid var(--soft-beige); padding: 20px; margin-top: 24px;">
      <h4 style="font-family: var(--font-serif); font-size: 1.05rem; color: var(--ocean-navy); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-receipt" style="color: var(--champagne-gold);"></i> Rincian Pesanan
      </h4>
      <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.88rem;">
        @foreach($order->items as $item)
          <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px dashed var(--soft-beige);">
            <div>
              <strong>{{ $item->product_title }}</strong>
              <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</div>
            </div>
            <div style="font-weight: 600; color: var(--ocean-navy);">
              Rp {{ number_format($item->subtotal, 0, ',', '.') }}
            </div>
          </div>
        @endforeach

        @if($order->shipping_cost > 0)
          <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px dashed var(--soft-beige);">
            <div>
              <strong>Ongkos Kirim</strong>
              <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $order->courier }}</div>
            </div>
            <div style="font-weight: 600; color: var(--ocean-navy);">
              Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
            </div>
          </div>
        @endif

        <div style="display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--text-muted); padding-top: 6px;">
          <span>Penerima / Pemesan:</span>
          <strong>{{ $order->customer_name }} ({{ $order->customer_email }})</strong>
        </div>
      </div>
    </div>

    <!-- Supported Payment Badges -->
    <div style="text-align: center; margin-top: 28px;">
      <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 12px;">
        DIDUKUNG SELURUH PENYEDIA PEMBAYARAN QRIS:
      </span>
      <div style="display: flex; justify-content: center; align-items: center; gap: 10px; flex-wrap: wrap;">
        <span style="background: #FFFFFF; border: 1px solid #CBD5E1; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: #0F172A; display: inline-flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-qrcode" style="color: #DC2626;"></i> QRIS
        </span>
        <span style="background: #FFFFFF; border: 1px solid #CBD5E1; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: #0F172A; display: inline-flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-building-columns" style="color: #2563EB;"></i> BCA
        </span>
        <span style="background: #FFFFFF; border: 1px solid #CBD5E1; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: #0F172A; display: inline-flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-building-columns" style="color: #D97706;"></i> Mandiri
        </span>
        <span style="background: #FFFFFF; border: 1px solid #CBD5E1; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: #0F172A; display: inline-flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-building-columns" style="color: #059669;"></i> BRI / BNI
        </span>
        <span style="background: #FFFFFF; border: 1px solid #CBD5E1; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: #0F172A; display: inline-flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-wallet" style="color: #0284C7;"></i> GoPay
        </span>
        <span style="background: #FFFFFF; border: 1px solid #CBD5E1; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: #0F172A; display: inline-flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-wallet" style="color: #7C3AED;"></i> OVO
        </span>
        <span style="background: #FFFFFF; border: 1px solid #CBD5E1; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: #0F172A; display: inline-flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-wallet" style="color: #EA580C;"></i> ShopeePay
        </span>
        <span style="background: #FFFFFF; border: 1px solid #CBD5E1; padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: #0F172A; display: inline-flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-wallet" style="color: #0284C7;"></i> DANA
        </span>
      </div>
    </div>

  </div>

  <div style="text-align: center; font-size: 0.78rem; color: var(--text-muted); line-height: 1.6;">
    <i class="fa-solid fa-shield-halved" style="color: var(--champagne-gold);"></i> 
    Transaksi dilindungi enkripsi 256-bit SSL melalui KiPay Payment Gateway resmi Bank Indonesia.
  </div>

</div>

<style>
@keyframes pulseDot {
  0% { transform: scale(0.95); opacity: 0.7; }
  50% { transform: scale(1.3); opacity: 1; }
  100% { transform: scale(0.95); opacity: 0.7; }
}
</style>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
  (function() {
    const qrImg = document.getElementById('qris-img');
    const qrContainer = document.getElementById('qris-container');
    const qrPayload = {!! json_encode($qrPayload ?? null) !!};

    function renderQrFallback() {
      if (!qrPayload || !qrContainer) return;
      console.log('Rendering QR Code via QRCode.js fallback');
      qrContainer.innerHTML = '';
      try {
        new QRCode(qrContainer, {
          text: qrPayload,
          width: 250,
          height: 250,
          colorDark: "#000000",
          colorLight: "#ffffff",
          correctLevel: QRCode.CorrectLevel.M
        });
      } catch (e) {
        console.error('QRCode fallback render error:', e);
      }
    }

    if (qrImg) {
      qrImg.addEventListener('error', renderQrFallback);
    }
  })();
</script>

@if($order->payment_status === 'pending' && $order->order_status !== 'cancelled')
<script>
  (function() {
    const statusUrl = "{{ route('checkout.payment.status', $order->order_number, false) }}";
    const statusBadge = document.getElementById('payment-status-badge');
    const pollingIndicator = document.getElementById('polling-indicator');
    let isChecking = false;
    let pollInterval = null;

    function checkPayment() {
      if (isChecking) return;
      isChecking = true;

      fetch(statusUrl, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(response => response.json())
      .then(data => {
        isChecking = false;

        if (data.status === 'paid' && data.redirect) {
          clearInterval(pollInterval);
          if (pollingIndicator) {
            pollingIndicator.innerHTML = '<i class="fa-solid fa-circle-check" style="color: #16A34A; font-size: 1rem;"></i> <strong style="color: #16A34A;">Pembayaran Berhasil Dikonfirmasi! Mengalihkan...</strong>';
            pollingIndicator.style.background = '#DCFCE7';
            pollingIndicator.style.borderColor = '#86EFAC';
          }
          if (statusBadge) {
            statusBadge.innerHTML = '<i class="fa-solid fa-check"></i> PEMBAYARAN BERHASIL';
            statusBadge.style.background = '#DCFCE7';
            statusBadge.style.color = '#15803D';
            statusBadge.style.borderColor = '#86EFAC';
          }
          setTimeout(() => {
            window.location.href = data.redirect;
          }, 800);
        } else if (data.status === 'expired' || data.status === 'cancelled') {
          clearInterval(pollInterval);
          window.location.reload();
        }
      })
      .catch(err => {
        isChecking = false;
        console.warn('Status check notice:', err);
      });
    }

    // Auto-poll status every 3.5 seconds
    pollInterval = setInterval(checkPayment, 3500);

    // Initial check after 2 seconds
    setTimeout(checkPayment, 2000);
  })();
</script>
@endif
@endpush
