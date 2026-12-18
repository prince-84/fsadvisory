<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\City;
use App\Models\Community;
use App\Models\Guide;
use App\Models\Listing;
use App\Models\Page;
use App\Models\Plot;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Helper to determine base URL dynamically from current request or app configuration.
     * Automatically picks up the live domain (url('/') or config('app.url')) and avoids localhost on live server.
     */
    protected function getBaseUrl(): string
    {
        // 1. If running under an active HTTP request, automatically pick up the live domain
        if (app()->bound('request') && request()->getHost()) {
            $root = rtrim(request()->root() ?: url('/'), '/');

            // Force HTTPS if request is secure, or behind an HTTPS proxy (Cloudflare, Nginx, AWS ALB) or if app.url is HTTPS
            $isHttps = request()->isSecure()
                || strtolower((string) request()->header('x-forwarded-proto')) === 'https'
                || strtolower((string) request()->server('HTTP_X_FORWARDED_PROTO')) === 'https'
                || strtolower((string) request()->header('x-forwarded-ssl')) === 'on'
                || str_starts_with((string) config('app.url'), 'https://');

            if ($isHttps && str_starts_with($root, 'http://')) {
                $root = 'https://' . substr($root, 7);
            }

            // If the live request domain is active and NOT localhost/127.0.0.1, use it directly
            if (!empty($root) && !str_contains($root, 'localhost') && !str_contains($root, '127.0.0.1')) {
                return $root;
            }
        }

        // 2. Check config('app.url') if configured with a valid domain (and not localhost)
        $configUrl = config('app.url');
        if (!empty($configUrl) && filter_var($configUrl, FILTER_VALIDATE_URL)) {
            $cleanConfigUrl = rtrim($configUrl, '/');
            if (!str_contains($cleanConfigUrl, 'localhost') && !str_contains($cleanConfigUrl, '127.0.0.1')) {
                return $cleanConfigUrl;
            }
        }

        // 3. Fallback to canonical SEO setting ONLY if it is a valid non-localhost URL
        $canonicalSetting = SiteSetting::get('seo_canonical_url');
        if (!empty($canonicalSetting) && filter_var($canonicalSetting, FILTER_VALIDATE_URL)) {
            $cleanCanonical = rtrim($canonicalSetting, '/');
            if (!str_contains($cleanCanonical, 'localhost') && !str_contains($cleanCanonical, '127.0.0.1')) {
                return $cleanCanonical;
            }
        }

        // 4. Default fallback: use url('/') or config('app.url') (supports local dev on localhost)
        $fallback = rtrim(url('/'), '/');
        if (!empty($fallback)) {
            return $fallback;
        }

        return rtrim((string) (config('app.url') ?: 'https://fsadvisory.pk'), '/');
    }

    /**
     * Helper to return standard XML sitemap response with noindex header.
     */
    protected function xmlResponse(string $xml): Response
    {
        return response($xml, 200, [
            'Content-Type'  => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag'  => 'noindex',
        ]);
    }

    /**
     * Helper to format ISO 8601 timestamp with milliseconds UTC (e.g. 2026-08-04T06:52:44.914Z)
     */
    protected function formatDate($date): string
    {
        if (!$date) {
            return now()->toISOString();
        }
        if ($date instanceof \Carbon\CarbonInterface) {
            return $date->toISOString();
        }
        return \Carbon\Carbon::parse($date)->toISOString();
    }

    /**
     * Root /sitemap.xml:
     * Outputs the index of all sub-sitemaps:
     * 1. page-sitemap.xml
     * 2. project-sitemap.xml
     * 3. city-sitemap.xml
     * 4. area-sitemap.xml
     * 5. blog-sitemap.xml
     * 6. dynamic-sitemap.xml
     */
    public function index(): Response
    {
        $baseUrl = $this->getBaseUrl();

        // 1. Core pages latest updated_at
        $latestCorePage = Page::whereIn('slug', ['', '/', 'home', 'about-us', 'contact-us', 'privacy-policy', 'terms-and-conditions'])
            ->orderBy('updated_at', 'desc')
            ->first();
        $coreLastmod = $this->formatDate($latestCorePage?->updated_at ?? now());

        // 2. Projects latest updated_at
        $latestProject = Project::where('is_active', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->orderBy('updated_at', 'desc')
            ->first();
        $projLastmod = $this->formatDate($latestProject?->updated_at ?? now());

        // 3. Cities latest updated_at
        $latestCity = City::where('is_active', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->orderBy('updated_at', 'desc')
            ->first();
        $cityLastmod = $this->formatDate($latestCity?->updated_at ?? now());

        // 4. Communities / Areas latest updated_at
        $latestCommunity = Community::where('is_active', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->orderBy('updated_at', 'desc')
            ->first();
        $areaLastmod = $this->formatDate($latestCommunity?->updated_at ?? now());

        // 5. Blogs latest updated_at
        $latestBlog = Blog::where('is_published', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->orderBy('updated_at', 'desc')
            ->first();
        $blogLastmod = $this->formatDate($latestBlog?->updated_at ?? now());

        // 6. Dynamic pages latest updated_at (excludes guides/plots main page & detail pages)
        $excludedSlugs = array_merge(
            ['', '/', 'home', 'about-us', 'contact-us', 'privacy-policy', 'terms-and-conditions', 'disclaimer', 'guides', 'plots', 'developers', '/developers', 'projects', '/projects'],
            Page::projectSlugs(),
            City::pluck('slug')->all(),
            Community::pluck('slug')->all()
        );
        $excludedPageIds = array_values(array_filter(array_merge(
            Project::whereNotNull('page_id')->pluck('page_id')->all(),
            City::whereNotNull('page_id')->pluck('page_id')->all(),
            Community::whereNotNull('page_id')->pluck('page_id')->all(),
            Guide::whereNotNull('page_id')->pluck('page_id')->all(),
            Plot::whereNotNull('page_id')->pluck('page_id')->all(),
            Listing::whereNotNull('page_id')->pluck('page_id')->all(),
            [Page::listingsMainPage()?->id]
        )));
        $latestDynamicPage = Page::where('is_published', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->whereNotIn('slug', $excludedSlugs)
            ->whereNotIn('id', $excludedPageIds)
            ->orderBy('updated_at', 'desc')
            ->first();
        $dynamicLastmod = $this->formatDate($latestDynamicPage?->updated_at ?? now());

        // 7. Developers latest updated_at
        $latestDeveloper = \App\Models\Developer::where('is_active', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->orderBy('updated_at', 'desc')
            ->first();
        $devLastmod = $this->formatDate($latestDeveloper?->updated_at ?? now());

        // 8. Guides (main page + detail pages) latest updated_at
        $latestGuide = $this->publishedGuidesQuery()->orderBy('updated_at', 'desc')->first();
        $guidesMainPage = Page::where('slug', 'guides')->first();
        $guideLastmod = $this->formatDate(
            collect([$latestGuide?->updated_at, $guidesMainPage?->updated_at])->filter()->max() ?? now()
        );

        // 9. Plots (main page + detail pages) latest updated_at
        $latestPlot = $this->publishedPlotsQuery()->orderBy('updated_at', 'desc')->first();
        $plotsMainPage = Page::where('slug', 'plots')->first();
        $plotLastmod = $this->formatDate(
            collect([$latestPlot?->updated_at, $plotsMainPage?->updated_at])->filter()->max() ?? now()
        );

        // 10. Listings (main page + detail pages) latest updated_at
        $latestListing = $this->publishedListingsQuery()->orderBy('updated_at', 'desc')->first();
        $listingsMainPage = Page::listingsMainPage();
        $listingsMainSlug = $listingsMainPage ? ltrim((string) $listingsMainPage->slug, '/') : 'listings';
        if ($listingsMainSlug === '') {
            $listingsMainSlug = 'listings';
        }
        $listingLastmod = $this->formatDate(
            collect([$latestListing?->updated_at, $listingsMainPage?->updated_at])->filter()->max() ?? now()
        );

        $sitemaps = [
            ['url' => $baseUrl . '/sitemap/page-sitemap.xml',      'lastmod' => $coreLastmod],
            ['url' => $baseUrl . '/sitemap/developer-sitemap.xml', 'lastmod' => $devLastmod],
            ['url' => $baseUrl . '/sitemap/project-sitemap.xml',   'lastmod' => $projLastmod],
            ['url' => $baseUrl . '/sitemap/city-sitemap.xml',      'lastmod' => $cityLastmod],
            ['url' => $baseUrl . '/sitemap/area-sitemap.xml',      'lastmod' => $areaLastmod],
            ['url' => $baseUrl . '/sitemap/guide-sitemap.xml',     'lastmod' => $guideLastmod],
            ['url' => $baseUrl . '/sitemap/plot-sitemap.xml',      'lastmod' => $plotLastmod],
            ['url' => $baseUrl . '/sitemap/' . $listingsMainSlug . '-sitemap.xml', 'lastmod' => $listingLastmod],
            ['url' => $baseUrl . '/sitemap/blog-sitemap.xml',      'lastmod' => $blogLastmod],
            ['url' => $baseUrl . '/sitemap/dynamic-sitemap.xml',   'lastmod' => $dynamicLastmod],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($sitemaps as $sm) {
            $xml .= "    <sitemap>\n";
            $xml .= "        <loc>{$sm['url']}</loc>\n";
            $xml .= "        <lastmod>{$sm['lastmod']}</lastmod>\n";
            $xml .= "    </sitemap>\n";
        }
        $xml .= '</sitemapindex>';

        return $this->xmlResponse($xml);
    }

    /**
     * Secondary /sitemap/page-sitemap.xml:
     * Outputs strictly the core pages:
     * Home (priority 1.0) and Developers, Contact, About, Privacy Policy, Terms (priority 0.5 - 0.8).
     */
    public function pageSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        // Query pages for exact timestamps
        $pagesBySlug = Page::whereIn('slug', ['', '/', 'home', 'projects', '/projects', 'developers', '/developers', 'about-us', 'contact-us', 'privacy-policy', 'terms-and-conditions'])
            ->get()
            ->keyBy(fn($p) => trim($p->slug, '/'));

        $latestDeveloperUpdatedAt = \App\Models\Developer::where('is_active', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->max('updated_at');

        $latestProjectUpdatedAt = Project::where('is_active', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->max('updated_at');

        $items = [
            [
                'path'       => '',
                'slug_key'   => '',
                'changefreq' => 'daily',
                'priority'   => '1.0',
            ],
            [
                'path'       => 'projects',
                'slug_key'   => 'projects',
                'changefreq' => 'weekly',
                'priority'   => '0.8',
            ],
            [
                'path'       => 'developers',
                'slug_key'   => 'developers',
                'changefreq' => 'weekly',
                'priority'   => '0.8',
            ],
            [
                'path'       => 'map',
                'slug_key'   => 'map',
                'changefreq' => 'weekly',
                'priority'   => '0.8',
            ],
            [
                'path'       => 'contact-us',
                'slug_key'   => 'contact-us',
                'changefreq' => 'monthly',
                'priority'   => '0.5',
            ],
            [
                'path'       => 'about-us',
                'slug_key'   => 'about-us',
                'changefreq' => 'monthly',
                'priority'   => '0.5',
            ],
            [
                'path'       => 'privacy-policy',
                'slug_key'   => 'privacy-policy',
                'changefreq' => 'yearly',
                'priority'   => '0.5',
            ],
            [
                'path'       => 'terms-and-conditions',
                'slug_key'   => 'terms-and-conditions',
                'changefreq' => 'yearly',
                'priority'   => '0.5',
            ],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($items as $item) {
            $loc = $item['path'] === '' ? $baseUrl . '/' : $baseUrl . '/' . $item['path'];
            $pageRecord = $pagesBySlug->get($item['slug_key']) ?: ($item['slug_key'] === '' ? $pagesBySlug->get('home') : null);
            if ($item['slug_key'] === 'developers') {
                $lastmodSource = collect([$pageRecord?->updated_at, $latestDeveloperUpdatedAt])->filter()->max();
            } elseif ($item['slug_key'] === 'projects') {
                $lastmodSource = collect([$pageRecord?->updated_at, $latestProjectUpdatedAt])->filter()->max();
            } else {
                $lastmodSource = $pageRecord?->updated_at;
            }
            $lastmod = $this->formatDate($lastmodSource ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>{$item['changefreq']}</changefreq>\n";
            $xml .= "        <priority>{$item['priority']}</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * /sitemap/project-sitemap.xml:
     * Outputs all active/published project detail pages (/project/{slug}) with priority 0.8.
     */
    public function projectSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $projects = Project::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($projects as $project) {
            $cleanSlug = ltrim(preg_replace('#^project/#', '', trim($project->slug, '/')), '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/project/' . $cleanSlug;
            $lastmod = $this->formatDate($project->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * /sitemap/city-sitemap.xml:
     * Outputs all active/published city pages (/city/{slug}) with priority 0.8.
     */
    public function citySitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $cities = City::with('page')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->orderBy('order', 'asc')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($cities as $city) {
            $cleanSlug = ltrim(preg_replace('#^city/#', '', trim($city->slug, '/')), '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/city/' . $cleanSlug;
            $lastmod = $this->formatDate($city->page?->updated_at ?? $city->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * /sitemap/area-sitemap.xml:
     * Outputs all active/published community & neighbourhood pages (/area/{slug}) with priority 0.8.
     */
    public function areaSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $communities = Community::with('page')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->orderBy('order', 'asc')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($communities as $community) {
            $cleanSlug = ltrim(preg_replace('#^area/#', '', trim($community->slug, '/')), '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/area/' . $cleanSlug;
            $lastmod = $this->formatDate($community->page?->updated_at ?? $community->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * Active & published guides only (draft guides never appear in any sitemap).
     */
    protected function publishedGuidesQuery()
    {
        return Guide::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->where(function ($q) {
                $q->whereNull('page_id')->orWhereHas('page', function ($p) {
                    $p->where('is_published', true)
                      ->where(function ($s) {
                          $s->whereNull('status')->orWhere('status', '!=', 'draft');
                      });
                });
            });
    }

    /**
     * /sitemap/guide-sitemap.xml:
     * Outputs the Guides main page (/guides) plus all published guide detail pages (/guide/{slug}).
     */
    public function guideSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $guides = $this->publishedGuidesQuery()
            ->with('page')
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $mainPage = Page::where('slug', 'guides')->first();
        $mainPageVisible = !$mainPage || ($mainPage->is_published && $mainPage->status !== 'draft');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        if ($mainPageVisible) {
            $mainLastmod = $this->formatDate(
                collect([$mainPage?->updated_at, $guides->max('updated_at')])->filter()->max() ?? now()
            );
            $xml .= "    <url>\n";
            $xml .= "        <loc>{$baseUrl}/guides</loc>\n";
            $xml .= "        <lastmod>{$mainLastmod}</lastmod>\n";
            $xml .= "        <changefreq>daily</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        foreach ($guides as $guide) {
            $cleanSlug = ltrim(preg_replace('#^guide/#', '', trim((string) $guide->slug, '/')), '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/guide/' . $cleanSlug;
            $lastmod = $this->formatDate($guide->page?->updated_at ?? $guide->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * Active & published plots only (draft plots never appear in any sitemap).
     */
    protected function publishedPlotsQuery()
    {
        return Plot::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->where(function ($q) {
                $q->whereNull('page_id')->orWhereHas('page', function ($p) {
                    $p->where('is_published', true)
                      ->where(function ($s) {
                          $s->whereNull('status')->orWhere('status', '!=', 'draft');
                      });
                });
            });
    }

    /**
     * /sitemap/plot-sitemap.xml:
     * Outputs the Plots main page (/plots) plus all published plot detail pages (/plot/{slug}).
     */
    public function plotSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $plots = $this->publishedPlotsQuery()
            ->with('page')
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $mainPage = Page::where('slug', 'plots')->first();
        $mainPageVisible = !$mainPage || ($mainPage->is_published && $mainPage->status !== 'draft');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        if ($mainPageVisible) {
            $mainLastmod = $this->formatDate(
                collect([$mainPage?->updated_at, $plots->max('updated_at')])->filter()->max() ?? now()
            );
            $xml .= "    <url>\n";
            $xml .= "        <loc>{$baseUrl}/plots</loc>\n";
            $xml .= "        <lastmod>{$mainLastmod}</lastmod>\n";
            $xml .= "        <changefreq>daily</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        foreach ($plots as $plot) {
            $cleanSlug = ltrim(preg_replace('#^plot/#', '', trim((string) $plot->slug, '/')), '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/plot/' . $cleanSlug;
            $lastmod = $this->formatDate($plot->page?->updated_at ?? $plot->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * Active & published listings only (draft listings never appear in any sitemap).
     */
    protected function publishedListingsQuery()
    {
        return Listing::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->where(function ($q) {
                $q->whereNull('page_id')->orWhereHas('page', function ($p) {
                    $p->where('is_published', true)
                      ->where(function ($s) {
                          $s->whereNull('status')->orWhere('status', '!=', 'draft');
                      });
                });
            });
    }

    /**
     * /sitemap/listing-sitemap.xml:
     * Outputs the Listings main page (/listings) plus all published listing detail pages (/listing/{slug}).
     */
    public function listingSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $listings = $this->publishedListingsQuery()
            ->with('page')
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $mainPage = Page::listingsMainPage();
        $mainSlug = $mainPage ? ltrim((string) $mainPage->slug, '/') : 'listings';
        if ($mainSlug === '') {
            $mainSlug = 'listings';
        }
        $mainPageVisible = !$mainPage || ($mainPage->is_published && $mainPage->status !== 'draft');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        if ($mainPageVisible) {
            $mainLastmod = $this->formatDate(
                collect([$mainPage?->updated_at, $listings->max('updated_at')])->filter()->max() ?? now()
            );
            $xml .= "    <url>\n";
            $xml .= "        <loc>{$baseUrl}/{$mainSlug}</loc>\n";
            $xml .= "        <lastmod>{$mainLastmod}</lastmod>\n";
            $xml .= "        <changefreq>daily</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        foreach ($listings as $listing) {
            $cleanSlug = ltrim(preg_replace('#^listing/#', '', trim((string) $listing->slug, '/')), '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/' . $mainSlug . '/' . $cleanSlug;
            $lastmod = $this->formatDate($listing->page?->updated_at ?? $listing->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * /sitemap/blog-sitemap.xml:
     * Outputs all published blog posts (/blog/{slug}) with priority 0.8.
     */
    public function blogSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $blogs = Blog::where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Blog listing root
        $xml .= "    <url>\n";
        $xml .= "        <loc>{$baseUrl}/blogs</loc>\n";
        $xml .= "        <lastmod>" . $this->formatDate($blogs->first()?->updated_at ?? now()) . "</lastmod>\n";
        $xml .= "        <changefreq>daily</changefreq>\n";
        $xml .= "        <priority>0.8</priority>\n";
        $xml .= "    </url>\n";

        foreach ($blogs as $blog) {
            $cleanSlug = ltrim(preg_replace('#^blog/#', '', trim($blog->slug, '/')), '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/blog/' . $cleanSlug;
            $lastmod = $this->formatDate($blog->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * /sitemap/dynamic-sitemap.xml:
     * Outputs all custom dynamic pages created via "+ Add Page" in Manage Pages CMS (Image 2)
     * strictly excluding the 6 core pages, projects, cities, and communities.
     * All items rendered with priority 0.8.
     */
    public function dynamicSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $coreSlugs = ['', '/', 'home', 'about-us', 'contact-us', 'privacy-policy', 'terms-and-conditions', 'disclaimer', 'guides', 'plots', 'listings', 'developers', '/developers', 'projects', '/projects'];
        $projectSlugs = Page::projectSlugs();
        $citySlugs = City::pluck('slug')->all();
        $commSlugs = Community::pluck('slug')->all();

        $excludedSlugs = array_merge($coreSlugs, $projectSlugs, $citySlugs, $commSlugs);

        $excludedPageIds = array_values(array_filter(array_merge(
            Project::whereNotNull('page_id')->pluck('page_id')->all(),
            City::whereNotNull('page_id')->pluck('page_id')->all(),
            Community::whereNotNull('page_id')->pluck('page_id')->all(),
            Guide::whereNotNull('page_id')->pluck('page_id')->all(),
            Plot::whereNotNull('page_id')->pluck('page_id')->all(),
            Listing::whereNotNull('page_id')->pluck('page_id')->all(),
            [Page::listingsMainPage()?->id]
        )));

        $dynamicPages = Page::where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->whereNotIn('slug', $excludedSlugs)
            ->whereNotIn('id', $excludedPageIds)
            ->orderBy('id', 'asc')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($dynamicPages as $page) {
            $cleanSlug = ltrim(trim($page->slug, '/'), '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/' . $cleanSlug;
            $lastmod = $this->formatDate($page->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }

    /**
     * Dedicated /sitemap/developer-sitemap.xml:
     * Outputs all active published developer detail pages (/developer/{slug}).
     */
    public function developerSitemap(): Response
    {
        $baseUrl = $this->getBaseUrl();

        $developers = \App\Models\Developer::where('is_active', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', '!=', 'draft'); })
            ->orderBy('id', 'desc')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($developers as $dev) {
            $cleanSlug = ltrim($dev->slug, '/');
            if ($cleanSlug === '') continue;

            $loc = $baseUrl . '/developer/' . $cleanSlug;
            $lastmod = $this->formatDate($dev->updated_at ?? now());

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $this->xmlResponse($xml);
    }
}
