@extends('layouts.app')

@section('title', 'Pembayaran & Checkout — BIANCA VEANA')

@section('content')
<div class="container" style="padding: 60px 20px;">
  
  <div style="text-align: center; margin-bottom: 40px;">
    <span class="section-label">PROSES AMAN & RESMI</span>
    <h1 style="font-family: var(--font-serif); font-size: 2.4rem; color: var(--ocean-navy); margin: 6px 0 10px;">
      {{ $hasPhysicalItems ? 'Checkout Pesanan Buku' : 'Checkout & Akses E-Book Digital' }}
    </h1>
    <p style="color: var(--text-muted); font-size: 0.95rem; max-width: 600px; margin: 0 auto;">
      @if($hasPhysicalItems)
        Pesanan buku fisik Anda dikemas eksklusif dengan bubble wrap tebal dan asuransi pengiriman langsung dari butik resmi kami di Tebet, Jakarta Selatan.
      @else
        Pembelian e-book digital diproses instan 24/7. Tautan unduhan dan lisensi membaca resmi akan langsung dikirimkan ke alamat email dan WhatsApp Anda.
      @endif
    </p>
  </div>

  @if(isset($errors) && $errors->any())
    <div style="background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 16px 20px; border-radius: 6px; margin-bottom: 30px;">
      <strong style="display: block; margin-bottom: 6px;"><i class="fa-solid fa-triangle-exclamation"></i> Mohon lengkapi data berikut:</strong>
      <ul style="margin: 0; padding-left: 20px; font-size: 0.88rem;">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <div class="checkout-grid-layout">
      
      <!-- Left Column: Checkout Forms -->
      <div>

        @if(!$hasPhysicalItems)
          <!-- ==========================================
               DIGITAL ONLY CHECKOUT (NO SHIPPING ADDRESS)
               ========================================== -->
          <div style="background: linear-gradient(135deg, #172B49 0%, #203A5E 100%); color: #F4EBDD; border-radius: var(--radius-md); padding: 22px 26px; margin-bottom: 24px; border: 1.5px solid var(--champagne-gold); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 14px;">
              <div style="width: 44px; height: 44px; border-radius: 50%; background: rgba(198, 161, 107, 0.2); color: var(--champagne-gold); display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                <i class="fa-solid fa-bolt"></i>
              </div>
              <div>
                <strong style="color: #FFF; font-size: 1rem; display: block;">Format Digital Instan (Bebas Ongkir)</strong>
                <span style="font-size: 0.8rem; color: #D1D5DB;">Pesanan e-book murni tidak memerlukan kurir pengiriman fisik. Bebas biaya kirim (Rp 0).</span>
              </div>
            </div>
            <span style="background: var(--champagne-gold); color: #0F172A; padding: 4px 12px; border-radius: 4px; font-weight: 700; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px;">
              Rp 0 Ongkir
            </span>
          </div>

          <!-- 1. Customer Information for Digital Delivery -->
          <div class="checkout-form-card">
            <h3 style="font-family: var(--font-serif); font-size: 1.3rem; color: var(--ocean-navy); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
              <i class="fa-solid fa-envelope-open-text" style="color: var(--champagne-gold);"></i> 1. Informasi Kontak & Tujuan File Digital
            </h3>
            <div class="checkout-row-2col">
              <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">Nama Lengkap Pembeli *</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Contoh: Clara Maharani" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
              </div>
              <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">Nomor WhatsApp Aktif *</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="Contoh: 081234567890" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
                <span style="font-size: 0.72rem; color: var(--text-muted); margin-top: 4px; display: block;">Untuk konfirmasi instan & pengiriman tautan cadangan via WA.</span>
              </div>
            </div>
            <div style="margin-bottom: 18px;">
              <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">
                Alamat Email Aktif (Penerima File & Tautan E-Book) *
              </label>
              <input type="email" name="customer_email" value="{{ old('customer_email') }}" required placeholder="email.anda@gmail.com" style="width: 100%; padding: 12px 16px; border: 1.5px solid var(--champagne-gold); border-radius: 4px; font-size: 0.95rem; background: #FFFDF9;">
              <span style="font-size: 0.75rem; color: #B45309; margin-top: 4px; display: block; font-weight: 500;">
                <i class="fa-solid fa-circle-exclamation"></i> Sangat penting: Pastikan alamat email benar untuk menerima akses unduhan e-book.
              </span>
            </div>
            <div>
              <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">Catatan Khusus (Opsional)</label>
              <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Kirimkan salinan file ke email kedua saya" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
            </div>
          </div>

          <!-- 2. Digital Delivery Method Info -->
          <div class="checkout-form-card" style="padding: 28px 32px;">
            <h3 style="font-family: var(--font-serif); font-size: 1.3rem; color: var(--ocean-navy); margin-bottom: 16px; display: flex; align-items: center; gap: 10px;">
              <i class="fa-solid fa-paper-plane" style="color: var(--champagne-gold);"></i> 2. Metode Pengiriman Digital
            </h3>
            <div style="background: #F0FDF4; border: 1px solid #86EFAC; border-radius: 6px; padding: 16px 20px; color: #166534; display: flex; justify-content: space-between; align-items: center;">
              <div style="display: flex; align-items: center; gap: 14px;">
                <i class="fa-solid fa-bolt" style="font-size: 1.4rem; color: #16A34A;"></i>
                <div>
                  <strong style="font-size: 0.95rem;">Pengiriman Digital Instan (Email & WhatsApp)</strong>
                  <div style="font-size: 0.78rem; color: #15803D; margin-top: 2px;">Akses unduhan PDF resolusi tinggi & tautan Google Drive langsung aktif otomatis.</div>
                </div>
              </div>
              <span style="background: #DCFCE7; color: #15803D; padding: 6px 14px; border-radius: 4px; font-weight: 700; font-size: 0.82rem; border: 1px solid #86EFAC;">
                GRATIS (Rp 0)
              </span>
            </div>
            <input type="hidden" name="courier" value="Digital Delivery (Email Langsung)">
            <input type="hidden" name="shipping_cost" id="input_shipping_cost" value="0">
          </div>

        @else
          <!-- ==========================================
               PHYSICAL ORDER FLOW (CUSTOMER CHOOSES ADDRESS)
               ========================================== -->

          <!-- Store Origin & Weight Info Banner -->
          <div style="background: #F8FAFC; border: 1.5px solid #CBD5E1; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 12px;">
              <div style="width: 38px; height: 38px; border-radius: 6px; background: #EEF2FF; color: #4338CA; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                <i class="fa-solid fa-store"></i>
              </div>
              <div>
                <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: 700; color: #64748B; letter-spacing: 0.5px;">Lokasi Gudang Asal Toko</div>
                <div style="font-size: 0.85rem; font-weight: 700; color: #0F172A;">
                  Tebet Timur, Tebet, Jakarta Selatan (12820)
                </div>
              </div>
            </div>

            <div style="display: flex; gap: 14px; align-items: center;">
              <div style="background: #FFFFFF; border: 1px solid #E2E8F0; padding: 6px 14px; border-radius: 6px; font-size: 0.8rem; color: #334155;">
                <i class="fa-solid fa-weight-hanging" style="color: var(--champagne-gold);"></i> Berat Total: <strong>{{ number_format($totalWeight) }} gram ({{ $weightInKg }} kg)</strong>
              </div>
            </div>
          </div>

          <!-- 1. Customer Information -->
          <div class="checkout-form-card">
            <h3 style="font-family: var(--font-serif); font-size: 1.3rem; color: var(--ocean-navy); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
              <i class="fa-solid fa-user-circle" style="color: var(--champagne-gold);"></i> 1. Informasi Kontak Pembeli
            </h3>
            <div class="checkout-row-2col">
              <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">Nama Lengkap *</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Contoh: Clara Maharani" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
              </div>
              <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">Nomor WhatsApp / Telepon *</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="Contoh: 081234567890" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
              </div>
            </div>
            <div>
              <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">Alamat Email (Untuk Konfirmasi Pesanan & Resi) *</label>
              <input type="email" name="customer_email" value="{{ old('customer_email') }}" required placeholder="email.anda@gmail.com" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
              <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px; display: block;">Nomor resi ekspedisi dan nota resmi akan otomatis dikirimkan ke email ini.</span>
            </div>
          </div>

          <!-- 2. Shipping Destination Address (Step-by-Step Selection) -->
          <div class="checkout-form-card">
            <h3 style="font-family: var(--font-serif); font-size: 1.3rem; color: var(--ocean-navy); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
              <i class="fa-solid fa-location-dot" style="color: var(--champagne-gold);"></i> 2. Alamat Tujuan Pengiriman Buku
            </h3>

            <!-- 2.1 Dropdown Provinsi & Kota/Kabupaten -->
            <div class="checkout-row-2col">
              <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">
                  Provinsi Tujuan *
                </label>
                <select id="shipping_province" name="province" required onchange="onProvinceChanged(this.value)" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem; background: #FFF;">
                  <option value="">-- Pilih Provinsi --</option>
                  @foreach($provincesAndCities as $provName => $cities)
                    <option value="{{ $provName }}" {{ $provName === 'DKI Jakarta' ? 'selected' : '' }}>
                      {{ $provName }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">
                  Kota / Kabupaten Tujuan *
                </label>
                <select id="shipping_city" name="city" required onchange="onCityChanged(this.value)" style="width: 100%; padding: 12px 16px; border: 1.5px solid var(--champagne-gold); border-radius: 4px; font-size: 0.9rem; background: #FFFDF9;">
                  <!-- Populated by JavaScript -->
                </select>
              </div>
            </div>

            <!-- 2.2 Kecamatan & Kode Pos -->
            <div class="checkout-row-custom">
              <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">
                  Kecamatan (Opsional / Pelengkap)
                </label>
                <input type="text" name="district" id="shipping_district" value="{{ old('district') }}" placeholder="Contoh: Tebet / Gubeng / Coblong / Sukajadi..." style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
              </div>

              <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">
                  Kode Pos *
                </label>
                <input type="text" id="shipping_postal_code" name="postal_code" value="{{ old('postal_code', '12820') }}" required placeholder="Contoh: 12820" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
              </div>
            </div>

            <!-- 2.3 Alamat Lengkap & Catatan -->
            <div style="margin-bottom: 18px;">
              <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">
                Alamat Lengkap / Jalan / No. Rumah / RT RW / Patokan *
              </label>
              <textarea name="shipping_address" required rows="3" placeholder="Contoh: Jl. Anggrek No. 12, RT 02 / RW 05, Blok C, Patokan depan gerbang masjid..." style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">{{ old('shipping_address') }}</textarea>
            </div>

            <div>
              <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">
                Catatan Khusus untuk Kurir (Opsional)
              </label>
              <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Titipkan ke satpam jika sedang keluar rumah" style="width: 100%; padding: 12px 16px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.9rem;">
            </div>

            <!-- Hidden field for destination ID used by RajaOngkir -->
            <input type="hidden" id="selected_destination_id" name="destination_id" value="17589">
          </div>

          <!-- 3. Dynamic Courier Selection & Real-Time Rates from RajaOngkir -->
          <div class="checkout-form-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
              <h3 style="font-family: var(--font-serif); font-size: 1.3rem; color: var(--ocean-navy); margin: 0; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-truck" style="color: var(--champagne-gold);"></i> 3. Pilihan Ekspedisi Terpercaya (J&T, SiCepat, JNE)
              </h3>
              <span id="rate_status_badge" style="font-size: 0.75rem; background: #ECFDF5; color: #047857; padding: 4px 10px; border-radius: 4px; font-weight: 600;">
                <i class="fa-solid fa-check"></i> Tarif resmi terhitung
              </span>
            </div>

            <!-- Courier Options Container -->
            <div id="courier_options_container" style="display: flex; flex-direction: column; gap: 12px;">
              @foreach($initialCourierRates as $index => $rate)
                <label class="courier-card" style="display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border: 1.5px solid {{ $index === 0 ? 'var(--champagne-gold)' : 'var(--soft-beige)' }}; border-radius: 6px; cursor: pointer; background: {{ $index === 0 ? 'var(--ivory)' : '#FFFFFF' }}; transition: all 0.2s ease;">
                  <div style="display: flex; align-items: center; gap: 14px;">
                    <input type="radio" name="courier" value="{{ $rate['name'] }}" {{ $index === 0 ? 'checked' : '' }} onchange="selectCourierRate('{{ $rate['name'] }}', {{ $rate['cost'] }})">
                    <div>
                      <strong style="color: var(--ocean-navy); font-size: 0.95rem;">{{ $rate['label'] }}</strong>
                      <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 2px;">
                        <i class="fa-solid fa-clock"></i> Estimasi tiba {{ $rate['etd'] }} ({{ $rate['description'] }})
                      </div>
                    </div>
                  </div>
                  <div style="font-weight: 700; color: var(--ocean-navy); font-size: 1.05rem;">
                    {{ $rate['formatted_cost'] }}
                  </div>
                </label>
              @endforeach
            </div>

            <!-- Hidden field for actual shipping cost submitted to server -->
            <input type="hidden" name="shipping_cost" id="input_shipping_cost" value="{{ $initialCourierRates[0]['cost'] ?? 10000 }}">
          </div>
        @endif

        <!-- Payment Method Section -->
        <div class="checkout-form-card">
          <h3 style="font-family: var(--font-serif); font-size: 1.3rem; color: var(--ocean-navy); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-credit-card" style="color: var(--champagne-gold);"></i> 
            {{ $hasPhysicalItems ? '4. Metode Pembayaran Resmi Indonesia' : '3. Metode Pembayaran Resmi Indonesia' }}
          </h3>
          <div style="display: flex; flex-direction: column; gap: 12px;">
            <label style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border: 2px solid var(--champagne-gold); border-radius: 8px; cursor: pointer; background: var(--ivory);">
              <div style="display: flex; align-items: center; gap: 14px;">
                <input type="radio" name="payment_method" value="KiPay QRIS (Semua Bank & E-Wallet)" checked>
                <div>
                  <strong style="font-size: 0.98rem; color: var(--ocean-navy); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-qrcode" style="color: var(--champagne-gold);"></i> QRIS Instan Resmi (KiPay Gateway)
                  </strong>
                  <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 3px;">
                    Scan langsung kode QRIS dari semua m-Banking (BCA, Mandiri, BRI, BNI) & E-Wallet (GoPay, OVO, ShopeePay, DANA). Terverifikasi otomatis detik itu juga.
                  </div>
                </div>
              </div>
              <span style="font-size: 0.72rem; background: var(--champagne-gold); color: var(--ocean-navy-deep); padding: 5px 10px; border-radius: 4px; font-weight: 700; white-space: nowrap;">
                OTOMATIS & INSTAN
              </span>
            </label>
          </div>
        </div>
      </div>

      <!-- Right Column: Sticky Order Summary -->
      <div class="checkout-summary-box">
        <h3 style="font-family: var(--font-serif); font-size: 1.4rem; color: var(--ocean-navy); margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--soft-beige);">
          Rincian Pesanan
        </h3>

        <div style="max-height: 240px; overflow-y: auto; margin-bottom: 20px; border-bottom: 1px solid var(--soft-beige); padding-bottom: 14px;">
          @foreach($cart as $item)
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.88rem;">
              <div>
                <strong>{{ $item['title'] }}</strong>
                @if(!empty($item['is_preorder']))
                  <span style="display: block; font-size: 0.72rem; color: #92400E; font-weight: 700; margin: 2px 0;">
                    <i class="fa-solid fa-clock-rotate-left"></i> Pre-Order: Estimasi 45 - 60 Hari
                  </span>
                @endif
                <div style="font-size: 0.75rem; color: var(--text-muted);">Qty: {{ $item['quantity'] }} × Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
              </div>
              <div style="font-weight: 600; color: var(--ocean-navy);">
                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
              </div>
            </div>
          @endforeach
        </div>

        <!-- PANEL VOUCHER & DISKON EKSKLUSIF -->
        <div class="checkout-voucher-box" style="background: #FDFBF7; border: 1.5px dashed var(--champagne-gold); border-radius: 8px; padding: 14px; margin-bottom: 20px; width: 100%; box-sizing: border-box;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; gap: 8px; flex-wrap: wrap;">
            <span style="font-size: 0.84rem; font-weight: 700; color: var(--ocean-navy); display: flex; align-items: center; gap: 6px; white-space: nowrap;">
              <i class="fa-solid fa-ticket" style="color: var(--champagne-gold);"></i> Voucher & Diskon
            </span>
            @if(count($availableCoupons) > 0)
              <button type="button" onclick="toggleAvailableVouchers()" id="btn-toggle-vouchers" style="background: #FEF3C7; border: 1px solid #FCD34D; color: #92400E; font-size: 0.72rem; font-weight: 700; cursor: pointer; padding: 3px 8px; border-radius: 12px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                <i class="fa-solid fa-tags" style="font-size: 0.68rem;"></i> Lihat Voucher ({{ count($availableCoupons) }})
              </button>
            @endif
          </div>

          <!-- Banner Kupon yang Sedang Aktif -->
          <div id="applied-coupon-banner" style="display: {{ $appliedCoupon ? 'flex' : 'none' }}; align-items: center; justify-content: space-between; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 8px 12px; border-radius: 6px; margin-bottom: 10px; gap: 8px;">
            <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
              <i class="fa-solid fa-circle-check" style="color: #10B981; font-size: 0.95rem; flex-shrink: 0;"></i>
              <div style="min-width: 0;">
                <strong id="banner-coupon-code" style="font-family: monospace; font-size: 0.85rem; color: #065F46; letter-spacing: 0.5px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $appliedCoupon['code'] ?? '' }}</strong>
                <span id="banner-coupon-desc" style="display: block; font-size: 0.7rem; color: #047857; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $appliedCoupon['name'] ?? 'Voucher aktif' }}</span>
              </div>
            </div>
            <button type="button" onclick="removeCoupon()" style="background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; font-size: 0.72rem; font-weight: 700; cursor: pointer; padding: 4px 8px; border-radius: 4px; flex-shrink: 0;">
              <i class="fa-solid fa-xmark"></i> Hapus
            </button>
          </div>

          <!-- Input Kode Promo Manual -->
          <div id="coupon-input-group" style="display: {{ $appliedCoupon ? 'none' : 'flex' }}; gap: 6px; width: 100%; box-sizing: border-box; align-items: stretch;">
            <input type="text" id="coupon_code_input" placeholder="Masukkan kode promo..." style="flex: 1 1 0%; min-width: 0; width: 0; padding: 9px 12px; border: 1.5px solid var(--soft-beige); border-radius: 6px; font-size: 0.82rem; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; background: #FFF; box-sizing: border-box; outline: none;">
            <button type="button" onclick="applyCoupon()" id="btn-apply-coupon" class="btn btn-gold" style="padding: 9px 14px; font-size: 0.78rem; font-weight: 700; white-space: nowrap; flex-shrink: 0; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center;">
              Gunakan
            </button>
          </div>

          <div id="coupon-feedback" style="display: none; font-size: 0.76rem; margin-top: 8px; padding: 6px 10px; border-radius: 4px;"></div>

          <!-- Drawer Voucher Tersedia (1-Click Klaim) -->
          @if(count($availableCoupons) > 0)
            <div id="available-vouchers-drawer" style="display: none; margin-top: 12px; border-top: 1px dashed #E2D9CC; padding-top: 10px;">
              <div style="font-size: 0.72rem; color: #64748B; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                Pilih Voucher Siap Pakai:
              </div>
              <div style="display: flex; flex-direction: column; gap: 8px; max-height: 220px; overflow-y: auto;">
                @foreach($availableCoupons as $avCoupon)
                  <div class="voucher-ticket-card" style="display: flex; align-items: center; justify-content: space-between; background: #FFFFFF; border: 1px solid #E2D9CC; border-left: 3.5px solid var(--champagne-gold); border-radius: 6px; padding: 8px 10px; gap: 8px;">
                    <div style="flex: 1; min-width: 0;">
                      <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                        <span style="font-family: monospace; font-size: 0.8rem; font-weight: 700; color: var(--ocean-navy); background: #FAF7F2; padding: 2px 6px; border-radius: 4px; border: 1px dashed #CBD5E1;">
                          {{ $avCoupon->code }}
                        </span>
                        <span style="font-size: 0.68rem; font-weight: 700; color: #166534; background: #DCFCE7; padding: 2px 6px; border-radius: 4px;">
                          {{ $avCoupon->formatted_value }}
                        </span>
                      </div>
                      <div style="font-size: 0.73rem; color: #1E293B; margin-top: 3px; font-weight: 600; line-height: 1.2;">
                        {{ $avCoupon->name }}
                      </div>
                      <div style="font-size: 0.68rem; color: #64748B; margin-top: 1px;">
                        {{ $avCoupon->formatted_min_spend }}
                      </div>
                    </div>
                    <button type="button" onclick="selectQuickCoupon('{{ $avCoupon->code }}')" class="btn" style="background: var(--champagne-gold); color: #0E1A2B; font-weight: 700; font-size: 0.72rem; padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer; white-space: nowrap; flex-shrink: 0;">
                      Pakai
                    </button>
                  </div>
                @endforeach
              </div>
            </div>
          @endif
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.92rem; color: var(--text-dark);">
          <span>Subtotal Produk:</span>
          <span style="font-weight: 600;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>

        <!-- Baris Diskon Voucher -->
        <div id="discount-row" style="display: {{ $discountAmount > 0 ? 'flex' : 'none' }}; justify-content: space-between; margin-bottom: 10px; font-size: 0.92rem; color: #059669; font-weight: 600;">
          <span>Potongan Diskon (<span id="discount-code-badge">{{ $appliedCoupon['code'] ?? '' }}</span>):</span>
          <span id="discount-display">-Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 0.92rem; color: var(--text-dark);">
          <span>Ongkos Kirim:</span>
          <span id="shipping-display" style="font-weight: 600; {{ !$hasPhysicalItems ? 'color: #16A34A;' : '' }}">
            {{ $hasPhysicalItems ? ('Rp ' . number_format($initialCourierRates[0]['cost'] ?? 10000, 0, ',', '.')) : 'Gratis (E-Book)' }}
          </span>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 24px; font-size: 1.25rem; font-weight: 700; color: var(--ocean-navy); padding-top: 14px; border-top: 1px solid var(--soft-beige);">
          <span>Total Pembayaran:</span>
          <span id="total-display" style="color: var(--champagne-gold);">
            Rp {{ number_format(max(0, ($subtotal + ($hasPhysicalItems ? ($initialCourierRates[0]['cost'] ?? 10000) : 0)) - $discountAmount), 0, ',', '.') }}
          </span>
        </div>

        @if($hasPhysicalItems)
          <button type="submit" class="btn btn-gold" style="width: 100%; text-align: center; padding: 18px; font-size: 0.92rem;">
            <i class="fa-solid fa-lock"></i> BAYAR PESANAN SEKARANG
          </button>
        @else
          <button type="submit" class="btn btn-gold" style="width: 100%; text-align: center; padding: 18px; font-size: 0.95rem; font-weight: 700; letter-spacing: 0.5px;">
            <i class="fa-solid fa-bolt"></i> BAYAR E-BOOK SEKARANG
          </button>
        @endif

        <div style="font-size: 0.75rem; color: var(--text-muted); text-align: center; margin-top: 16px; line-height: 1.5;">
          <i class="fa-solid fa-shield-halved" style="color: var(--champagne-gold);"></i> Transaksi dijamin 100% aman melalui enkripsi SSL resmi Bianca Veana Bookstore.
        </div>
      </div>

    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  const baseSubtotal = {{ $subtotal }};
  let currentShippingCost = {{ $hasPhysicalItems ? ($initialCourierRates[0]['cost'] ?? 10000) : 0 }};
  let currentDiscountAmount = {{ $discountAmount }};
  let currentAppliedCode = '{{ $appliedCoupon['code'] ?? '' }}';

  // Provinces and Cities JSON dataset
  const provincesData = @json($provincesAndCities ?? []);

  function recalculateGrandTotal() {
    const total = Math.max(0, (baseSubtotal + currentShippingCost) - currentDiscountAmount);
    document.getElementById('total-display').innerText = 'Rp ' + total.toLocaleString('id-ID');
  }

  function selectCourierRate(courierName, cost) {
    currentShippingCost = cost;
    document.getElementById('input_shipping_cost').value = cost;
    document.getElementById('shipping-display').innerText = 'Rp ' + cost.toLocaleString('id-ID');
    
    // Recalculate discount if coupon is shipping discount
    recalculateGrandTotal();

    document.querySelectorAll('.courier-card').forEach(card => {
      const radio = card.querySelector('input[type="radio"]');
      if (radio && radio.checked) {
        card.style.borderColor = 'var(--champagne-gold)';
        card.style.background = 'var(--ivory)';
      } else {
        card.style.borderColor = 'var(--soft-beige)';
        card.style.background = '#FFFFFF';
      }
    });
  }

  function toggleAvailableVouchers() {
    const drawer = document.getElementById('available-vouchers-drawer');
    const btn = document.getElementById('btn-toggle-vouchers');
    if (!drawer) return;

    if (drawer.style.display === 'none' || drawer.style.display === '') {
      drawer.style.display = 'block';
      if (btn) btn.innerText = 'Tutup Daftar Voucher';
    } else {
      drawer.style.display = 'none';
      if (btn) btn.innerText = 'Lihat Voucher Tersedia ({{ count($availableCoupons) }})';
    }
  }

  function selectQuickCoupon(code) {
    const input = document.getElementById('coupon_code_input');
    if (input) input.value = code;
    applyCoupon(code);
  }

  async function applyCoupon(codeToApply = null) {
    const input = document.getElementById('coupon_code_input');
    const code = (codeToApply || (input ? input.value : '')).trim().toUpperCase();
    const feedback = document.getElementById('coupon-feedback');
    const btn = document.getElementById('btn-apply-coupon');

    if (!code) {
      if (feedback) {
        feedback.style.display = 'block';
        feedback.style.background = '#FEF2F2';
        feedback.style.color = '#991B1B';
        feedback.style.border = '1px solid #FECACA';
        feedback.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Masukkan kode voucher terlebih dahulu.';
      }
      return;
    }

    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
    }

    try {
      const res = await fetch('/coupons/apply', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          code: code,
          shipping_cost: currentShippingCost
        })
      });

      const data = await res.json();

      if (res.ok && data.success) {
        currentDiscountAmount = data.discount_amount;
        currentAppliedCode = data.coupon.code;

        // Update discount row in summary
        const discountRow = document.getElementById('discount-row');
        const discountBadge = document.getElementById('discount-code-badge');
        const discountDisplay = document.getElementById('discount-display');

        if (discountRow) discountRow.style.display = 'flex';
        if (discountBadge) discountBadge.innerText = data.coupon.code;
        if (discountDisplay) discountDisplay.innerText = data.discount_formatted;

        // Update applied banner
        const banner = document.getElementById('applied-coupon-banner');
        const bannerCode = document.getElementById('banner-coupon-code');
        const bannerDesc = document.getElementById('banner-coupon-desc');
        const inputGroup = document.getElementById('coupon-input-group');

        if (banner) banner.style.display = 'flex';
        if (bannerCode) bannerCode.innerText = data.coupon.code;
        if (bannerDesc) bannerDesc.innerText = data.coupon.name + ' (' + data.coupon.value_formatted + ')';
        if (inputGroup) inputGroup.style.display = 'none';

        if (feedback) {
          feedback.style.display = 'block';
          feedback.style.background = '#ECFDF5';
          feedback.style.color = '#065F46';
          feedback.style.border = '1px solid #A7F3D0';
          feedback.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + data.message;
        }

        recalculateGrandTotal();

      } else {
        if (feedback) {
          feedback.style.display = 'block';
          feedback.style.background = '#FEF2F2';
          feedback.style.color = '#991B1B';
          feedback.style.border = '1px solid #FECACA';
          feedback.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> ' + (data.message || 'Kupon tidak dapat digunakan.');
        }
      }
    } catch (err) {
      console.error(err);
      if (feedback) {
        feedback.style.display = 'block';
        feedback.style.background = '#FEF2F2';
        feedback.style.color = '#991B1B';
        feedback.style.border = '1px solid #FECACA';
        feedback.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Terjadi kesalahan saat memeriksa voucher.';
      }
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerText = 'Gunakan';
      }
    }
  }

  async function removeCoupon() {
    const feedback = document.getElementById('coupon-feedback');

    try {
      const res = await fetch('/coupons/remove', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          shipping_cost: currentShippingCost
        })
      });

      const data = await res.json();
      currentDiscountAmount = 0;
      currentAppliedCode = '';

      const discountRow = document.getElementById('discount-row');
      if (discountRow) discountRow.style.display = 'none';

      const banner = document.getElementById('applied-coupon-banner');
      if (banner) banner.style.display = 'none';

      const inputGroup = document.getElementById('coupon-input-group');
      if (inputGroup) inputGroup.style.display = 'flex';

      const input = document.getElementById('coupon_code_input');
      if (input) input.value = '';

      if (feedback) {
        feedback.style.display = 'block';
        feedback.style.background = '#F8FAFC';
        feedback.style.color = '#475569';
        feedback.style.border = '1px solid #E2E8F0';
        feedback.innerHTML = '<i class="fa-solid fa-info-circle"></i> Voucher promo telah dihapus.';
      }

      recalculateGrandTotal();

    } catch (err) {
      console.error(err);
    }
  }

  function onProvinceChanged(provName) {
    const citySelect = document.getElementById('shipping_city');
    citySelect.innerHTML = '';

    if (!provName || !provincesData[provName]) {
      citySelect.innerHTML = '<option value="">-- Pilih Provinsi Dahulu --</option>';
      return;
    }

    const cities = provincesData[provName];
    let html = '<option value="">-- Pilih Kota / Kabupaten --</option>';
    cities.forEach((c, idx) => {
      const val = `${c.id}|${c.name}|${c.postal || ''}`;
      html += `<option value="${val}" ${idx === 0 ? 'selected' : ''}>${c.name}</option>`;
    });
    citySelect.innerHTML = html;

    // Trigger calculation for the first city
    if (cities.length > 0) {
      onCityChanged(citySelect.value);
    }
  }

  async function onCityChanged(cityVal) {
    if (!cityVal) return;
    const parts = cityVal.split('|');
    const destinationId = parseInt(parts[0]);
    const cityName = parts[1] || '';
    const postalCode = parts[2] || '';

    // Update destination ID and postal code
    document.getElementById('selected_destination_id').value = destinationId;
    if (postalCode) {
      document.getElementById('shipping_postal_code').value = postalCode;
    }

    const container = document.getElementById('courier_options_container');
    const statusBadge = document.getElementById('rate_status_badge');
    statusBadge.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menghitung ongkir ke ' + cityName + '...';
    statusBadge.style.background = '#FEF3C7';
    statusBadge.style.color = '#92400E';

    try {
      const res = await fetch('/shipping/calculate', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
          destination_id: destinationId,
          province: document.getElementById('shipping_province').value,
          city: cityName
        })
      });

      const data = await res.json();
      const rates = data.rates || [];

      if (rates.length === 0) {
        container.innerHTML = '<div style="padding: 16px; background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 6px; font-size: 0.88rem; color: #B45309;">Layanan kurir reguler tidak tersedia untuk lokasi ini. Silakan hubungi admin.</div>';
        return;
      }

      let html = '';
      rates.forEach((rate, idx) => {
        const isChecked = idx === 0;
        html += `
          <label class="courier-card" style="display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border: 1.5px solid ${isChecked ? 'var(--champagne-gold)' : 'var(--soft-beige)'}; border-radius: 6px; cursor: pointer; background: ${isChecked ? 'var(--ivory)' : '#FFFFFF'}; transition: all 0.2s ease;">
            <div style="display: flex; align-items: center; gap: 14px;">
              <input type="radio" name="courier" value="${rate.name}" ${isChecked ? 'checked' : ''} onchange="selectCourierRate('${rate.name}', ${rate.cost})">
              <div>
                <strong style="color: var(--ocean-navy); font-size: 0.95rem;">${rate.label}</strong>
                <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 2px;">
                  <i class="fa-solid fa-clock"></i> Estimasi tiba ${rate.etd} (${rate.description})
                </div>
              </div>
            </div>
            <div style="font-weight: 700; color: var(--ocean-navy); font-size: 1.05rem;">
              ${rate.formatted_cost}
            </div>
          </label>
        `;
      });
      container.innerHTML = html;

      if (rates.length > 0) {
        selectCourierRate(rates[0].name, rates[0].cost);
      }

      statusBadge.innerHTML = '<i class="fa-solid fa-check"></i> Tarif terhitung untuk ' + cityName;
      statusBadge.style.background = '#ECFDF5';
      statusBadge.style.color = '#047857';

    } catch (e) {
      console.error(e);
      statusBadge.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> Gagal menghitung tarif';
    }
  }

  // Initialize cities for default selected province on page load
  document.addEventListener('DOMContentLoaded', function() {
    const provSelect = document.getElementById('shipping_province');
    if (provSelect && provSelect.value) {
      const currentProv = provSelect.value;
      const citySelect = document.getElementById('shipping_city');
      const cities = provincesData[currentProv] || [];
      let html = '<option value="">-- Pilih Kota / Kabupaten --</option>';
      cities.forEach((c, idx) => {
        const val = `${c.id}|${c.name}|${c.postal || ''}`;
        html += `<option value="${val}" ${idx === 0 ? 'selected' : ''}>${c.name}</option>`;
      });
      citySelect.innerHTML = html;
    }
  });
</script>
@endpush
