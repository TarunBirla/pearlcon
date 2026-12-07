<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    /**
     * List of URI prefixes / paths to strictly exclude from the public SEO sitemap.
     */
    protected array $excludedPrefixes = [
        'pearlcon-admin-secure',
        '_ignition',
        'api',
        'sanctum',
        'chatbot-submit',
    ];

    /**
     * Specific non-indexable URIs to exclude.
     */
    protected array $excludedUris = [
        'pearlcon-admin-secure/run-migrations',
        'pearlcon-admin-secure/setup-blogs-table',
        'pearlcon-admin-secure/setup-database',
    ];

    /**
     * SEO Metadata configuration for known canonical frontend routes.
     */
    protected array $routeMeta = [
        '/' => ['priority' => '1.0', 'changefreq' => 'weekly'],
        '/project-procurement' => ['priority' => '0.9', 'changefreq' => 'weekly'],
        '/our-products' => ['priority' => '0.8', 'changefreq' => 'weekly'],
        '/about' => ['priority' => '0.8', 'changefreq' => 'monthly'],
        '/process' => ['priority' => '0.8', 'changefreq' => 'monthly'],
        '/brands' => ['priority' => '0.8', 'changefreq' => 'monthly'],
        '/clients' => ['priority' => '0.8', 'changefreq' => 'monthly'],
        '/blogs' => ['priority' => '0.8', 'changefreq' => 'weekly'],
        '/contact' => ['priority' => '0.7', 'changefreq' => 'monthly'],
        '/registration-request' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    ];

    /**
     * Serve dynamic XML sitemap.
     */
    public function index()
    {
        $xmlContent = $this->generateXml();

        return response($xmlContent, 200, [
            'Content-Type' => 'text/xml; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    /**
     * Generate standard XML sitemap content.
     */
    public function generateXml(): string
    {
        $baseUrl = rtrim(config('app.sitemap_url', 'https://pearlcon.com'), '/');
        $urls = [];

        $registeredRoutes = Route::getRoutes()->getRoutesByMethod()['GET'] ?? [];

        foreach ($registeredRoutes as $route) {
            $uri = $route->uri();

            if ($uri === 'sitemap.xml' || str_contains($uri, '{')) {
                continue;
            }

            $shouldExclude = false;
            foreach ($this->excludedPrefixes as $prefix) {
                if ($uri === $prefix || str_starts_with($uri, $prefix . '/')) {
                    $shouldExclude = true;
                    break;
                }
            }

            if (in_array($uri, $this->excludedUris, true) || $shouldExclude) {
                continue;
            }

            $formattedPath = '/' . ltrim($uri, '/');
            $loc = ($formattedPath === '/') ? $baseUrl . '/' : $baseUrl . $formattedPath;

            $meta = $this->routeMeta[$formattedPath] ?? [
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];

            $urls[$loc] = [
                'loc' => $loc,
                'lastmod' => date('Y-m-d'),
                'changefreq' => $meta['changefreq'],
                'priority' => (float) $meta['priority'],
                'priority_str' => $meta['priority'],
            ];
        }

        // Include all 9 dedicated industry pages
        foreach (array_keys(IndustryController::getIndustries()) as $industrySlug) {
            $loc = $baseUrl . '/industries/' . $industrySlug;
            $urls[$loc] = [
                'loc' => $loc,
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'monthly',
                'priority' => 0.8,
                'priority_str' => '0.8',
            ];
        }

        // Include active published blogs if blogs table exists
        try {
            if (Schema::hasTable('blogs')) {
                $blogs = Blog::published()->orderByDesc('publish_date')->get(['slug', 'updated_at', 'publish_date']);
                foreach ($blogs as $blog) {
                    $loc = $baseUrl . '/blogs/' . $blog->slug;
                    $lastmod = $blog->updated_at
                        ? $blog->updated_at->toDateString()
                        : ($blog->publish_date ? $blog->publish_date->toDateString() : date('Y-m-d'));

                    $urls[$loc] = [
                        'loc' => $loc,
                        'lastmod' => $lastmod,
                        'changefreq' => 'monthly',
                        'priority' => 0.7,
                        'priority_str' => '0.7',
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Skip DB blog URLs gracefully if DB is unreachable during CLI build
        }

        uasort($urls, function ($a, $b) use ($baseUrl) {
            if ($a['loc'] === $baseUrl . '/') return -1;
            if ($b['loc'] === $baseUrl . '/') return 1;
            return $b['priority'] <=> $a['priority'];
        });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . $url['lastmod'] . "</lastmod>\n";
            $xml .= "    <changefreq>" . $url['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $url['priority_str'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }
}
