<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\TocController as AdminTocController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\CityController as AdminCityController;
use App\Http\Controllers\Admin\CommunityController as AdminCommunityController;
use App\Http\Controllers\Admin\DeveloperController as AdminDeveloperController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\AmenityController as AdminAmenityController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\SitemapController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Global Favicon Fallback Routes (ensures /favicon.ico and /favicon.png always serve updated FS favicon for sitemap.xml & view-source)
Route::get('/favicon.ico', function () {
    $path = public_path('favicon.ico');
    if (file_exists($path)) {
        return response()->file($path, [
            'Content-Type' => 'image/x-icon',
            'Cache-Control' => 'no-cache, must-revalidate, max-age=0',
        ]);
    }
    return response()->file(public_path('favicon.png'), [
        'Content-Type' => 'image/png',
        'Cache-Control' => 'no-cache, must-revalidate, max-age=0',
    ]);
});
Route::get('/favicon.png', function () {
    $path = public_path('favicon.png');
    return response()->file($path, [
        'Content-Type' => 'image/png',
        'Cache-Control' => 'no-cache, must-revalidate',
    ]);
});

// Dynamic XML Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');
Route::get('/sitemap', fn () => redirect('/sitemap.xml', 301));

Route::get('/sitemap/page-sitemap.xml', [SitemapController::class, 'pageSitemap'])->name('sitemap.page');
Route::get('/page-sitemap.xml', [SitemapController::class, 'pageSitemap']);
Route::get('/sitemap/page-sitemap', fn () => redirect('/sitemap/page-sitemap.xml', 301));

Route::get('/sitemap/developer-sitemap.xml', [SitemapController::class, 'developerSitemap'])->name('sitemap.developer');
Route::get('/developer-sitemap.xml', [SitemapController::class, 'developerSitemap']);
Route::get('/sitemap/developer-sitemap', fn () => redirect('/sitemap/developer-sitemap.xml', 301));

Route::get('/sitemap/project-sitemap.xml', [SitemapController::class, 'projectSitemap'])->name('sitemap.project');
Route::get('/project-sitemap.xml', [SitemapController::class, 'projectSitemap']);
Route::get('/sitemap/project-sitemap', fn () => redirect('/sitemap/project-sitemap.xml', 301));

Route::get('/sitemap/city-sitemap.xml', [SitemapController::class, 'citySitemap'])->name('sitemap.city');
Route::get('/city-sitemap.xml', [SitemapController::class, 'citySitemap']);
Route::get('/sitemap/city-sitemap', fn () => redirect('/sitemap/city-sitemap.xml', 301));

Route::get('/sitemap/area-sitemap.xml', [SitemapController::class, 'areaSitemap'])->name('sitemap.area');
Route::get('/area-sitemap.xml', [SitemapController::class, 'areaSitemap']);
Route::get('/sitemap/area-sitemap', fn () => redirect('/sitemap/area-sitemap.xml', 301));

Route::get('/sitemap/guide-sitemap.xml', [SitemapController::class, 'guideSitemap'])->name('sitemap.guide');
Route::get('/guide-sitemap.xml', [SitemapController::class, 'guideSitemap']);
Route::get('/sitemap/guide-sitemap', fn () => redirect('/sitemap/guide-sitemap.xml', 301));

Route::get('/sitemap/plot-sitemap.xml', [SitemapController::class, 'plotSitemap'])->name('sitemap.plot');
Route::get('/plot-sitemap.xml', [SitemapController::class, 'plotSitemap']);
Route::get('/sitemap/plot-sitemap', fn () => redirect('/sitemap/plot-sitemap.xml', 301));

Route::get('/sitemap/blog-sitemap.xml', [SitemapController::class, 'blogSitemap'])->name('sitemap.blog');
Route::get('/blog-sitemap.xml', [SitemapController::class, 'blogSitemap']);
Route::get('/sitemap/blog-sitemap', fn () => redirect('/sitemap/blog-sitemap.xml', 301));

Route::get('/sitemap/dynamic-sitemap.xml', [SitemapController::class, 'dynamicSitemap'])->name('sitemap.dynamic');
Route::get('/dynamic-sitemap.xml', [SitemapController::class, 'dynamicSitemap']);
Route::get('/sitemap/dynamic-sitemap', fn () => redirect('/sitemap/dynamic-sitemap.xml', 301));

// Dynamic Listings Sitemap (follows current Listings main page slug, e.g. /sitemap/properties-for-sale-sitemap.xml)
Route::get('/sitemap/{slug}-sitemap.xml', function (string $slug) {
    $listingsSlug = ltrim(\App\Models\Page::listingsMainSlug(), '/');
    if ($slug === $listingsSlug) {
        return app(SitemapController::class)->listingSitemap();
    }
    abort(404);
})->where('slug', '[a-zA-Z0-9\-_]+')->name('sitemap.listing');

Route::get('/{slug}-sitemap.xml', function (string $slug) {
    $listingsSlug = ltrim(\App\Models\Page::listingsMainSlug(), '/');
    if ($slug === $listingsSlug) {
        return app(SitemapController::class)->listingSitemap();
    }
    abort(404);
})->where('slug', '[a-zA-Z0-9\-_]+');

Route::get('/sitemap/{slug}-sitemap', function (string $slug) {
    $listingsSlug = ltrim(\App\Models\Page::listingsMainSlug(), '/');
    if ($slug === $listingsSlug) {
        return redirect('/sitemap/' . $listingsSlug . '-sitemap.xml', 301);
    }
    abort(404);
})->where('slug', '[a-zA-Z0-9\-_]+');

// API & Form Leads Endpoints
Route::post('/api/leads', [LeadController::class, 'store'])->middleware('throttle:15,1')->name('leads.store');
Route::get('/api/detect-country', [LeadController::class, 'detectCountry'])->name('leads.detect-country');
Route::get('/api/navbar-items', function (\Illuminate\Http\Request $request) {
    $currentSlug = $request->query('current_slug');
    $currentPageId = $request->query('current_page_id');
    return response()->json([
        'projects'   => get_navbar_projects($currentSlug, $currentPageId),
        'commercial' => get_navbar_commercial($currentSlug, $currentPageId),
    ]);
})->name('api.navbar-items');



// Dedicated Contact Us Page (Port 3000 Parity)
Route::get('/contact-us', function () {
    return view('contact-us');
})->name('contact-us');

Route::get('/contact', function () {
    return redirect('/contact-us');
});

// Dedicated About Us Page (Port 3000 Parity)
Route::get('/about-us', function () {
    return view('about-us');
})->name('about-us');

Route::get('/about', function () {
    return redirect('/about-us');
});

// Footer Legal Pages (100% Port 3000 Parity)
Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/privacy', function () {
    return redirect('/privacy-policy');
});

Route::get('/terms-and-conditions', function () {
    return view('terms-and-conditions');
})->name('terms-and-conditions');

Route::get('/terms', function () {
    return redirect('/terms-and-conditions');
});

// Legacy SEO 301 Redirects
Route::get('/main-shahra-e-faisal', fn () => redirect('/main-shahra-e-faisal-karachi', 301));

/*
|--------------------------------------------------------------------------
| Admin CMS (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    // Authentication
    Route::get('/', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Website text (CMS)
        Route::get('/content', [AdminContentController::class, 'index'])->name('content.index');
        Route::put('/content', [AdminContentController::class, 'update'])->name('content.update');
        Route::post('/content', [AdminContentController::class, 'store'])->name('content.store');
        Route::post('/content/{content}/reset', [AdminContentController::class, 'reset'])->name('content.reset');
        Route::delete('/content/{content}', [AdminContentController::class, 'destroy'])->name('content.destroy');

        // Pages CMS (Page-Wise & Section-Wise Centralized)
        Route::middleware('permission:pages')->group(function () {
            Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
            Route::post('/pages', [AdminPageController::class, 'store'])->name('pages.store');
            Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
            Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
            Route::delete('/pages/{page}', [AdminPageController::class, 'destroy'])->name('pages.destroy');
            Route::patch('/pages/{page}/toggle-navbar', [AdminPageController::class, 'toggleNavbar'])->name('pages.toggle-navbar');
            Route::patch('/pages/{page}/toggle-published', [AdminPageController::class, 'togglePublished'])->name('pages.toggle-published');
            Route::patch('/pages/{page}/status', [AdminPageController::class, 'updateStatus'])->name('pages.status');
            Route::post('/pages/{page}/sections/{sectionKey}/visibility', [AdminPageController::class, 'toggleSectionVisibility'])->name('pages.section-visibility');
            Route::post('/pages/{page}/reorder-sections', [AdminPageController::class, 'reorderSections'])->name('pages.reorder-sections');
            Route::post('/upload-content-image', [AdminPageController::class, 'uploadContentImage'])->name('upload-content-image');

            // Projects CMS (Dedicated Property Cards Manager)
            Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
            Route::post('/projects', [AdminProjectController::class, 'store'])->name('projects.store');
            Route::get('/projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('projects.edit');
            Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
            Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('projects.destroy');
            Route::patch('/projects/{project}/toggle', [AdminProjectController::class, 'toggle'])->name('projects.toggle');
            Route::patch('/projects/{project}/status', [AdminProjectController::class, 'updateStatus'])->name('projects.status');
            Route::post('/projects/reorder', [AdminProjectController::class, 'reorder'])->name('projects.reorder');

            // Cities CMS (Dedicated City Pages Manager)
            Route::get('/cities', [AdminCityController::class, 'index'])->name('cities.index');
            Route::get('/cities/create', [AdminCityController::class, 'create'])->name('cities.create');
            Route::post('/cities', [AdminCityController::class, 'store'])->name('cities.store');
            Route::get('/cities/{city}/edit', [AdminCityController::class, 'edit'])->name('cities.edit');
            Route::put('/cities/{city}', [AdminCityController::class, 'update'])->name('cities.update');
            Route::delete('/cities/{city}', [AdminCityController::class, 'destroy'])->name('cities.destroy');
            Route::patch('/cities/{city}/status', [AdminCityController::class, 'updateStatus'])->name('cities.status');

            // Neighbourhood / Community CMS (Dedicated Community Pages Manager)
            Route::get('/communities', [AdminCommunityController::class, 'index'])->name('communities.index');
            Route::get('/communities/create', [AdminCommunityController::class, 'create'])->name('communities.create');
            Route::post('/communities', [AdminCommunityController::class, 'store'])->name('communities.store');
            Route::get('/communities/{community}/edit', [AdminCommunityController::class, 'edit'])->name('communities.edit');
            Route::put('/communities/{community}', [AdminCommunityController::class, 'update'])->name('communities.update');
            Route::delete('/communities/{community}', [AdminCommunityController::class, 'destroy'])->name('communities.destroy');
            Route::patch('/communities/{community}/status', [AdminCommunityController::class, 'updateStatus'])->name('communities.status');

            // Developers CMS
            Route::get('/developers', [AdminDeveloperController::class, 'index'])->name('developers.index');
            Route::get('/developers/create', [AdminDeveloperController::class, 'create'])->name('developers.create');
            Route::post('/developers', [AdminDeveloperController::class, 'store'])->name('developers.store');
            Route::get('/developers/{developer}/edit', [AdminDeveloperController::class, 'edit'])->name('developers.edit');
            Route::put('/developers/{developer}', [AdminDeveloperController::class, 'update'])->name('developers.update');
            Route::delete('/developers/{developer}', [AdminDeveloperController::class, 'destroy'])->name('developers.destroy');

            // Blog CMS
            Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
            Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
            Route::get('/blogs/{blog}/edit', [AdminBlogController::class, 'edit'])->name('blogs.edit');
            Route::put('/blogs/{blog}', [AdminBlogController::class, 'update'])->name('blogs.update');
            Route::delete('/blogs/{blog}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');

            // Guide CMS
            Route::get('/guides', [\App\Http\Controllers\Admin\GuideController::class, 'index'])->name('guides.index');
            Route::get('/guides/create', [\App\Http\Controllers\Admin\GuideController::class, 'create'])->name('guides.create');
            Route::post('/guides', [\App\Http\Controllers\Admin\GuideController::class, 'store'])->name('guides.store');
            Route::get('/guides/{guide}/edit', [\App\Http\Controllers\Admin\GuideController::class, 'edit'])->name('guides.edit');
            Route::put('/guides/{guide}', [\App\Http\Controllers\Admin\GuideController::class, 'update'])->name('guides.update');
            Route::delete('/guides/{guide}', [\App\Http\Controllers\Admin\GuideController::class, 'destroy'])->name('guides.destroy');

            // Plot CMS
            Route::get('/plots', [\App\Http\Controllers\Admin\PlotController::class, 'index'])->name('plots.index');
            Route::get('/plots/create', [\App\Http\Controllers\Admin\PlotController::class, 'create'])->name('plots.create');
            Route::post('/plots', [\App\Http\Controllers\Admin\PlotController::class, 'store'])->name('plots.store');
            Route::get('/plots/{plot}/edit', [\App\Http\Controllers\Admin\PlotController::class, 'edit'])->name('plots.edit');
            Route::put('/plots/{plot}', [\App\Http\Controllers\Admin\PlotController::class, 'update'])->name('plots.update');
            Route::delete('/plots/{plot}', [\App\Http\Controllers\Admin\PlotController::class, 'destroy'])->name('plots.destroy');

            // Listing CMS
            Route::get('/listings', [\App\Http\Controllers\Admin\ListingController::class, 'index'])->name('listings.index');
            Route::get('/listings/create', [\App\Http\Controllers\Admin\ListingController::class, 'create'])->name('listings.create');
            Route::post('/listings', [\App\Http\Controllers\Admin\ListingController::class, 'store'])->name('listings.store');
            Route::get('/listings/{listing}/edit', [\App\Http\Controllers\Admin\ListingController::class, 'edit'])->name('listings.edit');
            Route::put('/listings/{listing}', [\App\Http\Controllers\Admin\ListingController::class, 'update'])->name('listings.update');
            Route::delete('/listings/{listing}', [\App\Http\Controllers\Admin\ListingController::class, 'destroy'])->name('listings.destroy');
            Route::patch('/blogs/{blog}/status', [AdminBlogController::class, 'updateStatus'])->name('blogs.status');

            // Amenities CMS
            Route::get('/amenities', [AdminAmenityController::class, 'index'])->name('amenities.index');
            Route::post('/amenities', [AdminAmenityController::class, 'store'])->name('amenities.store');
            Route::put('/amenities/{amenity}', [AdminAmenityController::class, 'update'])->name('amenities.update');
            Route::delete('/amenities/{amenity}', [AdminAmenityController::class, 'destroy'])->name('amenities.destroy');
            Route::get('/api/amenities', [AdminAmenityController::class, 'listJson'])->name('amenities.json');
        });

        // Table of Contents
        Route::middleware('permission:toc')->group(function () {
            Route::get('/toc', [AdminTocController::class, 'index'])->name('toc.index');
            Route::post('/toc/reorder', [AdminTocController::class, 'reorder'])->name('toc.reorder');
            Route::post('/toc', [AdminTocController::class, 'store'])->name('toc.store');
            Route::put('/toc/{toc}', [AdminTocController::class, 'update'])->name('toc.update');
            Route::delete('/toc/{toc}', [AdminTocController::class, 'destroy'])->name('toc.destroy');
            Route::patch('/toc/{toc}/toggle', [AdminTocController::class, 'toggle'])->name('toc.toggle');
            Route::patch('/toc/{toc}/move', [AdminTocController::class, 'move'])->name('toc.move');
        });

        // Leads
        Route::middleware('permission:leads')->group(function () {
            Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
            Route::get('/leads/export', [AdminLeadController::class, 'export'])->name('leads.export');
            Route::get('/leads/{lead}', [AdminLeadController::class, 'show'])->name('leads.show');
            Route::patch('/leads/{lead}/status', [AdminLeadController::class, 'updateStatus'])->name('leads.status');
            Route::delete('/leads/{lead}', [AdminLeadController::class, 'destroy'])->name('leads.destroy');
        });

        // Site Settings: Global SEO & Indexing
        Route::middleware('permission:seo')->group(function () {
            Route::get('/seo', [\App\Http\Controllers\Admin\SeoController::class, 'index'])->name('seo.index');
            Route::put('/seo', [\App\Http\Controllers\Admin\SeoController::class, 'update'])->name('seo.update');
        });

        // Site Settings: Footer & Newsletter (matching Image 2 & Image 3)
        Route::middleware('permission:footer')->group(function () {
            Route::get('/footer', [\App\Http\Controllers\Admin\FooterController::class, 'index'])->name('footer.index');
            Route::put('/footer', [\App\Http\Controllers\Admin\FooterController::class, 'update'])->name('footer.update');
            // Support alias /footer-sections/1/edit if navigated directly like Image 2
            Route::get('/footer-sections/1/edit', fn () => redirect()->route('admin.footer.index'));
        });

        // Site Settings: Users & Permissions (Granular Access Control)
        Route::middleware('permission:users')->group(function () {
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        });

        // Site Settings: Audit Logs & Activity History
        Route::middleware('permission:audits')->group(function () {
            Route::get('/audits', [\App\Http\Controllers\Admin\AuditController::class, 'index'])->name('audits.index');
            Route::get('/audits/{id}', [\App\Http\Controllers\Admin\AuditController::class, 'show'])->name('audits.show');
        });
    });
});

// Public Blog Routes
Route::get('/blogs', function () {
    $page = \App\Models\Page::with(['sections' => fn($q) => $q->orderBy('order')])
        ->where('slug', 'blogs')
        ->first();

    if ($page && ($page->status === 'draft' || !$page->is_published)) {
        abort(404);
    }

    $blogs = \App\Models\Blog::where('is_published', true)
        ->where('status', 'publish')
        ->orderBy('created_at', 'desc')
        ->paginate(12);
    return view('blogs.index', compact('blogs', 'page'));
})->name('blogs.public.index');

Route::get('/blog', fn() => redirect()->route('blogs.public.index'));

Route::get('/blog/{slug}', function ($slug) {
    $cleanSlug = trim(urldecode($slug), '/');
    $slugVariants = [
        $cleanSlug,
        '/' . $cleanSlug,
        \Illuminate\Support\Str::slug($cleanSlug),
        ltrim(\Illuminate\Support\Str::slug($cleanSlug), '/'),
    ];
    $blog = \App\Models\Blog::whereIn('slug', $slugVariants)->first();
    if (!$blog || !$blog->is_published || $blog->status === 'draft') {
        abort(404);
    }
    return view('blogs.show', compact('blog'));
})->where('slug', '^[a-zA-Z0-9_\-\/% ]+$')->name('blogs.public.show');

// Dedicated Public Developers Main Page (/developers)
Route::get('/developers', function () {
    $developers = \App\Models\Developer::where('is_active', true)
        ->where('status', '!=', 'draft')
        ->orderBy('id', 'desc')
        ->get();

    return view('developers.index', compact('developers'));
})->name('developers.public.index');

Route::get('/developer', fn() => redirect('/developers', 301));

// Dedicated Public Developer Route (/developer/{slug}) with Auto OG Image Sharing
Route::get('/developer/{slug}', function ($slug) {
    $cleanSlug = ltrim(urldecode($slug), '/');
    if (str_contains($cleanSlug, '_')) {
        return redirect('/developer/' . str_replace('_', '-', $cleanSlug), 301);
    }
    $developer = \App\Models\Developer::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->first();
    if (!$developer) {
        abort(404);
    }
    if (!$developer->is_active || $developer->status === 'draft') {
        abort(404);
    }
    return view('developers.show', compact('developer'));
})->where('slug', '^[a-zA-Z0-9_\-\/% ]+$')->name('developers.public.show');

// Dedicated Public Interactive Map Page (/map)
Route::get('/map', [MapController::class, 'index'])->name('map.index');

// Dedicated Public Projects Main Page (/projects)
Route::get('/projects', function () {
    $page = \App\Models\Page::with(['sections' => fn($q) => $q->orderBy('order')])
        ->where('slug', 'projects')
        ->first();

    $projects = \App\Models\Project::where('is_active', true)
        ->where(function($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'draft');
        })
        ->whereDoesntHave('page', function($q) {
            $q->where('status', 'draft')->orWhere('is_published', false);
        })
        ->with(['page.sections', 'community.city', 'developerRel'])
        ->orderBy('order', 'asc')
        ->get();

    return view('projects.index', compact('page', 'projects'));
})->name('projects.public.index');

Route::get('/project', fn() => redirect('/projects', 301));

Route::get('/project/{slug}', function ($slug) {
    $cleanSlug = ltrim(urldecode($slug), '/');

    // Redirect underscore variants (e.g. /project/wadeem_gardens -> /project/wadeem-gardens)
    if (str_contains($cleanSlug, '_')) {
        return redirect('/project/' . str_replace('_', '-', $cleanSlug), 301);
    }

    $page = \App\Models\Page::where('slug', $cleanSlug)
        ->orWhere('slug', '/' . $cleanSlug)
        ->orWhere('slug', 'project/' . $cleanSlug)
        ->orWhere('slug', '/project/' . $cleanSlug)
        ->first();

    if ($page) {
        // If status is draft or page is unpublished, block public UI view (404)
        if (!$page->is_published || $page->status === 'draft') {
            abort(404);
        }

        // Check if page belongs to a Project and that Project is in draft or inactive
        $project = \App\Models\Project::where('page_id', $page->id)
            ->orWhere('slug', $cleanSlug)
            ->orWhere('slug', '/' . $cleanSlug)
            ->first();
        if ($project && (!$project->is_active || $project->status === 'draft')) {
            abort(404);
        }

        // Check if a dedicated custom community blade file exists
        if (view()->exists('communities.' . $cleanSlug)) {
            return view('communities.' . $cleanSlug, compact('page', 'project'));
        }
        if (view()->exists($cleanSlug)) {
            return view($cleanSlug, compact('page', 'project'));
        }

        return view('dynamic-page', compact('page', 'project'));
    }

    // Check if slug matches a standalone Project (even if Page record is missing)
    $project = \App\Models\Project::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->first();
    if ($project) {
        if (!$project->is_active || $project->status === 'draft') {
            abort(404);
        }
        if (view()->exists('communities.' . $cleanSlug)) {
            return view('communities.' . $cleanSlug, compact('project'));
        }
        if (view()->exists($cleanSlug)) {
            return view($cleanSlug, compact('project'));
        }
        return view('dynamic-page', compact('project'));
    }

    abort(404);
})->where('slug', '^[a-zA-Z0-9_\-\/% ]+$')->name('projects.public.show');

// Dedicated Public City Routes (/city/{slug})
Route::get('/city', fn() => redirect('/'));
Route::get('/city/islamabad-1', fn() => redirect('/city/islamabad', 301));

Route::get('/city/{slug}', function ($slug) {
    $cleanSlug = ltrim(urldecode($slug), '/');

    // Redirect spaces or underscore variants (e.g. /city/lahore_city -> /city/lahore-city)
    if (str_contains($cleanSlug, '_') || str_contains($cleanSlug, ' ')) {
        return redirect('/city/' . \Illuminate\Support\Str::slug($cleanSlug), 301);
    }

    $hyphenSlug = \Illuminate\Support\Str::slug($cleanSlug);

    $city = \App\Models\City::where('slug', $cleanSlug)
        ->orWhere('slug', '/' . $cleanSlug)
        ->orWhere('slug', 'city/' . $cleanSlug)
        ->orWhere('slug', '/city/' . $cleanSlug)
        ->orWhere('slug', $hyphenSlug)
        ->orWhere('slug', '/' . $hyphenSlug)
        ->orWhere('slug', 'city/' . $hyphenSlug)
        ->orWhere('slug', '/city/' . $hyphenSlug)
        ->first();

    if ($city) {
        if (!$city->is_active || $city->status === 'draft') {
            abort(404);
        }
        if ($city->page && (!$city->page->is_published || $city->page->status === 'draft')) {
            abort(404);
        }

        $page = $city->page;
        return view('cities.show', compact('city', 'page'));
    }

    // Check if Page belongs to City
    $page = \App\Models\Page::where('slug', $cleanSlug)
        ->orWhere('slug', '/' . $cleanSlug)
        ->orWhere('slug', $hyphenSlug)
        ->first();

    if ($page) {
        $city = \App\Models\City::where('page_id', $page->id)->first();
        if ($city) {
            if (!$city->is_active || $city->status === 'draft') {
                abort(404);
            }
            if (!$page->is_published || $page->status === 'draft') {
                abort(404);
            }
            return view('cities.show', compact('city', 'page'));
        }
    }

    abort(404);
})->where('slug', '^[a-zA-Z0-9_\-\/% ]+$')->name('cities.public.show');

// Dedicated Public Community / Area Routes (/area/{slug})
Route::get('/area', fn() => redirect('/#communities'));
Route::get('/area/north-nazimabad-1', fn() => redirect('/area/north-nazimabad', 301));

Route::get('/area/{slug}', function ($slug) {
    $cleanSlug = ltrim(urldecode($slug), '/');

    // Redirect spaces or underscore variants (e.g. /area/test third -> /area/test-third)
    if (str_contains($cleanSlug, '_') || str_contains($cleanSlug, ' ')) {
        return redirect('/area/' . \Illuminate\Support\Str::slug($cleanSlug), 301);
    }

    $hyphenSlug = \Illuminate\Support\Str::slug($cleanSlug);

    $community = \App\Models\Community::where('slug', $cleanSlug)
        ->orWhere('slug', '/' . $cleanSlug)
        ->orWhere('slug', 'area/' . $cleanSlug)
        ->orWhere('slug', '/area/' . $cleanSlug)
        ->orWhere('slug', $hyphenSlug)
        ->orWhere('slug', '/' . $hyphenSlug)
        ->orWhere('slug', 'area/' . $hyphenSlug)
        ->orWhere('slug', '/area/' . $hyphenSlug)
        ->first();

    if ($community) {
        if (!$community->is_active || $community->status === 'draft') {
            abort(404);
        }
        if ($community->page && (!$community->page->is_published || $community->page->status === 'draft')) {
            abort(404);
        }

        $page = $community->page;
        return view('communities.show', compact('community', 'page'));
    }

    // Check if Page belongs to Community
    $page = \App\Models\Page::where('slug', $cleanSlug)
        ->orWhere('slug', '/' . $cleanSlug)
        ->orWhere('slug', $hyphenSlug)
        ->first();

    if ($page) {
        $community = \App\Models\Community::where('page_id', $page->id)->first();
        if ($community) {
            if (!$community->is_active || $community->status === 'draft') {
                abort(404);
            }
            if (!$page->is_published || $page->status === 'draft') {
                abort(404);
            }
            return view('communities.show', compact('community', 'page'));
        }
    }

    abort(404);
})->where('slug', '^[a-zA-Z0-9_\-\/% ]+$')->name('communities.public.show');

// Public Guide Main Page (/guides & /guide)
Route::get('/guides', function () {
    $page = \App\Models\Page::with(['sections' => fn($q) => $q->orderBy('order')])
        ->where('slug', 'guides')
        ->first();

    $guides = \App\Models\Guide::with(['page.sections'])
        ->where('is_active', true)
        ->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'draft');
        })
        ->orderBy('id', 'desc')
        ->get();

    return view('guides.index', compact('page', 'guides'));
})->name('guides.public.index');

Route::get('/guide', fn() => redirect()->route('guides.public.index'));

// Public Guide Detail Page (/guide/{slug})
Route::get('/guide/gulistan-e-johar-area-guide-2027-prices-rents-blocks-and-new-projects', fn() => redirect('/guide/gulistan-e-johar-area-guide', 301));
Route::get('/guide/{slug}', function ($slug) {
    $cleanSlug = ltrim(urldecode($slug), '/');
    $guide = \App\Models\Guide::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->first();
    if (!$guide || !$guide->is_active || $guide->status === 'draft') {
        abort(404);
    }
    $page = $guide->page ?: \App\Models\Page::where('slug', 'guide/' . $cleanSlug)->first();
    if (!$page || !$page->is_published || $page->status === 'draft') {
        abort(404);
    }
    $page->load(['sections' => fn($q) => $q->orderBy('order')]);
    $allSections = $page->sections;
    return view('dynamic-page', compact('page', 'allSections', 'guide'));
})->where('slug', '^[a-zA-Z0-9_\-\/% ]+$')->name('guides.public.show');

// Public Plot Main Page (/plots & /plot)
Route::get('/plots', function () {
    $page = \App\Models\Page::with(['sections' => fn($q) => $q->orderBy('order')])
        ->where('slug', 'plots')
        ->first();

    $plots = \App\Models\Plot::with(['page.sections', 'community'])
        ->where('is_active', true)
        ->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'draft');
        })
        ->orderBy('id', 'desc')
        ->get();

    return view('plots.index', compact('page', 'plots'));
})->name('plots.public.index');

Route::get('/plot', fn() => redirect()->route('plots.public.index'));

// Dedicated Plot Detail Pages (/plot/{slug})
Route::get('/plot/{slug}', function ($slug) {
    $cleanSlug = ltrim(urldecode($slug), '/');
    $plot = \App\Models\Plot::with(['page.sections' => fn($q) => $q->orderBy('order')])
        ->where('slug', $cleanSlug)
        ->orWhere('slug', '/' . $cleanSlug)
        ->first();

    if (!$plot) {
        if ($cleanSlug === 'detail') {
            return view('plots.detail');
        }
        abort(404);
    }

    if (!$plot->is_active || $plot->status === 'draft') {
        abort(404);
    }

    $page = $plot->page;
    if ($page && (!$page->is_published || $page->status === 'draft')) {
        abort(404);
    }

    return view('plots.detail', compact('plot', 'page'));
})->where('slug', '^[a-zA-Z0-9_\-\/% ]+$')->name('plot.detail');

// Dedicated Thank You Page (noindex for GA4 lead conversion tracking)
Route::get('/thank-you', function () {
    return response()->view('thank-you')->header('X-Robots-Tag', 'noindex, nofollow');
})->name('thank-you');

// Dynamic Public Page Catch-All Route for created pages & blogs
Route::get('/{slug}', function ($slug) {
    $cleanSlug = ltrim(urldecode($slug), '/');

    // Dynamic Listings Main Page & Detail Pages (follows Listings main page slug in CMS)
    $listingsMainPage = \App\Models\Page::listingsMainPage();
    $listingsMainSlug = $listingsMainPage ? ltrim((string) $listingsMainPage->slug, '/') : 'listings';

    if ($listingsMainSlug !== '' && $cleanSlug === $listingsMainSlug) {
        if ($listingsMainPage && (!$listingsMainPage->is_published || $listingsMainPage->status === 'draft')) {
            abort(404);
        }

        $page = $listingsMainPage;
        $listings = \App\Models\Listing::with(['page.sections', 'community'])
            ->where('is_active', true)
            ->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('listings.index', compact('page', 'listings'));
    }

    if ($listingsMainSlug !== '' && str_starts_with($cleanSlug, $listingsMainSlug . '/')) {
        if ($listingsMainPage && (!$listingsMainPage->is_published || $listingsMainPage->status === 'draft')) {
            abort(404);
        }

        $detailSlug = ltrim(substr($cleanSlug, strlen($listingsMainSlug) + 1), '/');
        if ($detailSlug === '') {
            abort(404);
        }

        $listing = \App\Models\Listing::with(['page.sections', 'community'])
            ->where('slug', $detailSlug)
            ->first();

        if (!$listing) {
            if ($detailSlug === 'detail') {
                return view('listings.detail');
            }
            abort(404);
        }

        if (!$listing->is_active || $listing->status === 'draft') {
            abort(404);
        }

        $page = $listing->page;
        if ($page && (!$page->is_published || $page->status === 'draft')) {
            abort(404);
        }

        return view('listings.detail', compact('listing', 'page'));
    }

    // 301 redirect legacy /listing and /listings to the active Listings main page slug
    if ($cleanSlug === 'listing' || ($cleanSlug === 'listings' && $listingsMainSlug !== 'listings')) {
        $targetSlug = $listingsMainSlug !== '' ? $listingsMainSlug : 'listings';
        return redirect('/' . $targetSlug, 301);
    }

    // Never intercept reserved routes
    if (in_array($cleanSlug, ['admin', 'project', 'city', 'area', 'blogs', 'blog', 'guide', 'guides', 'plot', 'plots', 'listing', 'listings', 'thank-you'], true)
        || str_starts_with($cleanSlug, 'admin/')
        || str_starts_with($cleanSlug, 'project/')
        || str_starts_with($cleanSlug, 'city/')
        || str_starts_with($cleanSlug, 'area/')
        || str_starts_with($cleanSlug, 'blog/')
        || str_starts_with($cleanSlug, 'guide/')
        || str_starts_with($cleanSlug, 'listing/')) {
        abort(404);
    }

    // Redirect underscore variants (e.g. /wadeem_gardens -> /project/wadeem-gardens or /area/slug or /city/slug)
    if (str_contains($cleanSlug, '_')) {
        $hyphenSlug = str_replace('_', '-', $cleanSlug);
        $isProj = in_array($hyphenSlug, \App\Models\Page::projectSlugs(), true)
            || \App\Models\Project::where('slug', $hyphenSlug)->orWhere('slug', '/' . $hyphenSlug)->exists();
        if ($isProj) return redirect('/project/' . $hyphenSlug, 301);

        $isCity = \App\Models\City::where('slug', $hyphenSlug)->orWhere('slug', '/' . $hyphenSlug)->exists();
        if ($isCity) return redirect('/city/' . $hyphenSlug, 301);

        $isComm = \App\Models\Community::where('slug', $hyphenSlug)->orWhere('slug', '/' . $hyphenSlug)->exists();
        if ($isComm) return redirect('/area/' . $hyphenSlug, 301);

        return redirect('/' . $hyphenSlug, 301);
    }

    // If it's a project/property page, 301 redirect to /project/{slug}
    $isProjectSlug = in_array($cleanSlug, \App\Models\Page::projectSlugs(), true)
        || \App\Models\Project::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->exists()
        || \App\Models\Project::whereHas('page', fn($q) => $q->where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug))->exists();

    if ($isProjectSlug) {
        return redirect('/project/' . $cleanSlug, 301);
    }

    // If it's a city page, 301 redirect to /city/{slug}
    $isCitySlug = \App\Models\City::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->exists()
        || \App\Models\City::whereHas('page', fn($q) => $q->where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug))->exists();

    if ($isCitySlug) {
        return redirect('/city/' . $cleanSlug, 301);
    }

    // If it's a community/area page, 301 redirect to /area/{slug}
    $isCommunitySlug = \App\Models\Community::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->exists()
        || \App\Models\Community::whereHas('page', fn($q) => $q->where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug))->exists();

    if ($isCommunitySlug) {
        return redirect('/area/' . $cleanSlug, 301);
    }

    $page = \App\Models\Page::where('slug', $cleanSlug)
        ->orWhere('slug', '/' . $cleanSlug)
        ->first();

    if ($page) {
        // If status is draft or page is unpublished, block public UI view (404)
        if (!$page->is_published || $page->status === 'draft') {
            abort(404);
        }

        // Check if page belongs to a Community and that Community is in draft or inactive
        $community = \App\Models\Community::where('page_id', $page->id)
            ->orWhere('slug', $cleanSlug)
            ->orWhere('slug', '/' . $cleanSlug)
            ->first();
        if ($community && (!$community->is_active || $community->status === 'draft')) {
            abort(404);
        }

        // Check if page belongs to a City and that City is in draft or inactive
        $city = \App\Models\City::where('page_id', $page->id)
            ->orWhere('slug', $cleanSlug)
            ->orWhere('slug', '/' . $cleanSlug)
            ->first();
        if ($city && (!$city->is_active || $city->status === 'draft')) {
            abort(404);
        }

        // Check if page belongs to a Project and that Project is in draft or inactive
        $project = \App\Models\Project::where('page_id', $page->id)
            ->orWhere('slug', $cleanSlug)
            ->orWhere('slug', '/' . $cleanSlug)
            ->first();
        if ($project && (!$project->is_active || $project->status === 'draft')) {
            abort(404);
        }

        // Check if a dedicated custom community blade file exists
        if (view()->exists('communities.' . $cleanSlug)) {
            return view('communities.' . $cleanSlug, compact('page'));
        }
        if (view()->exists($cleanSlug)) {
            return view($cleanSlug, compact('page'));
        }

        // Otherwise render universal dynamic community page
        return view('dynamic-page', compact('page'));
    }

    // Check if slug matches a standalone Project, Community, or City (even if Page record is missing)
    $project = \App\Models\Project::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->first();
    if ($project) {
        if (!$project->is_active || $project->status === 'draft') {
            abort(404);
        }
        if (view()->exists('communities.' . $cleanSlug)) {
            return view('communities.' . $cleanSlug);
        }
        if (view()->exists($cleanSlug)) {
            return view($cleanSlug);
        }
    }

    $community = \App\Models\Community::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->first();
    if ($community) {
        if (!$community->is_active || $community->status === 'draft') {
            abort(404);
        }
        if (view()->exists('communities.' . $cleanSlug)) {
            return view('communities.' . $cleanSlug);
        }
    }

    $city = \App\Models\City::where('slug', $cleanSlug)->orWhere('slug', '/' . $cleanSlug)->first();
    if ($city) {
        if (!$city->is_active || $city->status === 'draft') {
            abort(404);
        }
    }

    // Check if it matches a Blog post - 301 redirect to /blog/{slug}
    $slugVariants = [
        $cleanSlug,
        '/' . $cleanSlug,
        \Illuminate\Support\Str::slug($cleanSlug),
        ltrim(\Illuminate\Support\Str::slug($cleanSlug), '/'),
    ];
    $blog = \App\Models\Blog::whereIn('slug', $slugVariants)->first();
    if ($blog) {
        if (!$blog->is_published || $blog->status === 'draft') {
            abort(404);
        }
        return redirect('/blog/' . $blog->slug, 301);
    }

    // Check if it matches a Developer - 301 redirect to /developer/{slug}
    $dev = \App\Models\Developer::whereIn('slug', $slugVariants)->first();
    if ($dev) {
        if (!$dev->is_active || $dev->status === 'draft') {
            abort(404);
        }
        return redirect('/developer/' . $dev->slug, 301);
    }

    abort(404);
})->where('slug', '^(?!admin(\/|$))[a-zA-Z0-9_\-\/% ]+$')->name('pages.dynamic');


