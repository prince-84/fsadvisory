<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Listing;
use App\Models\Plot;
use App\Models\Project;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(): View
    {
        $projects = Project::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->with(['page.sections', 'community.city', 'developerRel'])
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $listings = Listing::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->with(['page.sections', 'community.city'])
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $plots = Plot::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->with(['page.sections', 'community.city'])
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $mapItems = [];
        $missingLocationCount = 0;
        $missingBedsCount = 0;
        $missingHandoverCount = 0;

        foreach ($projects as $p) {
            $rawBeds = $p->getHighlightValue(['bedroom', 'bedrooms', 'bed', 'beds', 'unit']);
            $rawHandover = $p->delivery_date;

            if (empty($rawBeds)) {
                $missingBedsCount++;
            }
            if (empty($rawHandover)) {
                $missingHandoverCount++;
            }

            if ($p->latitude === null || $p->longitude === null || ((float) $p->latitude == 0.0 && (float) $p->longitude == 0.0)) {
                $missingLocationCount++;
                continue;
            }

            $priceInfo = $this->parsePrice($p->price);
            $bedTokens = $this->parseBeds($rawBeds);
            $handoverYear = $this->parseHandoverYear($rawHandover);

            $cats = [];
            if ($p->show_in_projects || strcasecmp((string) $p->category, 'Residential') === 0 || strcasecmp((string) $p->category, 'Villas') === 0 || strcasecmp((string) $p->category, 'Bungalows') === 0) {
                $cats[] = 'off_plan';
            }
            if ($p->show_in_commercial) {
                $cats[] = 'commercial';
            }
            if (strcasecmp((string) $p->category, 'Plots') === 0) {
                $cats[] = 'plots';
            }
            if (empty($cats)) {
                $cats[] = 'off_plan';
            }

            $areaName = $p->community?->name ?? trim((string) $p->location);
            $cityName = $p->community?->city?->name ?? 'Karachi';
            $devName = $p->developer ?? ($p->developerRel?->name ?? '');

            $mapItems[] = [
                'id'             => 'project-' . $p->id,
                'source_type'    => 'project',
                'title'          => $p->title,
                'slug'           => $p->slug,
                'url'            => $p->url,
                'image'          => $p->image_url ?: asset('images/hero/slide-1.webp'),
                'price_label'    => $priceInfo['label'],
                'price_pkr'      => $priceInfo['pkr'],
                'price_tier'     => $priceInfo['tier'],
                'categories'     => array_values(array_unique($cats)),
                'beds'           => $bedTokens,
                'beds_label'     => $rawBeds ?: null,
                'handover_year'  => $handoverYear,
                'handover_label' => $rawHandover ?: null,
                'area'           => $areaName,
                'city'           => $cityName,
                'developer'      => $devName,
                'lat'            => (float) $p->latitude,
                'lng'            => (float) $p->longitude,
                'whatsapp_url'   => $this->buildWhatsappUrl($p->title, $p->url),
            ];
        }

        foreach ($listings as $l) {
            if ($l->latitude === null || $l->longitude === null || ((float) $l->latitude == 0.0 && (float) $l->longitude == 0.0)) {
                continue;
            }
            $specs = $l->card_specs ?? [];
            $rawPrice = $l->price ?: ($specs['price'] ?? null);
            $rawBeds = $specs['bedrooms'] ?? null;
            $priceInfo = $this->parsePrice($rawPrice);

            $mapItems[] = [
                'id'             => 'listing-' . $l->id,
                'source_type'    => 'listing',
                'title'          => $l->title,
                'slug'           => $l->slug,
                'url'            => $l->url,
                'image'          => $l->image_url ?: asset('images/hero/slide-1.webp'),
                'price_label'    => $priceInfo['label'],
                'price_pkr'      => $priceInfo['pkr'],
                'price_tier'     => $priceInfo['tier'],
                'categories'     => ['listings'],
                'beds'           => $this->parseBeds($rawBeds),
                'beds_label'     => $rawBeds ?: null,
                'handover_year'  => null,
                'handover_label' => null,
                'area'           => $l->community?->name ?? ($specs['area'] ?? trim((string) $l->location)),
                'city'           => $l->community?->city?->name ?? ($specs['city'] ?? 'Karachi'),
                'developer'      => '',
                'lat'            => (float) $l->latitude,
                'lng'            => (float) $l->longitude,
                'whatsapp_url'   => $this->buildWhatsappUrl($l->title, $l->url),
            ];
        }

        foreach ($plots as $pl) {
            if ($pl->latitude === null || $pl->longitude === null || ((float) $pl->latitude == 0.0 && (float) $pl->longitude == 0.0)) {
                continue;
            }
            $priceInfo = $this->parsePrice($pl->price);

            $mapItems[] = [
                'id'             => 'plot-' . $pl->id,
                'source_type'    => 'plot',
                'title'          => $pl->title,
                'slug'           => $pl->slug,
                'url'            => $pl->url,
                'image'          => $pl->image_url ?: asset('images/hero/slide-1.webp'),
                'price_label'    => $priceInfo['label'],
                'price_pkr'      => $priceInfo['pkr'],
                'price_tier'     => $priceInfo['tier'],
                'categories'     => ['plots'],
                'beds'           => [],
                'beds_label'     => null,
                'handover_year'  => null,
                'handover_label' => null,
                'area'           => $pl->community?->name ?? trim((string) $pl->location),
                'city'           => $pl->community?->city?->name ?? 'Karachi',
                'developer'      => '',
                'lat'            => (float) $pl->latitude,
                'lng'            => (float) $pl->longitude,
                'whatsapp_url'   => $this->buildWhatsappUrl($pl->title, $pl->url),
            ];
        }

        $areaLabels = $this->buildAreaLabels();

        $totalDatabaseProjects = $projects->count();
        $mappedProjectsCount = count(array_filter($mapItems, fn ($i) => $i['source_type'] === 'project'));

        return view('map.index', [
            'mapItems'              => $mapItems,
            'areaLabels'            => $areaLabels,
            'totalDatabaseProjects' => $totalDatabaseProjects,
            'mappedProjectsCount'   => $mappedProjectsCount,
            'missingLocationCount'  => $missingLocationCount,
            'missingBedsCount'      => $missingBedsCount,
            'missingHandoverCount'  => $missingHandoverCount,
        ]);
    }

    private function parsePrice(?string $raw): array
    {
        $text = trim((string) $raw);
        if ($text === '' || stripos($text, 'ask') !== false || stripos($text, 'request') !== false || $text === '0') {
            return [
                'label' => 'Price on request',
                'pkr'   => null,
                'tier'  => 'grey',
            ];
        }

        $pkr = null;
        if (preg_match('/([\d.,]+)\s*(crore|cr|lakh|lac|million|m\b|thousand|k\b)?/i', $text, $m)) {
            $num = (float) str_replace(',', '', $m[1]);
            $unit = strtolower($m[2] ?? '');
            if ($num > 0) {
                if (in_array($unit, ['crore', 'cr'], true)) {
                    $pkr = $num * 10000000;
                } elseif (in_array($unit, ['lakh', 'lac'], true)) {
                    $pkr = $num * 100000;
                } elseif (in_array($unit, ['million', 'm'], true)) {
                    $pkr = $num * 1000000;
                } elseif (in_array($unit, ['thousand', 'k'], true)) {
                    $pkr = $num * 1000;
                } else {
                    $pkr = $num;
                }
            }
        }

        if ($pkr === null || $pkr <= 0) {
            return [
                'label' => 'Price on request',
                'pkr'   => null,
                'tier'  => 'grey',
            ];
        }

        $tier = 'red';
        if ($pkr <= 15000000) {
            $tier = 'green';
        } elseif ($pkr <= 30000000) {
            $tier = 'orange';
        }

        $displayLabel = function_exists('format_price_display')
            ? format_price_display($text)
            : (stripos($text, 'pkr') !== false ? $text : 'PKR ' . $text);

        if (stripos($displayLabel, 'ask') !== false) {
            $displayLabel = 'Price on request';
        }

        return [
            'label' => $displayLabel,
            'pkr'   => $pkr,
            'tier'  => $tier,
        ];
    }

    private function parseBeds(?string $raw): array
    {
        $text = strtolower(trim((string) $raw));
        if ($text === '') {
            return [];
        }

        $tokens = [];
        if (str_contains($text, 'studio')) {
            $tokens[] = 'studio';
        }
        if (preg_match_all('/\b(\d+)\b/', $text, $matches)) {
            foreach ($matches[1] as $nStr) {
                $n = (int) $nStr;
                if ($n >= 4) {
                    $tokens[] = '4+';
                } elseif ($n >= 1 && $n <= 3) {
                    $tokens[] = (string) $n;
                }
            }
        }

        return array_values(array_unique($tokens));
    }

    private function parseHandoverYear(?string $raw): ?string
    {
        $text = trim((string) $raw);
        if ($text === '') {
            return null;
        }
        if (preg_match('/\b(202[4-9]|203[0-5])\b/', $text, $m)) {
            return $m[1];
        }
        return null;
    }

    private function buildWhatsappUrl(string $title, string $url): string
    {
        $msg = "Hello FS Advisory, I am interested in {$title}. Please share details.\n{$url}";
        return 'https://wa.me/923322495575?text=' . rawurlencode($msg);
    }

    private function buildAreaLabels(): array
    {
        $knownAreaCoords = [
            'clifton'                => ['name' => 'Clifton', 'lat' => 24.8138, 'lng' => 67.0299],
            'dha'                    => ['name' => 'DHA Karachi', 'lat' => 24.7937, 'lng' => 67.0644],
            'bahria town karachi'    => ['name' => 'Bahria Town', 'lat' => 25.0365, 'lng' => 67.3145],
            'gulshan-e-iqbal'        => ['name' => 'Gulshan-e-Iqbal', 'lat' => 24.9204, 'lng' => 67.0942],
            'gulistan-e-johar'       => ['name' => 'Gulistan-e-Johar', 'lat' => 24.9180, 'lng' => 67.1310],
            'scheme 33'              => ['name' => 'Scheme 33', 'lat' => 24.9620, 'lng' => 67.1450],
            'north nazimabad'        => ['name' => 'North Nazimabad', 'lat' => 24.9372, 'lng' => 67.0422],
            'naya nazimabad'         => ['name' => 'Naya Nazimabad', 'lat' => 24.9690, 'lng' => 66.9985],
            'pechs'                  => ['name' => 'PECHS', 'lat' => 24.8719, 'lng' => 67.0598],
            'hmr waterfront'         => ['name' => 'HMR Waterfront', 'lat' => 24.7690, 'lng' => 67.0430],
            'i.i. chundrigar road'   => ['name' => 'I.I. Chundrigar Rd', 'lat' => 24.8495, 'lng' => 67.0075],
            'shahrah-e-faisal'       => ['name' => 'Shahrah-e-Faisal', 'lat' => 24.8675, 'lng' => 67.0750],
        ];

        $communities = Community::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->get();

        $labels = [];
        $seen = [];
        foreach ($communities as $comm) {
            $n = strtolower(trim((string) $comm->name));
            foreach ($knownAreaCoords as $key => $info) {
                if (($n === $key || str_contains($n, $key)) && !isset($seen[$key])) {
                    $seen[$key] = true;
                    $labels[] = $info;
                    break;
                }
            }
        }

        if (empty($labels)) {
            return array_values($knownAreaCoords);
        }

        return $labels;
    }
}

