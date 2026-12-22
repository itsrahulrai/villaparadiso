<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    protected $table = 'seo_settings';
    protected $guarded = [];

    public static function forPage(string $slug, array $fallback = []): self
    {
        $row = static::where('page_slug', $slug)->first();
        if ($row) {
            return $row;
        }
        return new static(array_merge([
            'page_slug' => $slug,
            'meta_title' => 'Villa Paradiso | Luxury Boutique Resort',
            'meta_description' => 'Experience luxury stays, fine dining, and serene hospitality at Villa Paradiso.',
            'meta_keywords' => 'Villa Paradiso, resort, luxury suites, booking',
            'robots_directive' => 'index, follow',
            'sitemap_priority' => '0.8',
            'sitemap_changefreq' => 'weekly',
            'include_in_sitemap' => 1,
        ], $fallback));
    }
}
