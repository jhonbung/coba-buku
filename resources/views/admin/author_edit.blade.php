@extends('layouts.admin')

@section('title', 'Edit Halaman Penulis — Admin BIANCA VEANA')

@section('content')
@php
  $imgVal = (string) old('profile_image_url', $author['profile_image'] ?? 'images/mantra_boxset.svg');
  $previewSrc = (str_starts_with($imgVal, 'http://') || str_starts_with($imgVal, 'https://'))
    ? $imgVal
    : asset(ltrim($imgVal, '/'));
@endphp

<div class="admin-container" style="max-width: 1020px;">

  <!-- Header -->
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
      <a href="{{ route('admin.index') }}" style="color: #64748B; text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Ringkasan Toko
      </a>
      <h2 style="font-family: var(--font-display); font-size: 1.85rem; color: #0F172A; margin: 0; font-weight: 700;">
        Pengaturan Halaman <span style="color: var(--admin-gold);">Tentang Penulis</span>
      </h2>
      <p style="font-size: 0.85rem; color: #64748B; margin-top: 4px;">
        Kelola banner atas, foto profil, tautan media sosial, teks biografi, dan daftar karya pada halaman publik <code>/about-author</code>.
      </p>
    </div>

    <a href="{{ route('author.index') }}" target="_blank" style="background: var(--ocean-navy); color: #FFF; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-size: 0.84rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
      <i class="fa-solid fa-arrow-up-right-from-square" style="color: var(--champagne-gold);"></i>
      Lihat Halaman Live
    </a>
  </div>

  @if(isset($errors) && $errors->any())
    <div style="background: #FEF2F2; color: #991B1B; border: 1px solid #FCA5A5; padding: 14px 20px; border-radius: 8px; margin-bottom: 24px; font-size: 0.88rem;">
      <strong>Mohon periksa kesalahan berikut:</strong>
      <ul style="margin-top: 6px; margin-left: 20px;">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.author.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- SECTION 1: BANNER ATAS -->
    <div class="admin-card" style="margin-bottom: 24px;">
      <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ocean-navy); margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid var(--soft-beige); display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-crown" style="color: var(--champagne-gold);"></i> 1. Header Banner Halaman Penulis
      </h3>

      <div class="form-row-2col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 16px;">
        <div>
          <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Badge Atas *</label>
          <input type="text" name="banner_badge" value="{{ old('banner_badge', $author['banner_badge'] ?? 'LITERARY CREATOR') }}" required maxlength="80" placeholder="LITERARY CREATOR" style="width: 100%; padding: 11px 14px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Judul Utama Banner *</label>
          <input type="text" name="banner_title" value="{{ old('banner_title', $author['banner_title'] ?? 'BIANCA VEANA') }}" required maxlength="120" placeholder="BIANCA VEANA" style="width: 100%; padding: 11px 14px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem;">
        </div>
      </div>

      <div>
        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Kutipan / Quote Penulis (Subjudul Miring)</label>
        <input type="text" name="banner_quote" value="{{ old('banner_quote', $author['banner_quote'] ?? '') }}" maxlength="400" placeholder='"Where every story finds its reader, and every heart has a story of its own."' style="width: 100%; padding: 11px 14px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem;">
        <small style="color: #64748B; font-size: 0.76rem; display: block; margin-top: 5px;">Kosongkan jika ingin menyembunyikan teks kutipan di bawah judul.</small>
      </div>
    </div>

    <!-- SECTION 2: FOTO PROFIL & MEDIA SOSIAL -->
    <div class="admin-card" style="margin-bottom: 24px;">
      <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ocean-navy); margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid var(--soft-beige); display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-image-portrait" style="color: var(--champagne-gold);"></i> 2. Foto Penulis &amp; Tombol Media Sosial
      </h3>

      <div class="admin-split-layout" style="display: grid; grid-template-columns: 280px 1fr; gap: 24px; align-items: start;">
        <!-- Preview Card -->
        <div style="background: var(--ocean-navy-deep); padding: 18px; border-radius: 10px; border: 2px solid var(--champagne-gold); text-align: center;">
          <img id="authorImagePreview" src="{{ $previewSrc }}" alt="Preview Foto Penulis" style="max-height: 260px; width: 100%; object-fit: contain; margin: 0 auto; border-radius: 6px;" onerror="this.onerror=null; this.src='{{ asset('images/mantra_boxset.svg') }}';">
          <div style="margin-top: 10px; font-size: 0.74rem; color: #CBD5E1;">Preview Tampilan Bingkai</div>
        </div>

        <!-- Upload & Social Inputs -->
        <div>
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Upload Foto Baru (JPG / PNG / WEBP, maks. 4 MB)</label>
            <input type="file" name="profile_image_file" id="profileImageFileInput" accept="image/jpeg,image/png,image/webp,image/gif" style="width: 100%; padding: 9px 12px; border: 1px dashed var(--champagne-gold); border-radius: 6px; background: #FAF7F2; font-size: 0.86rem;">
          </div>

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Atau Path / URL Gambar</label>
            <input type="text" name="profile_image_url" id="profileImageUrlInput" value="{{ old('profile_image_url', $author['profile_image'] ?? 'images/mantra_boxset.svg') }}" placeholder="images/mantra_boxset.svg atau https://..." style="width: 100%; padding: 10px 14px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.86rem;">
          </div>

          <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.82rem; color: #64748B; cursor: pointer; margin-bottom: 20px;">
            <input type="checkbox" name="reset_profile_image" value="1">
            <span>Kembalikan ke gambar bawaan (<code>images/mantra_boxset.svg</code>)</span>
          </label>

          <div style="border-top: 1px solid var(--soft-beige); padding-top: 16px;">
            <div class="form-row-2col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 12px;">
              <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 5px;">
                  <i class="fa-brands fa-instagram" style="color: #E1306C;"></i> Teks Tombol Instagram
                </label>
                <input type="text" name="instagram_handle" value="{{ old('instagram_handle', $author['instagram_handle'] ?? '') }}" placeholder="@Biancaveana" maxlength="80" style="width: 100%; padding: 10px 12px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.88rem;">
              </div>
              <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 5px;">Link URL Instagram</label>
                <input type="text" name="instagram_url" value="{{ old('instagram_url', $author['instagram_url'] ?? '') }}" placeholder="https://instagram.com/Biancaveana" maxlength="300" style="width: 100%; padding: 10px 12px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.88rem;">
              </div>
            </div>

            <div class="form-row-2col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
              <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 5px;">
                  <i class="fa-brands fa-tiktok" style="color: #0F172A;"></i> Teks Tombol TikTok
                </label>
                <input type="text" name="tiktok_handle" value="{{ old('tiktok_handle', $author['tiktok_handle'] ?? '') }}" placeholder="@Biancaveana" maxlength="80" style="width: 100%; padding: 10px 12px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.88rem;">
              </div>
              <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 5px;">Link URL TikTok</label>
                <input type="text" name="tiktok_url" value="{{ old('tiktok_url', $author['tiktok_url'] ?? '') }}" placeholder="https://tiktok.com/@Biancaveana" maxlength="300" style="width: 100%; padding: 10px 12px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.88rem;">
              </div>
            </div>
            <small style="color: #64748B; font-size: 0.76rem; display: block; margin-top: 6px;">Kosongkan nama &amp; URL salah satu media sosial jika tidak ingin menampilkan tombol tersebut.</small>
          </div>
        </div>
      </div>
    </div>

    <!-- SECTION 3: BIOGRAFI & PROFIL PENULIS -->
    <div class="admin-card" style="margin-bottom: 24px;">
      <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ocean-navy); margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid var(--soft-beige); display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-feather-pointed" style="color: var(--champagne-gold);"></i> 3. Teks Biografi &amp; Profil Penulis
      </h3>

      <div class="form-row-2col" style="display: grid; grid-template-columns: 0.8fr 1.6fr; gap: 18px; margin-bottom: 18px;">
        <div>
          <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Label Kecil (Section Tag) *</label>
          <input type="text" name="bio_tag" value="{{ old('bio_tag', $author['bio_tag'] ?? 'BIOGRAFI & PROFIL') }}" required maxlength="80" placeholder="BIOGRAFI & PROFIL" style="width: 100%; padding: 11px 14px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Judul Besar Biografi *</label>
          <input type="text" name="bio_heading" value="{{ old('bio_heading', $author['bio_heading'] ?? '') }}" required maxlength="180" placeholder="Menghidupkan Kompleksitas Hati & Keagungan Royalti" style="width: 100%; padding: 11px 14px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem;">
        </div>
      </div>

      <div>
        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 8px;">
          Isi Paragraf Biografi * <span style="font-weight: 400; color: #64748B;">(Mendukung Bold, Italic, Rata Kiri/Tengah/Kanan, dan Gambar)</span>
        </label>
        @include('admin.partials.manuscript_editor', [
          'editorId' => 'authorBioEditor',
          'fieldName' => 'bio_content',
          'value' => $author['bio_content'] ?? '',
          'minHeight' => '280px',
          'placeholder' => 'Tulis profil dan cerita perjalanan kepenulisan Bianca Veana di sini...',
        ])
      </div>
    </div>

    <!-- SECTION 4: BAGIAN DAFTAR KARYA -->
    <div class="admin-card" style="margin-bottom: 28px;">
      <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ocean-navy); margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid var(--soft-beige); display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-books" style="color: var(--champagne-gold);"></i> 4. Bagian Daftar Karya di Bawah Biografi
      </h3>

      <div class="form-row-2col" style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 16px;">
        <div>
          <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Label Kecil Daftar Karya</label>
          <input type="text" name="works_tag" value="{{ old('works_tag', $author['works_tag'] ?? 'BIBLIOGRAPHY & WORKS') }}" maxlength="80" placeholder="BIBLIOGRAPHY & WORKS" style="width: 100%; padding: 11px 14px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--ocean-navy); margin-bottom: 6px;">Judul Bagian Daftar Karya</label>
          <input type="text" name="works_title" value="{{ old('works_title', $author['works_title'] ?? 'DAFTAR KARYA BIANCA VEANA') }}" maxlength="120" placeholder="DAFTAR KARYA BIANCA VEANA" style="width: 100%; padding: 11px 14px; border: 1px solid var(--soft-beige); border-radius: 6px; font-size: 0.9rem;">
        </div>
      </div>

      <label style="display: inline-flex; align-items: center; gap: 10px; font-size: 0.88rem; font-weight: 600; color: var(--ocean-navy); cursor: pointer;">
        <input type="checkbox" name="show_works" value="1" {{ old('show_works', ($author['show_works'] ?? true) ? '1' : '') ? 'checked' : '' }}>
        <span>Tampilkan grid daftar novel terbit di bagian bawah halaman Penulis</span>
      </label>
    </div>

    <!-- SAVE BUTTON -->
    <div style="display: flex; justify-content: flex-end; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('author.index') }}" target="_blank" style="background: #F1F5F9; color: #334155; padding: 13px 22px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem;">
        Pratinjau Halaman
      </a>
      <button type="submit" style="background: var(--ocean-navy); color: #FFFFFF; border: 1.5px solid var(--champagne-gold); padding: 13px 28px; border-radius: 8px; font-weight: 700; font-size: 0.92rem; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-floppy-disk" style="color: var(--champagne-gold);"></i> Simpan Perubahan Halaman Penulis
      </button>
    </div>
  </form>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('profileImageFileInput');
    const urlInput = document.getElementById('profileImageUrlInput');
    const preview = document.getElementById('authorImagePreview');

    if (fileInput && preview) {
      fileInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
          const reader = new FileReader();
          reader.onload = function (e) {
            preview.src = e.target.result;
          };
          reader.readAsDataURL(this.files[0]);
        }
      });
    }

    if (urlInput && preview) {
      urlInput.addEventListener('change', function () {
        const val = this.value.trim();
        if (!val) return;
        if (val.startsWith('http://') || val.startsWith('https://') || val.startsWith('/')) {
          preview.src = val;
        } else {
          preview.src = '/' + val;
        }
      });
    }
  });
</script>
@endsection
