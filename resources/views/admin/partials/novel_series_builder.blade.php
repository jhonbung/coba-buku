@php
  $isTopLevel = empty($product?->parent_id);
  $existingRows = [];

  if (old('series_options') !== null) {
    foreach ((array) old('series_options') as $k => $oldRow) {
      $existingRows[] = [
        'id' => $oldRow['id'] ?? '',
        'name' => $oldRow['name'] ?? '',
        'price' => $oldRow['price'] ?? '',
        'original_price' => $oldRow['original_price'] ?? '',
        'stock' => $oldRow['stock'] ?? 50,
        'weight_grams' => $oldRow['weight_grams'] ?? 350,
        'pages' => $oldRow['pages'] ?? '',
        'is_preorder' => !empty($oldRow['is_preorder']),
        'preorder_days' => $oldRow['preorder_days'] ?? '',
        'synopsis' => $oldRow['synopsis'] ?? '',
        'cover_url' => $oldRow['cover_url'] ?? '',
      ];
    }
  } elseif (!empty($product) && $product->category === 'novel' && $isTopLevel) {
    $loadedSeries = $product->relationLoaded('novelSeries') ? $product->novelSeries : $product->novelSeries()->get();
    foreach ($loadedSeries as $sOpt) {
      $existingRows[] = [
        'id' => $sOpt->id,
        'name' => $sOpt->subtitle ?: $sOpt->title,
        'price' => $sOpt->price,
        'original_price' => $sOpt->original_price,
        'stock' => $sOpt->stock,
        'weight_grams' => $sOpt->weight_grams ?: 350,
        'pages' => $sOpt->pages,
        'is_preorder' => (bool) $sOpt->is_preorder,
        'preorder_days' => $sOpt->preorder_days ?: ($product->preorder_days ?: ''),
        'synopsis' => $sOpt->synopsis !== $product->synopsis ? $sOpt->synopsis : '',
        'cover_url' => $sOpt->cover_image,
      ];
    }
  }
@endphp

@if($isTopLevel)
<div id="section-novel-series" class="admin-card" style="margin-bottom: 24px; border: 1.5px solid var(--champagne-gold); background: linear-gradient(180deg, #FFFDF9 0%, #FFFFFF 100%);">
  <input type="hidden" name="has_novel_series_builder" id="has_novel_series_builder" value="1">

  <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid var(--soft-beige);">
    <div>
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--ocean-navy); margin: 0 0 6px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-layer-group" style="color: var(--champagne-gold);"></i>
        1B. Pilihan Seri di Dalam Novel Ini (Harga & Stok Berbeda)
      </h3>
      <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0; line-height: 1.55; max-width: 660px;">
        Tambahkan pilihan seri/jilid/edisi di dalam judul novel ini (contoh: <em>Seri 1</em>, <em>Seri 2</em>, <em>Edisi Hardcover</em>) masing-masing dengan <strong>harga, stok, berat, dan cover opsional sendiri</strong>. Kosongkan jika novel hanya dijual sebagai 1 edisi tunggal.
      </p>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
      <button type="button" onclick="copyParentAsSeriesRow()" style="background: #F8FAFC; color: var(--ocean-navy); border: 1px solid #CBD5E1; padding: 9px 14px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;" title="Salin harga & stok utama novel menjadi baris pilihan pertama">
        <i class="fa-solid fa-copy"></i> Salin Data Utama
      </button>
      <button type="button" onclick="addNovelSeriesRow()" class="btn btn-gold" style="padding: 9px 16px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
        <i class="fa-solid fa-plus"></i> Tambah Pilihan Seri
      </button>
    </div>
  </div>

  <div id="novel-series-empty-state" style="display: {{ count($existingRows) > 0 ? 'none' : 'block' }}; background: #FAF7F2; border: 1px dashed var(--champagne-gold); border-radius: 8px; padding: 18px 20px; text-align: center; color: #64748B; font-size: 0.84rem;">
    <i class="fa-solid fa-book-bookmark" style="color: var(--champagne-gold); font-size: 1.2rem; display: block; margin-bottom: 6px;"></i>
    Belum ada pilihan seri tambahan di dalam novel ini. Klik <strong>"+ Tambah Pilihan Seri"</strong> untuk membuat seri dengan harga berbeda di dalam judul novel ini.
  </div>

  <div id="novel-series-rows" style="display: flex; flex-direction: column; gap: 14px;">
    @foreach($existingRows as $idx => $sRow)
      <div class="novel-series-row" data-row-index="{{ $idx }}" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-left: 4px solid var(--champagne-gold); border-radius: 8px; padding: 16px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
        <input type="hidden" name="series_options[{{ $idx }}][id]" value="{{ $sRow['id'] }}">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed #E2E8F0;">
          <span class="series-row-badge" style="font-size: 0.76rem; font-weight: 800; color: var(--ocean-navy); text-transform: uppercase; letter-spacing: 0.5px;">
            <i class="fa-solid fa-bookmark" style="color: var(--champagne-gold);"></i> Pilihan Seri #{{ $loop->iteration }}
          </span>
          <button type="button" onclick="removeNovelSeriesRow(this)" style="background: #FFF1F2; color: #E11D48; border: 1px solid #FECDD3; padding: 4px 10px; border-radius: 5px; font-size: 0.74rem; font-weight: 700; cursor: pointer;">
            <i class="fa-solid fa-trash-can"></i> Hapus Seri
          </button>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 0.8fr; gap: 12px; margin-bottom: 12px;">
          <div>
            <label style="display: block; font-size: 0.76rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 4px;">Nama Pilihan Seri / Edisi *</label>
            <input type="text" name="series_options[{{ $idx }}][name]" value="{{ $sRow['name'] }}" placeholder="Contoh: Seri 1 — Takdir Awal" style="width: 100%; padding: 9px 12px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.85rem;">
          </div>
          <div>
            <label style="display: block; font-size: 0.76rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 4px;">Harga Jual (Rp) *</label>
            <input type="number" name="series_options[{{ $idx }}][price]" value="{{ $sRow['price'] }}" min="0" placeholder="135000" style="width: 100%; padding: 9px 12px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.85rem; font-weight: 700;">
          </div>
          <div>
            <label style="display: block; font-size: 0.76rem; font-weight: 600; color: #64748B; margin-bottom: 4px;">Harga Coret (Rp)</label>
            <input type="number" name="series_options[{{ $idx }}][original_price]" value="{{ $sRow['original_price'] }}" min="0" placeholder="155000" style="width: 100%; padding: 9px 12px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.85rem;">
          </div>
          <div>
            <label style="display: block; font-size: 0.76rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 4px;">Stok *</label>
            <input type="number" name="series_options[{{ $idx }}][stock]" value="{{ $sRow['stock'] }}" min="0" placeholder="50" style="width: 100%; padding: 9px 12px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.85rem; font-weight: 700;">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 0.8fr 0.8fr 1.6fr 1.2fr; gap: 12px; align-items: end; margin-bottom: 10px;">
          <div>
            <label style="display: block; font-size: 0.74rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Berat (Gram)</label>
            <input type="number" name="series_options[{{ $idx }}][weight_grams]" value="{{ $sRow['weight_grams'] }}" min="0" placeholder="380" style="width: 100%; padding: 8px 10px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.82rem;">
          </div>
          <div>
            <label style="display: block; font-size: 0.74rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Halaman</label>
            <input type="number" name="series_options[{{ $idx }}][pages]" value="{{ $sRow['pages'] }}" min="1" placeholder="420" style="width: 100%; padding: 8px 10px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.82rem;">
          </div>
          <div>
            <label style="display: block; font-size: 0.74rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Cover Khusus Seri (Upload / URL Opsional)</label>
            <div style="display: flex; gap: 6px; align-items: center;">
              @if(!empty($sRow['cover_url']))
                <img src="{{ asset($sRow['cover_url']) }}" alt="Cover Seri" style="width: 32px; height: 42px; object-fit: cover; border-radius: 3px; border: 1px solid #CBD5E1; flex-shrink: 0;">
              @endif
              <div style="flex: 1; min-width: 0;">
                <input type="file" name="series_cover_files[{{ $idx }}]" accept="image/*" style="width: 100%; font-size: 0.72rem; margin-bottom: 4px;">
                <input type="text" name="series_options[{{ $idx }}][cover_url]" value="{{ $sRow['cover_url'] }}" placeholder="/images/... (kosongkan = ikut induk)" style="width: 100%; padding: 5px 8px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.74rem;">
              </div>
            </div>
          </div>
          <div style="padding-bottom: 6px; display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
            <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.78rem; font-weight: 700; color: #92400E; background: #FEF3C7; padding: 7px 10px; border-radius: 6px; border: 1px solid #FDE68A;">
              <input type="checkbox" name="series_options[{{ $idx }}][is_preorder]" value="1" {{ $sRow['is_preorder'] ? 'checked' : '' }} style="width: 15px; height: 15px; accent-color: #B45309;">
              <span>PO</span>
            </label>
            <input type="text" name="series_options[{{ $idx }}][preorder_days]" value="{{ $sRow['preorder_days'] ?? '' }}" maxlength="80" placeholder="45 - 60 Hari" title="Estimasi hari PO khusus seri ini" style="width: 96px; padding: 7px 8px; border: 1px solid #FDE68A; border-radius: 6px; font-size: 0.76rem; font-weight: 700; color: #78350F; background: #FFFBEB;">
          </div>
        </div>

        <div>
          <input type="text" name="series_options[{{ $idx }}][synopsis]" value="{{ $sRow['synopsis'] }}" placeholder="Catatan / keterangan singkat khusus seri ini (opsional, tampil saat pembeli memilih seri ini)..." style="width: 100%; padding: 8px 12px; border: 1px solid #E2E8F0; border-radius: 5px; font-size: 0.8rem; background: #F8FAFC;">
        </div>
      </div>
    @endforeach
  </div>
</div>

<script>
  let novelSeriesRowCounter = {{ count($existingRows) }};

  function toggleNovelSeriesEmptyState() {
    const rows = document.querySelectorAll('#novel-series-rows .novel-series-row');
    const empty = document.getElementById('novel-series-empty-state');
    if (empty) {
      empty.style.display = rows.length > 0 ? 'none' : 'block';
    }
    rows.forEach((row, idx) => {
      const badge = row.querySelector('.series-row-badge');
      if (badge) {
        badge.innerHTML = '<i class="fa-solid fa-bookmark" style="color: var(--champagne-gold);"></i> Pilihan Seri #' + (idx + 1);
      }
    });
  }

  function addNovelSeriesRow(prefill = {}) {
    const container = document.getElementById('novel-series-rows');
    if (!container) return;

    const i = novelSeriesRowCounter++;
    const name = prefill.name ?? '';
    const price = prefill.price ?? '';
    const originalPrice = prefill.original_price ?? '';
    const stock = prefill.stock ?? 50;
    const weight = prefill.weight_grams ?? 350;
    const pages = prefill.pages ?? '';
    const coverUrl = prefill.cover_url ?? '';
    const synopsis = prefill.synopsis ?? '';
    const isPreorder = prefill.is_preorder ? 'checked' : '';
    const preorderDays = prefill.preorder_days ?? '';

    const wrapper = document.createElement('div');
    wrapper.className = 'novel-series-row';
    wrapper.setAttribute('data-row-index', i);
    wrapper.style.cssText = 'background: #FFFFFF; border: 1px solid #E2E8F0; border-left: 4px solid var(--champagne-gold); border-radius: 8px; padding: 16px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);';

    wrapper.innerHTML = `
      <input type="hidden" name="series_options[${i}][id]" value="">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed #E2E8F0;">
        <span class="series-row-badge" style="font-size: 0.76rem; font-weight: 800; color: var(--ocean-navy); text-transform: uppercase; letter-spacing: 0.5px;">
          <i class="fa-solid fa-bookmark" style="color: var(--champagne-gold);"></i> Pilihan Seri Baru
        </span>
        <button type="button" onclick="removeNovelSeriesRow(this)" style="background: #FFF1F2; color: #E11D48; border: 1px solid #FECDD3; padding: 4px 10px; border-radius: 5px; font-size: 0.74rem; font-weight: 700; cursor: pointer;">
          <i class="fa-solid fa-trash-can"></i> Hapus Seri
        </button>
      </div>
      <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 0.8fr; gap: 12px; margin-bottom: 12px;">
        <div>
          <label style="display: block; font-size: 0.76rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 4px;">Nama Pilihan Seri / Edisi *</label>
          <input type="text" name="series_options[${i}][name]" value="${escapeSeriesHtml(name)}" placeholder="Contoh: Seri 1 — Takdir Awal" style="width: 100%; padding: 9px 12px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.85rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.76rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 4px;">Harga Jual (Rp) *</label>
          <input type="number" name="series_options[${i}][price]" value="${escapeSeriesHtml(price)}" min="0" placeholder="135000" style="width: 100%; padding: 9px 12px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.85rem; font-weight: 700;">
        </div>
        <div>
          <label style="display: block; font-size: 0.76rem; font-weight: 600; color: #64748B; margin-bottom: 4px;">Harga Coret (Rp)</label>
          <input type="number" name="series_options[${i}][original_price]" value="${escapeSeriesHtml(originalPrice)}" min="0" placeholder="155000" style="width: 100%; padding: 9px 12px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.85rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.76rem; font-weight: 700; color: var(--ocean-navy); margin-bottom: 4px;">Stok *</label>
          <input type="number" name="series_options[${i}][stock]" value="${escapeSeriesHtml(stock)}" min="0" placeholder="50" style="width: 100%; padding: 9px 12px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.85rem; font-weight: 700;">
        </div>
      </div>
      <div style="display: grid; grid-template-columns: 0.8fr 0.8fr 1.6fr 1.2fr; gap: 12px; align-items: end; margin-bottom: 10px;">
        <div>
          <label style="display: block; font-size: 0.74rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Berat (Gram)</label>
          <input type="number" name="series_options[${i}][weight_grams]" value="${escapeSeriesHtml(weight)}" min="0" placeholder="380" style="width: 100%; padding: 8px 10px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.82rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.74rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Halaman</label>
          <input type="number" name="series_options[${i}][pages]" value="${escapeSeriesHtml(pages)}" min="1" placeholder="420" style="width: 100%; padding: 8px 10px; border: 1px solid var(--soft-beige); border-radius: 5px; font-size: 0.82rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.74rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Cover Khusus Seri (Upload / URL Opsional)</label>
          <input type="file" name="series_cover_files[${i}]" accept="image/*" style="width: 100%; font-size: 0.72rem; margin-bottom: 4px;">
          <input type="text" name="series_options[${i}][cover_url]" value="${escapeSeriesHtml(coverUrl)}" placeholder="/images/... (kosongkan = ikut induk)" style="width: 100%; padding: 5px 8px; border: 1px solid var(--soft-beige); border-radius: 4px; font-size: 0.74rem;">
        </div>
        <div style="padding-bottom: 6px; display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
          <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.78rem; font-weight: 700; color: #92400E; background: #FEF3C7; padding: 7px 10px; border-radius: 6px; border: 1px solid #FDE68A;">
            <input type="checkbox" name="series_options[${i}][is_preorder]" value="1" ${isPreorder} style="width: 15px; height: 15px; accent-color: #B45309;">
            <span>PO</span>
          </label>
          <input type="text" name="series_options[${i}][preorder_days]" value="${escapeSeriesHtml(preorderDays)}" maxlength="80" placeholder="45 - 60 Hari" title="Estimasi hari PO khusus seri ini" style="width: 96px; padding: 7px 8px; border: 1px solid #FDE68A; border-radius: 6px; font-size: 0.76rem; font-weight: 700; color: #78350F; background: #FFFBEB;">
        </div>
      </div>
      <div>
        <input type="text" name="series_options[${i}][synopsis]" value="${escapeSeriesHtml(synopsis)}" placeholder="Catatan / keterangan singkat khusus seri ini (opsional, tampil saat pembeli memilih seri ini)..." style="width: 100%; padding: 8px 12px; border: 1px solid #E2E8F0; border-radius: 5px; font-size: 0.8rem; background: #F8FAFC;">
      </div>
    `;

    container.appendChild(wrapper);
    toggleNovelSeriesEmptyState();
  }

  function removeNovelSeriesRow(btn) {
    const row = btn.closest('.novel-series-row');
    if (row) {
      row.remove();
      toggleNovelSeriesEmptyState();
    }
  }

  function copyParentAsSeriesRow() {
    const mainForm = document.getElementById('product-main-form');
    if (!mainForm) return;
    const subInput = mainForm.querySelector('input[name="subtitle"]');
    const priceInput = mainForm.querySelector('input[name="price"]');
    const origInput = mainForm.querySelector('input[name="original_price"]');
    const stockInput = mainForm.querySelector('input[name="stock"]');
    const weightInput = document.getElementById('input_book_weight') || mainForm.querySelector('input[name="weight_grams"]');
    const pagesInput = mainForm.querySelector('input[name="pages"]');
    const preorderInput = mainForm.querySelector('input[name="is_preorder"]');
    const preorderDaysInput = mainForm.querySelector('input[name="preorder_days"]');
    const coverUrlInput = mainForm.querySelector('input[name="cover_image_url"]');

    addNovelSeriesRow({
      name: (subInput && subInput.value.trim()) ? subInput.value.trim() : 'Seri 1 (Edisi Standar)',
      price: priceInput ? priceInput.value : '',
      original_price: origInput ? origInput.value : '',
      stock: stockInput ? stockInput.value : 50,
      weight_grams: weightInput ? weightInput.value : 350,
      pages: pagesInput ? pagesInput.value : '',
      cover_url: coverUrlInput ? coverUrlInput.value : '',
      is_preorder: preorderInput ? preorderInput.checked : false,
      preorder_days: preorderDaysInput ? preorderDaysInput.value : '',
    });
  }

  function escapeSeriesHtml(val) {
    return String(val ?? '')
      .replace(/&/g, '&amp;')
      .replace(/"/g, '&quot;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }
</script>
@endif
