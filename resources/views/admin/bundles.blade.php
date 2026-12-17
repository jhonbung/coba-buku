@extends('layouts.admin')

@section('title', 'Kontrol & Monitoring Paket Bundle — Admin BIANCA VEANA')

@section('content')
<div class="admin-container" style="max-width: 1360px;">

  <!-- Top Header & Action Bar -->
  <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
      <span style="font-size: 0.72rem; letter-spacing: 2px; text-transform: uppercase; font-weight: 700; color: var(--admin-gold); display: block; margin-bottom: 4px;">
        BUNDLE MONITORING & CONTROL CENTER
      </span>
      <h2 style="font-family: var(--font-display); font-size: 1.85rem; color: #0F172A; margin: 0 0 6px; font-weight: 700;">
        Kontrol & Monitoring Paket Bundle
      </h2>
      <p style="color: #64748B; font-size: 0.88rem; margin: 0;">
        Pantau penjualan, stok paket & komponen isi (Buku, E-Book, Merchandise), serta ubah komposisi bundle langsung dari sini.
      </p>
    </div>

    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
      <a href="{{ route('bundles.index') }}" target="_blank" class="btn" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #1E293B; padding: 10px 16px; font-size: 0.82rem; font-weight: 600; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
        <i class="fa-solid fa-arrow-up-right-from-square" style="color: var(--admin-gold);"></i> Lihat Menu Bundle Web
      </a>
      <a href="{{ route('admin.products.create', ['category' => 'bundle']) }}" class="btn btn-gold" style="padding: 11px 22px; font-size: 0.84rem; font-weight: 700; box-shadow: 0 4px 12px rgba(198, 161, 107, 0.35);">
        <i class="fa-solid fa-plus-circle"></i> Buat Paket Bundle Baru
      </a>
    </div>
  </div>

  <!-- 4 Monitoring KPI Cards -->
  <div class="admin-stats-grid" style="margin-bottom: 24px;">
    <div class="admin-card" style="padding: 20px 22px; border-top: 3px solid #F59E0B;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <span style="font-size: 0.74rem; color: #64748B; text-transform: uppercase; font-weight: 700;">Total Paket Bundle</span>
        <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFFBEB; color: #B45309; display: flex; align-items: center; justify-content: center;">
          <i class="fa-solid fa-boxes-packing"></i>
        </div>
      </div>
      <div style="font-size: 1.6rem; font-weight: 800; color: #0F172A;">{{ $bundles->count() }} Paket</div>
      <div style="font-size: 0.74rem; color: #64748B; margin-top: 4px;">Aktif di halaman menu Bundle</div>
    </div>

    <div class="admin-card" style="padding: 20px 22px; border-top: 3px solid #2563EB;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <span style="font-size: 0.74rem; color: #64748B; text-transform: uppercase; font-weight: 700;">Paket Terjual (Lunas)</span>
        <div style="width: 36px; height: 36px; border-radius: 8px; background: #EFF6FF; color: #1D4ED8; display: flex; align-items: center; justify-content: center;">
          <i class="fa-solid fa-bag-shopping"></i>
        </div>
      </div>
      <div style="font-size: 1.6rem; font-weight: 800; color: #0F172A;">{{ number_format($totalUnitsSold) }} Paket</div>
      <div style="font-size: 0.74rem; color: #1D4ED8; margin-top: 4px; font-weight: 600;">Transaksi terverifikasi masuk</div>
    </div>

    <div class="admin-card" style="padding: 20px 22px; border-top: 3px solid #16A34A;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <span style="font-size: 0.74rem; color: #64748B; text-transform: uppercase; font-weight: 700;">Total Omzet Bundle</span>
        <div style="width: 36px; height: 36px; border-radius: 8px; background: #ECFDF5; color: #15803D; display: flex; align-items: center; justify-content: center;">
          <i class="fa-solid fa-rupiah-sign"></i>
        </div>
      </div>
      <div style="font-size: 1.6rem; font-weight: 800; color: #0F172A;">Rp {{ number_format($totalBundleRevenue, 0, ',', '.') }}</div>
      <div style="font-size: 0.74rem; color: #15803D; margin-top: 4px; font-weight: 600;">Akumulasi pendapatan paket</div>
    </div>

    <div class="admin-card" style="padding: 20px 22px; border-top: 3px solid {{ $lowStockCount > 0 ? '#DC2626' : '#10B981' }};">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <span style="font-size: 0.74rem; color: #64748B; text-transform: uppercase; font-weight: 700;">Kesehatan Stok</span>
        <div style="width: 36px; height: 36px; border-radius: 8px; background: {{ $lowStockCount > 0 ? '#FEF2F2' : '#ECFDF5' }}; color: {{ $lowStockCount > 0 ? '#DC2626' : '#15803D' }}; display: flex; align-items: center; justify-content: center;">
          <i class="fa-solid {{ $lowStockCount > 0 ? 'fa-triangle-exclamation' : 'fa-shield-check' }}"></i>
        </div>
      </div>
      <div style="font-size: 1.6rem; font-weight: 800; color: #0F172A;">{{ $lowStockCount }} Peringatan</div>
      <div style="font-size: 0.74rem; color: {{ $lowStockCount > 0 ? '#DC2626' : '#15803D' }}; margin-top: 4px; font-weight: 600;">
        {{ $lowStockCount > 0 ? 'Stok bundle / komponen menipis' : 'Semua stok bundle aman' }}
      </div>
    </div>
  </div>

  <!-- Filter & Search Bar -->
  <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px 18px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
      <button type="button" class="bundle-admin-filter active" onclick="filterAdminBundles('all', this)">Semua ({{ $bundles->count() }})</button>
      <button type="button" class="bundle-admin-filter" onclick="filterAdminBundles('low', this)">⚠️ Stok Menipis ({{ $lowStockCount }})</button>
      <button type="button" class="bundle-admin-filter" onclick="filterAdminBundles('featured', this)">⭐ Featured</button>
      <button type="button" class="bundle-admin-filter" onclick="filterAdminBundles('preorder', this)">⏳ Pre-Order</button>
    </div>

    <div style="position: relative; min-width: 260px;">
      <input type="text" id="admin_bundle_search" onkeyup="searchAdminBundles()" placeholder="Cari nama bundle atau isi produk..." style="width: 100%; padding: 8px 14px 8px 34px; border: 1px solid #CBD5E1; border-radius: 6px; font-size: 0.82rem; box-sizing: border-box;">
      <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 0.8rem;"></i>
    </div>
  </div>

  <!-- Bundles List -->
  @if($bundles->count() > 0)
    <div id="admin_bundles_container" style="display: flex; flex-direction: column; gap: 20px;">
      @foreach($bundles as $bundle)
        @php
          $items = $bundle->safeBundleItems();
          $stats = $bundleStats[$bundle->id] ?? ['units_sold' => 0, 'revenue' => 0, 'pending_qty' => 0, 'has_low_component' => false];
          $hasPhysical = $bundle->hasPhysicalContent();
          $hasEbook = $bundle->getBundleEbooks()->count() > 0;
          $normalTotal = $bundle->bundle_normal_total;
          $savingsPercent = ($normalTotal > $bundle->price && $normalTotal > 0)
            ? round((($normalTotal - $bundle->price) / $normalTotal) * 100)
            : 0;
          $isLow = ((int) $bundle->stock < 10) || $stats['has_low_component'];
          $itemIdsJson = json_encode($items->mapWithKeys(fn($bi) => [(int) $bi->item_product_id => (int) $bi->quantity])->toArray());
          $searchHaystack = strtolower($bundle->title . ' ' . $bundle->series_name . ' ' . $items->map(fn($bi) => $bi->product?->title)->filter()->implode(' '));
        @endphp

        <div class="admin-card bundle-monitor-card"
             data-low="{{ $isLow ? '1' : '0' }}"
             data-featured="{{ $bundle->is_featured ? '1' : '0' }}"
             data-preorder="{{ $bundle->is_preorder ? '1' : '0' }}"
             data-search="{{ $searchHaystack }}"
             style="padding: 22px 24px; border-left: 4px solid {{ $isLow ? '#DC2626' : '#F59E0B' }};">

          <!-- Top Summary Row -->
          <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; padding-bottom: 16px; border-bottom: 1px solid #F1F5F9; margin-bottom: 16px;">
            <div style="display: flex; gap: 16px; align-items: center;">
              <div style="width: 68px; height: 86px; border-radius: 8px; overflow: hidden; background: #0E1A2B; border: 1.5px solid var(--admin-gold); flex-shrink: 0;">
                <img src="{{ asset($bundle->cover_image) }}" alt="{{ $bundle->title }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.src='/images/mantra.svg';">
              </div>

              <div>
                <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap; margin-bottom: 6px;">
                  @if($hasPhysical && $hasEbook)
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D;">
                      📦 FISIK + E-BOOK DIGITAL
                    </span>
                  @elseif($hasPhysical)
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE;">
                      📦 PAKET FISIK
                    </span>
                  @else
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;">
                      ⚡ 100% DIGITAL (Rp 0 ONGKIR)
                    </span>
                  @endif

                  @if($savingsPercent > 0)
                    <span style="font-size: 0.68rem; font-weight: 800; padding: 2px 8px; border-radius: 4px; background: #FFE4E6; color: #E11D48;">
                      HEMAT {{ $savingsPercent }}%
                    </span>
                  @endif

                  @if($bundle->is_featured)
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; background: #FEF9C3; color: #854D0E; border: 1px solid #FDE047;">
                      ⭐ FEATURED
                    </span>
                  @endif

                  @if($bundle->is_preorder)
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; background: #FFEDD5; color: #9A3412;">
                      ⏳ PRE-ORDER ({{ $bundle->preorder_estimate }})
                    </span>
                  @endif

                  @if($isLow)
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5;">
                      ⚠️ PERLU CEK STOK
                    </span>
                  @endif
                </div>

                <h3 style="font-family: var(--font-display); font-size: 1.25rem; color: #0F172A; margin: 0 0 4px;">{{ $bundle->title }}</h3>
                <div style="font-size: 0.78rem; color: #64748B;">
                  {{ $bundle->series_name ?: 'Official Bundle' }} · Slug: <code>/bundles/{{ $bundle->slug }}</code>
                </div>
              </div>
            </div>

            <!-- Live Per-Bundle Sales Monitoring -->
            <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
              <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 8px 14px; text-align: center;">
                <span style="font-size: 0.68rem; color: #64748B; display: block;">Terjual (Lunas)</span>
                <strong style="font-size: 1rem; color: #1D4ED8;">{{ $stats['units_sold'] }} paket</strong>
              </div>
              <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 8px 14px; text-align: center;">
                <span style="font-size: 0.68rem; color: #64748B; display: block;">Menunggu Bayar</span>
                <strong style="font-size: 1rem; color: #D97706;">{{ $stats['pending_qty'] }} paket</strong>
              </div>
              <div style="background: #ECFDF5; border: 1px solid #BBF7D0; border-radius: 8px; padding: 8px 14px; text-align: center;">
                <span style="font-size: 0.68rem; color: #15803D; display: block;">Omzet Bundle</span>
                <strong style="font-size: 1rem; color: #15803D;">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</strong>
              </div>
            </div>
          </div>

          <!-- Middle Row: Included Products + Quick Control -->
          <div style="display: grid; grid-template-columns: 1.15fr 1fr; gap: 20px; align-items: start;" class="bundle-monitor-grid">

            <!-- Left: Included Items Monitor -->
            <div style="background: #FAF8F5; border: 1px solid #E2E8F0; border-radius: 8px; padding: 14px 16px;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; gap: 10px;">
                <strong style="font-size: 0.84rem; color: #0F172A; display: flex; align-items: center; gap: 6px;">
                  <i class="fa-solid fa-layer-group" style="color: var(--admin-gold);"></i>
                  Komposisi Produk ({{ $items->count() }} Item) — Nilai Normal: Rp {{ number_format($normalTotal, 0, ',', '.') }}
                </strong>
                <button type="button"
                        onclick="openBundleItemsModal({{ $bundle->id }}, @js($bundle->title), {{ $itemIdsJson }})"
                        style="background: #FFFFFF; border: 1px solid var(--admin-gold); color: #92400E; padding: 4px 10px; border-radius: 5px; font-size: 0.74rem; font-weight: 700; cursor: pointer;">
                  <i class="fa-solid fa-sliders"></i> Atur Isi Produk
                </button>
              </div>

              @if($items->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 6px;">
                  @foreach($items as $bItem)
                    @if($bItem->product)
                      @php
                        $sub = $bItem->product;
                        $cStyle = match($sub->category) {
                          'novel' => ['Buku', '#EFF6FF', '#1D4ED8'],
                          'ebook' => ['E-Book', '#ECFDF5', '#047857'],
                          'merchandise' => ['Merch', '#FAF5FF', '#7E22CE'],
                          default => ['Item', '#F1F5F9', '#334155'],
                        };
                        $subLow = $sub->category !== 'ebook' && (int) $sub->stock < 5;
                      @endphp
                      <div style="background: #FFFFFF; border: 1px solid {{ $subLow ? '#FCA5A5' : '#E2E8F0' }}; border-radius: 6px; padding: 7px 10px; display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: 0.8rem;">
                        <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
                          <span style="background: {{ $cStyle[1] }}; color: {{ $cStyle[2] }}; font-size: 0.64rem; font-weight: 700; padding: 2px 6px; border-radius: 4px; flex-shrink: 0;">{{ $cStyle[0] }}</span>
                          <strong style="color: #0F172A; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $bItem->quantity }}× {{ $sub->title }}</strong>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0; font-size: 0.74rem;">
                          <span style="color: #64748B;">Rp {{ number_format($sub->price * $bItem->quantity, 0, ',', '.') }}</span>
                          @if($sub->category === 'ebook')
                            <span style="color: #047857; font-weight: 600;">Digital</span>
                          @else
                            <span style="color: {{ $subLow ? '#DC2626' : '#15803D' }}; font-weight: 700;">
                              Stok Item: {{ $sub->stock }}
                            </span>
                          @endif
                        </div>
                      </div>
                    @endif
                  @endforeach
                </div>
              @else
                <div style="font-size: 0.8rem; color: #B91C1C; background: #FEF2F2; padding: 10px; border-radius: 6px;">
                  Belum ada produk di dalam bundle ini. Klik <strong>Atur Isi Produk</strong> untuk menambahkan buku, e-book, atau merchandise.
                </div>
              @endif
            </div>

            <!-- Right: Quick Price, Stock & Visibility Control Form -->
            <form action="{{ route('admin.bundles.quick_update', $bundle->id) }}" method="POST" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; padding: 14px 16px;">
              @csrf
              <div style="font-size: 0.8rem; font-weight: 700; color: #0F172A; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-gauge-high" style="color: var(--admin-gold);"></i> Kontrol Cepat Harga, Stok & Status
              </div>

              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                <div>
                  <label style="font-size: 0.7rem; font-weight: 600; color: #64748B; display: block; margin-bottom: 3px;">Harga Jual Bundle (Rp)</label>
                  <input type="number" name="price" value="{{ $bundle->price }}" min="0" required style="width: 100%; padding: 7px 10px; border: 1px solid #CBD5E1; border-radius: 5px; font-size: 0.84rem; font-weight: 700; box-sizing: border-box;">
                </div>
                <div>
                  <label style="font-size: 0.7rem; font-weight: 600; color: #64748B; display: block; margin-bottom: 3px;">Harga Coret / Asli (Rp)</label>
                  <input type="number" name="original_price" value="{{ $bundle->original_price }}" min="0" style="width: 100%; padding: 7px 10px; border: 1px solid #CBD5E1; border-radius: 5px; font-size: 0.84rem; box-sizing: border-box;">
                </div>
                <div>
                  <label style="font-size: 0.7rem; font-weight: 600; color: #64748B; display: block; margin-bottom: 3px;">Stok Paket Bundle</label>
                  <input type="number" name="stock" value="{{ $bundle->stock }}" min="0" required style="width: 100%; padding: 7px 10px; border: 1px solid #CBD5E1; border-radius: 5px; font-size: 0.84rem; font-weight: 700; box-sizing: border-box;">
                </div>
                <div>
                  <label style="font-size: 0.7rem; font-weight: 600; color: #64748B; display: block; margin-bottom: 3px;">Berat Pengiriman (Gram)</label>
                  <input type="number" name="weight_grams" value="{{ $bundle->weight_grams }}" min="0" required style="width: 100%; padding: 7px 10px; border: 1px solid #CBD5E1; border-radius: 5px; font-size: 0.84rem; box-sizing: border-box;">
                </div>
              </div>

              <div style="display: flex; gap: 14px; margin-bottom: 12px; flex-wrap: wrap; align-items: center; font-size: 0.78rem;">
                <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-weight: 600; color: #0F172A;">
                  <input type="checkbox" name="is_featured" value="1" {{ $bundle->is_featured ? 'checked' : '' }} style="accent-color: var(--admin-gold);">
                  Tampil di Beranda (Featured)
                </label>
                <div style="display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                  <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-weight: 600; color: #B45309;">
                    <input type="checkbox" name="is_preorder" value="1" {{ $bundle->is_preorder ? 'checked' : '' }} style="accent-color: #B45309;">
                    Status Pre-Order
                  </label>
                  <input type="text" name="preorder_days" value="{{ $bundle->preorder_days ?: '45 - 60' }}" maxlength="80" placeholder="45 - 60" title="Jumlah hari estimasi Pre-Order" style="width: 78px; padding: 3px 7px; border: 1px solid #F59E0B; border-radius: 4px; font-size: 0.75rem; font-weight: 700; color: #92400E; background: #FFFBEB; text-align: center;">
                  <span style="font-size: 0.74rem; font-weight: 600; color: #92400E;">Hari</span>
                </div>
              </div>

              <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; padding-top: 8px; border-top: 1px solid #F1F5F9;">
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                  <a href="{{ route('admin.products.edit', $bundle->id) }}" class="btn-tool-edit" style="text-decoration: none;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Lengkap
                  </a>
                  <a href="{{ route('bundles.show', $bundle->slug) }}" target="_blank" class="btn-tool-edit" style="text-decoration: none; background: #EFF6FF; color: #1D4ED8; border-color: #BFDBFE;">
                    <i class="fa-solid fa-eye"></i> Preview
                  </a>
                  <button type="submit" form="delete-bundle-{{ $bundle->id }}" class="btn-tool-delete" title="Hapus Paket Bundle" style="background: #FFF1F2; border: 1px solid #FECDD3; color: #E11D48; padding: 6px 10px; border-radius: 6px; font-size: 0.75rem; cursor: pointer;">
                    <i class="fa-regular fa-trash-can"></i> Hapus
                  </button>
                </div>
                <button type="submit" class="btn btn-gold" style="padding: 7px 14px; font-size: 0.78rem; font-weight: 700;">
                  <i class="fa-solid fa-floppy-disk"></i> Simpan Kontrol
                </button>
              </div>
            </form>

            <form id="delete-bundle-{{ $bundle->id }}" action="{{ route('admin.products.destroy', $bundle->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus paket bundle {{ $bundle->title }}?')" style="display: none;">
              @csrf
              @method('DELETE')
            </form>

          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="admin-card" style="padding: 50px 24px; text-align: center;">
      <div style="width: 64px; height: 64px; border-radius: 50%; background: #FFFBEB; color: var(--admin-gold); display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; margin-bottom: 14px;">
        <i class="fa-solid fa-boxes-packing"></i>
      </div>
      <h3 style="font-family: var(--font-display); font-size: 1.4rem; color: #0F172A; margin: 0 0 8px;">Belum Ada Paket Bundle</h3>
      <p style="color: #64748B; font-size: 0.88rem; max-width: 520px; margin: 0 auto 20px;">
        Buat paket bundle pertama Anda untuk menggabungkan Novel Cetak, E-Book Digital, dan Merchandise dalam satu harga spesial.
      </p>
      <a href="{{ route('admin.products.create', ['category' => 'bundle']) }}" class="btn btn-gold" style="padding: 12px 26px; font-weight: 700;">
        <i class="fa-solid fa-plus-circle"></i> Buat Paket Bundle Pertama
      </a>
    </div>
  @endif

</div>

<!-- MODAL: ATUR ISI PRODUK BUNDLE -->
<div id="bundleItemsModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
  <div style="background: #FFFFFF; border-radius: 12px; max-width: 820px; width: 100%; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.3);">
    <div style="padding: 18px 24px; background: #0F172A; color: #FFFFFF; display: flex; justify-content: space-between; align-items: center;">
      <div>
        <span style="font-size: 0.7rem; color: var(--admin-gold); font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">PENGATURAN KOMPOSISI BUNDLE</span>
        <h3 id="modalBundleTitle" style="margin: 2px 0 0; font-family: var(--font-display); font-size: 1.25rem;">Atur Isi Produk</h3>
      </div>
      <button type="button" onclick="closeBundleItemsModal()" style="background: none; border: none; color: #CBD5E1; font-size: 1.4rem; cursor: pointer;">&times;</button>
    </div>

    <form id="modalBundleItemsForm" method="POST" style="display: flex; flex-direction: column; flex: 1; overflow: hidden;">
      @csrf
      <div style="padding: 18px 24px; overflow-y: auto; flex: 1;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px;">
          <input type="text" id="modal_picker_search" onkeyup="filterModalPicker()" placeholder="Cari judul produk..." style="flex: 1; min-width: 220px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 6px; font-size: 0.84rem;">
          <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.8rem; font-weight: 600; color: #0F172A; cursor: pointer;">
            <input type="checkbox" name="auto_sync_weight" value="1" checked style="accent-color: var(--admin-gold);">
            Hitung ulang berat ongkir otomatis
          </label>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 10px;">
          @foreach($bundleCatalog as $catItem)
            @php
              $meta = match($catItem->category) {
                'novel' => ['Buku', '#EFF6FF', '#1D4ED8'],
                'ebook' => ['E-Book', '#ECFDF5', '#047857'],
                'merchandise' => ['Merch', '#FAF5FF', '#7E22CE'],
                default => ['Item', '#F1F5F9', '#334155'],
              };
            @endphp
            <label class="modal-picker-card" data-title="{{ strtolower($catItem->title) }}" style="display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 9px 11px; border: 1px solid #E2E8F0; border-radius: 8px; cursor: pointer; background: #FFF;">
              <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
                <input type="checkbox" class="modal-cb" name="bundle_selected[]" value="{{ $catItem->id }}" style="accent-color: var(--admin-gold);">
                <div style="min-width: 0;">
                  <span style="background: {{ $meta[1] }}; color: {{ $meta[2] }}; font-size: 0.6rem; font-weight: 700; padding: 1px 5px; border-radius: 3px;">{{ $meta[0] }}</span>
                  <strong style="display: block; font-size: 0.78rem; color: #0F172A; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $catItem->title }}</strong>
                  <span style="font-size: 0.7rem; color: #64748B;">Rp {{ number_format($catItem->price, 0, ',', '.') }}</span>
                </div>
              </div>
              <input type="number" class="modal-qty" data-id="{{ $catItem->id }}" name="bundle_quantities[{{ $catItem->id }}]" value="1" min="1" onclick="event.stopPropagation();" style="width: 48px; padding: 4px; border: 1px solid #CBD5E1; border-radius: 4px; text-align: center; font-size: 0.78rem; font-weight: 700;">
            </label>
          @endforeach
        </div>
      </div>

      <div style="padding: 14px 24px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" onclick="closeBundleItemsModal()" class="btn" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 18px; font-size: 0.82rem; font-weight: 600; border-radius: 6px; cursor: pointer;">Batal</button>
        <button type="submit" class="btn btn-gold" style="padding: 9px 22px; font-size: 0.82rem; font-weight: 700;">
          <i class="fa-solid fa-floppy-disk"></i> Simpan Komposisi Bundle
        </button>
      </div>
    </form>
  </div>
</div>

@push('styles')
<style>
  .bundle-admin-filter {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
  }
  .bundle-admin-filter.active {
    background: #0F172A;
    color: #FFFFFF;
    border-color: #0F172A;
  }
  @media (max-width: 960px) {
    .bundle-monitor-grid {
      grid-template-columns: 1fr !important;
    }
  }
</style>
@endpush

<script>
  let currentBundleFilter = 'all';

  function filterAdminBundles(type, btn) {
    currentBundleFilter = type;
    document.querySelectorAll('.bundle-admin-filter').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    applyAdminBundleFilters();
  }

  function searchAdminBundles() {
    applyAdminBundleFilters();
  }

  function applyAdminBundleFilters() {
    const q = (document.getElementById('admin_bundle_search')?.value || '').toLowerCase();
    document.querySelectorAll('.bundle-monitor-card').forEach(card => {
      const matchType =
        currentBundleFilter === 'all' ||
        (currentBundleFilter === 'low' && card.dataset.low === '1') ||
        (currentBundleFilter === 'featured' && card.dataset.featured === '1') ||
        (currentBundleFilter === 'preorder' && card.dataset.preorder === '1');
      const matchSearch = !q || (card.dataset.search || '').includes(q);
      card.style.display = (matchType && matchSearch) ? 'block' : 'none';
    });
  }

  function openBundleItemsModal(bundleId, bundleTitle, itemsMap) {
    const modal = document.getElementById('bundleItemsModal');
    const form = document.getElementById('modalBundleItemsForm');
    document.getElementById('modalBundleTitle').innerText = bundleTitle;
    form.action = `/admin/bundles/${bundleId}/items`;

    document.querySelectorAll('.modal-cb').forEach(cb => {
      const id = cb.value;
      const qtyInput = document.querySelector(`.modal-qty[data-id="${id}"]`);
      if (itemsMap && Object.prototype.hasOwnProperty.call(itemsMap, id)) {
        cb.checked = true;
        if (qtyInput) qtyInput.value = itemsMap[id];
      } else {
        cb.checked = false;
        if (qtyInput) qtyInput.value = 1;
      }
    });

    modal.style.display = 'flex';
  }

  function closeBundleItemsModal() {
    document.getElementById('bundleItemsModal').style.display = 'none';
  }

  function filterModalPicker() {
    const q = (document.getElementById('modal_picker_search')?.value || '').toLowerCase();
    document.querySelectorAll('.modal-picker-card').forEach(card => {
      card.style.display = (!q || (card.dataset.title || '').includes(q)) ? 'flex' : 'none';
    });
  }
</script>
@endsection
