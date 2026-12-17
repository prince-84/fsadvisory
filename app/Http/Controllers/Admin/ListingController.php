<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Developer;
use App\Models\Listing;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Plot;
use App\Models\Project;
use App\Services\PageBlueprintService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    private array $listingSectionKeys = [
        'hero',
        'gallery',
        'highlights',
        'content',
        'amenities',
        'location',
        'listing_cards',
        'contact',
    ];

    public function index()
    {
        $listings = Listing::with(['page', 'community'])
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.listings.index', compact('listings'));
    }

    public function create()
    {
        $page = new Page([
            'title'        => '',
            'slug'         => '',
            'status'       => 'draft',
            'is_published' => false,
            'in_navbar'    => false,
            'navbar_order' => 0,
        ]);

        $globalSections = PageBlueprintService::getGlobalSections();
        $sections = collect();

        foreach ($this->listingSectionKeys as $idx => $key) {
            $meta = $globalSections[$key] ?? ['name' => ucwords(str_replace('_', ' ', $key))];
            $secName = $key === 'highlights' ? 'Listing Highlights' : $meta['name'];
            $sections->push(new PageSection([
                'section_key'  => $key,
                'section_name' => $secName,
                'order'        => $idx + 1,
                'is_active'    => true,
                'is_visible'   => true,
                'content'      => $this->emptySectionContent($key),
            ]));
        }

        $page->setRelation('sections', $sections);

        $viewData = $this->sharedEditorData($page);
        $viewData['isListingEdit'] = true;
        $viewData['listingObj'] = null;

        return view('admin.pages.edit', $viewData);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $rawSlug = trim((string) ($request->input('slug') ?: $request->input('title')));
        $rawSlug = preg_replace('#^listing/#i', '', ltrim($rawSlug, '/'));
        $cleanSlug = Str::slug($rawSlug) ?: ('listing-' . time());

        $baseSlug = $cleanSlug;
        $counter = 1;
        while (
            Listing::where('slug', $cleanSlug)->exists()
            || Page::where('slug', 'listing/' . $cleanSlug)->exists()
        ) {
            $cleanSlug = $baseSlug . '-' . $counter++;
        }

        $status = $request->input('status', 'publish');
        if (!in_array($status, ['publish', 'draft', 'sold_out'], true)) {
            $status = 'publish';
        }

        $page = Page::create([
            'title'              => $request->input('title'),
            'slug'               => 'listing/' . $cleanSlug,
            'in_navbar'          => false,
            'show_in_projects'   => false,
            'show_in_commercial' => false,
            'navbar_order'       => 0,
            'status'             => $status,
            'is_published'       => $status !== 'draft',
            'meta_title'         => $request->input('meta_title'),
            'meta_description'   => $request->input('meta_description'),
            'meta_keywords'      => $request->input('meta_keywords'),
            'og_image'           => $request->input('og_image'),
        ]);

        $globalSections = PageBlueprintService::getGlobalSections();
        foreach ($this->listingSectionKeys as $idx => $key) {
            $meta = $globalSections[$key] ?? ['name' => ucwords(str_replace('_', ' ', $key))];
            $secName = $key === 'highlights' ? 'Listing Highlights' : $meta['name'];
            PageSection::create([
                'page_id'      => $page->id,
                'section_key'  => $key,
                'section_name' => $secName,
                'order'        => $idx + 1,
                'is_active'    => true,
                'is_visible'   => true,
                'content'      => $this->emptySectionContent($key),
            ]);
        }

        $badges = $this->parseBadges($request->input('badges'));
        $communityId = $request->input('community_id') ?: null;
        $location = trim((string) $request->input('location', ''));
        if ($communityId && $location === '') {
            $comm = Community::with('city')->find($communityId);
            if ($comm) {
                $location = $comm->name . ($comm->city ? ', ' . $comm->city->name : '');
            }
        }

        $listing = Listing::create([
            'page_id'      => $page->id,
            'title'        => $request->input('title'),
            'slug'         => $cleanSlug,
            'description'  => trim((string) $request->input('description', '')) ?: null,
            'badges'       => $badges,
            'category'     => trim((string) $request->input('category', '')) ?: null,
            'price'        => $request->input('price'),
            'sq'           => $request->input('sq'),
            'community_id' => $communityId,
            'location'     => $location ?: null,
            'status'       => $status,
            'is_active'    => $status !== 'draft',
            'order'        => ((int) Listing::max('order')) + 1,
        ]);

        $request->merge(['slug' => 'listing/' . $cleanSlug]);
        app(PageController::class)->update($request, $page);

        return redirect()
            ->route('admin.listings.edit', ['listing' => $listing->id, 'tab' => $request->input('active_tab', 'general')])
            ->with('success', 'Listing created successfully.');
    }

    public function edit(Listing $listing)
    {
        $page = $listing->page;
        if (!$page) {
            $page = Page::create([
                'title'        => $listing->title,
                'slug'         => 'listing/' . $listing->slug,
                'status'       => $listing->status ?? 'publish',
                'is_published' => $listing->is_active ?? true,
                'in_navbar'    => false,
                'navbar_order' => 0,
            ]);
            $listing->update(['page_id' => $page->id]);
        }

        $page->load(['sections' => fn($q) => $q->orderBy('order')]);
        $existingKeys = $page->sections->pluck('section_key')->all();
        $globalSections = PageBlueprintService::getGlobalSections();
        $added = false;

        foreach ($this->listingSectionKeys as $idx => $key) {
            $meta = $globalSections[$key] ?? ['name' => ucwords(str_replace('_', ' ', $key))];
            $secName = $key === 'highlights' ? 'Listing Highlights' : $meta['name'];
            if (!in_array($key, $existingKeys, true)) {
                PageSection::create([
                    'page_id'      => $page->id,
                    'section_key'  => $key,
                    'section_name' => $secName,
                    'order'        => $idx + 1,
                    'is_active'    => true,
                    'is_visible'   => true,
                    'content'      => $this->emptySectionContent($key),
                ]);
                $added = true;
            } elseif ($key === 'highlights') {
                $existingHl = $page->sections->firstWhere('section_key', 'highlights');
                if ($existingHl && $existingHl->section_name !== 'Listing Highlights') {
                    $existingHl->update(['section_name' => 'Listing Highlights']);
                }
            }
        }

        if ($added) {
            $page->load(['sections' => fn($q) => $q->orderBy('order')]);
        }

        $viewData = $this->sharedEditorData($page);
        $viewData['isListingEdit'] = true;
        $viewData['listingObj'] = $listing;

        return view('admin.pages.edit', $viewData);
    }

    public function update(Request $request, Listing $listing)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $page = $listing->page;
        if (!$page) {
            $page = Page::create([
                'title' => $request->input('title'),
                'slug'  => 'listing/' . $listing->slug,
            ]);
            $listing->update(['page_id' => $page->id]);
        }

        $rawSlug = trim((string) ($request->input('slug') ?: $request->input('title')));
        $rawSlug = preg_replace('#^listing/#i', '', ltrim($rawSlug, '/'));
        $cleanSlug = Str::slug($rawSlug) ?: $listing->slug;

        $baseSlug = $cleanSlug;
        $counter = 1;
        while (
            Listing::where('slug', $cleanSlug)->where('id', '!=', $listing->id)->exists()
            || Page::where('slug', 'listing/' . $cleanSlug)->where('id', '!=', $page->id)->exists()
        ) {
            $cleanSlug = $baseSlug . '-' . $counter++;
        }

        $status = $request->input('status', 'publish');
        if (!in_array($status, ['publish', 'draft', 'sold_out'], true)) {
            $status = 'publish';
        }

        $badges = $this->parseBadges($request->input('badges'));
        $communityId = $request->input('community_id') ?: null;
        $location = trim((string) $request->input('location', ''));
        if ($communityId && $location === '') {
            $comm = Community::with('city')->find($communityId);
            if ($comm) {
                $location = $comm->name . ($comm->city ? ', ' . $comm->city->name : '');
            }
        }

        $listing->update([
            'title'        => $request->input('title'),
            'slug'         => $cleanSlug,
            'description'  => trim((string) $request->input('description', '')) ?: null,
            'badges'       => $badges,
            'category'     => trim((string) $request->input('category', '')) ?: null,
            'price'        => $request->input('price'),
            'sq'           => $request->input('sq'),
            'community_id' => $communityId,
            'location'     => $location ?: null,
            'status'       => $status,
            'is_active'    => $status !== 'draft',
        ]);

        $request->merge(['slug' => 'listing/' . $cleanSlug]);
        app(PageController::class)->update($request, $page);

        return redirect()
            ->route('admin.listings.edit', ['listing' => $listing->id, 'tab' => $request->input('active_tab', 'general')])
            ->with('success', 'Listing updated successfully.');
    }

    public function destroy(Listing $listing)
    {
        $page = $listing->page;
        $listing->delete();
        if ($page) {
            $page->delete();
        }

        return redirect()->route('admin.listings.index')->with('success', 'Listing deleted successfully.');
    }

    private function parseBadges($raw): array
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($raw)) {
            return [];
        }
        return array_values(array_unique(array_filter(array_map(fn($v) => trim((string) $v), $raw))));
    }

    private function emptySectionContent(string $key): array
    {
        return match ($key) {
            'hero' => [
                'badge'        => '',
                'title'        => '',
                'subtitle'     => '',
                'bg_image'     => '',
                'bg_image_alt' => '',
            ],
            'gallery' => [
                'title'       => 'Property Gallery',
                'description' => '',
                'images'      => [],
            ],
            'highlights' => [
                'items' => [],
            ],
            'content' => [
                'html'          => '',
                'body'          => '',
                'short_content' => '',
                'long_content'  => '',
            ],
            'amenities' => [
                'title'    => '',
                'subtitle' => '',
                'items'    => [],
            ],
            'location' => [
                'title'      => 'Location & Connectivity',
                'subtitle'   => '',
                'categories' => [],
            ],
            'listing_cards' => [
                'heading'      => 'More Properties',
                'subtitle'     => 'READY PROPERTIES',
                'selected_ids' => [],
            ],
            'contact' => [
                'pretitle'      => "LET'S CONNECT",
                'heading'       => 'Invest in Your Future',
                'subtitle'      => 'Discover residential and commercial properties across Pakistan. Connect with our team to explore available properties that suit your needs.',
                'form_small'    => 'REQUEST',
                'form_large'    => 'A CALL BACK',
                'button_text'   => 'SUBMIT REQUEST',
            ],
            default => [],
        };
    }

    private function sharedEditorData(Page $page): array
    {
        $projectSlugs = Page::projectSlugs();
        $projectPages = Page::whereIn('slug', $projectSlugs)
            ->where('status', '!=', 'draft')
            ->where('is_published', true)
            ->orderBy('title', 'asc')
            ->get(['id', 'title', 'slug']);

        $linkedProject = null;
        $allProjects = Project::with('page')
            ->where('is_active', true)
            ->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))
            ->whereDoesntHave('page', fn($q) => $q->where('status', 'draft')->orWhere('is_published', false))
            ->orderBy('order', 'asc')
            ->get();

        $selectedProjectIds = [];

        $communities = Community::with('city')
            ->where('is_active', true)
            ->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))
            ->whereDoesntHave('page', fn($q) => $q->where('status', 'draft')->orWhere('is_published', false))
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $developers = Developer::where('is_active', true)
            ->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $allPlots = Plot::with(['page', 'community'])
            ->where('is_active', true)
            ->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $allListings = Listing::with(['page', 'community'])
            ->where('is_active', true)
            ->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return compact(
            'page',
            'projectPages',
            'linkedProject',
            'projectSlugs',
            'allProjects',
            'allPlots',
            'allListings',
            'selectedProjectIds',
            'communities',
            'developers'
        );
    }
}

