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
  </div>

  <div
    id="{{ $editorId }}_surface"
    class="bv-rte-surface"
    contenteditable="true"
    data-placeholder="{{ $placeholder }}"
    style="min-height: {{ $minHeight }};"
    oninput="bvRteSync('{{ $editorId }}')"
    onkeyup="bvRteUpdateState('{{ $editorId }}')"
    onmouseup="bvRteUpdateState('{{ $editorId }}')"
    onblur="bvRteSync('{{ $editorId }}')">{!! $initialVisualHtml !!}</div>

  <textarea
    id="{{ $editorId }}_textarea"
    name="{{ $fieldName }}"
    style="display: none;">{{ $rawVal }}</textarea>
</div>

@once
<script>
  function bvRteCommand(editorId, cmd) {
    const surface = document.getElementById(editorId + '_surface');
    if (!surface) return;
    surface.focus();
    try {
      document.execCommand('defaultParagraphSeparator', false, 'p');
      document.execCommand('styleWithCSS', false, true);
    } catch (e) {}
    document.execCommand(cmd, false, null);
    bvRteSync(editorId);
    bvRteUpdateState(editorId);
  }

  function bvRteSync(editorId) {
    const surface = document.getElementById(editorId + '_surface');
    const textarea = document.getElementById(editorId + '_textarea');
    if (!surface || !textarea) return;

    const textOnly = (surface.textContent || '').trim();
    const htmlVal = surface.innerHTML.trim();
    if (textOnly === '' && !htmlVal.includes('<br') && !htmlVal.includes('<hr')) {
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
