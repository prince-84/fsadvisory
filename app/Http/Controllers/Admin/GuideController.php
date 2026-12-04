<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Developer;
use App\Models\Guide;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Project;
use App\Services\PageBlueprintService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuideController extends Controller
{
    private array $guideSectionKeys = ['hero', 'content', 'communities', 'faq', 'contact'];

    public function index()
    {
        $guides = Guide::with('page')
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.guides.index', compact('guides'));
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

        foreach ($this->guideSectionKeys as $idx => $key) {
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
        $viewData['isGuideEdit'] = true;
        $viewData['guideObj'] = null;

        return view('admin.pages.edit', $viewData);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $rawSlug = trim((string) ($request->input('slug') ?: $request->input('title')));
        $rawSlug = preg_replace('#^guide/#i', '', ltrim($rawSlug, '/'));
        $cleanSlug = Str::slug($rawSlug) ?: ('guide-' . time());

        $baseSlug = $cleanSlug;
        $counter = 1;
        while (
            Guide::where('slug', $cleanSlug)->exists()
            || Page::where('slug', 'guide/' . $cleanSlug)->exists()
        ) {
            $cleanSlug = $baseSlug . '-' . $counter++;
        }

        $status = $request->input('status', 'draft');
        if (!in_array($status, ['publish', 'draft', 'sold_out'], true)) {
            $status = 'draft';
        }

        $page = Page::create([
            'title'              => $request->input('title'),
            'slug'               => 'guide/' . $cleanSlug,
            'in_navbar'          => false,
            'show_in_projects'   => false,
            'show_in_commercial' => false,
            'navbar_order'       => (int) ($request->input('navbar_order') ?? 0),
            'status'             => $status,
            'is_published'       => $status !== 'draft',
            'meta_title'         => $request->input('meta_title'),
            'meta_description'   => $request->input('meta_description'),
            'meta_keywords'      => $request->input('meta_keywords'),
            'og_image'           => $request->input('og_image'),
        ]);

        $globalSections = PageBlueprintService::getGlobalSections();
        foreach ($this->guideSectionKeys as $idx => $key) {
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

        $guide = Guide::create([
            'page_id'   => $page->id,
            'title'     => $request->input('title'),
            'slug'      => $cleanSlug,
            'category'  => $request->input('category'),
            'status'    => $status,
            'is_active' => $status !== 'draft',
            'order'     => ((int) Guide::max('order')) + 1,
        ]);

        $request->merge(['slug' => 'guide/' . $cleanSlug]);
        app(PageController::class)->update($request, $page);

        return redirect()
            ->route('admin.guides.edit', ['guide' => $guide->id, 'tab' => $request->input('active_tab', 'general')])
            ->with('success', 'Guide created successfully.');
    }

    public function edit(Guide $guide)
    {
        if (!$guide->page_id) {
            $page = Page::create([
                'title'              => $guide->title,
                'slug'               => 'guide/' . ltrim($guide->slug, '/'),
                'in_navbar'          => false,
                'show_in_projects'   => false,
                'show_in_commercial' => false,
                'status'             => $guide->status ?? 'publish',
                'is_published'       => $guide->is_active ?? true,
            ]);
            $guide->update(['page_id' => $page->id]);
        }

        $page = $guide->page ?: Page::findOrFail($guide->page_id);
        $page->load(['sections' => fn($q) => $q->orderBy('order')]);

        // Ensure guide sections exist and never include 'about'
        $existingKeys = $page->sections->pluck('section_key')->all();
        $globalSections = PageBlueprintService::getGlobalSections();
        $added = false;
        foreach ($this->guideSectionKeys as $idx => $key) {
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

        $page->setRelation(
            'sections',
            $page->sections->reject(fn($s) => $s->section_key === 'about')->values()
        );

        $viewData = $this->sharedEditorData($page);
        $viewData['isGuideEdit'] = true;
        $viewData['guideObj'] = $guide;

        return view('admin.pages.edit', $viewData);
    }

    public function update(Request $request, Guide $guide)
    {
        $page = $guide->page ?: Page::findOrFail($guide->page_id);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $rawSlug = trim((string) ($request->input('slug') ?: $request->input('title')));
        $rawSlug = preg_replace('#^guide/#i', '', ltrim($rawSlug, '/'));
        $cleanSlug = Str::slug($rawSlug) ?: $guide->slug;

        $request->validate([
            'slug' => [
                function ($attr, $val, $fail) use ($cleanSlug, $guide) {
                    if (Guide::where('slug', $cleanSlug)->where('id', '!=', $guide->id)->exists()) {
                        $fail('This guide slug is already in use.');
                    }
                },
            ],
        ]);

        $status = $request->input('status', $guide->status ?? 'publish');
        if (!in_array($status, ['publish', 'draft', 'sold_out'], true)) {
            $status = 'publish';
        }

        $guide->update([
            'title'     => $request->input('title'),
            'slug'      => $cleanSlug,
            'category'  => $request->input('category'),
            'status'    => $status,
            'is_active' => $status !== 'draft',
        ]);

        $request->merge(['slug' => 'guide/' . $cleanSlug]);
        app(PageController::class)->update($request, $page);

        return redirect()
            ->route('admin.guides.edit', ['guide' => $guide->id, 'tab' => $request->input('active_tab', 'general')])
            ->with('success', 'Guide updated successfully.');
    }

    public function destroy(Guide $guide)
    {
        $page = $guide->page;
        $guide->delete();
        if ($page) {
            $page->delete();
        }

        return redirect()->route('admin.guides.index')->with('success', 'Guide deleted successfully.');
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
            'content' => [
                'html'          => '',
                'body'          => '',
                'short_content' => '',
                'long_content'  => '',
            ],
            'communities' => [
                'heading'      => '',
                'subtitle'     => '',
                'selected_ids' => [],
                'items'        => [],
            ],
            'faq' => [
                'title'       => '',
                'description' => '',
                'items'       => [],
            ],
            'contact' => [
                'pretitle'    => '',
                'heading'     => '',
                'subtitle'    => '',
                'phone'       => '',
                'email'       => '',
                'button_text' => '',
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

        $commSection = $page->sections->firstWhere('section_key', 'communities')
            ?? $page->sections->firstWhere('section_key', 'projects');
        $commContent = $commSection ? ($commSection->content ?? []) : [];

        if (isset($commContent['selected_ids']) || isset($commContent['project_ids'])) {
            $rawSelected = (array) ($commContent['selected_ids'] ?? $commContent['project_ids']);
            $selectedProjectIds = array_values(array_unique(array_filter(array_map('intval', $rawSelected))));
        } else {
            $selectedProjectIds = [];
        }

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

        return compact(
            'page',
            'projectPages',
            'linkedProject',
            'projectSlugs',
            'allProjects',
            'selectedProjectIds',
            'communities',
            'developers'
        );
    }
}

