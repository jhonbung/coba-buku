<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Default content for /about-author page so it works out of the box.
     */
    public static function defaultAuthorPage(): array
    {
        return [
            'page_title' => 'About the Author — BIANCA VEANA',
            'banner_badge' => 'LITERARY CREATOR',
            'banner_title' => 'BIANCA VEANA',
            'banner_quote' => '"Where every story finds its reader, and every heart has a story of its own."',
            'profile_image' => 'images/mantra_boxset.svg',
            'instagram_handle' => '@Biancaveana',
            'instagram_url' => 'https://instagram.com/Biancaveana',
            'tiktok_handle' => '@Biancaveana',
            'tiktok_url' => 'https://tiktok.com/@Biancaveana',
            'bio_tag' => 'BIOGRAFI & PROFIL',
            'bio_heading' => 'Menghidupkan Kompleksitas Hati & Keagungan Royalti',
            'bio_content' => '<p><strong>Bianca Veana</strong> adalah jenama literatur dan penulis novel fiksi yang berfokus pada eksplorasi cinta mendalam, ambisi kekuasaan, luka masa lalu, dan dinamika keluarga berdarah biru. Karya-karyanya dikenal berkat kedalaman psikologis karakter, dialog puitis yang membekas, serta latar belakang tradisi bangsawan yang megah dan autentik.</p>'
                . '<p>Melalui semesta cerita <em>The Seven Notonegoro Series</em>, Bianca Veana mengajak para pembaca menyelami kehidupan tujuh penerus trah Notonegoro. Setiap seri mengupas sudut pandang yang berbeda—mulai dari pengorbanan Sadewa dalam <em>Mantra</em>, pergulatan batin Renata dan Samudra dalam <em>Hierarchy</em>, hingga perlindungan tanpa syarat Raka Satya dalam <em>Fate</em>.</p>'
                . '<p>Selamat datang di Bianca Veana Universe — tempat di mana setiap kata dirajut dengan ketulusan emosi, mengundang Anda untuk bermimpi, terlena, dan menemukan bagian dari diri Anda di setiap lembarnya.</p>',
            'works_tag' => 'BIBLIOGRAPHY & WORKS',
            'works_title' => 'DAFTAR KARYA BIANCA VEANA',
            'show_works' => true,
        ];
    }

    public static function ensureTableExists(): void
    {
        if (!Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->timestamps();
            });
        }
    }

    public static function getJson(string $key, array $defaults = []): array
    {
        try {
            if (!Schema::hasTable('site_settings')) {
                return $defaults;
            }

            $row = static::where('key', $key)->first();
            if (!$row || !$row->value) {
                return $defaults;
            }

            $decoded = json_decode($row->value, true);
            if (!is_array($decoded)) {
                return $defaults;
            }

            return array_merge($defaults, $decoded);
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    public static function setJson(string $key, array $data): void
    {
        static::ensureTableExists();
        static::updateOrCreate(
            ['key' => $key],
            ['value' => json_encode($data, JSON_UNESCAPED_UNICODE)]
        );
    }

    public static function getAuthorPage(): array
    {
        return static::getJson('author_page', static::defaultAuthorPage());
    }
}
