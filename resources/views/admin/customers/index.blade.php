@extends('layouts.admin')

@section('title', 'Daftar Akun Customer — Admin BIANCA VEANA')

@section('content')
<div class="admin-container">

  <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px; flex-wrap: wrap; gap: 20px;">
    <div>
      <span style="font-size: 0.72rem; letter-spacing: 2px; text-transform: uppercase; font-weight: 700; color: var(--admin-gold); display: block; margin-bottom: 4px;">
        MANAJEMEN PENGGUNA TOKO
      </span>
      <h2 style="font-family: var(--font-display); font-size: 1.85rem; color: #0F172A; margin: 0 0 6px; font-weight: 700;">
        Daftar Akun Customer ({{ $totalCustomers }})
      </h2>
      <p style="color: #64748B; font-size: 0.88rem; margin: 0;">
        Pantau status transaksi tiap akun, ketahui siapa yang sudah pernah belanja, serta urutkan pembeli dengan total belanja terbanyak.
      </p>
    </div>

    <!-- Search & Sort Form -->
    <form action="{{ route('admin.customers.index') }}" method="GET" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
      <input type="hidden" name="filter" value="{{ $filter }}">
      <select name="sort" onchange="this.form.submit()" style="padding: 10px 12px; border: 1px solid var(--admin-border-subtle); border-radius: 8px; font-size: 0.84rem; background: #FFFFFF; color: #0F172A; font-weight: 600;">
        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Urut: Terbaru Bergabung</option>
        <option value="top_spent" {{ $sort === 'top_spent' ? 'selected' : '' }}>Urut: Belanja Terbanyak (Rp)</option>
        <option value="most_orders" {{ $sort === 'most_orders' ? 'selected' : '' }}>Urut: Transaksi Lunas Terbanyak</option>
      </select>
      <div style="position: relative;">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, nomor HP..." style="padding: 10px 14px 10px 36px; border: 1px solid var(--admin-border-subtle); border-radius: 8px; font-size: 0.85rem; width: 250px; box-sizing: border-box;">
        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 13px; color: #94A3B8; font-size: 0.85rem;"></i>
      </div>
      <button type="submit" class="btn btn-gold" style="padding: 10px 16px; font-size: 0.85rem; font-weight: 600;">
        Cari
      </button>
      @if($search || $filter !== 'all' || $sort !== 'latest')
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-gold" style="padding: 10px 14px; font-size: 0.85rem; background: #FFF; border-color: #CBD5E1; color: #475569;">
          Reset
        </a>
      @endif
    </form>
  </div>

  <!-- Summary KPI Cards -->
  <div class="admin-stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 22px;">
    <div class="admin-card" style="padding: 16px 20px; border-left: 4px solid #0F172A;">
      <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748B; letter-spacing: 0.5px;">Total Akun Terdaftar</div>
      <div style="font-size: 1.55rem; font-weight: 800; color: #0F172A; margin-top: 4px;">{{ $totalCustomers }} Akun</div>
      <div style="font-size: 0.74rem; color: #64748B; margin-top: 2px;">Pembaca non-admin</div>
    </div>

    <div class="admin-card" style="padding: 16px 20px; border-left: 4px solid #16A34A;">
      <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #15803D; letter-spacing: 0.5px;">Sudah Transaksi Lunas</div>
      <div style="font-size: 1.55rem; font-weight: 800; color: #15803D; margin-top: 4px;">{{ $paidCustomersCount }} Akun</div>
      <div style="font-size: 0.74rem; color: #64748B; margin-top: 2px;">Pernah bayar minimal 1×</div>
    </div>

    <div class="admin-card" style="padding: 16px 20px; border-left: 4px solid #D97706;">
      <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #B45309; letter-spacing: 0.5px;">Checkout Belum Lunas</div>
      <div style="font-size: 1.55rem; font-weight: 800; color: #B45309; margin-top: 4px;">{{ $unpaidOnlyCustomersCount }} Akun</div>
      <div style="font-size: 0.74rem; color: #64748B; margin-top: 2px;">{{ $neverOrderedCount }} akun belum pernah order</div>
    </div>

    <div class="admin-card" style="padding: 16px 20px; border-left: 4px solid var(--admin-gold);">
      <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #92400E; letter-spacing: 0.5px;">Total Belanja Terdaftar</div>
      <div style="font-size: 1.45rem; font-weight: 800; color: #0F172A; margin-top: 4px;">Rp {{ number_format($totalCustomerRevenue, 0, ',', '.') }}</div>
      <div style="font-size: 0.74rem; color: #64748B; margin-top: 2px;">Akumulasi transaksi lunas</div>
    </div>
  </div>

  <!-- Filter Pills -->
  <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px; align-items: center;">
    @php
      $pills = [
        'all' => ['label' => "Semua Akun ({$totalCustomers})", 'activeBg' => '#0F172A', 'activeColor' => '#FFF'],
        'paid' => ['label' => "✓ Sudah Pernah Transaksi ({$paidCustomersCount})", 'activeBg' => '#15803D', 'activeColor' => '#FFF'],
        'unpaid_only' => ['label' => "⏳ Baru Checkout Belum Bayar ({$unpaidOnlyCustomersCount})", 'activeBg' => '#D97706', 'activeColor' => '#FFF'],
        'never' => ['label' => "Belum Pernah Order ({$neverOrderedCount})", 'activeBg' => '#475569', 'activeColor' => '#FFF'],
        'guest' => ['label' => "👤 Pembeli Tamu / Tanpa Akun (" . ($guestBuyersCount ?? 0) . ")", 'activeBg' => '#4338CA', 'activeColor' => '#FFF'],
      ];
    @endphp
    @foreach($pills as $key => $pill)
      @php $isActive = $filter === $key; @endphp
      <a href="{{ route('admin.customers.index', array_merge(request()->except('page'), ['filter' => $key])) }}"
         style="padding: 7px 14px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; text-decoration: none; border: 1px solid {{ $isActive ? $pill['activeBg'] : '#CBD5E1' }}; background: {{ $isActive ? $pill['activeBg'] : '#FFFFFF' }}; color: {{ $isActive ? $pill['activeColor'] : '#334155' }}; transition: all 0.15s;">
        {{ $pill['label'] }}
      </a>
    @endforeach
  </div>

  @if(session('success'))
    <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 20px; border-radius: 8px; font-size: 0.88rem; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
      <i class="fa-solid fa-circle-check" style="font-size: 1.2rem; color: #10B981;"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  <!-- Customers Table Card -->
  <div class="admin-card">
    @if($filter === 'guest')
      <div style="padding: 14px 20px; background: #EEF2FF; border-bottom: 1px solid #C7D2FE; color: #3730A3; font-size: 0.84rem; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-info"></i>
        <span>Menampilkan pembeli yang melakukan <strong>Checkout Tamu (tanpa mendaftar akun)</strong>, dikelompokkan berdasarkan email pemesanan.</span>
      </div>
      <div style="overflow-x: auto;">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Pembeli Tamu &amp; Status</th>
              <th>Kontak &amp; WhatsApp</th>
              <th>Kota / Pengiriman</th>
              <th style="text-align: center;">Riwayat Pesanan</th>
              <th style="text-align: right;">Total Belanja Lunas</th>
              <th>Order Terakhir</th>
              <th style="text-align: center;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($guestBuyers as $g)
              @php
                $gPaid = (int) ($g->paid_orders_count ?? 0);
                $gTotal = (int) ($g->orders_count ?? 0);
                $gPaidAmt = (int) ($g->paid_total_amount ?? 0);
                $gLastOrder = $g->last_order_at ? \Carbon\Carbon::parse($g->last_order_at) : null;
                $gLastPaid = $g->last_paid_at ? \Carbon\Carbon::parse($g->last_paid_at) : null;
              @endphp
              <tr>
                <td>
                  <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #EEF2FF; color: #4338CA; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; border: 1.5px solid #C7D2FE; flex-shrink: 0;">
                      {{ strtoupper(substr($g->customer_name ?: 'T', 0, 1)) }}
                    </div>
                    <div>
                      <strong style="color: #0F172A; font-size: 0.92rem; display: block;">{{ $g->customer_name }}</strong>
                      <span style="font-size: 0.78rem; color: #64748B; display: block;">{{ $g->customer_email }}</span>
                      <span style="display: inline-flex; align-items: center; gap: 5px; margin-top: 6px; padding: 2px 9px; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: {{ $gPaid > 0 ? '#DCFCE7' : '#FFFBEB' }}; border: 1px solid {{ $gPaid > 0 ? '#86EFAC' : '#FDE68A' }}; color: {{ $gPaid > 0 ? '#166534' : '#B45309' }};">
                        <i class="fa-solid fa-user-tag" style="font-size: 0.66rem;"></i>
                        {{ $gPaid > 0 ? "Pembeli Tamu ({$gPaid}× Lunas)" : "Tamu ({$gTotal} Belum Lunas)" }}
                      </span>
                    </div>
                  </div>
                </td>
                <td>
                  @if($g->customer_phone)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $g->customer_phone) }}" target="_blank" style="color: #16A34A; text-decoration: none; font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                      <i class="fa-brands fa-whatsapp"></i> {{ $g->customer_phone }}
                    </a>
                  @else
                    <span style="color: #94A3B8; font-size: 0.82rem;">-</span>
                  @endif
                </td>
                <td>
                  <span style="font-size: 0.82rem; color: #334155; display: block; max-width: 210px; line-height: 1.4;">
                    {{ $g->city ?: '-' }}
                  </span>
                </td>
                <td style="text-align: center;">
                  <span style="background: {{ $gPaid > 0 ? '#DCFCE7' : '#FEF3C7' }}; color: {{ $gPaid > 0 ? '#166534' : '#B45309' }}; padding: 3px 10px; border-radius: 20px; font-weight: 700; font-size: 0.75rem;">
                    {{ $gPaid > 0 ? "{$gPaid} Lunas" : "{$gTotal} Pesanan" }}
                  </span>
                </td>
                <td style="text-align: right;">
                  <strong style="display: block; font-size: 0.94rem; color: {{ $gPaidAmt > 0 ? '#15803D' : '#64748B' }};">
                    Rp {{ number_format($gPaidAmt, 0, ',', '.') }}
                  </strong>
                  @if($gLastPaid)
                    <span style="font-size: 0.7rem; color: #64748B; display: block; margin-top: 2px;">
                      Terakhir lunas: {{ $gLastPaid->format('d/m/Y') }}
                    </span>
                  @endif
                </td>
                <td style="font-size: 0.82rem; color: #64748B;">
                  {{ $gLastOrder ? $gLastOrder->format('d/m/Y') : '-' }}
                </td>
                <td style="text-align: center;">
                  <a href="{{ route('admin.orders', ['search' => $g->customer_email]) }}" class="btn" style="padding: 6px 12px; background: #EEF2FF; color: #4338CA; border: 1px solid #C7D2FE; border-radius: 6px; font-size: 0.76rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-receipt"></i> Lihat Pesanan
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: #64748B;">
                  <i class="fa-solid fa-user-tag" style="font-size: 2rem; color: #CBD5E1; margin-bottom: 10px; display: block;"></i>
                  Tidak ada pembeli tamu sesuai pencarian ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($guestBuyers && $guestBuyers->hasPages())
        <div style="padding: 16px 24px; border-top: 1px solid var(--admin-border-subtle);">
          {{ $guestBuyers->links() }}
        </div>
      @endif
    @else
    <div style="overflow-x: auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Customer &amp; Keterangan Transaksi</th>
            <th>Kontak &amp; WhatsApp</th>
            <th>Alamat &amp; Kota</th>
            <th style="text-align: center;">Riwayat Pesanan</th>
            <th style="text-align: right;">Total Belanja Lunas</th>
            <th>Bergabung</th>
            <th style="text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($customers as $c)
            @php
              $paidCount = (int) ($c->paid_orders_count ?? 0);
              $totalOrders = (int) ($c->orders_count ?? 0);
              $pendingCount = (int) ($c->pending_orders_count ?? 0);
              $otherUnpaidCount = max(0, $totalOrders - $paidCount);
              $paidTotal = (int) ($c->paid_total_amount ?? 0);
              $lastPaidAt = $c->last_paid_at ? \Carbon\Carbon::parse($c->last_paid_at) : null;
              $lastOrderAt = $c->last_order_at ? \Carbon\Carbon::parse($c->last_order_at) : null;

              if ($paidCount >= 3 || $paidTotal >= 300000) {
                  $txBadge = ['bg' => '#FEF3C7', 'border' => '#FCD34D', 'color' => '#92400E', 'icon' => 'fa-crown', 'label' => "Pembeli Aktif / Loyal ({$paidCount}× Lunas)"];
              } elseif ($paidCount >= 1) {
                  $txBadge = ['bg' => '#DCFCE7', 'border' => '#86EFAC', 'color' => '#166534', 'icon' => 'fa-circle-check', 'label' => "Pernah Transaksi ({$paidCount}× Lunas)"];
              } elseif ($totalOrders > 0) {
                  $txBadge = ['bg' => '#FFFBEB', 'border' => '#FDE68A', 'color' => '#B45309', 'icon' => 'fa-clock', 'label' => "Baru Checkout ({$totalOrders} Belum Lunas)"];
              } else {
                  $txBadge = ['bg' => '#F1F5F9', 'border' => '#E2E8F0', 'color' => '#64748B', 'icon' => 'fa-user-clock', 'label' => 'Belum Pernah Transaksi'];
              }
            @endphp
            <tr>
              <td>
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                  <div style="width: 40px; height: 40px; border-radius: 50%; background: #0B1424; color: var(--admin-gold); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.05rem; border: 1.5px solid var(--admin-gold); flex-shrink: 0;">
                    {{ strtoupper(substr($c->name, 0, 1)) }}
                  </div>
                  <div>
                    <strong style="color: #0F172A; font-size: 0.92rem; display: block;">{{ $c->name }}</strong>
                    <span style="font-size: 0.78rem; color: #64748B; display: block;">{{ $c->email }}</span>
                    <span style="display: inline-flex; align-items: center; gap: 5px; margin-top: 6px; padding: 2px 9px; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: {{ $txBadge['bg'] }}; border: 1px solid {{ $txBadge['border'] }}; color: {{ $txBadge['color'] }};">
                      <i class="fa-solid {{ $txBadge['icon'] }}" style="font-size: 0.66rem;"></i> {{ $txBadge['label'] }}
                    </span>
                  </div>
                </div>
              </td>
              <td>
                @if($c->phone)
                  <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $c->phone) }}" target="_blank" style="color: #16A34A; text-decoration: none; font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-brands fa-whatsapp"></i> {{ $c->phone }}
                  </a>
                @else
                  <span style="color: #94A3B8; font-size: 0.82rem;">-</span>
                @endif
              </td>
              <td>
                <span style="font-size: 0.82rem; color: #334155; display: block; max-width: 210px; line-height: 1.4;">
                  {{ $c->city ? $c->city : ($c->address ? Str::limit($c->address, 35) : 'Belum diisi') }}
                </span>
              </td>
              <td style="text-align: center;">
                <div style="display: inline-flex; flex-direction: column; align-items: center; gap: 4px;">
                  @if($paidCount > 0)
                    <span style="background: #DCFCE7; color: #166534; padding: 3px 10px; border-radius: 20px; font-weight: 700; font-size: 0.75rem; border: 1px solid #BBF7D0;">
                      {{ $paidCount }} Lunas
                    </span>
                    @if($otherUnpaidCount > 0)
                      <span style="font-size: 0.7rem; color: #64748B;">+ {{ $otherUnpaidCount }} {{ $pendingCount > 0 ? 'pending/batal' : 'batal/expired' }}</span>
                    @endif
                  @elseif($totalOrders > 0)
                    <span style="background: #FEF3C7; color: #B45309; padding: 3px 10px; border-radius: 20px; font-weight: 700; font-size: 0.75rem; border: 1px solid #FDE68A;">
                      {{ $totalOrders }} Belum Lunas
                    </span>
                  @else
                    <span style="background: #F1F5F9; color: #64748B; padding: 3px 10px; border-radius: 20px; font-weight: 600; font-size: 0.75rem;">
                      0 Pesanan
                    </span>
                  @endif

                  @if($totalOrders > 0)
                    <a href="{{ route('admin.orders', ['user_id' => $c->id]) }}" style="font-size: 0.7rem; color: #2563EB; text-decoration: underline; font-weight: 600;">
                      Lihat Pesanan
                    </a>
                  @endif
                </div>
              </td>
              <td style="text-align: right;">
                <strong style="display: block; font-size: 0.94rem; color: {{ $paidTotal > 0 ? '#15803D' : '#64748B' }};">
                  Rp {{ number_format($paidTotal, 0, ',', '.') }}
                </strong>
                @if($lastPaidAt)
                  <span style="font-size: 0.7rem; color: #64748B; display: block; margin-top: 2px;">
                    Terakhir lunas: {{ $lastPaidAt->format('d/m/Y') }}
                  </span>
                @elseif($lastOrderAt)
                  <span style="font-size: 0.7rem; color: #94A3B8; display: block; margin-top: 2px;">
                    Terakhir order: {{ $lastOrderAt->format('d/m/Y') }}
                  </span>
                @else
                  <span style="font-size: 0.7rem; color: #94A3B8; display: block; margin-top: 2px;">
                    Belum ada transaksi
                  </span>
                @endif
              </td>
              <td style="font-size: 0.82rem; color: #64748B;">
                {{ $c->created_at->format('d/m/Y') }}
              </td>
              <td style="text-align: center;">
                <div style="display: flex; gap: 6px; justify-content: center; align-items: center;">
                  <!-- Live Chat Shortcut -->
                  <a href="{{ route('admin.chat.index', ['user_id' => $c->id]) }}" class="btn" style="padding: 6px 10px; background: #EEF2FF; color: #4F46E5; border-radius: 6px; font-size: 0.78rem;" title="Mulai Live Chat">
                    <i class="fa-solid fa-comment-dots"></i>
                  </a>

                  <!-- Edit / Detail Transaksi Button -->
                  <a href="{{ route('admin.customers.edit', $c->id) }}" class="btn" style="padding: 6px 10px; background: #F8FAFC; border: 1px solid #CBD5E1; color: #0F172A; border-radius: 6px; font-size: 0.78rem;" title="Edit Akun & Lihat Riwayat Transaksi">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>

                  <!-- Delete Button -->
                  <form action="{{ route('admin.customers.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun customer {{ $c->name }}? Data keranjang dan chat juga akan terhapus.');" style="display: inline-block; margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="padding: 6px 10px; background: #FEF2F2; border: 1px solid #FCA5A5; color: #DC2626; border-radius: 6px; font-size: 0.78rem; cursor: pointer;" title="Hapus Akun">
                      <i class="fa-solid fa-trash-can"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align: center; padding: 40px; color: #64748B;">
                <i class="fa-solid fa-users" style="font-size: 2rem; color: #CBD5E1; margin-bottom: 10px; display: block;"></i>
                Tidak ditemukan akun customer sesuai filter atau pencarian ini.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($customers->hasPages())
      <div style="padding: 16px 24px; border-top: 1px solid var(--admin-border-subtle);">
        {{ $customers->links() }}
      </div>
    @endif
    @endif
  </div>

</div>
@endsection
