@extends('emails.layout', ['emailTitle' => 'Pembayaran Lunas #' . $order->order_number])

@section('content')
  <h2 style="margin: 0 0 10px; font-family: Georgia, serif; color: #172B49; font-size: 20px;">
    Pembayaran Berhasil Dikonfirmasi!
  </h2>
  <p style="margin: 0 0 16px;">
    Halo <strong>{{ $order->customer_name }}</strong>, pembayaran untuk pesanan <strong>#{{ $order->order_number }}</strong> sebesar <strong>{{ $order->formatted_total }}</strong> telah kami terima (Status: <strong style="color: #15803D;">LUNAS</strong>).
  </p>

  @php
    $digitalLinks = [];
    foreach ($order->items as $item) {
        if ($item->product && $item->product->category === 'ebook') {
            $digitalLinks[] = [
                'title' => $item->product_title,
                'reader' => route('reader.show', ['slug' => $item->product->slug, 'order' => $order->order_number]),
                'gdrive' => $item->digital_access_url ?: $item->product->digital_file_url,
            ];
        } elseif ($item->product && $item->product->category === 'bundle') {
            foreach ($item->product->getBundleEbooks() as $bEbook) {
                $digitalLinks[] = [
                    'title' => $bEbook->title,
                    'reader' => route('reader.show', ['slug' => $bEbook->slug, 'order' => $order->order_number]),
                    'gdrive' => $bEbook->digital_file_url,
                ];
            }
        }
    }
  @endphp

  @if(count($digitalLinks) > 0)
    <div style="background: #EFF6FF; border: 1.5px solid #93C5FD; border-radius: 8px; padding: 16px 18px; margin-bottom: 20px;">
      <div style="font-size: 14px; font-weight: 700; color: #1E3A8A; margin-bottom: 10px;">
        Akses E-Book &amp; Web Novel Reader Anda:
      </div>
      @foreach($digitalLinks as $dLink)
        <div style="background: #FFFFFF; border: 1px solid #BFDBFE; border-radius: 6px; padding: 12px 14px; margin-bottom: 10px;">
          <div style="font-weight: 700; color: #0F172A; margin-bottom: 8px;">{{ $dLink['title'] }}</div>
          <a href="{{ $dLink['reader'] }}" style="display: inline-block; background: #172B49; color: #FFFFFF; text-decoration: none; font-weight: 700; padding: 8px 14px; border-radius: 5px; font-size: 12px; margin-right: 6px;">
            Baca Online di Web Reader
          </a>
          @if(!empty($dLink['gdrive']))
            <a href="{{ $dLink['gdrive'] }}" style="display: inline-block; background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; text-decoration: none; font-weight: 700; padding: 7px 14px; border-radius: 5px; font-size: 12px;">
              Buka Tautan Google Drive
            </a>
          @endif
        </div>
      @endforeach
    </div>
  @endif

  @if($order->courier !== 'Digital Delivery (Email Langsung)' && !str_contains($order->shipping_address, 'Digital'))
    <div style="background: #FAF7F2; border: 1px solid #EBD4B2; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; font-size: 13px;">
      <strong style="color: #172B49; display: block; margin-bottom: 4px;">Info Pengiriman Paket Fisik</strong>
      Tujuan: {{ $order->shipping_address }}, {{ $order->city }} ({{ $order->postal_code }})<br>
      Kurir: <strong>{{ $order->courier }}</strong><br>
      Tim kami sedang menyiapkan pengemasan pesanan Anda. Nomor resi akan dikirimkan melalui email setelah paket diserahkan ke ekspedisi.
    </div>
  @endif

  <div style="text-align: center; margin-top: 20px;">
    <a href="{{ route('checkout.success', $order->order_number) }}" style="display: inline-block; background: #C6A16B; color: #0B1424; text-decoration: none; font-weight: 700; padding: 11px 24px; border-radius: 6px; font-size: 13px;">
      Lihat Rincian &amp; Invoice Pesanan
    </a>
  </div>
@endsection
