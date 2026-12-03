@php
  $variant = $variant ?? 'card';
  $isDark = (bool) ($dark ?? false);
  $uid = \Illuminate\Support\Str::random(6);
@endphp

@if($variant === 'backdrop')
  <!-- Global Living Dusty Blush Silk & Drifting Crimson Rose Petals Backdrop -->
  <div class="bv-living-backdrop" aria-hidden="true">
    <div class="bv-silk-ambient"></div>

    <!-- Flowing Muted Rose (#E9D3D2) Silky Ribbon Waves -->
    <svg class="bv-silk-waves" viewBox="0 0 1440 900" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="bvSilkGradA" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#E9D3D2" stop-opacity="0.62"/>
          <stop offset="50%" stop-color="#FFF8F0" stop-opacity="0.35"/>
          <stop offset="100%" stop-color="#E9D3D2" stop-opacity="0.58"/>
        </linearGradient>
        <linearGradient id="bvSilkGradB" x1="100%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#F2DCDC" stop-opacity="0.55"/>
          <stop offset="50%" stop-color="#D8B77E" stop-opacity="0.14"/>
          <stop offset="100%" stop-color="#E9D3D2" stop-opacity="0.50"/>
        </linearGradient>
      </defs>
      <path class="bv-silk-ribbon bv-silk-ribbon-a" d="M-80,170 C240,60 470,320 820,210 C1140,110 1310,270 1540,140 L1540,390 C1280,490 1050,300 720,410 C380,520 190,290 -80,420 Z" fill="url(#bvSilkGradA)"/>
      <path class="bv-silk-ribbon bv-silk-ribbon-b" d="M-100,640 C220,510 520,760 890,620 C1190,505 1350,690 1560,570 L1560,840 C1270,920 980,730 640,840 C310,945 130,740 -100,830 Z" fill="url(#bvSilkGradB)"/>
    </svg>

    <!-- Drifting Velvet Crimson Rose Petals -->
    @php
      $petals = [
        ['left' => '3%',  'top' => '18%', 'size' => 22, 'delay' => '0s',    'dur' => '16s', 'rot' => '-24deg', 'cls' => 'a'],
        ['left' => '8%',  'top' => '52%', 'size' => 17, 'delay' => '-4s',   'dur' => '19s', 'rot' => '36deg',  'cls' => 'b'],
        ['left' => '2%',  'top' => '79%', 'size' => 20, 'delay' => '-9s',   'dur' => '17s', 'rot' => '-15deg', 'cls' => 'a'],
        ['left' => '16%', 'top' => '35%', 'size' => 14, 'delay' => '-6s',   'dur' => '21s', 'rot' => '48deg',  'cls' => 'b'],
        ['left' => '24%', 'top' => '87%', 'size' => 16, 'delay' => '-11s',  'dur' => '18s', 'rot' => '-42deg', 'cls' => 'a'],
        ['left' => '48%', 'top' => '14%', 'size' => 15, 'delay' => '-2.5s', 'dur' => '22s', 'rot' => '20deg',  'cls' => 'b'],
        ['left' => '72%', 'top' => '24%', 'size' => 16, 'delay' => '-7.5s', 'dur' => '20s', 'rot' => '-35deg', 'cls' => 'a'],
        ['left' => '86%', 'top' => '44%', 'size' => 19, 'delay' => '-3s',   'dur' => '16s', 'rot' => '28deg',  'cls' => 'b'],
        ['left' => '94%', 'top' => '20%', 'size' => 21, 'delay' => '-8s',   'dur' => '18s', 'rot' => '-18deg', 'cls' => 'a'],
        ['left' => '92%', 'top' => '74%', 'size' => 23, 'delay' => '-5s',   'dur' => '17s', 'rot' => '40deg',  'cls' => 'b'],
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
        <path d="M18 5 C21 12 20 22 14 28" stroke="rgba(255,215,220,0.28)" stroke-width="0.9" fill="none"/>
      </svg>
    @endforeach
  </div>

@elseif($variant === 'flourish')
  <span class="bv-heading-flourish" aria-hidden="true">
    <svg viewBox="0 0 120 20" width="96" height="16" xmlns="http://www.w3.org/2000/svg">
      <g fill="none" stroke="{{ $isDark ? '#E8CA8D' : '#D8B77E' }}" stroke-width="1.25" stroke-linecap="round">
        <line x1="2" y1="10" x2="42" y2="10" stroke-opacity="0.75"/>
        <path d="M42 10 C47 3, 53 3, 55 10 C57 15, 51 16, 50 12" />
        <path d="M78 10 C73 3, 67 3, 65 10 C63 15, 69 16, 70 12" />
        <line x1="78" y1="10" x2="118" y2="10" stroke-opacity="0.75"/>
      </g>
      <polygon points="60,5 64,10 60,15 56,10" fill="{{ $isDark ? '#E8CA8D' : '#D8B77E' }}"/>
    </svg>
  </span>

@else
  <!-- Card Corner Royal Palace Colonnade & Velvet Crimson Roses + Gold Filigree Leaves -->
  <div class="bv-card-ornaments" aria-hidden="true">
    <!-- Subtle Classical Palace Colonnade Watermark -->
    <svg class="bv-palace-silhouette" viewBox="0 0 360 150" xmlns="http://www.w3.org/2000/svg">
      <g fill="{{ $isDark ? 'rgba(216,183,126,0.12)' : 'rgba(176,144,116,0.15)' }}">
        <!-- Pediment & Architrave -->
        <polygon points="90,34 215,6 340,34"/>
        <rect x="85" y="34" width="260" height="8" rx="1"/>
        <rect x="92" y="42" width="246" height="5" rx="1"/>
        <!-- Classical Columns -->
        <rect x="104" y="47" width="12" height="82"/>
        <rect x="138" y="47" width="12" height="82"/>
        <rect x="172" y="47" width="12" height="82"/>
        <rect x="206" y="47" width="12" height="82"/>
        <rect x="240" y="47" width="12" height="82"/>
        <rect x="274" y="47" width="12" height="82"/>
        <rect x="308" y="47" width="12" height="82"/>
        <!-- Arched Windows & Balustrade Steps -->
        <rect x="78" y="129" width="272" height="6"/>
        <rect x="66" y="135" width="292" height="7"/>
        <rect x="52" y="142" width="314" height="8"/>
        <!-- Left Wing Turret & Dome -->
        <path d="M24 62 Q48 34 72 62 Z"/>
        <rect x="30" y="62" width="36" height="67"/>
      </g>
    </svg>

    <!-- Drifting Mini Petals near Corner -->
    <svg class="bv-card-petal-1" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
      <path d="M16 3 C24 7 29 15 26 23 C22 29 13 30 8 25 C2 19 6 8 16 3 Z" fill="#9E162B" opacity="0.88"/>
    </svg>
    <svg class="bv-card-petal-2" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
      <path d="M16 4 C23 8 27 17 22 24 C17 29 9 28 6 22 C3 15 8 7 16 4 Z" fill="#C4253F" opacity="0.82"/>
    </svg>

    <!-- Bottom-Right Blooming Crimson Rose Bouquet & Champagne Gold Foliage -->
    <svg class="bv-corner-roses" viewBox="0 0 220 155" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="bvGoldLeafGrad_{{ $uid }}" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#F5E2B8"/>
          <stop offset="50%" stop-color="#D8B77E"/>
          <stop offset="100%" stop-color="#9B753D"/>
        </linearGradient>
        <radialGradient id="bvRoseDeep_{{ $uid }}" cx="42%" cy="38%" r="65%">
          <stop offset="0%" stop-color="#DF465F"/>
          <stop offset="52%" stop-color="#9A1228"/>
          <stop offset="100%" stop-color="#4A0410"/>
        </radialGradient>
        <radialGradient id="bvRoseMid_{{ $uid }}" cx="45%" cy="40%" r="65%">
          <stop offset="0%" stop-color="#EB5B72"/>
          <stop offset="58%" stop-color="#AD1A32"/>
          <stop offset="100%" stop-color="#5E0716"/>
        </radialGradient>
        <filter id="bvRoseShadow_{{ $uid }}" x="-15%" y="-15%" width="135%" height="135%">
          <feDropShadow dx="-1" dy="3" stdDeviation="3" flood-color="rgba(85, 18, 28, 0.25)"/>
        </filter>
      </defs>

      <!-- Swaying Gold Leaves & Stems -->
      <g class="bv-gold-foliage" filter="url(#bvRoseShadow_{{ $uid }})">
        <path d="M126 142 C104 134 78 134 52 146 C74 128 102 122 128 134 Z" fill="url(#bvGoldLeafGrad_{{ $uid }})"/>
        <path d="M148 124 C124 106 102 98 78 102 C100 90 128 92 152 114 Z" fill="url(#bvGoldLeafGrad_{{ $uid }})"/>
        <path d="M172 104 C156 76 144 54 126 36 C148 48 166 72 180 98 Z" fill="url(#bvGoldLeafGrad_{{ $uid }})"/>
        <path d="M192 94 C190 66 192 42 204 20 C206 46 204 72 198 96 Z" fill="url(#bvGoldLeafGrad_{{ $uid }})"/>
        <path d="M206 112 C214 96 220 82 222 68 C218 86 212 100 206 112 Z" fill="url(#bvGoldLeafGrad_{{ $uid }})"/>
        <!-- Fine Gold Stems -->
        <path d="M62 142 Q128 122 210 132" stroke="#D8B77E" stroke-width="1.3" fill="none" opacity="0.75"/>
        <path d="M132 46 Q168 88 202 124" stroke="#D8B77E" stroke-width="1.2" fill="none" opacity="0.7"/>
      </g>

      <!-- Rose 1 (Top Right Main Bloom) -->
      <g transform="translate(182, 92)" filter="url(#bvRoseShadow_{{ $uid }})">
        <circle cx="0" cy="0" r="30" fill="url(#bvRoseDeep_{{ $uid }})"/>
        <path d="M-28,-6 C-28,-24 -8,-32 8,-26 C24,-22 32,-4 26,14 C18,28 -4,32 -18,22 C-28,14 -30,4 -28,-6 Z" fill="url(#bvRoseDeep_{{ $uid }})"/>
        <path d="M-20,-4 C-18,-20 -2,-25 11,-18 C22,-11 23,6 14,16 C5,23 -12,21 -19,10 Z" fill="url(#bvRoseMid_{{ $uid }})"/>
        <path d="M-12,-2 C-11,-13 -1,-17 8,-12 C16,-6 15,6 8,12 C1,17 -10,13 -12,4 Z" fill="#8C0D22"/>
        <path d="M-6,0 C-5,-7 2,-9 7,-5 C11,-1 9,7 3,9 C-2,10 -7,6 -6,0 Z" fill="#D9455E"/>
        <path d="M-3,1 C-2,-3 3,-4 5,-1 C6,2 3,5 0,4 C-2,4 -3,3 -3,1 Z" fill="#5A0513"/>
      </g>

      <!-- Rose 2 (Lower Mid Bloom) -->
      <g transform="translate(132, 134)" filter="url(#bvRoseShadow_{{ $uid }})">
        <circle cx="0" cy="0" r="24" fill="url(#bvRoseDeep_{{ $uid }})"/>
        <path d="M-22,-4 C-21,-19 -5,-25 9,-20 C21,-15 25,2 19,14 C12,23 -6,24 -16,15 C-22,9 -23,2 -22,-4 Z" fill="url(#bvRoseDeep_{{ $uid }})"/>
        <path d="M-14,-2 C-13,-14 -1,-18 9,-12 C17,-6 16,7 8,13 C0,18 -11,14 -14,5 Z" fill="url(#bvRoseMid_{{ $uid }})"/>
        <path d="M-7,0 C-6,-8 1,-10 7,-6 C11,-1 9,7 3,9 C-3,10 -8,6 -7,0 Z" fill="#D8465F"/>
        <circle cx="0" cy="0" r="3" fill="#520410"/>
      </g>

      <!-- Rose Bud (Upper Accent) -->
      <g transform="translate(196, 46) rotate(14)" filter="url(#bvRoseShadow_{{ $uid }})">
        <path d="M0,-14 C9,-8 11,5 6,12 C1,16 -7,15 -9,9 C-11,2 -7,-9 0,-14 Z" fill="url(#bvRoseMid_{{ $uid }})"/>
        <path d="M0,-10 C5,-4 5,4 1,8 C-3,9 -6,5 -5,-1 C-4,-6 -2,-9 0,-10 Z" fill="#7D0C1F"/>
      </g>
    </svg>
  </div>
@endif
