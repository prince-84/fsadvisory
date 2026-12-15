<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Developer;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Plot;
use App\Models\Project;
use App\Services\PageBlueprintService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlotController extends Controller
{
    private array $plotSectionKeys = ['hero', 'highlights', 'content', 'amenities', 'faq', 'plot_cards', 'contact'];

    public function index()
    {
        $plots = Plot::with(['page', 'community'])
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.plots.index', compact('plots'));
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

        foreach ($this->plotSectionKeys as $idx => $key) {
            $meta = $globalSections[$key] ?? ['name' => ucwords(str_replace('_', ' ', $key))];
            $sections->push(new PageSection([
                'section_key'  => $key,
                'section_name' => $meta['name'],
                'order'        => $idx + 1,
                'is_active'    => true,
                'is_visible'   => true,
                'content'      => $this->emptySectionContent($key),
            ]));
        }

        $page->setRelation('sections', $sections);

        $viewData = $this->sharedEditorData($page);
        $viewData['isPlotEdit'] = true;
        $viewData['plotObj'] = null;

        return view('admin.pages.edit', $viewData);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $rawSlug = trim((string) ($request->input('slug') ?: $request->input('title')));
        $rawSlug = preg_replace('#^plot/#i', '', ltrim($rawSlug, '/'));
        $cleanSlug = Str::slug($rawSlug) ?: ('plot-' . time());

        $baseSlug = $cleanSlug;
        $counter = 1;
        while (
            Plot::where('slug', $cleanSlug)->exists()
            || Page::where('slug', 'plot/' . $cleanSlug)->exists()
        ) {
            $cleanSlug = $baseSlug . '-' . $counter++;
        }

        $status = $request->input('status', 'publish');
        if (!in_array($status, ['publish', 'draft', 'sold_out'], true)) {
            $status = 'publish';
        }

        $page = Page::create([
            'title'              => $request->input('title'),
            'slug'               => 'plot/' . $cleanSlug,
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
        foreach ($this->plotSectionKeys as $idx => $key) {
            $meta = $globalSections[$key] ?? ['name' => ucwords(str_replace('_', ' ', $key))];
            PageSection::create([
                'page_id'      => $page->id,
                'section_key'  => $key,
                'section_name' => $meta['name'],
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
            $location = Community::find($communityId)?->name ?? '';
        }

        $plot = Plot::create([
            'page_id'      => $page->id,
            'title'        => $request->input('title'),
            'slug'         => $cleanSlug,
            'category'     => $request->input('category'),
            'badges'       => $badges,
            'price'        => $request->input('price'),
            'sq'           => $request->input('sq'),
            'community_id' => $communityId,
            'location'     => $location ?: null,
            'status'       => $status,
            'is_active'    => $status !== 'draft',
            'order'        => ((int) Plot::max('order')) + 1,
        ]);

        $request->merge(['slug' => 'plot/' . $cleanSlug]);
        app(PageController::class)->update($request, $page);

        return redirect()
            ->route('admin.plots.edit', ['plot' => $plot->id, 'tab' => $request->input('active_tab', 'general')])
            ->with('success', 'Plot created successfully.');
    }

    public function edit(Plot $plot)
    {
        if (!$plot->page_id) {
            $page = Page::create([
                'title'              => $plot->title,
                'slug'               => 'plot/' . ltrim($plot->slug, '/'),
                'in_navbar'          => false,
                'show_in_projects'   => false,
                'show_in_commercial' => false,
                'status'             => $plot->status ?? 'publish',
                'is_published'       => $plot->is_active ?? true,
            ]);
            $plot->update(['page_id' => $page->id]);
        }

        $page = $plot->page ?: Page::findOrFail($plot->page_id);
        $page->load(['sections' => fn($q) => $q->orderBy('order')]);

        $existingKeys = $page->sections->pluck('section_key')->all();
        $globalSections = PageBlueprintService::getGlobalSections();
        $added = false;
        foreach ($this->plotSectionKeys as $idx => $key) {
            if (!in_array($key, $existingKeys, true)) {
                $meta = $globalSections[$key] ?? ['name' => ucwords(str_replace('_', ' ', $key))];
                PageSection::create([
                    'page_id'      => $page->id,
                    'section_key'  => $key,
                    'section_name' => $meta['name'],
                    'order'        => $idx + 1,
                    'is_active'    => true,
                    'is_visible'   => true,
                    'content'      => $this->emptySectionContent($key),
                ]);
                $added = true;
            }
        }
        if ($added) {
            $page->load(['sections' => fn($q) => $q->orderBy('order')]);
        }

        $viewData = $this->sharedEditorData($page);
        $viewData['isPlotEdit'] = true;
        $viewData['plotObj'] = $plot;

        return view('admin.pages.edit', $viewData);
    }

    public function update(Request $request, Plot $plot)
    {
        $page = $plot->page ?: Page::findOrFail($plot->page_id);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $rawSlug = trim((string) ($request->input('slug') ?: $request->input('title')));
        $rawSlug = preg_replace('#^plot/#i', '', ltrim($rawSlug, '/'));
        $cleanSlug = Str::slug($rawSlug) ?: $plot->slug;

        $request->validate([
            'slug' => [
                function ($attr, $val, $fail) use ($cleanSlug, $plot) {
                    if (Plot::where('slug', $cleanSlug)->where('id', '!=', $plot->id)->exists()) {
                        $fail('This plot slug is already in use.');
                    }
                },
            ],
        ]);

        $status = $request->input('status', $plot->status ?? 'publish');
        if (!in_array($status, ['publish', 'draft', 'sold_out'], true)) {
            $status = 'publish';
        }

        $badges = $this->parseBadges($request->input('badges'));
        $communityId = $request->input('community_id') ?: null;
        $location = trim((string) $request->input('location', ''));
        if ($communityId && $location === '') {
            $location = Community::find($communityId)?->name ?? '';
        }

        $plot->update([
            'title'        => $request->input('title'),
            'slug'         => $cleanSlug,
            'category'     => $request->input('category'),
            'badges'       => $badges,
            'price'        => $request->input('price'),
            'sq'           => $request->input('sq'),
            'community_id' => $communityId,
            'location'     => $location ?: null,
            'status'       => $status,
            'is_active'    => $status !== 'draft',
        ]);

        $request->merge(['slug' => 'plot/' . $cleanSlug]);
        app(PageController::class)->update($request, $page);

        return redirect()
            ->route('admin.plots.edit', ['plot' => $plot->id, 'tab' => $request->input('active_tab', 'general')])
            ->with('success', 'Plot updated successfully.');
    }

    public function destroy(Plot $plot)
    {
        $page = $plot->page;
        $plot->delete();
        if ($page) {
            $page->delete();
        }

        return redirect()->route('admin.plots.index')->with('success', 'Plot deleted successfully.');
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
            'plot_cards' => [
                'heading'      => '',
                'subtitle'     => '',
                'selected_ids' => [],
            ],
            'faq' => [
                'title'       => '',
                'description' => '',
                'items'       => [],
            ],
            'contact' => [
                'pretitle'      => "LET'S CONNECT",
                'heading'       => 'Invest in Your Future',
                'subtitle'      => 'Discover residential and commercial properties across Pakistan. Connect with our team to explore available properties that suit your needs.',
                'form_small'    => 'REQUEST',
                'form_large'    => 'A CALL BACK',
                'submit_button' => 'REQUEST NOW',
                'bg_image'      => '/images/form image.webp',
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

        return compact(
            'page',
            'projectPages',
            'linkedProject',
            'projectSlugs',
            'allProjects',
            'allPlots',
            'selectedProjectIds',
            'communities',
            'developers'
        );
    }
}

