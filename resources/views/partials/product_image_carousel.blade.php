@php
  $carouselId = $carouselId ?? 'productGalleryCarousel';
  $mainImageId = $mainImageId ?? 'mainProductImage';
  $maxHeight = $maxHeight ?? '520px';
  $altText = $altText ?? 'Foto Produk';
  $rawImages = $images ?? [];

  $normalizedImages = [];
  foreach ($rawImages as $imgItem) {
    if (empty($imgItem)) {
      continue;
    }
    $resolved = str_starts_with($imgItem, 'http://') || str_starts_with($imgItem, 'https://')
      ? $imgItem
      : asset($imgItem);
    if (!in_array($resolved, $normalizedImages, true)) {
      $normalizedImages[] = $resolved;
    }
  }
  if (empty($normalizedImages)) {
    $normalizedImages[] = asset('/images/mantra.svg');
  }
  $hasMultiple = count($normalizedImages) > 1;
@endphp

@once
<style>
  .bv-carousel-frame {
    background: var(--ocean-navy-deep);
    padding: 24px;
    border-radius: var(--radius-md);
    border: 2px solid var(--champagne-gold);
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
    user-select: none;
  }
  .bv-carousel-frame.has-multiple {
    padding: 24px 70px;
  }
  .bv-carousel-viewport {
    overflow: hidden;
    width: 100%;
    border-radius: var(--radius-sm);
  }
  .bv-carousel-track {
    display: flex;
    width: 100%;
    transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform;
  }
  .bv-carousel-slide {
    flex: 0 0 100%;
    min-width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .bv-carousel-slide img {
    max-width: 100%;
    margin: 0 auto;
    border-radius: var(--radius-sm);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45);
    display: block;
    object-fit: contain;
  }
  .bv-carousel-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(11, 20, 36, 0.78);
    border: 1.5px solid var(--champagne-gold);
    color: var(--champagne-gold);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 4;
    font-size: 0.95rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
    transition: all 0.2s ease;
    backdrop-filter: blur(4px);
  }
  .bv-carousel-arrow:hover {
    background: var(--champagne-gold);
    color: var(--ocean-navy-deep);
    transform: translateY(-50%) scale(1.06);
  }
  .bv-carousel-arrow.prev {
    left: 12px;
  }
  .bv-carousel-arrow.next {
    right: 12px;
  }
  .bv-carousel-counter {
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(11, 20, 36, 0.78);
    border: 1px solid rgba(198, 161, 107, 0.65);
    color: #F8FAFC;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    z-index: 4;
    letter-spacing: 0.5px;
    backdrop-filter: blur(4px);
  }
  @media (max-width: 768px) {
    .bv-carousel-frame {
      padding: 16px;
    }
    .bv-carousel-frame.has-multiple {
      padding: 16px 52px;
    }
    .bv-carousel-arrow {
      width: 36px;
      height: 36px;
      font-size: 0.85rem;
    }
    .bv-carousel-arrow.prev {
      left: 8px;
    }
    .bv-carousel-arrow.next {
      right: 8px;
    }
  }
</style>
@endonce

<div id="{{ $carouselId }}" class="bv-carousel-frame {{ $hasMultiple ? 'has-multiple' : '' }}" data-total="{{ count($normalizedImages) }}" data-index="0">
  @if($hasMultiple)
    <span class="bv-carousel-counter" id="{{ $carouselId }}-counter">1 / {{ count($normalizedImages) }}</span>
  @endif

  @if(!empty($badgeHtml))
    {!! $badgeHtml !!}
  @endif

  <div class="bv-carousel-viewport">
    <div class="bv-carousel-track" id="{{ $carouselId }}-track">
      @foreach($normalizedImages as $idx => $imgUrl)
        <div class="bv-carousel-slide">
          <img
            @if($idx === 0) id="{{ $mainImageId }}" @endif
            src="{{ $imgUrl }}"
            alt="{{ $altText }} ({{ $idx + 1 }})"
            style="max-height: {{ $maxHeight }};">
        </div>
      @endforeach
    </div>
  </div>

  @if($hasMultiple)
    <button type="button" class="bv-carousel-arrow prev" onclick="bvSlideCarousel('{{ $carouselId }}', -1)" aria-label="Gambar sebelumnya" title="Gambar sebelumnya">
      <i class="fa-solid fa-chevron-left"></i>
    </button>
    <button type="button" class="bv-carousel-arrow next" onclick="bvSlideCarousel('{{ $carouselId }}', 1)" aria-label="Gambar berikutnya" title="Gambar berikutnya">
      <i class="fa-solid fa-chevron-right"></i>
    </button>
  @endif
</div>

@once
<script>
  window.bvCarousels = window.bvCarousels || {};

  function bvGoToCarouselIndex(carouselId, index) {
    const root = document.getElementById(carouselId);
    const track = document.getElementById(carouselId + '-track');
    if (!root || !track) return;

    const total = parseInt(root.getAttribute('data-total'), 10) || 1;
    const normalized = ((index % total) + total) % total;

    root.setAttribute('data-index', String(normalized));
    track.style.transform = 'translateX(-' + (normalized * 100) + '%)';

    const counter = document.getElementById(carouselId + '-counter');
    if (counter) {
      counter.textContent = (normalized + 1) + ' / ' + total;
    }
  }

  function bvSlideCarousel(carouselId, step) {
    const root = document.getElementById(carouselId);
    if (!root) return;
    const current = parseInt(root.getAttribute('data-index'), 10) || 0;
    bvGoToCarouselIndex(carouselId, current + step);
  }

  function bvSetCarouselImage(carouselId, imgUrl, mainImageId) {
    const root = document.getElementById(carouselId);
    const track = document.getElementById(carouselId + '-track');
    if (!root || !track || !imgUrl) return;

    const imgs = track.querySelectorAll('.bv-carousel-slide img');
    for (let i = 0; i < imgs.length; i++) {
      if (imgs[i].getAttribute('src') === imgUrl || imgs[i].src === imgUrl) {
        bvGoToCarouselIndex(carouselId, i);
        return;
      }
    }

    const fallbackImg = (mainImageId ? document.getElementById(mainImageId) : null) || imgs[0];
    if (fallbackImg) {
      fallbackImg.src = imgUrl;
      bvGoToCarouselIndex(carouselId, 0);
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.bv-carousel-frame').forEach(function(frame) {
      const total = parseInt(frame.getAttribute('data-total'), 10) || 1;
      if (total <= 1) return;

      let startX = null;
      frame.addEventListener('touchstart', function(e) {
        if (e.touches && e.touches.length === 1) {
          startX = e.touches[0].clientX;
        }
      }, { passive: true });

      frame.addEventListener('touchend', function(e) {
        if (startX === null || !e.changedTouches || !e.changedTouches.length) return;
        const dx = e.changedTouches[0].clientX - startX;
        startX = null;
        if (Math.abs(dx) > 40) {
          bvSlideCarousel(frame.id, dx < 0 ? 1 : -1);
        }
      }, { passive: true });
    });
  });
</script>
@endonce
