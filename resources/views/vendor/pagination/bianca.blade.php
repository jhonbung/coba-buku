@if ($paginator->hasPages())
  @once
  <style>
    .bv-pagination {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 6px;
      margin: 0;
      padding: 0;
      list-style: none;
    }
    .bv-page-item {
      display: inline-flex;
    }
    .bv-page-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 34px;
      height: 34px;
      padding: 0 11px;
      border-radius: 8px;
      border: 1px solid #CBD5E1;
      background: #FFFFFF;
      color: #334155;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.18s ease;
      line-height: 1;
      box-sizing: border-box;
    }
    a.bv-page-link:hover {
      border-color: #C6A16B;
      color: #172B49;
      background: #FFFDF8;
    }
    .bv-page-item.active .bv-page-link {
      background: #172B49;
      border-color: #C6A16B;
      color: #FFFFFF;
      font-weight: 700;
      box-shadow: 0 2px 6px rgba(23, 43, 73, 0.22);
    }
    .bv-page-item.disabled .bv-page-link {
      background: #F8FAFC;
      border-color: #E2E8F0;
      color: #94A3B8;
      cursor: not-allowed;
      pointer-events: none;
    }
    .bv-page-dots {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 28px;
      height: 34px;
      color: #64748B;
      font-size: 0.85rem;
      font-weight: 700;
    }
  </style>
  @endonce

  <nav role="navigation" aria-label="Pagination Navigation">
    <ul class="bv-pagination">
      {{-- Previous Page Link --}}
      @if ($paginator->onFirstPage())
        <li class="bv-page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
          <span class="bv-page-link" aria-hidden="true">
            <i class="fa-solid fa-chevron-left" style="font-size: 0.72rem;"></i>
          </span>
        </li>
      @else
        <li class="bv-page-item">
          <a class="bv-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')" title="Halaman Sebelumnya">
            <i class="fa-solid fa-chevron-left" style="font-size: 0.72rem;"></i>
          </a>
        </li>
      @endif

      {{-- Pagination Elements --}}
      @foreach ($elements as $element)
        {{-- "Three Dots" Separator --}}
        @if (is_string($element))
          <li class="bv-page-item disabled" aria-disabled="true">
            <span class="bv-page-dots">{{ $element }}</span>
          </li>
        @endif

        {{-- Array Of Links --}}
        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li class="bv-page-item active" aria-current="page">
                <span class="bv-page-link">{{ $page }}</span>
              </li>
            @else
              <li class="bv-page-item">
                <a class="bv-page-link" href="{{ $url }}">{{ $page }}</a>
              </li>
            @endif
          @endforeach
        @endif
      @endforeach

      {{-- Next Page Link --}}
      @if ($paginator->hasMorePages())
        <li class="bv-page-item">
          <a class="bv-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')" title="Halaman Berikutnya">
            <i class="fa-solid fa-chevron-right" style="font-size: 0.72rem;"></i>
          </a>
        </li>
      @else
        <li class="bv-page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
          <span class="bv-page-link" aria-hidden="true">
            <i class="fa-solid fa-chevron-right" style="font-size: 0.72rem;"></i>
          </span>
        </li>
      @endif
    </ul>
  </nav>
@endif
