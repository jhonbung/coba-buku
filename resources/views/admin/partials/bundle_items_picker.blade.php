@php
  $selectedMap = [];
  if (old('bundle_selected')) {
      $oldQty = old('bundle_quantities', []);
      foreach ((array) old('bundle_selected') as $sid) {
          $selectedMap[(int) $sid] = max(1, (int) ($oldQty[$sid] ?? 1));
      }
  } elseif (isset($product) && $product->category === 'bundle' && \Illuminate\Support\Facades\Schema::hasTable('bundle_items')) {
      foreach ($product->bundleItems as $bItem) {
          $selectedMap[(int) $bItem->item_product_id] = (int) $bItem->quantity;
      }
  }
@endphp

<div id="section-bundle-items" class="admin-card" style="margin-bottom: 24px; border: 1.5px solid var(--champagne-gold); background: #FFFCF7; display: none;">
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid var(--soft-beige);">
    <div>
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--ocean-navy); margin: 0 0 4px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-boxes-packing" style="color: var(--champagne-gold);"></i> Isi Produk dalam Paket Bundle *
      </h3>
      <p style="font-size: 0.8rem; color: #64748B; margin: 0;">
        Centang beberapa produk sekaligus (Novel Cetak, E-Book Digital, atau Merchandise) untuk digabungkan ke dalam paket bundle ini.
      </p>
    </div>

    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
      <button type="button" class="bundle-filter-btn active" onclick="filterBundlePicker('all', this)">Semua</button>
      <button type="button" class="bundle-filter-btn" onclick="filterBundlePicker('novel', this)">Buku</button>
      <button type="button" class="bundle-filter-btn" onclick="filterBundlePicker('ebook', this)">E-Book</button>
      <button type="button" class="bundle-filter-btn" onclick="filterBundlePicker('merchandise', this)">Merchandise</button>
    </div>
  </div>

  <!-- Live Search inside Picker -->
  <div style="margin-bottom: 14px; position: relative;">
    <input type="text" id="bundle_picker_search" onkeyup="searchBundlePicker()" placeholder="Cari judul buku, e-book, atau merchandise..." style="width: 100%; padding: 9px 14px 9px 36px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.85rem; background: #FFF; box-sizing: border-box;">
    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 0.82rem;"></i>
  </div>

  <!-- Live Calculation Summary -->
  <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px 16px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 0.82rem;">
    <div style="display: flex; gap: 18px; flex-wrap: wrap; align-items: center;">
      <span>Dipilih: <strong id="bundle_selected_count" style="color: var(--ocean-navy);">0 Produk</strong></span>
      <span>Nilai Normal Total: <strong id="bundle_normal_total" style="color: #15803D;">Rp 0</strong></span>
      <span>Estimasi Berat Fisik: <strong id="bundle_total_weight" style="color: #1D4ED8;">0 gram</strong></span>
    </div>
    <button type="button" onclick="applyBundleNormalPrice()" style="background: var(--ivory); border: 1px solid var(--champagne-gold); color: var(--ocean-navy); padding: 5px 12px; border-radius: 5px; font-size: 0.75rem; font-weight: 700; cursor: pointer;">
      <i class="fa-solid fa-wand-magic-sparkles" style="color: var(--champagne-gold);"></i> Isi Harga Coret & Berat Otomatis
    </button>
  </div>

  <!-- Product Grid List -->
  <div id="bundle_picker_list" style="max-height: 360px; overflow-y: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 10px; padding-right: 4px;">
    @foreach($bundleCatalog as $item)
      @php
        $isChecked = array_key_exists($item->id, $selectedMap);
        $qtyVal = $selectedMap[$item->id] ?? 1;
        $itemWeight = $item->category === 'ebook' ? 0 : ($item->weight_grams ?: 250);
        $catMeta = match($item->category) {
          'novel' => ['Buku Cetak', '#EFF6FF', '#1D4ED8'],
          'ebook' => ['E-Book Digital', '#ECFDF5', '#047857'],
          'merchandise' => ['Merchandise', '#FAF5FF', '#7E22CE'],
          default => ['Produk', '#F1F5F9', '#334155'],
        };
      @endphp
      <label class="bundle-picker-item"
             data-cat="{{ $item->category }}"
             data-title="{{ strtolower($item->title . ' ' . $item->series_name) }}"
             style="display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; background: {{ $isChecked ? '#FFFBEB' : '#FFFFFF' }}; border: 1.5px solid {{ $isChecked ? 'var(--champagne-gold)' : '#E2E8F0' }}; border-radius: 8px; cursor: pointer; transition: all 0.15s ease;">
        <div style="display: flex; align-items: center; gap: 10px; min-width: 0; flex: 1;">
          <input type="checkbox"
                 class="bundle-item-checkbox"
                 name="bundle_selected[]"
                 value="{{ $item->id }}"
                 data-price="{{ (int) $item->price }}"
                 data-weight="{{ (int) $itemWeight }}"
                 {{ $isChecked ? 'checked' : '' }}
                 onchange="onBundleItemToggle(this)"
                 style="width: 17px; height: 17px; accent-color: var(--admin-gold); flex-shrink: 0;">
          <img src="{{ asset($item->display_cover) }}" alt="{{ $item->title }}" style="width: 36px; height: 48px; object-fit: cover; border-radius: 4px; border: 1px solid #E2E8F0; flex-shrink: 0;" onerror="this.onerror=null; this.src='/images/mantra.svg';">
          <div style="min-width: 0; flex: 1;">
            <span style="display: inline-block; background: {{ $catMeta[1] }}; color: {{ $catMeta[2] }}; font-size: 0.62rem; font-weight: 700; padding: 1px 6px; border-radius: 3px; text-transform: uppercase;">
              {{ $catMeta[0] }}
            </span>
            <strong style="display: block; font-size: 0.82rem; color: #0F172A; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-top: 2px;">
              {{ $item->title }}
            </strong>
            <span style="font-size: 0.72rem; color: #64748B;">
              Rp {{ number_format($item->price, 0, ',', '.') }} · {{ $itemWeight > 0 ? $itemWeight . 'g' : 'Digital' }}
            </span>
          </div>
        </div>

        <div style="flex-shrink: 0;" onclick="event.stopPropagation();">
          <input type="number"
                 name="bundle_quantities[{{ $item->id }}]"
                 class="bundle-item-qty"
                 data-item-id="{{ $item->id }}"
                 value="{{ $qtyVal }}"
                 min="1"
                 onchange="recalculateBundleSummary()"
                 oninput="recalculateBundleSummary()"
                 style="width: 52px; padding: 5px 6px; border: 1px solid #CBD5E1; border-radius: 5px; font-size: 0.8rem; text-align: center; font-weight: 700;">
        </div>
      </label>
    @endforeach
  </div>
</div>

<style>
  .bundle-filter-btn {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 0.74rem;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
  }
  .bundle-filter-btn.active {
    background: var(--ocean-navy);
    color: #FFFFFF;
    border-color: var(--ocean-navy);
  }
</style>

<script>
  let activeBundleFilterCat = 'all';

  function filterBundlePicker(cat, btn) {
    activeBundleFilterCat = cat;
    document.querySelectorAll('.bundle-filter-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    applyBundlePickerFilters();
  }

  function searchBundlePicker() {
    applyBundlePickerFilters();
  }

  function applyBundlePickerFilters() {
    const q = (document.getElementById('bundle_picker_search')?.value || '').toLowerCase();
    document.querySelectorAll('.bundle-picker-item').forEach(card => {
      const matchesCat = activeBundleFilterCat === 'all' || card.dataset.cat === activeBundleFilterCat;
      const matchesQ = !q || (card.dataset.title || '').includes(q);
      card.style.display = (matchesCat && matchesQ) ? 'flex' : 'none';
    });
  }

  function onBundleItemToggle(checkbox) {
    const card = checkbox.closest('.bundle-picker-item');
    if (card) {
      card.style.background = checkbox.checked ? '#FFFBEB' : '#FFFFFF';
      card.style.borderColor = checkbox.checked ? 'var(--champagne-gold)' : '#E2E8F0';
    }
    recalculateBundleSummary();
  }

  function recalculateBundleSummary() {
    let count = 0;
    let totalNormal = 0;
    let totalWeight = 0;

    document.querySelectorAll('.bundle-item-checkbox:checked').forEach(cb => {
      const id = cb.value;
      const qtyInput = document.querySelector(`.bundle-item-qty[data-item-id="${id}"]`);
      const qty = Math.max(1, parseInt(qtyInput?.value || 1, 10));
      const price = parseInt(cb.dataset.price || 0, 10);
      const weight = parseInt(cb.dataset.weight || 0, 10);

      count += 1;
      totalNormal += price * qty;
      totalWeight += weight * qty;
    });

    const elCount = document.getElementById('bundle_selected_count');
    const elTotal = document.getElementById('bundle_normal_total');
    const elWeight = document.getElementById('bundle_total_weight');

    if (elCount) elCount.innerText = count + ' Produk';
    if (elTotal) elTotal.innerText = 'Rp ' + totalNormal.toLocaleString('id-ID');
    if (elWeight) elWeight.innerText = totalWeight.toLocaleString('id-ID') + ' gram';

    window.__bundleCalculatedTotals = { totalNormal, totalWeight };
  }

  function applyBundleNormalPrice() {
    recalculateBundleSummary();
    const totals = window.__bundleCalculatedTotals || { totalNormal: 0, totalWeight: 0 };
    const origInput = document.querySelector('input[name="original_price"]');
    const weightInput = document.querySelector('input[name="weight_grams"]');
    if (origInput && totals.totalNormal > 0) origInput.value = totals.totalNormal;
    if (weightInput) weightInput.value = totals.totalWeight;
  }

  document.addEventListener('DOMContentLoaded', recalculateBundleSummary);
</script>
