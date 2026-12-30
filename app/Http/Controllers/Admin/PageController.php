<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\PageBlueprintService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Display a centralized listing of all pages (Home, About Us, Contact Us, and all Project Detail Pages).
     */
    public function index(Request $request)
    {
        $projectSlugs = Page::projectSlugs();
        $projectPageIds = \App\Models\Project::whereNotNull('page_id')->pluck('page_id')->all();
        $cityPageIds = \App\Models\City::whereNotNull('page_id')->pluck('page_id')->all();
        $citySlugs = \App\Models\City::pluck('slug')->all();
        $commPageIds = \App\Models\Community::whereNotNull('page_id')->pluck('page_id')->all();
        $commSlugs = \App\Models\Community::pluck('slug')->all();
        $guidePageIds = \App\Models\Guide::whereNotNull('page_id')->pluck('page_id')->all();
        $guideSlugs = \App\Models\Guide::pluck('slug')->map(fn($s) => 'guide/' . ltrim($s, '/'))->all();
        $plotPageIds = \App\Models\Plot::whereNotNull('page_id')->pluck('page_id')->all();
        $plotSlugs = \App\Models\Plot::pluck('slug')->map(fn($s) => 'plot/' . ltrim($s, '/'))->all();
        $listingPageIds = \App\Models\Listing::whereNotNull('page_id')->pluck('page_id')->all();
        $listingSlugs = \App\Models\Listing::pluck('slug')->map(fn($s) => 'listing/' . ltrim($s, '/'))->all();

        $excludedIds = array_merge($projectPageIds, $cityPageIds, $commPageIds, $guidePageIds, $plotPageIds, $listingPageIds);
        $excludedSlugs = array_merge($projectSlugs, $citySlugs, $commSlugs, $guideSlugs, $plotSlugs, $listingSlugs, ['developers', '/developers']);

        $pages = Page::withCount('sections')
            ->orderBy('id', 'asc')
            ->get();

        $totalPagesCount = $pages->count();
        $generalCount = $pages->reject(fn($p) => in_array($p->slug, $excludedSlugs, true) || in_array($p->id, $excludedIds, true))->count();
        $projectsCount = $totalPagesCount - $generalCount;
        $globalSections = PageBlueprintService::getGlobalSections();
        $projectPages = Page::whereIn('slug', $projectSlugs)->where('status', '!=', 'draft')->where('is_published', true)->orderBy('title', 'asc')->get(['id', 'title', 'slug']);
        $allProjects = \App\Models\Project::with('page')->where('is_active', true)->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))->whereDoesntHave('page', fn($q) => $q->where('status', 'draft')->orWhere('is_published', false))->orderBy('order', 'asc')->get();

        return view('admin.pages.index', compact('pages', 'globalSections', 'generalCount', 'projectsCount', 'totalPagesCount', 'projectPages', 'projectSlugs', 'projectPageIds', 'cityPageIds', 'citySlugs', 'commPageIds', 'commSlugs', 'allProjects'));
    }

    /**
     * Redirect to the dedicated Property Cards manager.
     */
    public function projects(Request $request)
    {
        return redirect()->route('admin.projects.index');
    }

    /**
     * Store a newly created page with either Global Reusable Sections or Full Custom Page sections.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'slug'             => ['required', 'string', 'max:255', 'unique:pages,slug'],
            'page_type'        => ['nullable', 'string', 'in:global,custom'],
            'global_sections'  => ['nullable', 'array'],
            'in_navbar'        => ['nullable', 'boolean'],
            'is_published'     => ['nullable', 'boolean'],
            'status'           => ['nullable', 'string', 'in:publish,draft,sold_out'],
            'has_hero'         => ['nullable'],
            'hero_title'       => ['nullable', 'string', 'max:500'],
            'hero_subtitle'    => ['nullable', 'string', 'max:1000'],
            'hero_badge'       => ['nullable', 'string', 'max:255'],
            'hero_bg_image'       => ['nullable', 'string', 'max:500'],
            'hero_content'        => ['nullable', 'string'],
            'has_highlights'      => ['nullable'],
            'highlights_title'    => ['nullable', 'string', 'max:255'],
            'highlights_items'    => ['nullable', 'array'],
            'has_about'           => ['nullable'],
            'about_title'         => ['nullable', 'string', 'max:500'],
            'about_description'   => ['nullable', 'string'],
            'about_video_poster'  => ['nullable', 'string', 'max:500'],
            'about_video_src'     => ['nullable', 'string', 'max:1000'],
            'has_content'         => ['nullable'],
            'article_title'       => ['nullable', 'string', 'max:500'],
            'article_intro'       => ['nullable', 'string'],
            'article_summernote'  => ['nullable', 'string'],
            'article_appt_title'  => ['nullable', 'string', 'max:255'],
            'has_communities'      => ['nullable'],
            'communities_heading'  => ['nullable', 'string', 'max:255'],
            'communities_subtitle' => ['nullable', 'string', 'max:500'],
            'communities_items'    => ['nullable', 'array'],
            'has_faq'              => ['nullable'],
            'faq_heading'          => ['nullable', 'string', 'max:255'],
            'faq_subtitle'         => ['nullable', 'string', 'max:1000'],
            'faq_items'            => ['nullable', 'array'],
            'section_order'       => ['nullable'],
        ]);

        $rawSlug = trim($validated['slug']);
        $cleanSlug = ltrim($rawSlug, '/');
        if (empty($cleanSlug)) {
            $cleanSlug = Str::slug($validated['title']);
        } else {
            $cleanSlug = Str::slug($cleanSlug);
        }

        // Process Hero Background Image (File upload or URL)
        $heroBgImage = '/images/hero/slide-1.jpg';
        if ($request->hasFile('hero_image_file')) {
            $file = $request->file('hero_image_file');
            $uploadDir = public_path('images/uploads');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $safeName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $safeName);
            $heroBgImage = '/images/uploads/' . $safeName;
        } elseif ($request->filled('hero_bg_image')) {
            $heroBgImage = $request->input('hero_bg_image');
        }

        $status = $request->input('status', 'draft');
        if (!in_array($status, ['publish', 'draft', 'sold_out'])) {
            $status = 'draft';
        }
        $isPublished = ($status !== 'draft') && $request->boolean('is_published', false);

        // Create page
        $page = Page::create([
            'title'            => $validated['title'],
            'slug'             => $cleanSlug,
            'in_navbar'        => $request->boolean('in_navbar', false),
            'navbar_order'     => ((int) Page::max('navbar_order')) + 1,
            'status'           => $status,
            'is_published'     => $isPublished,
            'meta_title'       => $validated['title'] . ' | Saima Island Abu Dhabi',
            'meta_description' => 'Explore ' . $validated['title'] . ' on Saima Island, Abu Dhabi. Discover freehold residences, pricing, master plan, and world-class amenities.',
            'meta_keywords'    => $validated['title'] . ', Saima Island, Abu Dhabi villas',
            'og_image'         => $heroBgImage,
        ]);

        $pageType = $request->input('page_type', 'custom');
        if ($pageType === 'global') {
            $selectedKeys = $request->input('global_sections', []);
            if (empty($selectedKeys)) {
                $selectedKeys = ['hero', 'highlights', 'about', 'contact'];
            }
            if (!in_array('hero', $selectedKeys)) {
                array_unshift($selectedKeys, 'hero');
            }
            PageBlueprintService::attachSectionsToPage($page, $selectedKeys);
        } else {
            // Check if section_order was submitted (JSON string or array)
            $rawOrder = $request->input('section_order');
            $orderedKeys = [];
            if (!empty($rawOrder)) {
                if (is_string($rawOrder)) {
                    $decoded = json_decode($rawOrder, true);
                    if (is_array($decoded)) {
                        $orderedKeys = array_values(array_filter($decoded));
                    }
                } elseif (is_array($rawOrder)) {
                    $orderedKeys = array_values(array_filter($rawOrder));
                }
            }

            // Fallback if section_order was not passed
            if (empty($orderedKeys)) {
                if ($request->input('has_hero') == '1') {
                    $orderedKeys[] = 'hero';
                }
                if ($request->input('has_highlights') == '1') {
                    $orderedKeys[] = 'highlights';
                }
                if ($request->input('has_about') == '1') {
                    $orderedKeys[] = 'about';
                }
                if ($request->input('has_content') == '1' || $request->filled('article_intro') || $request->filled('article_summernote')) {
                    $orderedKeys[] = 'content';
                }
                if ($request->input('has_communities') == '1') {
                    $orderedKeys[] = 'communities';
                }
                if ($request->input('has_faq') == '1') {
                    $orderedKeys[] = 'faq';
                }
                if ($request->input('has_contact') == '1') {
                    $orderedKeys[] = 'contact';
                }
            }

            // If user added specific sections (hero, highlights, about, content, communities), attach only those
            if (!empty($orderedKeys)) {
                if ($request->filled('hero_content') && !in_array('content', $orderedKeys)) {
                    $orderedKeys[] = 'content';
                }

                $globalSections = PageBlueprintService::getGlobalSections();
                $orderNum = 1;
                foreach ($orderedKeys as $key) {
                    $name = $globalSections[$key]['name'] ?? ucwords(str_replace('_', ' ', $key));
                    $defaultContent = PageBlueprintService::getDefaultSectionContent($key, $page->title);

                    PageSection::create([
                        'page_id'      => $page->id,
                        'section_key'  => $key,
                        'section_name' => $name,
                        'order'        => $orderNum++,
                        'is_active'    => true,
                        'content'      => $defaultContent,
                    ]);
                }
            } else {
                // Full Custom Page with all standard sections
                $sectionKeys = PageBlueprintService::getCustomPageSectionKeys();
                PageBlueprintService::attachSectionsToPage($page, $sectionKeys);
            }
        }

        // Apply customized Hero Section & Summernote content if supplied
        $heroSection = $page->sections()->where('section_key', 'hero')->first();
        if ($heroSection) {
            $hContent = $heroSection->content ?? [];
            if ($request->filled('hero_title')) {
                $hContent['title'] = $request->input('hero_title');
                $heroCleanTitle = preg_replace('/\s+/', ' ', trim(strip_tags($request->input('hero_title'))));
                $hContent['bg_image_alt'] = $heroCleanTitle;
                $hContent['image_alt'] = $heroCleanTitle;
            }
            if ($request->filled('hero_subtitle')) {
                $hContent['subtitle'] = $request->input('hero_subtitle');
            }
            if ($request->filled('hero_badge')) {
                $hContent['badge'] = $request->input('hero_badge');
            }
            $hContent['bg_image'] = $heroBgImage;

            if ($request->filled('hero_content')) {
                $hContent['content'] = $request->input('hero_content');
                $hContent['description'] = $request->input('hero_content');
            }
            $heroSection->update(['content' => $hContent]);
        }

        // Apply customized Project Highlights section if present
        $hlSection = $page->sections()->where('section_key', 'highlights')->first();
        if ($hlSection) {
            $hlContent = $hlSection->content ?? [];
            if ($request->filled('highlights_title')) {
                $hlContent['title'] = $request->input('highlights_title');
            }
            $cleanItems = [];
            if ($request->has('highlights_items') && is_array($request->input('highlights_items'))) {
                foreach ($request->input('highlights_items') as $raw) {
                    $lbl = trim((string) ($raw['label'] ?? ''));
                    $val = trim((string) ($raw['value'] ?? ''));
                    if ($lbl !== '' && $val !== '') {
                        $cleanItems[] = [
                            'label' => $lbl,
                            'value' => $val,
                            'icon'  => trim((string) ($raw['icon'] ?? '')),
                        ];
                    }
                }
            }
            $hlContent['items'] = $cleanItems;
            $hlSection->update(['content' => $hlContent]);
        }

        // Apply customized About Community section if present
        $aboutSection = $page->sections()->where('section_key', 'about')->first();
        if ($aboutSection) {
            $aboutContent = $aboutSection->content ?? [];
            if ($request->filled('about_title')) {
                $aboutContent['title'] = $request->input('about_title');
            }
            if ($request->filled('about_description')) {
                $aboutContent['description'] = $request->input('about_description');
            }
            if ($request->filled('about_video_poster')) {
                $aboutContent['video_poster'] = $request->input('about_video_poster');
            }
            if ($request->filled('about_video_src')) {
                $aboutContent['video_src'] = $request->input('about_video_src');
            }
            $aboutSection->update(['content' => $aboutContent]);
        }

        // Apply customized Article / Content & Booking section if present
        $contentSection = $page->sections()->where('section_key', 'content')->first();
        if ($contentSection) {
            $cContent = $contentSection->content ?? [];
            if ($request->filled('article_title')) {
                $cContent['title'] = $request->input('article_title');
            }
            if ($request->filled('article_intro')) {
                $cContent['intro'] = $request->input('article_intro');
            }
            if ($request->filled('article_summernote')) {
                $cContent['html'] = $request->input('article_summernote');
                $cContent['body'] = $request->input('article_summernote');
                $page->update(['body' => $request->input('article_summernote')]);
            }
            if ($request->filled('article_appt_title')) {
                $cContent['appt_title'] = $request->input('article_appt_title');
            }
            $contentSection->update(['content' => $cContent]);
        }

        // Also save Summernote hero_content into content section & page body if supplied from legacy hero
        if ($request->filled('hero_content') && !$request->filled('article_summernote')) {
            $heroHtml = $request->input('hero_content');
            $page->update(['body' => $heroHtml]);

            if ($contentSection) {
                $cContent = $contentSection->content ?? [];
                $cContent['title'] = $cContent['title'] ?? $request->input('hero_title', $page->title);
                $cContent['body']  = $heroHtml;
                $cContent['html']  = $heroHtml;
                $contentSection->update(['content' => $cContent]);
            }
        }

        // Apply customized Communities / Project Cards section if present
        $commSection = $page->sections()->where('section_key', 'communities')->first();
        if ($commSection) {
            $commContent = $commSection->content ?? [];
            if ($request->filled('communities_heading')) {
                $commContent['heading'] = $request->input('communities_heading');
            }
            if ($request->filled('communities_subtitle')) {
                $commContent['subtitle'] = $request->input('communities_subtitle');
            }
            $allProjectIds = \App\Models\Project::pluck('id')->map(fn($id) => (int) $id)->all();
            $selectedIds = [];
            if ($request->has('selected_project_ids') && is_array($request->input('selected_project_ids'))) {
                $selectedIds = array_values(array_filter(array_map('intval', $request->input('selected_project_ids'))));
            }
            $commContent['selected_ids'] = $selectedIds;
            $commContent['project_ids'] = $selectedIds;
            $commContent['unselected_ids'] = array_values(array_diff($allProjectIds, $selectedIds));

            if (!empty($selectedIds)) {
                $commContent['items'] = $this->buildProjectCardItems($selectedIds);
            } elseif ($request->has('communities_items') && is_array($request->input('communities_items'))) {
                $cleanItems = [];
                foreach ($request->input('communities_items') as $idx => $raw) {
                    $itemName = trim($raw['name'] ?? '');
                    $itemHref = trim($raw['href'] ?? '');
                    if (!empty($itemName) || !empty($itemHref)) {
                        $img = trim($raw['image'] ?? '');

                        if ($request->hasFile("communities_items.{$idx}.image_file")) {
                            $file = $request->file("communities_items.{$idx}.image_file");
                            $uploadDir = public_path('images/uploads');
                            if (!file_exists($uploadDir)) {
                                mkdir($uploadDir, 0777, true);
                            }
                            $safeName = time() . "_{$idx}_" . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                            $file->move($uploadDir, $safeName);
                            $img = '/images/uploads/' . $safeName;
                        }

                        $cleanItems[] = [
                            'name'        => $itemName ?: 'Project ' . ($idx + 1),
                            'location'    => trim($raw['location'] ?? 'Hudayriyat Island, Abu Dhabi'),
                            'price'       => trim($raw['price'] ?? ''),
                            'delivery'    => trim($raw['delivery'] ?? ''),
                            'developer'   => trim($raw['developer'] ?? ''),
                            'paymentPlan' => trim($raw['paymentPlan'] ?? ($raw['payment_plan'] ?? '')),
                            'href'        => $itemHref ?: '#',
                            'image'       => $img,
                        ];
                    }
                }
                if (!empty($cleanItems)) {
                    $commContent['items'] = $cleanItems;
                }
            }
            $commSection->update(['content' => $commContent]);
        }

        // Apply customized FAQ section if present
        $faqSection = $page->sections()->where('section_key', 'faq')->first();
        if ($faqSection) {
            $faqContent = $faqSection->content ?? [];
            if ($request->filled('faq_heading')) {
                $faqContent['heading'] = $request->input('faq_heading');
                $faqContent['title'] = $request->input('faq_heading');
            }
            if ($request->filled('faq_subtitle')) {
                $faqContent['subtitle'] = $request->input('faq_subtitle');
                $faqContent['description'] = $request->input('faq_subtitle');
            }
            if ($request->has('faq_items') && is_array($request->input('faq_items'))) {
                $cleanFaqItems = [];
                foreach ($request->input('faq_items') as $idx => $raw) {
                    $q = trim($raw['q'] ?? ($raw['question'] ?? ''));
                    $a = trim($raw['a'] ?? ($raw['answer'] ?? ''));
                    if (!empty($q) || !empty($a)) {
                        $cleanFaqItems[] = [
                            'q'        => $q,
                            'a'        => $a,
                            'question' => $q,
                            'answer'   => $a,
                        ];
                    }
                }
                if (!empty($cleanFaqItems)) {
                    $faqContent['items'] = $cleanFaqItems;
                }
            }
            $faqSection->update(['content' => $faqContent]);
        }

        // Apply customized Contact section if present
        $contactSection = $page->sections()->where('section_key', 'contact')->first();
        if ($contactSection) {
            $cContent = $contactSection->content ?? [];
            if ($request->filled('contact_pretitle')) {
                $cContent['pretitle'] = $request->input('contact_pretitle');
            }
            if ($request->filled('contact_heading')) {
                $cContent['heading'] = $request->input('contact_heading');
                $cContent['title'] = $request->input('contact_heading');
            }
            if ($request->filled('contact_subtitle')) {
                $cContent['subtitle'] = $request->input('contact_subtitle');
                $cContent['description'] = $request->input('contact_subtitle');
            }
            if ($request->filled('contact_form_small')) {
                $cContent['form_small'] = $request->input('contact_form_small');
            }
            if ($request->filled('contact_form_large')) {
                $cContent['form_large'] = $request->input('contact_form_large');
            }
            if ($request->filled('contact_submit_button')) {
                $cContent['submit_button'] = $request->input('contact_submit_button');
                $cContent['button_text'] = $request->input('contact_submit_button');
            }
            if ($request->filled('contact_bg_image')) {
                $cContent['bg_image'] = $request->input('contact_bg_image');
            }
            $contactSection->update(['content' => $cContent]);
        }

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', "Page '{$page->title}' created successfully! All sections have been pre-populated with default values ready for editing.");
    }

    /**
     * Delete a created page (Home page is protected).
     */
    public function destroy(Page $page)
    {
        if ($page->slug === '/' || $page->slug === 'home') {
            return back()->with('error', 'The Home page cannot be deleted.');
        }

        $title = $page->title;
        $page->sections()->delete();
        $page->delete();

        return back()
            ->with('success', "Page '{$title}' and its sections were deleted successfully.");
    }

    /**
     * Show the form for editing the specified page with tabbed sections.
     */
    public function edit(Page $page)
    {
        $page->load(['sections' => fn($q) => $q->orderBy('order')]);

        if ($page->slug !== 'about-us' && $page->slug !== 'about_us') {
            // Ensure page has a 'content' section ready
            $contentSection = $page->sections->firstWhere('section_key', 'content');
            if (!$contentSection) {
                $overviewSection = $page->sections->firstWhere('section_key', 'overview');
                if ($overviewSection) {
                    $overviewSection->update([
                        'section_key' => 'content',
                        'section_name' => 'Content',
                    ]);
                }
            }
        }

        // Ensure all core sections exist for the page (missing ones start as inactive)
        $existingKeys = $page->sections->pluck('section_key')->all();
        $globalSections = \App\Services\PageBlueprintService::getGlobalSections();
        $coreKeys = ['hero', 'highlights', 'about', 'content', 'communities', 'faq', 'contact', 'floor_plan'];
        $hasMissing = false;
        foreach ($coreKeys as $cKey) {
            if (!in_array($cKey, $existingKeys, true)) {
                $defaultContent = \App\Services\PageBlueprintService::getDefaultSectionContent($cKey, $page->title);
                $name = $globalSections[$cKey]['name'] ?? ucwords(str_replace('_', ' ', $cKey));
                \App\Models\PageSection::create([
                    'page_id'      => $page->id,
                    'section_key'  => $cKey,
                    'section_name' => $name,
                    'order'        => 90 + (int) array_search($cKey, $coreKeys),
                    'is_active'    => false,
                    'content'      => $defaultContent,
                ]);
                $hasMissing = true;
            }
        }
        if ($hasMissing) {
            $page->load(['sections' => fn($q) => $q->orderBy('order')]);
        }

        $projectSlugs = Page::projectSlugs();
        $projectPages = Page::whereIn('slug', $projectSlugs)->where('status', '!=', 'draft')->where('is_published', true)->orderBy('title', 'asc')->get(['id', 'title', 'slug']);
        $linkedProject = \App\Models\Project::where('page_id', $page->id)->orWhere('slug', $page->slug)->first();

        $allProjects = \App\Models\Project::with('page')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->whereDoesntHave('page', function ($q) {
                $q->where('status', 'draft')->orWhere('is_published', false);
            })
            ->orderBy('order', 'asc')
            ->get();

        $commSection = $page->sections->firstWhere('section_key', 'communities') 
                    ?? $page->sections->firstWhere('section_key', 'projects');
        $commContent = $commSection ? ($commSection->content ?? []) : [];
        $unselectedProjectIds = array_values(array_unique(array_filter(array_map('intval', (array) ($commContent['unselected_ids'] ?? [])))));
        $isHomePage = ($page->slug === '/' || $page->slug === 'home');
        $isProjectsMainPage = ($page->slug === 'projects');

        // Guides Main Page: the card picker lists GUIDE cards; Plots Main Page: lists PLOT cards
        $isGuidesMainPage = ($page->slug === 'guides');
        $isPlotsMainPage = ($page->slug === 'plots');
        if ($isGuidesMainPage) {
            $allProjects = \App\Models\Guide::with('page.sections')
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', '!=', 'draft');
                })
                ->orderBy('id', 'desc')
                ->get();
        } elseif ($isPlotsMainPage) {
            $allProjects = \App\Models\Plot::with(['page.sections', 'community'])
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', '!=', 'draft');
                })
                ->orderBy('order', 'asc')
                ->orderBy('id', 'desc')
                ->get();
        }

        $allIds = $allProjects->pluck('id')->map(fn($id) => (int) $id)->all();

        if ($isHomePage || $isProjectsMainPage || $isGuidesMainPage || $isPlotsMainPage) {
            if (isset($commContent['selected_ids']) || isset($commContent['project_ids']) || isset($commContent['unselected_ids'])) {
                $rawSelected = (array) ($commContent['selected_ids'] ?? ($commContent['project_ids'] ?? []));
                $savedSelected = array_values(array_unique(array_filter(array_map('intval', $rawSelected))));
                $orderedExisting = array_values(array_intersect(
                    array_values(array_diff($savedSelected, $unselectedProjectIds)),
                    $allIds
                ));
                // Any newly created Project/Guide (not in selected_ids and not explicitly unselected) goes to Selected by default
                $newlyAddedIds = array_values(array_diff($allIds, $orderedExisting, $unselectedProjectIds));
                $selectedProjectIds = array_values(array_unique(array_merge($orderedExisting, $newlyAddedIds)));
            } else {
                $selectedProjectIds = $allIds;
            }
        } elseif (isset($commContent['selected_ids']) || isset($commContent['project_ids'])) {
            $rawSelected = (array) ($commContent['selected_ids'] ?? $commContent['project_ids']);
            $selectedProjectIds = array_values(array_unique(array_filter(array_map('intval', $rawSelected))));
        } else {
            // For dynamic / custom pages, all project cards remain unselected by default unless explicitly chosen by the user
            $selectedProjectIds = [];
        }

        $communities = \App\Models\Community::with('city')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->whereDoesntHave('page', function ($q) {
                $q->where('status', 'draft')->orWhere('is_published', false);
            })
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $developers = \App\Models\Developer::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $allListings = \App\Models\Listing::with(['page.sections', 'community'])
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.pages.edit', compact('page', 'projectPages', 'linkedProject', 'projectSlugs', 'allProjects', 'allListings', 'selectedProjectIds', 'communities', 'developers'));
    }

    /**
     * Update the page general information, SEO meta, and section contents.
     */
    /**
     * Build the rendered card items for the selected project IDs (empty selection => empty list).
     */
    /**
     * Build card items for a page's card picker. Guides main page uses Guide cards; all other pages use Project cards.
     */
    private function buildCardItemsForPage(Page $page, array $selectedIds): array
    {
        if ($page->slug === 'plots') {
            $items = [];
            foreach ($selectedIds as $pid) {
                $plot = \App\Models\Plot::with(['page.sections', 'community'])->find($pid);
                if (!$plot) {
                    continue;
                }
                $items[] = [
                    'id'       => $plot->id,
                    'name'     => $plot->title,
                    'location' => $plot->category ?: ($plot->location_label ?: 'Plot'),
                    'href'     => '/plot/' . ltrim((string) $plot->slug, '/'),
                    'image'    => $plot->image_url,
                ];
            }
            return $items;
        }

        if ($page->slug !== 'guides') {
            return $this->buildProjectCardItems($selectedIds);
        }

        $items = [];
        foreach ($selectedIds as $gid) {
            $guide = \App\Models\Guide::with('page.sections')->find($gid);
            if (!$guide) {
                continue;
            }
            $items[] = [
                'id'       => $guide->id,
                'name'     => $guide->title,
                'location' => $guide->category ?: 'Guide',
                'href'     => '/guide/' . ltrim((string) $guide->slug, '/'),
                'image'    => $guide->page?->sections?->firstWhere('section_key', 'hero')?->content['bg_image'] ?? '',
            ];
        }
        return $items;
    }

    private function buildProjectCardItems(array $selectedIds): array
    {
        $items = [];
        foreach ($selectedIds as $pid) {
            $proj = \App\Models\Project::with('page')->find($pid);
            if (!$proj) {
                continue;
            }
            $href = $proj->page ? ($proj->page->slug === '/' ? '/' : '/' . ltrim($proj->page->slug, '/')) : ($proj->slug ? '/' . ltrim($proj->slug, '/') : '#');
            $items[] = [
                'id'          => $proj->id,
                'name'        => $proj->title,
                'location'    => $proj->location ?: 'Saima Island',
                'price'       => $proj->price ?: '',
                'delivery'    => $proj->delivery_date ?: '',
                'developer'   => $proj->developer ?: 'Saima Group',
                'paymentPlan' => $proj->payment_plan ?: 'Flexible Payment Plan',
                'href'        => $href,
                'image'       => $proj->image ?: '',
            ];
        }
        return $items;
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'slug'             => ['required', 'string', 'max:255', 'unique:pages,slug,' . $page->id],
            'in_navbar'          => ['nullable', 'boolean'],
            'show_in_projects'   => ['nullable', 'boolean'],
            'show_in_commercial' => ['nullable', 'boolean'],
            'navbar_order'       => ['nullable', 'integer'],
            'is_published'       => ['nullable', 'boolean'],
            'status'             => ['nullable', 'string', 'in:publish,draft,sold_out'],
            'location'           => ['nullable', 'string', 'max:255'],
            'developer_id'       => ['nullable', 'exists:developers,id'],
            'community_id'       => ['nullable', 'exists:communities,id'],
            'latitude'           => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'          => ['nullable', 'numeric', 'between:-180,180'],
            'badges'             => ['nullable'],
            'card_image'         => ['nullable', 'string', 'max:500'],
            'meta_title'         => ['nullable', 'string', 'max:255'],
            'meta_description'   => ['nullable', 'string', 'max:2000'],
            'meta_keywords'      => ['nullable', 'string', 'max:1000'],
            'og_image'           => ['nullable', 'string', 'max:500'],
            'sections'           => ['nullable', 'array'],
        ]);

        $status = $request->input('status', $page->status ?? 'publish');
        if (!in_array($status, ['publish', 'draft', 'sold_out'])) {
            $status = 'publish';
        }
        $isPublished = $request->has('status') ? ($status !== 'draft') : $request->boolean('is_published');

        $showInProjects = $request->has('show_in_projects') ? $request->boolean('show_in_projects') : ($page->show_in_projects ?? true);
        $showInCommercial = $request->has('show_in_commercial') ? $request->boolean('show_in_commercial') : ($page->show_in_commercial ?? false);
        $inNavbar = ($showInProjects || $showInCommercial || $request->boolean('in_navbar'));

        $page->update([
            'title'              => $validated['title'],
            'slug'               => $validated['slug'],
            'in_navbar'          => $inNavbar,
            'show_in_projects'   => $showInProjects,
            'show_in_commercial' => $showInCommercial,
            'navbar_order'       => $validated['navbar_order'] ?? 0,
            'status'             => $status,
            'is_published'       => $isPublished,
            'meta_title'         => $validated['meta_title'] ?? null,
            'meta_description'   => $validated['meta_description'] ?? null,
            'meta_keywords'      => $validated['meta_keywords'] ?? null,
            'og_image'           => array_key_exists('og_image', $validated) ? $validated['og_image'] : $page->og_image,
        ]);

        // Sync linked project card if exists
        $linkedProject = \App\Models\Project::where('page_id', $page->id)->orWhere('slug', $page->slug)->first();
        if ($linkedProject) {
            $projectUpdates = [
                'title'              => $validated['title'],
                'slug'               => $validated['slug'],
                'status'             => $status,
                'is_active'          => $isPublished,
                'show_in_projects'   => $showInProjects,
                'show_in_commercial' => $showInCommercial,
            ];

            if ($request->has('location')) {
                $projectUpdates['location'] = $request->input('location');
            }

            if ($request->has('developer_id')) {
                $devId = $request->input('developer_id') ? (int) $request->input('developer_id') : null;
                $projectUpdates['developer_id'] = $devId;
                if ($devId) {
                    $devRecord = \App\Models\Developer::find($devId);
                    $projectUpdates['developer'] = $devRecord?->name;
                } else {
                    $projectUpdates['developer'] = null;
                }
            }

            if ($request->has('community_id')) {
                $commId = $request->input('community_id') ? (int) $request->input('community_id') : null;
                $projectUpdates['community_id'] = $commId;
                if ($commId) {
                    $commModel = \App\Models\Community::with('city')->find($commId);
                    if ($commModel) {
                        $projectUpdates['location'] = $commModel->name . ($commModel->city ? ', ' . $commModel->city->name : '');
                    }
                }
            } elseif ($request->filled('location')) {
                $locText = trim($request->input('location'));
                $matchedComm = \App\Models\Community::all()->first(function($c) use ($locText) {
                    return strcasecmp($c->name, $locText) === 0 
                        || str_starts_with(strtolower($locText), strtolower($c->name));
                });
                if ($matchedComm) {
                    $projectUpdates['community_id'] = $matchedComm->id;
                    $projectUpdates['location'] = $matchedComm->name . ($matchedComm->city ? ', ' . $matchedComm->city->name : '');
                }
            }

            if ($request->has('badges')) {
                $bInput = $request->input('badges');
                if (is_string($bInput)) {
                    $bInput = json_decode($bInput, true) ?: [];
                }
                $projectUpdates['badges'] = is_array($bInput) ? array_values(array_filter(array_map('trim', $bInput))) : [];
            }

            if ($request->has('category')) {
                $projectUpdates['category'] = trim((string) $request->input('category', '')) ?: null;
            }

            if ($request->has('latitude')) {
                $projectUpdates['latitude'] = $request->filled('latitude') ? (float) $request->input('latitude') : null;
            }
            if ($request->has('longitude')) {
                $projectUpdates['longitude'] = $request->filled('longitude') ? (float) $request->input('longitude') : null;
            }

            if ($request->hasFile('card_image_file')) {
                $file = $request->file('card_image_file');
                $uploadDir = public_path('images/projects');
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $safeName = time() . '_card_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $safeName);
                $projectUpdates['image'] = '/images/projects/' . $safeName;
            } elseif ($request->filled('card_image')) {
                $projectUpdates['image'] = $request->input('card_image');
            }

            $linkedProject->update($projectUpdates);
        }

        // Update Section Contents
        if (!empty($validated['sections'])) {
            foreach ($validated['sections'] as $secKey => $contentData) {
                if (!is_array($contentData)) {
                    continue;
                }

                $section = PageSection::firstOrNew([
                    'page_id' => $page->id,
                    'section_key' => $secKey,
                ]);

                if (!$section->exists) {
                    $section->section_name = ucwords(str_replace('_', ' ', $secKey));
                    $section->order = $page->sections()->count() + 1;
                    $section->is_active = true;
                }

                // If is_active is explicitly passed
                if (isset($contentData['is_active'])) {
                    $section->is_active = (bool) $contentData['is_active'];
                    unset($contentData['is_active']);
                }

                // If nested content key exists, unpack it
                if (isset($contentData['content']) && is_array($contentData['content'])) {
                    $contentData = array_merge($contentData, $contentData['content']);
                    unset($contentData['content']);
                }

                if ($secKey === 'content') {
                    foreach (['intro', 'html', 'body', 'long_content'] as $htmlField) {
                        if (isset($contentData[$htmlField]) && is_string($contentData[$htmlField])) {
                            $contentData[$htmlField] = preg_replace(
                                '#<(h[1-6])\b[^>]*>\s*(<(?:p|ul|ol|table|div|blockquote)\b[\s\S]*?</(?:p|ul|ol|table|div|blockquote)>)\s*</\1>#i',
                                '$2',
                                $contentData[$htmlField]
                            );
                        }
                    }
                }

                // Merge or update content array
                $currentContent = $section->content ?? [];

                // If repeater items are present or explicitly enabled for this section
                if (isset($contentData['_has_items']) || in_array($secKey, ['amenities', 'highlights', 'floor_plans', 'payment_methods'])) {
                    $rawItems = $contentData['items'] ?? [];
                    if (is_array($rawItems)) {
                        foreach ($rawItems as $rIdx => &$rItem) {
                            if (!is_array($rItem)) continue;
                            // Check for uploaded image file for this item/card
                            if ($request->hasFile("section_files.{$secKey}.items.{$rIdx}.image")) {
                                $f = $request->file("section_files.{$secKey}.items.{$rIdx}.image");
                                if ($f && $f->isValid()) {
                                    $uploadDir = public_path('uploads/pages');
                                    if (!file_exists($uploadDir)) {
                                        @mkdir($uploadDir, 0777, true);
                                    }
                                    $safeName = time() . "_{$secKey}_{$rIdx}_" . \Illuminate\Support\Str::slug(pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $f->getClientOriginalExtension();
                                    $f->move($uploadDir, $safeName);
                                    $rItem['image'] = '/uploads/pages/' . $safeName;
                                }
                            }
                            // Check for uploaded icon file for this item/card
                            if ($request->hasFile("section_files.{$secKey}.items.{$rIdx}.icon")) {
                                $f = $request->file("section_files.{$secKey}.items.{$rIdx}.icon");
                                if ($f && $f->isValid()) {
                                    $uploadDir = public_path('uploads/pages');
                                    if (!file_exists($uploadDir)) {
                                        @mkdir($uploadDir, 0777, true);
                                    }
                                    $safeName = time() . "_{$secKey}_{$rIdx}_" . \Illuminate\Support\Str::slug(pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $f->getClientOriginalExtension();
                                    $f->move($uploadDir, $safeName);
                                    $rItem['icon'] = '/uploads/pages/' . $safeName;
                                }
                            }
                            // Check for uploaded video file for this item/card
                            if ($request->hasFile("section_files.{$secKey}.items.{$rIdx}.video")) {
                                $f = $request->file("section_files.{$secKey}.items.{$rIdx}.video");
                                if ($f && $f->isValid()) {
                                    $uploadDir = public_path('uploads/pages');
                                    if (!file_exists($uploadDir)) {
                                        @mkdir($uploadDir, 0777, true);
                                    }
                                    $safeName = time() . "_{$secKey}_{$rIdx}_" . \Illuminate\Support\Str::slug(pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $f->getClientOriginalExtension();
                                    $f->move($uploadDir, $safeName);
                                    $rItem['video_url'] = '/uploads/pages/' . $safeName;
                                }
                            }
                            if ($secKey === 'highlights') {
                                $hlLbl = strtolower(trim((string) ($rItem['label'] ?? '')));
                                if (empty($hlLbl)) {
                                    $rItem['icon'] = '';
                                } elseif (str_contains($hlLbl, 'price')) {
                                    $rItem['value'] = trim((string) ($rItem['value'] ?? ''));
                                }
                            }
                            if ($secKey === 'amenities' && empty(trim((string)($rItem['name'] ?? '')))) {
                                $rItem['icon'] = '';
                            }
                        }
                        unset($rItem);
                    }
                    $currentContent['items'] = array_values(array_filter($rawItems, function ($item) use ($secKey) {
                        if (!is_array($item)) return false;
                        if ($secKey === 'amenities') {
                            return !empty(trim((string)($item['name'] ?? '')));
                        }
                        if ($secKey === 'highlights') {
                            return trim((string)($item['label'] ?? '')) !== '' && trim((string)($item['value'] ?? '')) !== '';
                        }
                        foreach ($item as $subVal) {
                            if (trim((string)$subVal) !== '') return true;
                        }
                        return false;
                    }));
                    unset($contentData['_has_items'], $contentData['items']);
                }

                if (isset($contentData['_has_locations'])) {
                    $rawLocs = $contentData['locations'] ?? [];
                    $currentContent['locations'] = array_values(array_filter($rawLocs, function ($loc) {
                        return is_array($loc) && (!empty(trim($loc['name'] ?? '')) || !empty(trim($loc['distance'] ?? '')));
                    }));
                    unset($contentData['_has_locations'], $contentData['locations']);
                }

                if (isset($contentData['_has_investment_highlights'])) {
                    $rawHl = $contentData['investment_highlights'] ?? [];
                    $currentContent['investment_highlights'] = array_values(array_filter($rawHl, function ($item) {
                        $txt = is_array($item) ? ($item['text'] ?? '') : $item;
                        return !empty(trim((string)$txt));
                    }));
                    unset($contentData['_has_investment_highlights'], $contentData['investment_highlights']);
                }

                if (isset($contentData['_has_financing_highlights'])) {
                    $rawFin = $contentData['financing_highlights'] ?? [];
                    $currentContent['financing_highlights'] = array_values(array_filter($rawFin, function ($item) {
                        $txt = is_array($item) ? ($item['text'] ?? '') : $item;
                        return !empty(trim((string)$txt));
                    }));
                    unset($contentData['_has_financing_highlights'], $contentData['financing_highlights']);
                }

                if (isset($contentData['_has_benefits'])) {
                    $rawBen = $contentData['benefits'] ?? [];
                    $currentContent['benefits'] = array_values(array_filter($rawBen, function ($item) {
                        $txt = is_array($item) ? ($item['text'] ?? '') : $item;
                        return !empty(trim((string)$txt));
                    }));
                    unset($contentData['_has_benefits'], $contentData['benefits']);
                }

                if (isset($contentData['_has_features'])) {
                    $rawFeat = $contentData['features'] ?? [];
                    $currentContent['features'] = array_values(array_filter($rawFeat, function ($item) {
                        if (!is_array($item)) return false;
                        foreach ($item as $subVal) {
                            if (!empty(trim((string)$subVal))) return true;
                        }
                        return false;
                    }));
                    unset($contentData['_has_features'], $contentData['features']);
                }

                // Handle specialized rich section formats
                if (isset($contentData['categories']) && is_array($contentData['categories'])) {
                    $cleanCategories = [];
                    foreach ($contentData['categories'] as $cItem) {
                        if (!is_array($cItem) || empty(trim($cItem['name'] ?? ''))) continue;
                        $catName = html_entity_decode(trim($cItem['name']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $rawSubItems = $cItem['items'] ?? [];
                        $cleanSubItems = [];
                        if (is_array($rawSubItems)) {
                            foreach ($rawSubItems as $sub) {
                                if (is_array($sub) && !empty(trim($sub['name'] ?? ''))) {
                                    $cleanSubItems[] = [
                                        'name' => html_entity_decode(trim($sub['name']), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                                        'time' => html_entity_decode(trim($sub['time'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                                    ];
                                }
                            }
                        }
                        $cleanCategories[] = [
                            'name' => $catName,
                            'items' => array_values($cleanSubItems),
                        ];
                    }
                    $currentContent['categories'] = array_values($cleanCategories);
                    unset($contentData['categories']);
                }

                if (isset($contentData['rows']) && is_array($contentData['rows'])) {
                    $cleanRows = [];
                    foreach ($contentData['rows'] as $r) {
                        if (is_array($r) && (!empty(trim($r['installment'] ?? '')) || !empty(trim($r['percentage'] ?? '')))) {
                            $cleanRows[] = [
                                'installment' => html_entity_decode(trim($r['installment'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                                'percentage'  => html_entity_decode(trim($r['percentage'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                                'milestone'   => html_entity_decode(trim($r['milestone'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                            ];
                        }
                    }
                    $currentContent['rows'] = array_values($cleanRows);
                    unset($contentData['rows']);
                }

                if (isset($contentData['plan_tabs'])) {
                    if (is_string($contentData['plan_tabs'])) {
                        $rawTabs = array_values(array_filter(array_map('trim', explode(',', $contentData['plan_tabs']))));
                    } elseif (is_array($contentData['plan_tabs'])) {
                        $rawTabs = array_values(array_filter(array_map('trim', $contentData['plan_tabs'])));
                    } else {
                        $rawTabs = [];
                    }
                    $currentContent['plan_tabs'] = array_values(array_filter($rawTabs, function($t) {
                        $cl = strtolower(trim($t));
                        return !str_contains($cl, 'without finance') && !str_contains($cl, 'with finance');
                    }));
                    unset($contentData['plan_tabs']);
                }

                if (isset($contentData['_has_images']) || (isset($contentData['images']) && is_array($contentData['images']))) {
                    $cleanImages = [];
                    if (isset($contentData['images']) && is_array($contentData['images'])) {
                        foreach ($contentData['images'] as $slotIdx => $img) {
                            if (is_array($img)) {
                                $cleanImages[$slotIdx] = [
                                    'src' => trim($img['src'] ?? ''),
                                    'category' => html_entity_decode(trim($img['category'] ?? 'Exterior'), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                                    'alt' => html_entity_decode(trim($img['alt'] ?? 'Project Photo'), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                                ];
                            }
                        }
                    }
                    $currentContent['images'] = $cleanImages;
                    unset($contentData['images'], $contentData['_has_images']);
                }

                if (isset($contentData['_has_breakdown'])) {
                    if (isset($contentData['breakdown']) && is_array($contentData['breakdown'])) {
                        $currentContent['breakdown'] = array_values(array_filter($contentData['breakdown'], function($bd) {
                            if (!is_array($bd)) return false;
                            return !empty(trim($bd['title'] ?? '')) || !empty(trim($bd['percentage'] ?? ''));
                        }));
                    } else {
                        $currentContent['breakdown'] = [];
                    }
                    // Clear legacy 'items' key on payment_plan so deleted stages never reappear from fallback
                    if ($secKey === 'payment_plan') {
                        $currentContent['items'] = [];
                    }
                    unset($contentData['breakdown'], $contentData['_has_breakdown']);
                }

                if (isset($contentData['_has_plan_images'])) {
                    if (!isset($contentData['plan_images']) || !is_array($contentData['plan_images'])) {
                        $currentContent['plan_images'] = [];
                        if ($secKey === 'payment_plan') {
                            $currentContent['images'] = [];
                        }
                    }
                    unset($contentData['_has_plan_images']);
                }

                foreach ($contentData as $k => $v) {
                    if ($k === 'items' && is_array($v)) {
                        $currentContent[$k] = array_values(array_filter($v, function ($item) {
                            if (!is_array($item)) return false;
                            foreach ($item as $subVal) {
                                if (!empty(trim((string)$subVal))) return true;
                            }
                            return false;
                        }));
                    } elseif ($k === 'locations' && is_array($v)) {
                        $currentContent[$k] = array_values(array_filter($v, function ($item) {
                            return is_array($item) && (!empty(trim($item['name'] ?? '')) || !empty(trim($item['distance'] ?? '')));
                        }));
                    } elseif ($k === 'plan_images' && is_array($v)) {
                        // Merge plan_images: preserve existing image paths, only update if new non-empty value provided
                        $existingPlanImages = $currentContent['plan_images'] ?? [];
                        $mergedPlanImages = is_array($existingPlanImages) ? $existingPlanImages : [];
                        foreach ($v as $piIdx => $piItem) {
                            $newSrc = '';
                            if (is_array($piItem)) {
                                $newSrc = trim($piItem['image'] ?? ($piItem['src'] ?? ($piItem['url'] ?? '')));
                            } elseif (is_string($piItem)) {
                                $newSrc = trim($piItem);
                            }
                            if (!empty($newSrc)) {
                                // New non-empty src provided from form text field
                                if (!isset($mergedPlanImages[$piIdx]) || !is_array($mergedPlanImages[$piIdx])) {
                                    $mergedPlanImages[$piIdx] = [];
                                }
                                $mergedPlanImages[$piIdx]['image'] = $newSrc;
                                $mergedPlanImages[$piIdx]['src'] = $newSrc;
                            } elseif (!isset($mergedPlanImages[$piIdx])) {
                                // New slot with no src yet — create empty placeholder (will be filled by file upload)
                                $mergedPlanImages[$piIdx] = ['image' => '', 'src' => ''];
                            }
                            // If existing slot has a valid image and new src is empty, keep existing (don't overwrite)
                        }
                        // Remove slots with no image (deleted cards)
                        $keptKeys = array_keys($v);
                        $mergedPlanImages = array_intersect_key($mergedPlanImages, array_flip($keptKeys));
                        // Filter out completely empty ones
                        $currentContent['plan_images'] = array_values(array_filter($mergedPlanImages, function($pi) {
                            $src = is_array($pi) ? ($pi['image'] ?? ($pi['src'] ?? '')) : (string)$pi;
                            return !empty(trim($src));
                        }));
                    } elseif ($k === 'breakdown' && is_array($v)) {
                        // Breakdown cards: filter empty items
                        $currentContent['breakdown'] = array_values(array_filter($v, function($bd) {
                            if (!is_array($bd)) return false;
                            return !empty(trim($bd['title'] ?? '')) || !empty(trim($bd['percentage'] ?? ''));
                        }));
                    } elseif (is_string($v)) {
                        $currentContent[$k] = html_entity_decode($v, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    } elseif ($v === null) {
                        $currentContent[$k] = '';
                    } else {
                        $currentContent[$k] = $v;
                    }
                }

                // Keep synced alias keys consistent when cleared in CMS
                if ($secKey === 'faq' && array_key_exists('heading', $contentData)) {
                    $currentContent['title'] = $currentContent['heading'] ?? '';
                }
                if ($secKey === 'contact' && array_key_exists('heading', $contentData)) {
                    $currentContent['title'] = $currentContent['heading'] ?? '';
                }

                if ($secKey === 'hero') {
                    $heroHeadingClean = isset($contentData['title']) ? preg_replace('/\s+/', ' ', trim(strip_tags((string)$contentData['title']))) : '';
                    $altVal = '';
                    if (isset($contentData['bg_image_alt'])) {
                        $altVal = html_entity_decode(trim($contentData['bg_image_alt']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    } elseif (isset($contentData['image_alt'])) {
                        $altVal = html_entity_decode(trim($contentData['image_alt']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    }
                    if (empty($altVal) && !empty($heroHeadingClean)) {
                        $altVal = $heroHeadingClean;
                    }
                    $currentContent['bg_image_alt'] = $altVal;
                    $currentContent['image_alt'] = $altVal;
                }

                if (isset($currentContent['html']) && is_string($currentContent['html'])) {
                    $currentContent['html'] = $this->ensureHeadingIds($currentContent['html']);
                }
                if (isset($currentContent['body']) && is_string($currentContent['body'])) {
                    $currentContent['body'] = $this->ensureHeadingIds($currentContent['body']);
                }

                if ($secKey === 'content' || $secKey === 'overview') {
                    $bodyVal = $currentContent['html'] ?? ($currentContent['body'] ?? null);
                    if ($bodyVal !== null) {
                        $cText = trim(str_replace(['&nbsp;', "\xc2\xa0"], ' ', strip_tags($bodyVal)));
                        if ($cText === '' && !preg_match('/<(img|iframe|video|svg)\b/i', $bodyVal)) {
                            $bodyVal = '';
                            $currentContent['html'] = '';
                            $currentContent['body'] = '';
                        }
                    }
                    if ($bodyVal !== null && \Illuminate\Support\Facades\Schema::hasColumn('pages', 'body')) {
                        $page->update(['body' => $bodyVal]);
                    }
                }

                // Check for uploaded files for this section (runs AFTER text fields so files always take precedence)
                $uploadedSectionFiles = $request->file('section_files.' . $secKey);
                if (!empty($uploadedSectionFiles) || $request->hasFile('section_files.' . $secKey)) {
                    $uploadDir = public_path('uploads/pages');
                    if (!file_exists($uploadDir)) {
                        @mkdir($uploadDir, 0777, true);
                    }

                    if (is_array($uploadedSectionFiles)) {
                        foreach ($uploadedSectionFiles as $fKey => $fVal) {
                            if (($fKey === 'images' || $fKey === 'plan_images') && is_array($fVal)) {
                                foreach ($fVal as $gIdx => $gFile) {
                                    $actualFile = is_array($gFile) ? ($gFile['file'] ?? ($gFile['image'] ?? null)) : $gFile;
                                    if ($actualFile instanceof \Illuminate\Http\UploadedFile && $actualFile->isValid()) {
                                        $ext = strtolower($actualFile->getClientOriginalExtension());
                                        if ($ext === '') {
                                            $mime = strtolower((string) $actualFile->getMimeType());
                                            if (str_contains($mime, 'webp')) $ext = 'webp';
                                            elseif (str_contains($mime, 'jpeg') || str_contains($mime, 'jpg')) $ext = 'jpg';
                                            elseif (str_contains($mime, 'png')) $ext = 'png';
                                        }
                                        if (in_array($ext, ['jpg', 'jpeg', 'webp', 'png', 'svg', 'avif', 'jfif'])) {
                                            $fileName = time() . '_' . uniqid() . '.' . $ext;
                                            $actualFile->move($uploadDir, $fileName);
                                            $filePath = '/uploads/pages/' . $fileName;
                                            if (!isset($currentContent[$fKey]) || !is_array($currentContent[$fKey])) {
                                                $currentContent[$fKey] = [];
                                            }
                                            if (!isset($currentContent[$fKey][$gIdx]) || !is_array($currentContent[$fKey][$gIdx])) {
                                                $currentContent[$fKey][$gIdx] = [];
                                            }
                                            $currentContent[$fKey][$gIdx]['image'] = $filePath;
                                            $currentContent[$fKey][$gIdx]['src'] = $filePath;
                                        }
                                    }
                                }
                            } elseif ($fKey === 'items' && is_array($fVal)) {
                                foreach ($fVal as $itemIdx => $itemFiles) {
                                    if (is_array($itemFiles)) {
                                        foreach ($itemFiles as $subKey => $uploadedFile) {
                                            if ($uploadedFile instanceof \Illuminate\Http\UploadedFile && $uploadedFile->isValid() && file_exists($uploadedFile->getPathname())) {
                                                $fileName = time() . "_{$secKey}_{$itemIdx}_" . \Illuminate\Support\Str::slug(pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $uploadedFile->getClientOriginalExtension();
                                                $uploadedFile->move($uploadDir, $fileName);
                                                if (isset($currentContent['items'][$itemIdx])) {
                                                    $currentContent['items'][$itemIdx][$subKey] = '/uploads/pages/' . $fileName;
                                                }
                                            }
                                        }
                                    }
                                }
                            } elseif ($fVal instanceof \Illuminate\Http\UploadedFile && $fVal->isValid()) {
                                $fileName = time() . '_' . uniqid() . '.' . $fVal->getClientOriginalExtension();
                                $fVal->move($uploadDir, $fileName);
                                $filePath = '/uploads/pages/' . $fileName;
                                $currentContent[$fKey] = $filePath;
                                if ($fKey === 'download_file') {
                                    $currentContent['download_url'] = $filePath;
                                }
                            }
                        }
                    }
                }

                if (isset($currentContent['images']) && is_array($currentContent['images'])) {
                    $filteredImages = array_values(array_filter($currentContent['images'], function ($im) {
                        return is_array($im) && !empty(trim($im['src'] ?? ''));
                    }));
                    $currentContent['images'] = array_slice($filteredImages, 0, 10);
                }

                // Re-index plan_images after all processing (file upload + text merge)
                if (isset($currentContent['plan_images']) && is_array($currentContent['plan_images'])) {
                    $currentContent['plan_images'] = array_values(array_filter($currentContent['plan_images'], function($pi) {
                        $src = is_array($pi) ? ($pi['image'] ?? ($pi['src'] ?? '')) : (string)$pi;
                        return !empty(trim($src));
                    }));
                }

                if ($secKey === 'highlights' && !empty($currentContent['items'])) {
                    foreach ($currentContent['items'] as $hItem) {
                        if (!empty($hItem['key'])) {
                            $currentContent[$hItem['key']] = $hItem['value'] ?? '';
                        }
                    }
                }

                if ($secKey === 'communities' || $secKey === 'projects') {
                    $hasDualPicker = $request->has('selected_project_ids') 
                                  || $request->has('unselected_project_ids') 
                                  || $request->has('dual_boxes_submitted')
                                  || isset($contentData['selected_ids']) 
                                  || isset($contentData['unselected_ids']);

                    if ($hasDualPicker) {
                        $rawSel = $request->input('selected_project_ids', $contentData['selected_ids'] ?? []);
                        $rawUnsel = $request->input('unselected_project_ids', $contentData['unselected_ids'] ?? []);

                        $cleanSelected = array_values(array_filter(array_map('intval', (array) $rawSel)));
                        $cleanUnselected = array_values(array_filter(array_map('intval', (array) $rawUnsel)));

                        // Crucial fix: Any project that is in selected MUST be removed from unselected!
                        $cleanUnselected = array_values(array_diff($cleanUnselected, $cleanSelected));

                        $currentContent['selected_ids'] = $cleanSelected;
                        $currentContent['project_ids'] = $cleanSelected;
                        $currentContent['unselected_ids'] = $cleanUnselected;
                        // Keep rendered cards in sync with the picker: empty selection => no cards at all
                        $currentContent['items'] = $this->buildCardItemsForPage($page, $cleanSelected);
                    } else {
                        // Dual picker was NOT submitted — preserve existing selected/unselected IDs from DB
                        // so that saving other sections (e.g. content) does NOT auto-reset project card selection.
                        $existingSection = $section->exists ? $section : null;
                        if ($existingSection && !empty($existingSection->content)) {
                            $existingContent = $existingSection->content;
                            if (isset($existingContent['selected_ids'])) {
                                $currentContent['selected_ids'] = $existingContent['selected_ids'];
                                $currentContent['project_ids']  = $existingContent['selected_ids'];
                            }
                            if (isset($existingContent['unselected_ids'])) {
                                $currentContent['unselected_ids'] = $existingContent['unselected_ids'];
                            }
                        }
                    }
                }

                if (in_array($secKey, ['plot_cards', 'listing_cards'], true)) {
                    $currentContent['heading']  = (string) ($contentData['heading'] ?? '');
                    $currentContent['subtitle'] = (string) ($contentData['subtitle'] ?? '');
                    $hasCardPicker = $request->has('plot_dual_boxes_submitted')
                                  || $request->has('listing_dual_boxes_submitted')
                                  || isset($contentData['dual_boxes_submitted'])
                                  || isset($contentData['selected_ids'])
                                  || isset($contentData['unselected_ids']);

                    if ($hasCardPicker) {
                        $rawSel   = $contentData['selected_ids'] ?? [];
                        $rawUnsel = $contentData['unselected_ids'] ?? [];
                        $cleanSelected   = array_values(array_filter(array_map('intval', (array) $rawSel)));
                        $cleanUnselected = array_values(array_diff(
                            array_values(array_filter(array_map('intval', (array) $rawUnsel))),
                            $cleanSelected
                        ));
                        $currentContent['dual_boxes_submitted'] = 1;
                        $currentContent['selected_ids']         = $cleanSelected;
                        $currentContent['unselected_ids']       = $cleanUnselected;
                    } else {
                        $existingSection = $section->exists ? $section : null;
                        $existingContent = ($existingSection && !empty($existingSection->content)) ? $existingSection->content : [];
                        if (!empty($existingContent['dual_boxes_submitted'])) {
                            $currentContent['dual_boxes_submitted'] = 1;
                        }
                        if (isset($existingContent['selected_ids'])) {
                            $currentContent['selected_ids'] = $existingContent['selected_ids'];
                        }
                        if (isset($existingContent['unselected_ids'])) {
                            $currentContent['unselected_ids'] = $existingContent['unselected_ids'];
                        }
                    }
                }

                $section->content = $currentContent;
                $section->save();
            }
        }

        // Auto-sync hero section bg_image to linked property card image
        if ($linkedProject) {
            $heroSec = $page->sections()->where('section_key', 'hero')->first();
            if ($heroSec && isset($heroSec->content['bg_image'])) {
                $linkedProject->update([
                    'image' => $heroSec->content['bg_image'] ?: null,
                ]);
            }
        }

        // Catch top-level selected/unselected project IDs if submitted outside sections array
        if ($request->has('selected_project_ids') || $request->has('unselected_project_ids') || $request->has('dual_boxes_submitted')) {
            $commSection = $page->sections()->whereIn('section_key', ['communities', 'projects'])->first();
            if ($commSection) {
                $cData = $commSection->content ?? [];
                $cleanSelected = array_values(array_filter(array_map('intval', (array) $request->input('selected_project_ids', []))));
                $cleanUnselected = array_values(array_filter(array_map('intval', (array) $request->input('unselected_project_ids', []))));
                
                // Crucial fix: Any project that is in selected MUST be removed from unselected!
                $cleanUnselected = array_values(array_diff($cleanUnselected, $cleanSelected));

                $cData['selected_ids'] = $cleanSelected;
                $cData['project_ids'] = $cleanSelected;
                $cData['unselected_ids'] = $cleanUnselected;
                $cData['items'] = $this->buildCardItemsForPage($page, $cleanSelected);
                $commSection->update(['content' => $cData]);
            }
        }

        // Update overall section order and active state if submitted
        if ($request->has('section_order') && is_array($request->input('section_order'))) {
            $submittedOrder = array_values(array_filter($request->input('section_order')));
            if (!empty($submittedOrder)) {
                $globalSections = \App\Services\PageBlueprintService::getGlobalSections();
                foreach ($submittedOrder as $index => $secKey) {
                    $secName = $globalSections[$secKey]['name'] ?? ucwords(str_replace('_', ' ', $secKey));
                    $page->sections()->updateOrCreate(
                        ['section_key' => $secKey],
                        [
                            'order' => $index + 1,
                            'is_active' => true,
                            'section_name' => $secName,
                        ]
                    );
                }
                $page->sections()->whereNotIn('section_key', $submittedOrder)->update(['is_active' => false]);
            }
        }

        // Per-section "Visible on site" toggles (default ON)
        if (is_array($request->input('section_visible'))) {
            foreach ($request->input('section_visible') as $secKey => $flag) {
                $sec = $page->sections()->where('section_key', $secKey)->first();
                if ($sec) {
                    $sec->is_visible = filter_var($flag, FILTER_VALIDATE_BOOLEAN);
                    $sec->save();
                }
            }
        }

        // Always refresh page updated_at so "Last Checked / Last updated" updates on every save
        $page->touch();

        $activeTab = $request->input('active_tab', 'general');

        if ($request->filled('from_project') || $request->input('context') === 'project' || request()->routeIs('admin.projects.*')) {
            $projectId = $request->input('project_id') ?: ($linkedProject?->id ?? \App\Models\Project::where('page_id', $page->id)->value('id'));
            if ($projectId) {
                return redirect()
                    ->route('admin.projects.edit', ['project' => $projectId, 'tab' => $activeTab])
                    ->with('success', "Project '{$page->title}' updated successfully. Changes are live!");
            }
        }

        return redirect()
            ->route('admin.pages.edit', ['page' => $page->id, 'tab' => $activeTab])
            ->with('success', "Page '{$page->title}' updated successfully. Changes are live!");
    }

    /**
     * Toggle a section's "Visible on site" flag instantly (AJAX).
     */
    public function toggleSectionVisibility(Request $request, Page $page, string $sectionKey)
    {
        $sec = $page->sections()->where('section_key', $sectionKey)->firstOrFail();
        $sec->is_visible = $request->boolean('visible');
        $sec->save();

        return response()->json(['success' => true, 'section' => $sectionKey, 'visible' => $sec->is_visible]);
    }

    /**
     * Reorder page sections via drag & drop.
     */
    public function reorderSections(Request $request, Page $page)
    {
        $request->validate([
            'order' => ['required', 'array'],
        ]);

        $submittedOrder = array_values(array_filter($request->input('order')));
        if (!empty($submittedOrder)) {
            $globalSections = \App\Services\PageBlueprintService::getGlobalSections();
            foreach ($submittedOrder as $index => $secKey) {
                $secName = $globalSections[$secKey]['name'] ?? ucwords(str_replace('_', ' ', $secKey));
                $page->sections()->updateOrCreate(
                    ['section_key' => $secKey],
                    [
                        'order' => $index + 1,
                        'is_active' => true,
                        'section_name' => $secName,
                    ]
                );
            }
            $page->sections()->whereNotIn('section_key', $submittedOrder)->update(['is_active' => false]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Page sections reordered successfully.',
            'order' => $submittedOrder,
        ]);
    }

    /**
     * Toggle the navbar visibility of a page.
     */
    public function toggleNavbar(Page $page)
    {
        $page->update(['in_navbar' => !$page->in_navbar]);

        return back()->with('success', "Navbar visibility for '{$page->title}' updated.");
    }

    /**
     * Toggle the published status of a page.
     */
    public function togglePublished(Page $page)
    {
        $page->is_published = !$page->is_published;
        $page->status = $page->is_published ? 'publish' : 'draft';
        $page->save();

        $linkedProject = \App\Models\Project::where('page_id', $page->id)->orWhere('slug', $page->slug)->first();
        if ($linkedProject) {
            $linkedProject->status = $page->status;
            $linkedProject->is_active = $page->is_published;
            $linkedProject->save();
        }

        return back()->with('success', "Publication status for '{$page->title}' updated.");
    }

    /**
     * Update the publication status (publish, draft, sold_out) of a page and linked project card.
     */
    public function updateStatus(Request $request, Page $page)
    {
        $status = $request->input('status', 'publish');
        if (!in_array($status, ['publish', 'draft', 'sold_out'])) {
            $status = 'publish';
        }

        $page->status = $status;
        $page->is_published = ($status !== 'draft');
        $page->save();

        $linkedProject = \App\Models\Project::where('page_id', $page->id)->orWhere('slug', $page->slug)->first();
        if ($linkedProject) {
            $linkedProject->status = $status;
            $linkedProject->is_active = ($status !== 'draft');
            $linkedProject->save();
        }

        $label = match($status) {
            'sold_out' => 'Sold out',
            'draft'    => 'Draft',
            default    => 'Publish',
        };

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status'  => $status,
                'label'   => $label,
                'message' => "Status updated to {$label}"
            ]);
        }

        return back()->with('success', "Page '{$page->title}' status updated to {$label}.");
    }

    /**
     * Automatically inject slug id attributes into all <h2> tags in HTML content
     * so Table of Contents anchors can accurately target and scroll to them.
     */
    /**
     * Clean HTML content to strip default/auto-injected IDs and classes,
     * ensuring only pure clean tags remain (e.g. <h2> instead of <h2 id="...">,
     * and <table> instead of <table class="table table-bordered">).
     */
    protected function ensureHeadingIds(string $html): string
    {
        if (empty(trim($html))) {
            return $html;
        }

        // Strip default table classes
        $html = preg_replace('/<table\s+class=["\'](?:table\s+table-bordered|table-bordered\s+table|table|table-bordered)["\']/i', '<table', $html);

        // Strip auto-generated id attributes from headings (h1 to h6)
        $html = preg_replace_callback('/<(h[1-6])([^>]*)>/i', function ($m) {
            $tag = $m[1];
            $attrs = $m[2];
            $attrs = preg_replace('/\s*\bid\s*=\s*["\'][^"\']*["\']/i', '', $attrs);
            $attrs = preg_replace('/\s*\bclass\s*=\s*["\']\s*["\']/i', '', $attrs);
            return '<' . $tag . $attrs . '>';
        }, $html);

        // Strip empty class="" or id=""
        $html = preg_replace('/\s*(?:class|id)\s*=\s*["\']\s*["\']/i', '', $html);

        return $html;
    }

    /**
     * Upload an image inserted via Content Section (Summernote WYSIWYG).
     */
    public function uploadContentImage(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif,svg', 'max:15360'],
        ]);

        $file = $request->file('image');
        $uploadDir = public_path('uploads/content');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $safeName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($uploadDir, $safeName);

        $url = '/uploads/content/' . $safeName;

        return response()->json([
            'success' => true,
            'url'     => $url,
            'full_url'=> asset($url),
        ]);
    }
}
