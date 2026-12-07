<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use App\Services\GeoIpResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageVisits
{
    /**
     * Handle an incoming request without blocking the response.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /**
     * Record visit & resolve GeoIP after the HTTP response has been sent to the browser.
     */
    public function terminate(Request $request, Response $response): void
    {
        if (!$request->isMethod('GET') || $request->is('pearlcon-admin-secure*') || $request->ajax()) {
            return;
        }

        if ($response->getStatusCode() >= 400) {
            return;
        }

        $userAgent = $request->header('User-Agent');
        if ($this->isBot($userAgent)) {
            return;
        }

        $path = $request->path();
        $pageName = $this->resolvePageName($path);

        if (!$pageName) {
            return;
        }

        try {
            $ip = $request->ip();

            PageVisit::create([
                'page_name' => $pageName,
                'url' => $request->fullUrl(),
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'browser' => $this->parseBrowser($userAgent),
                'platform' => $this->parsePlatform($userAgent),
                'device_type' => $this->parseDeviceType($userAgent),
            ]);

            GeoIpResolver::resolve($ip);
        } catch (\Throwable $e) {
            // Never impact user experience if analytics fails
        }
    }

    private function isBot(?string $ua): bool
    {
        if (empty($ua)) {
            return true;
        }

        return (bool) preg_match(
            '/bot|crawl|spider|slurp|mediapartners|bingpreview|facebookexternalhit|linkedinbot|whatsapp|twitterbot|curl|wget|python|headless|lighthouse|gtmetrix|pingdom|uptimerobot/i',
            $ua
        );
    }

    private function resolvePageName(string $path): ?string
    {
        $path = trim($path, '/');

        if (str_starts_with($path, 'industries/')) {
            return 'Industry: ' . ucwords(str_replace('-', ' ', substr($path, strlen('industries/'))));
        }

        if (str_starts_with($path, 'blogs/')) {
            return 'Blog: ' . substr($path, strlen('blogs/'));
        }

        return match ($path) {
            '' => 'Home',
            'our-products' => 'Products (Our Products)',
            'project-procurement' => 'Project Procurement',
            'about' => 'About Us',
            'process' => 'Process',
            'blogs' => 'Blogs',
            'contact' => 'Contact',
            'brands' => 'Brands',
            'clients' => 'Clients',
            'registration-request' => 'Request Quote',
            default => null,
        };
    }

    private function parseBrowser(?string $ua): string
    {
        if (empty($ua)) return 'Unknown';
        if (preg_match('/Edg/i', $ua)) return 'Edge';
        if (preg_match('/Chrome/i', $ua)) return 'Chrome';
        if (preg_match('/Safari/i', $ua)) return 'Safari';
        if (preg_match('/Firefox/i', $ua)) return 'Firefox';
        if (preg_match('/MSIE|Trident/i', $ua)) return 'Internet Explorer';
        if (preg_match('/Opera|OPR/i', $ua)) return 'Opera';
        return 'Other';
    }

    private function parsePlatform(?string $ua): string
    {
        if (empty($ua)) return 'Unknown';
        if (preg_match('/Windows/i', $ua)) return 'Windows';
        if (preg_match('/iPhone|iPad|iPod/i', $ua)) return 'iOS';
        if (preg_match('/Macintosh|Mac OS X/i', $ua)) return 'macOS';
        if (preg_match('/Android/i', $ua)) return 'Android';
        if (preg_match('/Linux/i', $ua)) return 'Linux';
        return 'Other';
    }

    private function parseDeviceType(?string $ua): string
    {
        if (empty($ua)) return 'Desktop';
        if (preg_match('/Tablet|iPad/i', $ua)) return 'Tablet';
        if (preg_match('/Mobile|iPhone|Android/i', $ua)) return 'Mobile';
        return 'Desktop';
    }
}
