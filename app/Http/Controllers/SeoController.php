<?php

namespace App\Http\Controllers;

use App\Models\RoomCategory;
use App\Models\SeoSetting;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $robots = SeoSetting::where('page_slug', 'robots')->first();
        $sitemapUrl = url('/sitemap.xml');

        $content = $robots?->robots_txt ?: "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /admin/*\n\nSitemap: {$sitemapUrl}";

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $seoPages = SeoSetting::where('page_slug', '!=', 'robots')
            ->get()
            ->keyBy('page_slug');

        $staticRoutes = [
            'home' => url('/'),
            'rooms' => url('/rooms'),
            'gallery' => url('/gallery'),
            'about' => url('/about-us'),
            'cafe' => url('/cafe-paradiso'),
            'places' => url('/places-to-visit'),
            'contact' => url('/contact-us'),
            'privacy-policy' => url('/privacy-policy'),
            'terms-and-conditions' => url('/terms-and-conditions'),
            'refund-cancellation-policy' => url('/refund-cancellation-policy'),
            'booking-delivery-policy' => url('/booking-delivery-policy'),
            'disclaimer' => url('/disclaimer'),
        ];

        $urls = [];
        foreach ($staticRoutes as $slug => $loc) {
            $seo = $seoPages->get($slug);
            if ($seo && !$seo->include_in_sitemap) {
                continue;
            }
            $urls[] = [
                'loc' => $loc,
                'lastmod' => $seo?->updated_at?->toAtomString() ?? now()->toAtomString(),
                'changefreq' => $seo?->sitemap_changefreq ?? 'weekly',
                'priority' => $seo?->sitemap_priority ?? ($slug === 'home' ? '1.0' : '0.8'),
            ];
        }

        // Dynamic room category URLs (respecting per-room SEO settings)
        foreach (RoomCategory::all() as $room) {
            $roomSeo = $seoPages->get('room-' . $room->Id);
            if ($roomSeo && !$roomSeo->include_in_sitemap) {
                continue;
            }
            $urls[] = [
                'loc' => route('rooms.show', ['slug' => $room->slug]),
                'lastmod' => $roomSeo?->updated_at?->toAtomString() ?? now()->toAtomString(),
                'changefreq' => $roomSeo?->sitemap_changefreq ?? 'weekly',
                'priority' => $roomSeo?->sitemap_priority ?? '0.9',
            ];
        }

        $xml = view('seo.sitemap', compact('urls'))->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
