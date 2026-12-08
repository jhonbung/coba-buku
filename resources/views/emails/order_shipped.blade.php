@extends('emails.layout', ['emailTitle' => 'Pesanan Dikirim #' . $order->order_number])

@section('content')
  <h2 style="margin: 0 0 10px; font-family: Georgia, serif; color: #172B49; font-size: 20px;">
    Paket Anda Telah Dikirim!
  </h2>
  <p style="margin: 0 0 16px;">
    Halo <strong>{{ $order->customer_name }}</strong>, pesanan Anda dengan nomor invoice <strong>#{{ $order->order_number }}</strong> telah diserahkan ke pihak ekspedisi.
  </p>

  <div style="background: #F0FDF4; border: 1.5px solid #86EFAC; border-radius: 8px; padding: 16px 18px; margin-bottom: 20px; font-size: 14px;">
    <div style="margin-bottom: 6px;"><strong>Ekspedisi:</strong> {{ $order->courier ?: '-' }}</div>
    <div style="margin-bottom: 6px;"><strong>Nomor Resi:</strong> <span style="font-family: monospace; font-size: 16px; font-weight: 700; color: #166534;">{{ $order->tracking_number ?: '-' }}</span></div>
    <div><strong>Alamat Tujuan:</strong> {{ $order->shipping_address }}, {{ $order->city }}</div>
  </div>

  <div style="text-align: center; margin-top: 20px;">
    <a href="{{ route('account.orders') }}" style="display: inline-block; background: #172B49; color: #FFFFFF; text-decoration: none; font-weight: 700; padding: 11px 24px; border-radius: 6px; font-size: 13px;">
      Cek Riwayat Pesanan Saya
    </a>
  </div>
@endsection
