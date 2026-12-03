@php
  $editorId = $editorId ?? 'manuscriptEditorMain';
  $fieldName = $fieldName ?? 'content';
  $minHeight = $minHeight ?? '300px';
  $placeholder = $placeholder ?? 'Ketik atau tempel teks naskah cerita bab ini di sini...';
  $rawVal = (string) old($fieldName, $value ?? '');

  if ($rawVal !== '' && !\App\Models\Product::hasManuscriptHtml($rawVal)) {
    $blocks = preg_split('/\r\n\r\n|\n\n/', trim($rawVal));
    $initialVisualHtml = '';
    foreach ($blocks as $blk) {
      $blk = trim($blk);
      if ($blk !== '') {
        $initialVisualHtml .= '<p>' . nl2br(e($blk), false) . '</p>';
      }
    }
  } else {
    $initialVisualHtml = $rawVal !== '' ? (\App\Models\Product::sanitizeManuscriptContent($rawVal) ?? '') : '';
  }
@endphp

@once
<style>
  .bv-rte-wrapper {
    border: 1.5px solid var(--soft-beige);
    border-radius: 8px;
    background: #FFFFFF;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .bv-rte-wrapper:focus-within {
    border-color: var(--champagne-gold);
    box-shadow: 0 0 0 3px rgba(198, 161, 107, 0.16);
  }
  .bv-rte-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px;
    padding: 8px 10px;
    background: #FAF7F2;
    border-bottom: 1px solid var(--soft-beige);
  }
  .bv-rte-btn {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #1E293B;
    border-radius: 5px;
    padding: 5px 10px;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.15s ease;
    line-height: 1.2;
  }
  .bv-rte-btn:hover {
    border-color: var(--champagne-gold);
    background: #FFFDF8;
    color: var(--ocean-navy);
  }
  .bv-rte-btn.active {
    background: var(--ocean-navy);
    border-color: var(--ocean-navy);
    color: #F8FAFC;
  }
  .bv-rte-sep {
    width: 1px;
    height: 20px;
    background: #CBD5E1;
    margin: 0 3px;
  }
  .bv-rte-surface {
    padding: 14px 16px;
    font-size: 0.94rem;
    line-height: 1.75;
    color: #1E293B;
    outline: none;
    overflow-y: auto;
    max-height: 520px;
    font-family: 'Lora', 'Georgia', serif;
  }
  .bv-rte-surface p,
  .bv-rte-surface div {
    margin-bottom: 0.9em;
  }
  .bv-rte-surface img {
    max-width: 100%;
    max-height: 360px;
    height: auto;
    border-radius: 8px;
    border: 1px solid #CBD5E1;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    margin: 8px 0;
    display: inline-block;
  }
  .bv-rte-status {
    font-size: 0.74rem;
    font-weight: 600;
    color: #B45309;
    margin-left: auto;
    display: none;
    align-items: center;
    gap: 5px;
  }
  .bv-rte-surface:empty::before {
    content: attr(data-placeholder);
    color: #94A3B8;
    pointer-events: none;
    display: block;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.86rem;
  }
</style>
@endonce

<div class="bv-rte-wrapper" data-rte-root="{{ $editorId }}">
  <div class="bv-rte-toolbar" role="toolbar" aria-label="Format Penulisan Naskah">
    <button type="button" class="bv-rte-btn" data-cmd="bold" onmousedown="event.preventDefault();" onclick="bvRteCommand('{{ $editorId }}', 'bold')" title="Tebal / Bold (Ctrl+B)">
      <i class="fa-solid fa-bold"></i> <span>Bold</span>
    </button>
    <button type="button" class="bv-rte-btn" data-cmd="italic" onmousedown="event.preventDefault();" onclick="bvRteCommand('{{ $editorId }}', 'italic')" title="Miring / Italic (Ctrl+I)">
      <i class="fa-solid fa-italic"></i> <span>Italic</span>
    </button>

    <span class="bv-rte-sep" aria-hidden="true"></span>

    <button type="button" class="bv-rte-btn" data-cmd="justifyLeft" onmousedown="event.preventDefault();" onclick="bvRteCommand('{{ $editorId }}', 'justifyLeft')" title="Rata Kiri">
      <i class="fa-solid fa-align-left"></i> <span>Rata Kiri</span>
    </button>
    <button type="button" class="bv-rte-btn" data-cmd="justifyCenter" onmousedown="event.preventDefault();" onclick="bvRteCommand('{{ $editorId }}', 'justifyCenter')" title="Rata Tengah">
      <i class="fa-solid fa-align-center"></i> <span>Rata Tengah</span>
    </button>
    <button type="button" class="bv-rte-btn" data-cmd="justifyRight" onmousedown="event.preventDefault();" onclick="bvRteCommand('{{ $editorId }}', 'justifyRight')" title="Rata Kanan">
      <i class="fa-solid fa-align-right"></i> <span>Rata Kanan</span>
    </button>
    <button type="button" class="bv-rte-btn" data-cmd="justifyFull" onmousedown="event.preventDefault();" onclick="bvRteCommand('{{ $editorId }}', 'justifyFull')" title="Rata Kiri-Kanan (Justify)">
      <i class="fa-solid fa-align-justify"></i> <span>Justify</span>
    </button>

    <span class="bv-rte-sep" aria-hidden="true"></span>

    <button type="button" class="bv-rte-btn" onmousedown="event.preventDefault();" onclick="bvRteCommand('{{ $editorId }}', 'removeFormat')" title="Bersihkan Format Teks Terpilih">
      <i class="fa-solid fa-eraser"></i>
    </button>

    <span class="bv-rte-sep" aria-hidden="true"></span>

    <button type="button" class="bv-rte-btn" onmousedown="event.preventDefault();" onclick="bvRteTriggerImageUpload('{{ $editorId }}')" title="Sisipkan Gambar / Ilustrasi ke Dalam Naskah">
      <i class="fa-regular fa-image" style="color: var(--champagne-gold);"></i> <span>Tambah Gambar</span>
    </button>

    <span class="bv-rte-status" id="{{ $editorId }}_status">
      <i class="fa-solid fa-spinner fa-spin"></i> Mengunggah gambar...
    </span>
  </div>

  <input
    type="file"
    id="{{ $editorId }}_image_input"
    accept="image/*"
    style="display: none;"
    onchange="bvRteHandleImageInput('{{ $editorId }}', this)">

  <div
    id="{{ $editorId }}_surface"
    class="bv-rte-surface"
    contenteditable="true"
    data-placeholder="{{ $placeholder }}"
    style="min-height: {{ $minHeight }};"
    oninput="bvRteSync('{{ $editorId }}')"
    onkeyup="bvRteSaveSelection('{{ $editorId }}'); bvRteUpdateState('{{ $editorId }}')"
    onmouseup="bvRteSaveSelection('{{ $editorId }}'); bvRteUpdateState('{{ $editorId }}')"
    onblur="bvRteSaveSelection('{{ $editorId }}'); bvRteSync('{{ $editorId }}')"
    onpaste="bvRteHandlePaste(event, '{{ $editorId }}')"
    ondrop="bvRteHandleDrop(event, '{{ $editorId }}')">{!! $initialVisualHtml !!}</div>

  <textarea
    id="{{ $editorId }}_textarea"
    name="{{ $fieldName }}"
    style="display: none;">{{ $rawVal }}</textarea>
</div>

@once
<script>
  window.bvRteSavedRanges = window.bvRteSavedRanges || {};
  window.bvRteUploadUrl = '{{ route('admin.manuscript.upload_image', [], false) }}';
  window.bvRteCsrfToken = '{{ csrf_token() }}';

  function bvRteSaveSelection(editorId) {
    const surface = document.getElementById(editorId + '_surface');
    const sel = window.getSelection();
    if (!surface || !sel || sel.rangeCount === 0) return;
    const range = sel.getRangeAt(0);
    if (surface.contains(range.commonAncestorContainer)) {
      window.bvRteSavedRanges[editorId] = range.cloneRange();
    }
  }

  function bvRteRestoreSelection(editorId) {
    const surface = document.getElementById(editorId + '_surface');
    if (!surface) return;
    surface.focus();
    const saved = window.bvRteSavedRanges[editorId];
    if (saved && surface.contains(saved.commonAncestorContainer)) {
      const sel = window.getSelection();
      sel.removeAllRanges();
      sel.addRange(saved);
    }
  }

  function bvRteCommand(editorId, cmd) {
    const surface = document.getElementById(editorId + '_surface');
    if (!surface) return;
    surface.focus();
    try {
      document.execCommand('defaultParagraphSeparator', false, 'p');
      document.execCommand('styleWithCSS', false, true);
    } catch (e) {}
    document.execCommand(cmd, false, null);
    bvRteSaveSelection(editorId);
    bvRteSync(editorId);
    bvRteUpdateState(editorId);
  }

  function bvRteTriggerImageUpload(editorId) {
    bvRteSaveSelection(editorId);
    const input = document.getElementById(editorId + '_image_input');
    if (input) input.click();
  }

  function bvRteHandleImageInput(editorId, input) {
    if (!input || !input.files || !input.files[0]) return;
    bvRteUploadImageFile(editorId, input.files[0]);
    input.value = '';
  }

  function bvRteHandlePaste(e, editorId) {
    const items = (e.clipboardData && e.clipboardData.items) ? e.clipboardData.items : [];
    for (let i = 0; i < items.length; i++) {
      if (items[i].type && items[i].type.indexOf('image/') === 0) {
        const file = items[i].getAsFile();
        if (file) {
          e.preventDefault();
          bvRteUploadImageFile(editorId, file);
          return;
        }
      }
    }
  }

  function bvRteHandleDrop(e, editorId) {
    const files = (e.dataTransfer && e.dataTransfer.files) ? e.dataTransfer.files : [];
    if (files.length > 0 && files[0].type && files[0].type.indexOf('image/') === 0) {
      e.preventDefault();
      bvRteUploadImageFile(editorId, files[0]);
    }
  }

  function bvRteUploadImageFile(editorId, file) {
    const statusEl = document.getElementById(editorId + '_status');
    const surface = document.getElementById(editorId + '_surface');
    if (!surface) return;

    if (statusEl) statusEl.style.display = 'inline-flex';

    const formData = new FormData();
    formData.append('image', file);

    fetch(window.bvRteUploadUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': window.bvRteCsrfToken,
        'Accept': 'application/json'
      },
      body: formData
    })
    .then(async function(res) {
      const data = await res.json().catch(function() { return {}; });
      if (!res.ok || !data.url) {
        throw new Error(data.message || 'Gagal mengunggah gambar (maksimal 5MB, format JPG/PNG/WEBP/GIF).');
      }
      return data.url;
    })
    .then(function(url) {
      bvRteRestoreSelection(editorId);
      const html = '<p style="text-align: center;"><img src="' + url + '" alt="Ilustrasi E-Book"></p><p><br></p>';
      let inserted = false;
      try {
        inserted = document.execCommand('insertHTML', false, html);
      } catch (e) {}
      if (!inserted) {
        surface.insertAdjacentHTML('beforeend', html);
      }
      bvRteSync(editorId);
    })
    .catch(function(err) {
      alert(err.message || 'Gagal mengunggah gambar ke naskah.');
    })
    .finally(function() {
      if (statusEl) statusEl.style.display = 'none';
    });
  }

  function bvRteSync(editorId) {
    const surface = document.getElementById(editorId + '_surface');
    const textarea = document.getElementById(editorId + '_textarea');
    if (!surface || !textarea) return;

    const textOnly = (surface.textContent || '').trim();
    const htmlVal = surface.innerHTML.trim();
    if (textOnly === '' && !htmlVal.includes('<br') && !htmlVal.includes('<hr') && !htmlVal.includes('<img')) {
      textarea.value = '';
    } else {
      textarea.value = htmlVal;
    }
  }

  function bvRteUpdateState(editorId) {
    const root = document.querySelector('[data-rte-root="' + editorId + '"]');
    if (!root) return;
    root.querySelectorAll('.bv-rte-btn[data-cmd]').forEach(function(btn) {
      const cmd = btn.getAttribute('data-cmd');
      let isActive = false;
      try {
        isActive = document.queryCommandState(cmd);
      } catch (e) {}
      btn.classList.toggle('active', !!isActive);
    });
  }

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-rte-root]').forEach(function(root) {
      const editorId = root.getAttribute('data-rte-root');
      bvRteSync(editorId);
      const form = root.closest('form');
      if (form) {
        form.addEventListener('submit', function() {
          bvRteSync(editorId);
        });
      }
    });
  });
</script>
@endonce
