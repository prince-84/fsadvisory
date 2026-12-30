<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Page;
use App\Services\PageBlueprintService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display a listing of all Property Cards.
     */
    public function index(Request $request)
    {
        $projects = Project::with(['page.sections'])
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $pages = Page::where('status', '!=', 'draft')->where('is_published', true)->orderBy('title', 'asc')->get(['id', 'title', 'slug']);
        $totalProjects = $projects->count();
        $activeProjects = $projects->where('is_active', true)->count();

        $communities = \App\Models\Community::with('city')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->whereDoesntHave('page', function ($q) {
                $q->where('status', 'draft')->orWhere('is_published', false);
            })
            ->orderBy('name', 'asc')
            ->get();

        $developers = \App\Models\Developer::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.projects.index', compact('projects', 'pages', 'totalProjects', 'activeProjects', 'communities', 'developers'));
    }

    /**
     * Store a newly created Property Card and its linked Detail Page.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'slug'          => ['nullable', 'string', 'max:255'],
            'page_id'       => ['nullable', 'exists:pages,id'],
            'headline'      => ['nullable', 'string', 'max:500'],
            'location'      => ['nullable', 'string', 'max:255'],
            'price'         => ['nullable', 'string', 'max:255'],
            'delivery_date' => ['nullable', 'string', 'max:255'],
            'developer_id'  => ['nullable', 'exists:developers,id'],
            'developer'     => ['nullable', 'string', 'max:255'],
            'community_id'  => ['nullable', 'exists:communities,id'],
            'latitude'      => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'     => ['nullable', 'numeric', 'between:-180,180'],
            'payment_plan'  => ['nullable', 'string', 'max:255'],
            'image'         => ['nullable', 'string', 'max:500'],
            'image_file'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,avif', 'max:5120'],
            'badges'             => ['nullable'],
            'is_active'          => ['nullable', 'boolean'],
            'status'             => ['nullable', 'string', 'in:publish,draft,sold_out'],
            'show_in_projects'   => ['nullable', 'boolean'],
            'show_in_commercial' => ['nullable', 'boolean'],
        ]);

        $status = $request->input('status', 'draft');
        if (!in_array($status, ['publish', 'draft', 'sold_out'])) {
            $status = 'draft';
        }
        $isActive = ($status !== 'draft');

        $showInProjects = $request->boolean('show_in_projects');
        $showInCommercial = $request->boolean('show_in_commercial');
        if (!$request->has('show_in_projects') && !$request->has('show_in_commercial')) {
            $showInProjects = true;
        }

        $title = trim($validated['title']);
        $rawSlug = trim($request->input('slug') ?: $title);
        $slug = Str::slug($rawSlug);

        // Primary property image is Hero Section background image
        $heroBgImage = null;
        if ($request->hasFile('section_files.hero.bg_image')) {
            $file = $request->file('section_files.hero.bg_image');
            $filename = time() . '_hero_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/projects'), $filename);
            $heroBgImage = '/images/projects/' . $filename;
        } elseif ($request->filled('sections.hero.bg_image')) {
            $heroBgImage = trim($request->input('sections.hero.bg_image'));
        } elseif ($request->hasFile('image_file')) { // backward compatibility
            $file = $request->file('image_file');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/projects'), $filename);
            $heroBgImage = '/images/projects/' . $filename;
        } elseif ($request->filled('image')) {
            $heroBgImage = trim($request->input('image'));
        }

        // Property Card image is always whatever was set for Hero
        $cardImage = $heroBgImage ?: null;

        // 1. Determine or Create Linked Detail Page
        $pageId = $request->input('page_id');
        $page = null;
        if (!empty($pageId)) {
            $page = Page::find($pageId);
        }

        // If no existing page selected, create a new Detail Page
        if (!$page) {
            $uniqueSlug = $slug;
            $count = 1;
            while (Page::where('slug', $uniqueSlug)->exists()) {
                $uniqueSlug = $slug . '-' . $count;
                $count++;
            }

            $page = Page::create([
                'title'              => $title,
                'slug'               => $uniqueSlug,
                'in_navbar'          => ($showInProjects || $showInCommercial),
                'show_in_projects'   => $showInProjects,
                'show_in_commercial' => $showInCommercial,
                'navbar_order'       => (int) ($request->input('navbar_order') ?: (((int) Page::max('navbar_order')) + 1)),
                'status'             => $status,
                'is_published'       => ($status !== 'draft') && $request->boolean('is_published', false),
                'meta_title'         => $request->input('meta_title') ?: ($title . ' | Luxury Properties'),
                'meta_description'   => $request->input('meta_description') ?: ("Explore {$title}. Discover luxury residences, pricing, master plan, and world-class amenities."),
                'meta_keywords'      => $request->input('meta_keywords') ?: ("{$title}, luxury villas, properties"),
                'og_image'           => $heroBgImage,
            ]);

            // Attach standard sections
            $sectionKeys = PageBlueprintService::getCustomPageSectionKeys();
            PageBlueprintService::attachSectionsToPage($page, $sectionKeys);

            // Populate / override sections from submitted form
            $submittedSections = $request->input('sections', []);

            // 1. Hero
            $heroSec = $page->sections()->where('section_key', 'hero')->first();
            if ($heroSec) {
                $hContent = $heroSec->content ?? [];
                $hContent['bg_image'] = $heroBgImage ?: '';
                $hContent['bg_image_alt'] = $request->input('sections.hero.bg_image_alt') ?: '';
                $hContent['badge'] = $request->input('sections.hero.badge') ?: '';
                $hContent['title'] = $request->input('sections.hero.title') ?: $title;
                
                // Headline automatically updates the inner page hero section subtitle
                $headline = trim($request->input('headline') ?? '');
                if (!empty($headline)) {
                    $hContent['subtitle'] = $headline;
                } elseif ($request->filled('sections.hero.subtitle')) {
                    $hContent['subtitle'] = $request->input('sections.hero.subtitle');
                } else {
                    $hContent['subtitle'] = '';
                }

                $heroSec->update(['content' => $hContent]);
            }

            // 2. Highlights
            $hlSec = $page->sections()->where('section_key', 'highlights')->first();
            if ($hlSec) {
                $hlContent = $hlSec->content ?? [];
                if (isset($submittedSections['highlights']['_has_items']) || isset($submittedSections['highlights']['items'])) {
                    $rawHl = (array)($submittedSections['highlights']['items'] ?? []);
                    $cleanHl = [];
                    foreach ($rawHl as $hlItem) {
                        if (!is_array($hlItem)) continue;
                        $lbl = trim((string)($hlItem['label'] ?? ''));
                        $val = trim((string)($hlItem['value'] ?? ''));
                        if ($lbl === '' || $val === '') continue;
                        $cleanHl[] = $hlItem;
                    }
                    $hlContent['items'] = $cleanHl;
                }
                $hlSec->update(['content' => $hlContent]);
            }

            // 3. About
            $aboutSec = $page->sections()->where('section_key', 'about')->first();
            if ($aboutSec) {
                $aContent = $aboutSec->content ?? [];
                if (!empty($submittedSections['about']['title'])) $aContent['title'] = $submittedSections['about']['title'];
                if (!empty($submittedSections['about']['description'])) $aContent['description'] = $submittedSections['about']['description'];
                if (!empty($submittedSections['about']['video_url'])) $aContent['video_url'] = $submittedSections['about']['video_url'];
                if (!empty($submittedSections['about']['video_poster'])) $aContent['video_poster'] = $submittedSections['about']['video_poster'];
                if ($request->hasFile('section_files.about.video_poster')) {
                    $file = $request->file('section_files.about.video_poster');
                    $safeName = time() . '_poster_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('images/projects'), $safeName);
                    $aContent['video_poster'] = '/images/projects/' . $safeName;
                }
                $aboutSec->update(['content' => $aContent]);
            }

            // 4. Content
            $contentSec = $page->sections()->where('section_key', 'content')->first();
            if ($contentSec) {
                $cContent = $contentSec->content ?? [];
                $rawHtml = $submittedSections['content']['html'] ?? '';
                $cleanText = trim(str_replace(['&nbsp;', "\xc2\xa0"], ' ', strip_tags($rawHtml)));
                $hasRealContent = ($cleanText !== '' || preg_match('/<(img|iframe|video|svg)\b/i', $rawHtml));
                $finalHtml = $hasRealContent ? $rawHtml : '';

                $cContent['html'] = $finalHtml;
                $cContent['body'] = $finalHtml;
                $page->update(['body' => $finalHtml]);
                $contentSec->update(['content' => $cContent]);
            }

            // 5. Amenities
            $amenitiesSec = $page->sections()->where('section_key', 'amenities')->first();
            if ($amenitiesSec) {
                $amContent = $amenitiesSec->content ?? [];
                if (isset($submittedSections['amenities']['title'])) $amContent['title'] = $submittedSections['amenities']['title'];
                if (isset($submittedSections['amenities']['subtitle'])) $amContent['subtitle'] = $submittedSections['amenities']['subtitle'];
                if (isset($submittedSections['amenities']['_has_items']) || isset($submittedSections['amenities']['items'])) {
                    $rawAm = (array)($submittedSections['amenities']['items'] ?? []);
                    $amContent['items'] = array_values(array_filter($rawAm, fn($item) => is_array($item) && !empty(trim($item['name'] ?? ''))));
                }
                $amenitiesSec->update(['content' => $amContent]);
            }

            // 6. Gallery
            $galSec = $page->sections()->where('section_key', 'gallery')->first();
            if ($galSec) {
                $gContent = $galSec->content ?? [];
                if (isset($submittedSections['gallery']['title'])) {
                    $gContent['title'] = $submittedSections['gallery']['title'];
                }

                $galleryImages = [];
                $rawGalleryImages = (array) ($submittedSections['gallery']['images'] ?? []);
                $uploadedGalleryFiles = $request->file('section_files.gallery.images', []);

                $uploadDir = public_path('uploads/pages');
                if (!file_exists($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }

                $allKeys = array_unique(array_merge(array_keys($rawGalleryImages), array_keys((array) $uploadedGalleryFiles)));
                foreach ($allKeys as $gIdx) {
                    if (count($galleryImages) >= 10) {
                        break;
                    }
                    $imgItem = is_array($rawGalleryImages[$gIdx] ?? null) ? $rawGalleryImages[$gIdx] : [];
                    $src = trim((string) ($imgItem['src'] ?? ''));
                    $alt = trim((string) ($imgItem['alt'] ?? 'Project Photo')) ?: 'Project Photo';
                    $category = trim((string) ($imgItem['category'] ?? 'Exterior')) ?: 'Exterior';

                    $fileEntry = $uploadedGalleryFiles[$gIdx] ?? null;
                    $actualFile = is_array($fileEntry) ? ($fileEntry['file'] ?? null) : $fileEntry;
                    if ($actualFile instanceof \Illuminate\Http\UploadedFile && $actualFile->isValid()) {
                        $ext = strtolower($actualFile->getClientOriginalExtension());
                        if (in_array($ext, ['jpg', 'jpeg', 'webp', 'png', 'avif'], true) && $actualFile->getSize() <= 2097152) {
                            $fileName = time() . '_' . uniqid() . '.' . $ext;
                            $actualFile->move($uploadDir, $fileName);
                            $src = '/uploads/pages/' . $fileName;
                        }
                    }

                    if (!empty($src)) {
                        $galleryImages[] = [
                            'src' => $src,
                            'alt' => $alt,
                            'category' => $category,
                        ];
                    }
                }

                $gContent['images'] = array_slice($galleryImages, 0, 10);
                $galSec->update(['content' => $gContent]);
            }

            // 7. Payment Plan
            $ppSec = $page->sections()->where('section_key', 'payment_plan')->first();
            if ($ppSec) {
                $ppContent = $ppSec->content ?? [];
                if (!empty($submittedSections['payment_plan']['title'])) $ppContent['title'] = $submittedSections['payment_plan']['title'];
                if (!empty($submittedSections['payment_plan']['description'])) $ppContent['description'] = $submittedSections['payment_plan']['description'];
                if (!empty($submittedSections['payment_plan']['down_payment'])) $ppContent['down_payment'] = $submittedSections['payment_plan']['down_payment'];
                if (!empty($submittedSections['payment_plan']['during_construction'])) $ppContent['during_construction'] = $submittedSections['payment_plan']['during_construction'];
                if (!empty($submittedSections['payment_plan']['on_handover'])) $ppContent['on_handover'] = $submittedSections['payment_plan']['on_handover'];
                if (!empty($submittedSections['payment_plan']['items']) && is_array($submittedSections['payment_plan']['items'])) {
                    $ppContent['items'] = array_values(array_filter($submittedSections['payment_plan']['items'], fn($item) => !empty(trim($item['milestone'] ?? ''))));
                }
                $ppSec->update(['content' => $ppContent]);
            }

            // 7b. Floor Plan
            $fpSec = $page->sections()->where('section_key', 'floor_plan')->first();
            if ($fpSec) {
                $fpContent = $fpSec->content ?? [];
                if (!empty($submittedSections['floor_plan']['title'])) $fpContent['title'] = $submittedSections['floor_plan']['title'];
                if (!empty($submittedSections['floor_plan']['description'])) $fpContent['description'] = $submittedSections['floor_plan']['description'];
                $fpSec->update(['content' => $fpContent]);
            }

            // 8. FAQ
            $faqSec = $page->sections()->where('section_key', 'faq')->first();
            if ($faqSec) {
                $fContent = $faqSec->content ?? [];
                if (!empty($submittedSections['faq']['title'])) $fContent['title'] = $submittedSections['faq']['title'];
                if (!empty($submittedSections['faq']['description'])) $fContent['description'] = $submittedSections['faq']['description'];
                if (!empty($submittedSections['faq']['items']) && is_array($submittedSections['faq']['items'])) {
                    $fContent['items'] = array_values(array_filter($submittedSections['faq']['items'], fn($item) => !empty(trim($item['question'] ?? ''))));
                }
                $faqSec->update(['content' => $fContent]);
            }

            // 9. Master Plan
            $mpSec = $page->sections()->where('section_key', 'master_plan')->first();
            if ($mpSec) {
                $mpContent = $mpSec->content ?? [];
                if (!empty($submittedSections['master_plan']['title'])) $mpContent['title'] = $submittedSections['master_plan']['title'];
                if (!empty($submittedSections['master_plan']['description'])) $mpContent['description'] = $submittedSections['master_plan']['description'];
                if (!empty($submittedSections['master_plan']['image'])) $mpContent['image'] = $submittedSections['master_plan']['image'];
                if ($request->hasFile('section_files.master_plan.image')) {
                    $file = $request->file('section_files.master_plan.image');
                    $safeName = time() . '_master_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('images/projects'), $safeName);
                    $mpContent['image'] = '/images/projects/' . $safeName;
                }
                $mpSec->update(['content' => $mpContent]);
            }

            // 10. Contact
            $cntSec = $page->sections()->where('section_key', 'contact')->first();
            if ($cntSec) {
                $cntContent = $cntSec->content ?? [];
                if (!empty($submittedSections['contact']['title'])) $cntContent['title'] = $submittedSections['contact']['title'];
                if (!empty($submittedSections['contact']['subtitle'])) $cntContent['subtitle'] = $submittedSections['contact']['subtitle'];
                if (!empty($submittedSections['contact']['button_text'])) $cntContent['button_text'] = $submittedSections['contact']['button_text'];
                if (!empty($submittedSections['contact']['phone'])) $cntContent['phone'] = $submittedSections['contact']['phone'];
                if (!empty($submittedSections['contact']['email'])) $cntContent['email'] = $submittedSections['contact']['email'];
                $cntSec->update(['content' => $cntContent]);
            }

            // 11. Location
            $locSec = $page->sections()->where('section_key', 'location')->first();
            if ($locSec) {
                $locContent = $locSec->content ?? [];
                if (!empty($submittedSections['location']['title'])) $locContent['title'] = $submittedSections['location']['title'];
                if (!empty($submittedSections['location']['description'])) $locContent['description'] = $submittedSections['location']['description'];
                if (!empty($submittedSections['location']['items']) && is_array($submittedSections['location']['items'])) {
                    $locContent['items'] = array_values(array_filter($submittedSections['location']['items'], fn($item) => !empty(trim($item['place'] ?? ''))));
                }
                $locSec->update(['content' => $locContent]);
            }
        }

        // 2. Extract metrics from highlights for project card if not explicitly set
        $submittedHighlights = $submittedSections['highlights']['items'] ?? [];
        $extractedPrice = $validated['price'] ?? null;
        $extractedDelivery = $validated['delivery_date'] ?? null;
        $extractedDeveloper = $validated['developer'] ?? null;
        $extractedPaymentPlan = $validated['payment_plan'] ?? null;

        foreach ($submittedHighlights as $item) {
            $lbl = strtolower(trim($item['label'] ?? ''));
            $val = trim((string) ($item['value'] ?? ''));
            if ($val === '') continue;

            if (($extractedPrice === null || $extractedPrice === '') && (str_contains($lbl, 'price') || str_contains($lbl, 'cost'))) {
                $extractedPrice = $val;
            }
            if (!$extractedDelivery && (str_contains($lbl, 'date') || str_contains($lbl, 'handover') || str_contains($lbl, 'completion'))) {
                $extractedDelivery = $val;
            }
            if (!$extractedDeveloper && str_contains($lbl, 'developer')) {
                $extractedDeveloper = $val;
            }
            if (!$extractedPaymentPlan && str_contains($lbl, 'payment')) {
                $extractedPaymentPlan = $val;
            }
        }

        // 2. Badges for project card
        $badgesInput = $request->input('badges');
        if (is_string($badgesInput)) {
            $badgesInput = json_decode($badgesInput, true) ?: [];
        }
        $badges = is_array($badgesInput) ? array_values(array_filter(array_map('trim', $badgesInput))) : [];

        // Developer linking
        $devId = $request->input('developer_id');
        $devName = null;
        if ($devId) {
            $devObj = \App\Models\Developer::find($devId);
            if ($devObj) {
                $devName = $devObj->name;
            }
        }

        // Auto-detect community_id if not explicitly provided
        $commId = !empty($validated['community_id']) ? (int)$validated['community_id'] : null;
        if (!$commId && !empty($validated['location'])) {
            $locText = trim($validated['location']);
            $matchedComm = \App\Models\Community::all()->first(function($c) use ($locText) {
                return strcasecmp($c->name, $locText) === 0 
                    || str_starts_with(strtolower($locText), strtolower($c->name));
            });
            if ($matchedComm) {
                $commId = $matchedComm->id;
            }
        }
        if ($commId) {
            $commModel = \App\Models\Community::with('city')->find($commId);
            if ($commModel) {
                $validated['location'] = $commModel->name . ($commModel->city ? ', ' . $commModel->city->name : '');
            }
        }

        // 3. Create Project Card (placed at the top of the list)
        Project::query()->increment('order');
        $project = Project::create([
            'title'              => $title,
            'slug'               => $page->slug ?? $slug,
            'page_id'            => $page->id,
            'location'           => $validated['location'] ?? null,
            'price'              => null,
            'delivery_date'      => null,
            'badges'             => $badges,
            'developer_id'       => $devId ?: null,
            'developer'          => $devName ?: ($extractedDeveloper ?? null),
            'community_id'       => $commId ?: null,
            'latitude'           => $request->filled('latitude') ? (float) $request->input('latitude') : null,
            'longitude'          => $request->filled('longitude') ? (float) $request->input('longitude') : null,
            'payment_plan'       => $extractedPaymentPlan ?? null,
            'image'              => $cardImage,
            'status'             => $status,
            'is_active'          => $isActive,
            'show_in_projects'   => $showInProjects,
            'show_in_commercial' => $showInCommercial,
            'order'              => 1,
        ]);

        // Automatically put new project at TOP of Home page featured projects (Selected cards)
        try {
            $homePage = Page::where('slug', '/')->first() ?? Page::find(1);
            if ($homePage) {
                $sec = $homePage->sections()->whereIn('section_key', ['communities', 'projects'])->first();
                if ($sec) {
                    $c = $sec->content ?? [];
                    $selected = (array) ($c['selected_ids'] ?? ($c['project_ids'] ?? []));
                    array_unshift($selected, (int)$project->id);
                    $selected = array_values(array_unique(array_map('intval', $selected)));
                    $c['selected_ids'] = $selected;
                    $c['project_ids'] = $selected;
                    
                    $unselected = (array) ($c['unselected_ids'] ?? []);
                    $c['unselected_ids'] = array_values(array_diff(array_map('intval', $unselected), [(int)$project->id]));
                    $sec->update(['content' => $c]);
                }
            }
        } catch (\Throwable $e) {}

        return redirect()->route('admin.projects.index')->with('success', "Property Card '{$title}' and Detail Page ('/{$page->slug}') created successfully!");
    }

    /**
     * Show the full tabbed editor for the project (matching Screenshot 1).
     */
    public function edit(Project $project)
    {
        if (!$project->page_id) {
            $page = Page::where('slug', $project->slug)->first();
            if (!$page) {
                $page = Page::create([
                    'title'        => $project->title,
                    'slug'         => $project->slug ?: Str::slug($project->title),
                    'status'       => $project->status ?? 'publish',
                    'is_published' => $project->is_active ?? true,
                    'in_navbar'    => false,
                    'navbar_order' => 0,
                ]);
            }
            $project->update(['page_id' => $page->id]);
        }

        $page = $project->page ?: Page::findOrFail($project->page_id);
        $page->load(['sections' => fn($q) => $q->orderBy('order')]);

        if ($page->sections->isEmpty()) {
            $sectionKeys = PageBlueprintService::getCustomPageSectionKeys();
            PageBlueprintService::attachSectionsToPage($page, $sectionKeys);
            $page->load(['sections' => fn($q) => $q->orderBy('order')]);
        }

        if ($page->slug !== 'about-us' && $page->slug !== 'about_us') {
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
        $globalSections = PageBlueprintService::getGlobalSections();
        $coreKeys = ['hero', 'highlights', 'about', 'content', 'communities', 'faq', 'contact'];
        $hasMissing = false;
        foreach ($coreKeys as $cKey) {
            if (!in_array($cKey, $existingKeys, true)) {
                $defaultContent = PageBlueprintService::getDefaultSectionContent($cKey, $page->title);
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
        $linkedProject = $project;
        $allProjects = Project::with('page')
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

        if (isset($commContent['selected_ids']) || isset($commContent['project_ids'])) {
            $rawSelected = (array) ($commContent['selected_ids'] ?? $commContent['project_ids']);
            $selectedProjectIds = array_values(array_unique(array_filter(array_map('intval', $rawSelected))));
        } else {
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
        $isProjectContext = true;

        return view('admin.pages.edit', compact(
            'page', 'project', 'projectPages', 'linkedProject', 'projectSlugs', 'allProjects', 'selectedProjectIds', 'communities', 'developers', 'isProjectContext'
        ));
    }

    /**
     * Update the specified Property Card.
     */
    public function update(Request $request, Project $project)
    {
        // If this is the full editor form submitted from /admin/projects/{project}/edit
        if ($request->has('sections') || $request->has('active_tab') || $request->has('from_project')) {
            $page = $project->page ?: Page::findOrFail($project->page_id);
            $request->merge(['from_project' => 1, 'project_id' => $project->id]);
            return app(PageController::class)->update($request, $page);
        }
        $validated = $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'slug'          => ['nullable', 'string', 'max:255'],
            'page_id'       => ['nullable', 'exists:pages,id'],
            'headline'      => ['nullable', 'string', 'max:500'],
            'location'      => ['nullable', 'string', 'max:255'],
            'price'         => ['nullable', 'string', 'max:255'],
            'delivery_date' => ['nullable', 'string', 'max:255'],
            'badges'        => ['nullable'],
            'developer_id'  => ['nullable', 'exists:developers,id'],
            'developer'     => ['nullable', 'string', 'max:255'],
            'community_id'  => ['nullable', 'exists:communities,id'],
            'latitude'      => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'     => ['nullable', 'numeric', 'between:-180,180'],
            'payment_plan'       => ['nullable', 'string', 'max:255'],
            'image'              => ['nullable', 'string', 'max:500'],
            'image_file'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,avif', 'max:5120'],
            'is_active'          => ['nullable', 'boolean'],
            'status'             => ['nullable', 'string', 'in:publish,draft,sold_out'],
            'show_in_projects'   => ['nullable', 'boolean'],
            'show_in_commercial' => ['nullable', 'boolean'],
        ]);

        $imageUpdated = false;
        $newImage = null;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/projects'), $filename);
            $validated['image'] = '/images/projects/' . $filename;
            $newImage = $validated['image'];
            $imageUpdated = true;
        } elseif ($request->filled('image')) {
            if ($request->input('image') !== $project->image) {
                $newImage = $validated['image'];
                $imageUpdated = true;
            }
        } else {
            // Preserve existing image if neither file nor string provided
            $validated['image'] = $project->image;
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($request->has('status')) {
            $status = $request->input('status', 'publish');
            if (!in_array($status, ['publish', 'draft', 'sold_out'])) {
                $status = 'publish';
            }
            $validated['status'] = $status;
            $validated['is_active'] = ($status !== 'draft');
        } else {
            $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : $project->is_active;
        }

        if ($request->has('from_project_modal') || $request->has('show_in_projects') || $request->has('show_in_commercial')) {
            $validated['show_in_projects'] = $request->boolean('show_in_projects');
            $validated['show_in_commercial'] = $request->boolean('show_in_commercial');
        }

        // Process badges and clear legacy price/delivery text from cards
        if ($request->has('badges')) {
            $bInput = $request->input('badges');
            if (is_string($bInput)) {
                $bInput = json_decode($bInput, true) ?: [];
            }
            $validated['badges'] = is_array($bInput) ? array_values(array_filter(array_map('trim', $bInput))) : [];
        }
        $validated['price'] = null;
        $validated['delivery_date'] = null;

        if ($request->has('developer_id')) {
            $devId = $request->input('developer_id');
            if ($devId) {
                $devObj = \App\Models\Developer::find($devId);
                $validated['developer_id'] = $devId;
                if ($devObj) {
                    $validated['developer'] = $devObj->name;
                }
            } else {
                $validated['developer_id'] = null;
            }
        }

        if ($request->has('community_id')) {
            $validated['community_id'] = $request->input('community_id') ?: null;
            if ($validated['community_id']) {
                $commModel = \App\Models\Community::with('city')->find($validated['community_id']);
                if ($commModel) {
                    $validated['location'] = $commModel->name . ($commModel->city ? ', ' . $commModel->city->name : '');
                }
            }
        } elseif (!empty($validated['location'])) {
            $locText = trim($validated['location']);
            $matchedComm = \App\Models\Community::all()->first(function($c) use ($locText) {
                return strcasecmp($c->name, $locText) === 0 
                    || str_starts_with(strtolower($locText), strtolower($c->name));
            });
            if ($matchedComm) {
                $validated['community_id'] = $matchedComm->id;
                $validated['location'] = $matchedComm->name . ($matchedComm->city ? ', ' . $matchedComm->city->name : '');
            }
        }

        if ($request->has('latitude')) {
            $validated['latitude'] = $request->filled('latitude') ? (float) $request->input('latitude') : null;
        }
        if ($request->has('longitude')) {
            $validated['longitude'] = $request->filled('longitude') ? (float) $request->input('longitude') : null;
        }

        unset($validated['image_file']);
        $headline = $request->input('headline');
        unset($validated['headline']);

        $project->update($validated);

        // Sync to linked detail page & hero section automatically
        if ($project->page) {
            $page = $project->page;
            $heroSec = $page->sections()->where('section_key', 'hero')->first();
            if ($heroSec) {
                $hContent = $heroSec->content ?? [];
                $changed = false;

                // 1. Headline sync to hero section subtitle
                if (!empty($headline)) {
                    $hContent['subtitle'] = $headline;
                    $changed = true;
                }

                // 2. Image sync to hero section background
                if ($imageUpdated && $newImage) {
                    $hContent['bg_image'] = $newImage;
                    $page->update(['og_image' => $newImage]);
                    $changed = true;
                }

                if ($changed) {
                    $heroSec->update(['content' => $hContent]);
                }
            } elseif ($imageUpdated && $newImage) {
                $page->update(['og_image' => $newImage]);
            }

            $pageUpdate = [];
            if (isset($validated['show_in_projects'])) {
                $pageUpdate['show_in_projects'] = $validated['show_in_projects'];
            }
            if (isset($validated['show_in_commercial'])) {
                $pageUpdate['show_in_commercial'] = $validated['show_in_commercial'];
            }
            if (isset($pageUpdate['show_in_projects']) || isset($pageUpdate['show_in_commercial'])) {
                $pageUpdate['in_navbar'] = ($pageUpdate['show_in_projects'] ?? $project->show_in_projects) || ($pageUpdate['show_in_commercial'] ?? $project->show_in_commercial);
            }
            $page->touch();
            if (isset($validated['status'])) {
                $pageUpdate['status'] = $validated['status'];
                $pageUpdate['is_published'] = ($validated['status'] !== 'draft');
            }
            if (!empty($pageUpdate)) {
                $page->update($pageUpdate);
            }
        }

        return redirect()->route('admin.projects.index')->with('success', "Property card '{$project->title}' updated successfully.");
    }

    /**
     * Remove the specified Property Card and its linked Detail Page.
     */
    public function destroy(Project $project)
    {
        $title = $project->title;

        // Delete the linked Page and its sections so it doesn't linger in Pages list
        $page = $project->page ?: ($project->slug ? Page::where('slug', $project->slug)->first() : null);
        if ($page) {
            $page->sections()->delete();
            $page->delete();
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', "Property card '{$title}' and its detail page removed successfully.");
    }

    /**
     * Update status (publish, draft, sold_out) of a Property Card and linked Page.
     */
    public function updateStatus(Request $request, Project $project)
    {
        $status = $request->input('status', 'publish');
        if (!in_array($status, ['publish', 'draft', 'sold_out'])) {
            $status = 'publish';
        }

        $project->status = $status;
        $project->is_active = ($status !== 'draft');
        $project->save();

        if ($project->page) {
            $project->page->status = $status;
            $project->page->is_published = ($status !== 'draft');
            $project->page->save();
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

        return redirect()->route('admin.projects.index')->with('success', "Property '{$project->title}' status updated to {$label}.");
    }

    /**
     * Toggle active/published status of a Property Card.
     */
    public function toggle(Project $project)
    {
        $project->is_active = !$project->is_active;
        $project->status = $project->is_active ? 'publish' : 'draft';
        $project->save();

        if ($project->page) {
            $project->page->status = $project->status;
            $project->page->is_published = $project->is_active;
            $project->page->save();
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success'   => true,
                'is_active' => $project->is_active,
                'status'    => $project->status,
                'message'   => "Status updated to " . ($project->is_active ? 'Active' : 'Inactive')
            ]);
        }

        return redirect()->route('admin.projects.index')->with('success', "Property card '{$project->title}' status updated.");
    }

    /**
     * Reorder property cards via drag/drop or order array.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'order' => ['required', 'array'],
        ]);

        foreach ($request->input('order') as $index => $id) {
            Project::where('id', $id)->update(['order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}
