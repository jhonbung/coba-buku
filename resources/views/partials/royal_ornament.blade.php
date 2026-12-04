@php
  $variant = $variant ?? 'card';
  $isDark = (bool) ($dark ?? false);
  $uid = \Illuminate\Support\Str::random(6);
@endphp

@if($variant === 'backdrop')
  <!-- Global Living Royal Silk Backdrop (Based on Editorial Silk & Rose Artwork) -->
  <div class="bv-living-backdrop" aria-hidden="true">
    <div class="bv-silk-photo" style="background-image: url('{{ asset('images/royal-silk-bg.jpg') }}?v=1');"></div>
    <div class="bv-silk-ambient"></div>
    <div class="bv-silk-sheen"></div>

    <!-- Gently Floating Champagne Gold Light Motes -->
    @php
      $sparkles = [
        ['left' => '12%', 'top' => '26%', 'size' => 5, 'delay' => '0s',   'dur' => '9s'],
        ['left' => '22%', 'top' => '64%', 'size' => 4, 'delay' => '-2s',  'dur' => '11s'],
        ['left' => '36%', 'top' => '19%', 'size' => 6, 'delay' => '-4s',  'dur' => '10s'],
        ['left' => '54%', 'top' => '72%', 'size' => 4, 'delay' => '-1s',  'dur' => '12s'],
        ['left' => '68%', 'top' => '28%', 'size' => 5, 'delay' => '-5s',  'dur' => '9.5s'],
        ['left' => '81%', 'top' => '55%', 'size' => 6, 'delay' => '-3s',  'dur' => '10.5s'],
        ['left' => '90%', 'top' => '32%', 'size' => 4, 'delay' => '-6s',  'dur' => '11.5s'],
        ['left' => '76%', 'top' => '82%', 'size' => 5, 'delay' => '-2.5s','dur' => '10s'],
      ];
    @endphp
    @foreach($sparkles as $sp)
      <span class="bv-gold-sparkle" style="left: {{ $sp['left'] }}; top: {{ $sp['top'] }}; width: {{ $sp['size'] }}px; height: {{ $sp['size'] }}px; animation-delay: {{ $sp['delay'] }}; animation-duration: {{ $sp['dur'] }};"></span>
    @endforeach

    <!-- Drifting Velvet Crimson Rose Petals -->
    @php
      $petals = [
        ['left' => '4%',  'top' => '22%', 'size' => 20, 'delay' => '0s',    'dur' => '17s', 'rot' => '-24deg', 'cls' => 'a'],
        ['left' => '9%',  'top' => '58%', 'size' => 16, 'delay' => '-4s',   'dur' => '20s', 'rot' => '36deg',  'cls' => 'b'],
        ['left' => '3%',  'top' => '81%', 'size' => 19, 'delay' => '-9s',   'dur' => '18s', 'rot' => '-15deg', 'cls' => 'a'],
        ['left' => '18%', 'top' => '40%', 'size' => 14, 'delay' => '-6s',   'dur' => '22s', 'rot' => '48deg',  'cls' => 'b'],
        ['left' => '64%', 'top' => '24%', 'size' => 15, 'delay' => '-7.5s', 'dur' => '21s', 'rot' => '-35deg', 'cls' => 'a'],
        ['left' => '84%', 'top' => '46%', 'size' => 18, 'delay' => '-3s',   'dur' => '17s', 'rot' => '28deg',  'cls' => 'b'],
        ['left' => '93%', 'top' => '24%', 'size' => 20, 'delay' => '-8s',   'dur' => '19s', 'rot' => '-18deg', 'cls' => 'a'],
        ['left' => '90%', 'top' => '76%', 'size' => 21, 'delay' => '-5s',   'dur' => '18s', 'rot' => '40deg',  'cls' => 'b'],
      ];
    @endphp
    @foreach($petals as $p)
      <svg class="bv-floating-petal bv-petal-anim-{{ $p['cls'] }}"
           style="left: {{ $p['left'] }}; top: {{ $p['top'] }}; width: {{ $p['size'] }}px; height: {{ $p['size'] }}px; animation-delay: {{ $p['delay'] }}; animation-duration: {{ $p['dur'] }}; --petal-rot: {{ $p['rot'] }};"
           viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="bvPetalGrad{{ $loop->index }}" cx="35%" cy="30%" r="75%">
            <stop offset="0%" stop-color="#D93852"/>
            <stop offset="55%" stop-color="#9A142B"/>
            <stop offset="100%" stop-color="#580614"/>
          </radialGradient>
        </defs>
        <path d="M18 3 C27 7 33 17 29 26 C26 32 16 34 10 29 C3 23 6 10 18 3 Z" fill="url(#bvPetalGrad{{ $loop->index }})"/>
        <path d="M18 5 C21 12 20 22 14 28" stroke="rgba(255,215,220,0.32)" stroke-width="0.9" fill="none"/>
      </svg>
    @endforeach
  </div>

@elseif($variant === 'flourish')
  <span class="bv-heading-flourish" aria-hidden="true">
    <svg viewBox="0 0 120 20" width="96" height="16" xmlns="http://www.w3.org/2000/svg">
      <g fill="none" stroke="{{ $isDark ? '#E8CA8D' : '#D8B77E' }}" stroke-width="1.25" stroke-linecap="round">
        <line x1="2" y1="10" x2="42" y2="10" stroke-opacity="0.78"/>
        <path d="M42 10 C47 3, 53 3, 55 10 C57 15, 51 16, 50 12" />
        <path d="M78 10 C73 3, 67 3, 65 10 C63 15, 69 16, 70 12" />
        <line x1="78" y1="10" x2="118" y2="10" stroke-opacity="0.78"/>
      </g>
      <polygon points="60,5 64,10 60,15 56,10" fill="{{ $isDark ? '#E8CA8D' : '#D8B77E' }}"/>
    </svg>
  </span>

@else
  <!-- Delicate Royal Panel Corner Filigree, Soft Silk Glow & Drifting Petals -->
  <div class="bv-card-ornaments" aria-hidden="true">
    <!-- Top-Left & Bottom-Right Editorial Gold Filigree Corners -->
    <svg class="bv-filigree-corner bv-filigree-tl" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
      <path d="M6 68 L6 14 Q6 6 14 6 L68 6" fill="none" stroke="{{ $isDark ? 'rgba(232,202,141,0.45)' : 'rgba(216,183,126,0.55)' }}" stroke-width="1.4"/>
      <path d="M12 52 L12 18 Q12 12 18 12 L52 12" fill="none" stroke="{{ $isDark ? 'rgba(232,202,141,0.28)' : 'rgba(216,183,126,0.35)' }}" stroke-width="1"/>
      <circle cx="14" cy="14" r="2.5" fill="{{ $isDark ? '#E8CA8D' : '#D8B77E' }}"/>
    </svg>

    <svg class="bv-filigree-corner bv-filigree-br" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
      <path d="M74 12 L74 66 Q74 74 66 74 L12 74" fill="none" stroke="{{ $isDark ? 'rgba(232,202,141,0.45)' : 'rgba(216,183,126,0.55)' }}" stroke-width="1.4"/>
      <path d="M68 28 L68 62 Q68 68 62 68 L28 68" fill="none" stroke="{{ $isDark ? 'rgba(232,202,141,0.28)' : 'rgba(216,183,126,0.35)' }}" stroke-width="1"/>
      <circle cx="66" cy="66" r="2.5" fill="{{ $isDark ? '#E8CA8D' : '#D8B77E' }}"/>
    </svg>

    <!-- Subtle Ambient Burgundy-Silk Corner Sheen -->
    <div class="bv-card-silk-glow {{ $isDark ? 'dark' : '' }}"></div>

    <!-- Drifting Mini Rose Petals -->
    <svg class="bv-card-petal-1" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
      <path d="M16 3 C24 7 29 15 26 23 C22 29 13 30 8 25 C2 19 6 8 16 3 Z" fill="#9E162B" opacity="0.82"/>
    </svg>
    <svg class="bv-card-petal-2" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
      <path d="M16 4 C23 8 27 17 22 24 C17 29 9 28 6 22 C3 15 8 7 16 4 Z" fill="#C4253F" opacity="0.76"/>
    </svg>
  </div>
@endif
