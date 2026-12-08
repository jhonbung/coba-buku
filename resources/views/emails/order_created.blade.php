@extends('emails.layout', ['emailTitle' => 'Menunggu Pembayaran #' . $order->order_number])

@section('content')
  <h2 style="margin: 0 0 10px; font-family: Georgia, serif; color: #172B49; font-size: 20px;">
    Halo {{ $order->customer_name }},
  </h2>
  <p style="margin: 0 0 16px;">
    Terima kasih telah memesan di <strong>Bianca Veana Official Bookstore</strong>. Pesanan Anda telah tercatat dengan nomor invoice berikut:
  </p>

  <div style="background: #FAF7F2; border: 1px solid #D8B77E; border-radius: 8px; padding: 14px 18px; margin-bottom: 18px;">
    <div style="font-size: 12px; color: #64748B; text-transform: uppercase; letter-spacing: 0.5px;">Nomor Pesanan</div>
    <div style="font-size: 18px; font-weight: 700; color: #172B49; margin: 2px 0 8px;">#{{ $order->order_number }}</div>
    <div style="font-size: 13px; color: #334155;">
      <strong>Total Tagihan:</strong> <span style="color: #B45309; font-weight: 700;">{{ $order->formatted_total }}</span><br>
      <strong>Batas Pembayaran:</strong> {{ $order->formatted_expires_at }}
    </div>
  </div>

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse: collapse; margin-bottom: 20px; font-size: 13px;">
    <thead>
      <tr style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0; color: #172B49;">
        <th align="left" style="padding: 8px 10px;">Produk</th>
        <th align="center" style="padding: 8px 10px;">Qty</th>
        <th align="right" style="padding: 8px 10px;">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->items as $item)
        <tr style="border-bottom: 1px solid #F1F5F9;">
          <td style="padding: 8px 10px;">{{ $item->product_title }}</td>
          <td align="center" style="padding: 8px 10px;">{{ $item->quantity }}</td>
          <td align="right" style="padding: 8px 10px;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div style="text-align: center; margin: 24px 0 10px;">
    <a href="{{ route('checkout.payment', $order->order_number) }}" style="display: inline-block; background: #C6A16B; color: #0B1424; text-decoration: none; font-weight: 700; padding: 12px 26px; border-radius: 6px; font-size: 14px;">
      Selesaikan Pembayaran Sekarang
    </a>
  </div>
  <p style="font-size: 12px; color: #64748B; text-align: center; margin-top: 10px;">
    Jika pembayaran belum diselesaikan dalam 24 jam, pesanan akan dibatalkan otomatis oleh sistem.
  </p>
@endsection
