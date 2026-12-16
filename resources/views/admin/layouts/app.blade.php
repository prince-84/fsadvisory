<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · Saima Admin</title>
    <meta name="description" content="Saima admin panel for managing website content, table of contents and leads.">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ file_exists(public_path('favicon.png')) ? filemtime(public_path('favicon.png')) : time() }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ file_exists(public_path('favicon.png')) ? filemtime(public_path('favicon.png')) : time() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : time() }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v={{ file_exists(public_path('favicon.png')) ? filemtime(public_path('favicon.png')) : time() }}">
    <script>
        if (!sessionStorage.getItem('saima_favicon_v2')) {
            fetch('{{ asset("favicon.ico") }}', { cache: 'reload', credentials: 'same-origin' }).catch(function(){});
            fetch('{{ asset("favicon.png") }}', { cache: 'reload', credentials: 'same-origin' }).catch(function(){});
            sessionStorage.setItem('saima_favicon_v2', '1');
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <!-- Summernote Lite WYSIWYG Editor Styles -->
    <link rel="stylesheet" href="{{ asset('vendor/summernote/summernote-lite.min.css') }}">
    <style>
        /* Summernote Clean Theme Overrides for Saima Admin */
        .note-editor.note-frame {
            border: 1px solid #d1d5db !important;
            border-radius: 8px !important;
            overflow: visible !important;
            background: #ffffff;
            font-family: inherit;
        }
        .note-editor.note-frame.codeview .note-editing-area .note-codable {
            background-color: #1f2937;
            color: #f3f4f6;
            font-family: monospace;
            padding: 12px;
        }
        .note-toolbar {
            background: #faf8f5 !important;
            border-bottom: 1px solid #e5e7eb !important;
            padding: 6px 10px !important;
            position: relative !important;
            z-index: 25 !important;
            overflow: visible !important;
        }
        .note-dropdown-menu, .note-editor .dropdown-menu {
            max-height: 380px !important;
            overflow-y: auto !important;
            z-index: 99999 !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
            background: #ffffff !important;
        }
        .note-dropdown-menu .dropdown-item, .note-dropdown-menu a {
            padding: 8px 14px !important;
            font-size: 13px !important;
            color: #1e293b !important;
            display: block !important;
            text-decoration: none !important;
        }
        .note-dropdown-menu .dropdown-item:hover, .note-dropdown-menu a:hover {
            background-color: #faf6f0 !important;
            color: #BFA16A !important;
        }
        .note-btn {
            border: 1px solid #e5e7eb !important;
            background: #ffffff !important;
            border-radius: 4px !important;
            padding: 4px 8px !important;
            font-size: 12px !important;
            color: #374151 !important;
        }
        .note-btn:hover, .note-btn.active {
            background: #faf6f0 !important;
            color: #BFA16A !important;
            border-color: #BFA16A !important;
        }
        .note-editable {
            font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
            font-size: 14.5px !important;
            font-weight: 400 !important;
            line-height: 1.6 !important;
            color: #2B2B2B !important;
            padding: 14px !important;
            background: #ffffff !important;
        }
        .note-editable h1, .note-editable h2, .note-editable h3, .note-editable h4, .note-editable h5, .note-editable h6 {
            color: #111827;
            margin-top: 0.5em;
            margin-bottom: 0.3em;
        }
        .note-editable h1 {
            font-size: 28px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            margin-top: 20px !important;
            margin-bottom: 12px !important;
            line-height: 1.25 !important;
        }
        .note-editable h2 {
            font-size: 24px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            margin-top: 18px !important;
            margin-bottom: 10px !important;
            line-height: 1.3 !important;
        }
        .note-editable h3 {
            font-size: 20px !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            margin-top: 14px !important;
            margin-bottom: 8px !important;
            line-height: 1.35 !important;
        }
        .note-editable h4 {
            font-size: 17px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            margin-top: 12px !important;
            margin-bottom: 6px !important;
            line-height: 1.4 !important;
        }
        .note-editable h5 {
            font-size: 15px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            margin-top: 10px !important;
            margin-bottom: 5px !important;
            line-height: 1.4 !important;
        }
        .note-editable h6 {
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #64748b !important;
            text-transform: uppercase !important;
            margin-top: 8px !important;
            margin-bottom: 4px !important;
            line-height: 1.4 !important;
        }
        .note-editable table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin: 12px 0 !important;
        }
        .note-editable table th,
        .note-editable table td {
            border: 1px solid #cbd5e1 !important;
            padding: 8px 12px !important;
            text-align: left !important;
        }
        .note-editable ul {
            list-style-type: disc !important;
            padding-left: 24px !important;
            margin: 10px 0 !important;
        }
        .note-editable ol {
            list-style-type: decimal !important;
            padding-left: 24px !important;
            margin: 10px 0 !important;
        }
        .note-editable li {
            margin-bottom: 4px !important;
        }
        .note-editable a {
            color: #BFA16A !important;
            text-decoration: underline !important;
        }
        .note-editable img {
            max-width: 100% !important;
            height: auto !important;
            border-radius: 6px !important;
            margin: 10px 0 !important;
        }
        .note-editable p {
            margin-bottom: 0.75em;
            font-weight: 400;
        }
        .note-editable strong, .note-editable b {
            font-weight: 700;
        }

        /* Image 1 Exact Site Settings Styling */
        .site-settings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 12px 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #BFA16A !important;
        }
        .site-settings-header svg {
            stroke: #BFA16A;
            opacity: 0.9;
        }
        .adm-nav-link.site-settings-link {
            font-size: 13.5px;
            font-weight: 500;
            color: #374151;
            padding: 11px 14px;
            border-radius: 12px;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }
        .adm-nav-link.site-settings-link svg {
            stroke: #6b7280;
            width: 19px;
            height: 19px;
        }
        .adm-nav-link.site-settings-link:hover {
            background: #f3f4f6;
            color: #111827;
        }
        .adm-nav-link.site-settings-link.is-active {
            background: #faf6f0 !important;
            color: #BFA16A !important;
            font-weight: 600;
            border-radius: 14px;
            border: 1px solid rgba(191, 161, 106, 0.25);
            box-shadow: none;
        }
        .adm-nav-link.site-settings-link.is-active::before {
            display: none !important;
        }
        .adm-nav-link.site-settings-link.is-active svg {
            stroke: #BFA16A !important;
            opacity: 1;
        }

        /* CMS Sidebar Complete Solid White Background & Thin Scrollbar (Patla Scrollbar) */
        .adm-sidebar {
            background: #ffffff !important;
            background-color: #ffffff !important;
            height: 100vh !important;
            max-height: 100vh !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            position: sticky !important;
            top: 0 !important;
            scrollbar-width: thin !important;
            scrollbar-color: #cbd5e1 #ffffff !important;
        }
        .adm-sidebar::-webkit-scrollbar {
            width: 4px !important;
        }
        .adm-sidebar::-webkit-scrollbar-track {
            background: #ffffff !important;
        }
        .adm-sidebar::-webkit-scrollbar-thumb {
            background: #cbd5e1 !important;
            border-radius: 99px !important;
        }
        .adm-sidebar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8 !important;
        }
        .adm-sidebar-foot {
            background: #ffffff !important;
            background-color: #ffffff !important;
            flex-shrink: 0 !important;
            padding-bottom: 24px !important;
        }
        .adm-sidebar-foot .adm-user {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $adminUser = auth()->user();
@endphp
<div class="adm-shell" id="admShell">
    <aside class="adm-sidebar" id="admSidebar" aria-label="Admin navigation">
        <a href="{{ route('admin.dashboard') }}" class="adm-brand" id="admBrandLink">
            <div class="adm-brand-mark" style="padding: 4px; display: flex; align-items: center; justify-content: center;">
                <img src="{{ asset('favicon.png') }}?v={{ file_exists(public_path('favicon.png')) ? filemtime(public_path('favicon.png')) : time() }}" alt="Saima" style="width: 22px; height: 22px; object-fit: contain;">
            </div>
            <div class="adm-brand-text">
                <strong>CMS</strong>
            </div>
        </a>

        <div class="adm-nav-label">Overview</div>
        <a href="{{ route('admin.dashboard') }}" id="navDashboard" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
            @include('admin.partials.icon', ['name' => 'grid']) Dashboard
        </a>

        <div class="adm-nav-label">Content</div>
        @if($adminUser->hasPermission('pages'))
            @php
                $isPagesActive = request()->routeIs('admin.pages.*');
                $isProjectsActive = request()->routeIs('admin.projects.*');
                $isCitiesActive = request()->routeIs('admin.cities.*');
                $isCommunitiesActive = request()->routeIs('admin.communities.*');
                $isDevelopersActive = request()->routeIs('admin.developers.*');
                $isAmenitiesActive = request()->routeIs('admin.amenities.*');
                $isBlogsActive = request()->routeIs('admin.blogs.*');
                $isGuidesActive = request()->routeIs('admin.guides.*');
                $isPlotsActive = request()->routeIs('admin.plots.*');
                $isListingsActive = request()->routeIs('admin.listings.*');
            @endphp
            <a href="{{ route('admin.pages.index') }}" id="navPages" class="adm-nav-link {{ $isPagesActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'file']) Pages
            </a>
            <a href="{{ route('admin.projects.index') }}" id="navProjects" class="adm-nav-link {{ $isProjectsActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'building']) Projects
            </a>
            <a href="{{ route('admin.cities.index') }}" id="navCities" class="adm-nav-link {{ $isCitiesActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'map-pin']) Cities
            </a>
            <a href="{{ route('admin.communities.index') }}" id="navCommunities" class="adm-nav-link {{ $isCommunitiesActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'compass']) Neighbourhood/Community
            </a>
            <a href="{{ route('admin.developers.index') }}" id="navDevelopers" class="adm-nav-link {{ $isDevelopersActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'developer']) Developer
            </a>
            <a href="{{ route('admin.blogs.index') }}" id="navBlogs" class="adm-nav-link {{ $isBlogsActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'book']) Blog
            </a>
            <a href="{{ route('admin.guides.index') }}" id="navGuides" class="adm-nav-link {{ $isGuidesActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'list']) Guide
            </a>
            <a href="{{ route('admin.plots.index') }}" id="navPlots" class="adm-nav-link {{ $isPlotsActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'map-pin']) Plot
            </a>
            <a href="{{ route('admin.listings.index') }}" id="navListings" class="adm-nav-link {{ $isListingsActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'building']) Listing
            </a>
            <a href="{{ route('admin.amenities.index') }}" id="navAmenities" class="adm-nav-link {{ $isAmenitiesActive ? 'is-active' : '' }}">
                @include('admin.partials.icon', ['name' => 'amenities', 'size' => 16]) Amenities
            </a>
        @endif


        {{-- SITE SETTINGS (Matching Image 1) --}}
        @if($adminUser->hasPermission('seo') || $adminUser->hasPermission('footer') || $adminUser->hasPermission('users') || $adminUser->hasPermission('audits'))
            <div class="site-settings-header">
                <span>SITE SETTINGS</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
            </div>

            @if($adminUser->hasPermission('seo'))
                <a href="{{ route('admin.seo.index') }}" id="navSeo" class="adm-nav-link site-settings-link {{ request()->routeIs('admin.seo.*') ? 'is-active' : '' }}">
                    @include('admin.partials.icon', ['name' => 'globe', 'size' => 19]) Global SEO & Indexing
                </a>
            @endif

            @if($adminUser->hasPermission('footer'))
                <a href="{{ route('admin.footer.index') }}" id="navFooter" class="adm-nav-link site-settings-link {{ request()->routeIs('admin.footer.*') ? 'is-active' : '' }}">
                    @include('admin.partials.icon', ['name' => 'panels', 'size' => 19]) Footer & Newsletter
                </a>
            @endif

            @if($adminUser->hasPermission('users'))
                <a href="{{ route('admin.users.index') }}" id="navUsers" class="adm-nav-link site-settings-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                    @include('admin.partials.icon', ['name' => 'users', 'size' => 19]) Users & Permissions
                </a>
            @endif

            @if($adminUser->hasPermission('audits'))
                <a href="{{ route('admin.audits.index') }}" id="navAudits" class="adm-nav-link site-settings-link {{ request()->routeIs('admin.audits.*') ? 'is-active' : '' }}">
                    @include('admin.partials.icon', ['name' => 'shield', 'size' => 19]) Audit Logs
                </a>
            @endif
        @endif

        <div class="adm-sidebar-foot">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="adm-nav-link" id="navViewSite">
                @include('admin.partials.icon', ['name' => 'globe']) View Website
            </a>
            <div class="adm-user">
                <div class="adm-avatar">{{ strtoupper(substr($adminUser->name ?? 'A', 0, 1)) }}</div>
                <div class="adm-user-info">
                    <strong>{{ $adminUser->name }}</strong>
                    <span>{{ $adminUser->email }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-ghost adm-btn-block" id="logoutBtn">
                    @include('admin.partials.icon', ['name' => 'logout']) Sign out
                </button>
            </form>
        </div>
    </aside>

    <main class="adm-main">
        <div class="adm-topbar">
            <div>
                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm adm-mobile-toggle" id="admNavToggle" aria-label="Open navigation" style="margin-bottom:12px">
                    @include('admin.partials.icon', ['name' => 'menu']) Menu
                </button>
                <div class="adm-eyebrow">@yield('eyebrow', 'Saima')</div>
                <h1 class="adm-title">@yield('heading')</h1>
                @hasSection('subheading')
                    <p class="adm-subtitle">@yield('subheading')</p>
                @endif
            </div>
            <div class="adm-actions">@yield('actions')</div>
        </div>

        @if(session('success'))
            <div class="adm-alert adm-alert-success" role="status">
                @include('admin.partials.icon', ['name' => 'check'])
                <div>{{ session('success') }}</div>
                <button type="button" class="adm-alert-close" aria-label="Dismiss" onclick="this.parentElement.remove()">×</button>
            </div>
        @endif
        @if(session('error'))
            <div class="adm-alert adm-alert-error" role="alert">
                @include('admin.partials.icon', ['name' => 'alert'])
                <div>{{ session('error') }}</div>
                <button type="button" class="adm-alert-close" aria-label="Dismiss" onclick="this.parentElement.remove()">×</button>
            </div>
        @endif
        @if($errors->any())
            <div class="adm-alert adm-alert-error" role="alert">
                @include('admin.partials.icon', ['name' => 'alert'])
                <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    // Mobile navigation
    document.getElementById('admNavToggle')?.addEventListener('click', (e) => {
        e.stopPropagation();
        document.getElementById('admShell').classList.toggle('is-nav-open');
    });
    document.addEventListener('click', (e) => {
        const shell = document.getElementById('admShell');
        if (shell.classList.contains('is-nav-open') && !e.target.closest('#admSidebar')) {
            shell.classList.remove('is-nav-open');
        }
    });
    // Confirm destructive actions
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm)) e.preventDefault();
        });
    });
    // Auto-dismiss success alerts
    setTimeout(() => document.querySelectorAll('.adm-alert-success').forEach((el) => {
        el.style.transition = 'opacity .4s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 400);
    }), 6000);
</script>

<style>
    /* Summernote Modal Backdrop & Centered Modal Dialogs (Link, Video, Help, etc.) */
    .note-modal-backdrop {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(15, 23, 42, 0.5) !important;
        backdrop-filter: blur(2px) !important;
        z-index: 99999 !important;
    }

    .note-modal {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 100000 !important;
        display: none !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 20px !important;
        box-sizing: border-box !important;
        background: transparent !important;
    }

    .note-modal.open,
    .note-modal[style*="display: block"] {
        display: flex !important;
    }

    .note-modal .note-modal-content {
        background: #ffffff !important;
        border-radius: 12px !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(0, 0, 0, 0.08) !important;
        border: 1px solid #e2e8f0 !important;
        max-width: 520px !important;
        width: 100% !important;
        margin: 0 auto !important;
        overflow: hidden !important;
        position: relative !important;
        animation: noteModalSlideIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    @keyframes noteModalSlideIn {
        from { opacity: 0; transform: scale(0.96) translateY(-10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    .note-modal .note-modal-header {
        padding: 16px 22px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        background: #fdfdfd !important;
    }

    .note-modal .note-modal-title {
        font-size: 16.5px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        margin: 0 !important;
        font-family: inherit !important;
    }

    .note-modal .note-modal-header .close {
        background: transparent !important;
        border: none !important;
        font-size: 22px !important;
        line-height: 1 !important;
        color: #64748b !important;
        cursor: pointer !important;
        padding: 4px 8px !important;
        border-radius: 6px !important;
        transition: color 0.15s, background-color 0.15s !important;
    }

    .note-modal .note-modal-header .close:hover {
        color: #0f172a !important;
        background-color: #f1f5f9 !important;
    }

    .note-modal .note-modal-body {
        padding: 22px !important;
        background: #ffffff !important;
    }

    .note-modal .note-form-group,
    .note-modal .form-group {
        margin-bottom: 16px !important;
    }

    .note-modal .note-form-label,
    .note-modal label {
        display: block !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #334155 !important;
        margin-bottom: 6px !important;
    }

    .note-modal .note-input,
    .note-modal .form-control {
        width: 100% !important;
        padding: 9px 12px !important;
        font-size: 14px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background-color: #f8fafc !important;
        color: #0f172a !important;
        box-sizing: border-box !important;
        outline: none !important;
        transition: border-color 0.15s, background-color 0.15s, box-shadow 0.15s !important;
    }

    .note-modal .note-input:focus,
    .note-modal .form-control:focus {
        border-color: #bfa16a !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(191, 161, 106, 0.18) !important;
    }

    .note-modal .sn-checkbox-open-in-new-window,
    .note-modal .sn-checkbox-use-protocol {
        margin-top: 10px !important;
        font-size: 13px !important;
        color: #475569 !important;
    }

    .note-modal .sn-checkbox-open-in-new-window label,
    .note-modal .sn-checkbox-use-protocol label {
        font-weight: 400 !important;
        cursor: pointer !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
    }

    .note-modal .sn-checkbox-open-in-new-window input[type="checkbox"],
    .note-modal .sn-checkbox-use-protocol input[type="checkbox"] {
        accent-color: #bfa16a !important;
        width: 16px !important;
        height: 16px !important;
        cursor: pointer !important;
        margin: 0 !important;
    }

    .note-modal .note-modal-footer {
        padding: 14px 22px !important;
        border-top: 1px solid #f1f5f9 !important;
        background: #fafaf9 !important;
        display: flex !important;
        justify-content: flex-end !important;
        align-items: center !important;
        gap: 10px !important;
    }

    .note-modal .note-link-btn,
    .note-modal .note-btn-primary {
        background: #bfa16a !important;
        color: #ffffff !important;
        border: 1px solid #bfa16a !important;
        border-radius: 8px !important;
        padding: 9px 20px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
        transition: background-color 0.15s, opacity 0.15s !important;
    }

    .note-modal .note-link-btn:not(:disabled):not(.disabled):hover,
    .note-modal .note-btn-primary:not(:disabled):not(.disabled):hover {
        background: #aa8c55 !important;
        border-color: #aa8c55 !important;
    }

    .note-modal .note-link-btn:disabled,
    .note-modal .note-btn-primary:disabled,
    .note-modal .note-link-btn.disabled {
        opacity: 0.55 !important;
        cursor: not-allowed !important;
        background: #cbd5e1 !important;
        border-color: #cbd5e1 !important;
        color: #64748b !important;
    }

    /* Active Hyperlink appearance inside editor */
    .note-editor .note-editing-area .note-editable a {
        color: #bfa16a !important;
        text-decoration: underline !important;
        font-weight: 600 !important;
        cursor: pointer !important;
    }

    /* Link Popover appearance when clicking on an existing link in editor */
    .note-popover.note-link-popover,
    .note-popover {
        z-index: 99999 !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
        padding: 4px 6px !important;
    }

    .note-popover .popover-content,
    .note-popover .note-popover-content {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        padding: 4px 8px !important;
    }

    .note-popover a {
        color: #bfa16a !important;
        font-size: 13px !important;
        text-decoration: underline !important;
        max-width: 250px !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
    }

    .note-popover .note-btn {
        padding: 4px 8px !important;
        font-size: 12px !important;
        border-radius: 4px !important;
    }

    /* Elevate active editor and its toolbar so dropdowns float on top of subsequent editors */
    .note-editor {
        position: relative !important;
        z-index: 10 !important;
    }
    .note-editor:focus-within,
    .note-editor:has(.note-btn-group.open),
    .note-editor:has(.note-btn-group.show),
    .note-editor:has(.note-dropdown-menu.show),
    .note-editor:has(.note-dropdown-menu[style*="display: block"]) {
        z-index: 9999 !important;
    }
    .note-toolbar {
        position: relative !important;
        z-index: 20 !important;
    }
    .note-btn-group.open,
    .note-btn-group.show {
        position: relative !important;
        z-index: 99999 !important;
    }

    /* Summernote Style Dropdown - compact, clean list matching user's reference (Image 1) */
    .note-dropdown-menu.note-check,
    .note-dropdown-menu {
        z-index: 999999 !important;
        max-height: none !important;
        overflow-y: visible !important;
        min-width: 135px !important;
        width: auto !important;
        padding: 4px 3px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 6px !important;
        box-shadow: 0 12px 28px -4px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.06) !important;
        background: #ffffff !important;
    }

    .note-dropdown-menu .dropdown-item,
    .note-dropdown-menu a {
        display: block !important;
        padding: 2px 10px !important;
        margin: 0 !important;
        text-decoration: none !important;
        color: #1e293b !important;
        border-radius: 4px !important;
        line-height: 1.2 !important;
        background: transparent !important;
        transition: background-color 0.15s ease !important;
    }

    .note-dropdown-menu .dropdown-item:hover,
    .note-dropdown-menu a:hover {
        background-color: #f1f5f9 !important;
    }

    .note-dropdown-menu p,
    .note-dropdown-menu .dropdown-item p {
        font-size: 14px !important;
        font-weight: 400 !important;
        margin: 0 !important;
        padding: 1px 0 !important;
        line-height: 1.25 !important;
        color: #1e293b !important;
    }

    .note-dropdown-menu blockquote,
    .note-dropdown-menu .dropdown-item blockquote {
        font-size: 13px !important;
        font-style: italic !important;
        margin: 0 !important;
        padding: 1px 0 1px 6px !important;
        border-left: 2px solid #cbd5e1 !important;
        line-height: 1.25 !important;
        color: #475569 !important;
    }

    .note-dropdown-menu pre,
    .note-dropdown-menu .dropdown-item pre {
        font-size: 12px !important;
        font-family: monospace !important;
        margin: 0 !important;
        padding: 1px 0 !important;
        line-height: 1.25 !important;
        color: #0f172a !important;
        background: transparent !important;
        border: none !important;
    }

    .note-dropdown-menu h1,
    .note-dropdown-menu .dropdown-item h1 {
        font-size: 17px !important;
        font-weight: 700 !important;
        margin: 0 !important;
        padding: 1px 0 !important;
        line-height: 1.2 !important;
        color: #1e293b !important;
    }

    .note-dropdown-menu h2,
    .note-dropdown-menu .dropdown-item h2 {
        font-size: 16px !important;
        font-weight: 700 !important;
        margin: 0 !important;
        padding: 1px 0 !important;
        line-height: 1.2 !important;
        color: #1e293b !important;
    }

    .note-dropdown-menu h3,
    .note-dropdown-menu .dropdown-item h3 {
        font-size: 15px !important;
        font-weight: 700 !important;
        margin: 0 !important;
        padding: 1px 0 !important;
        line-height: 1.2 !important;
        color: #1e293b !important;
    }

    .note-dropdown-menu h4,
    .note-dropdown-menu .dropdown-item h4 {
        font-size: 14px !important;
        font-weight: 700 !important;
        margin: 0 !important;
        padding: 1px 0 !important;
        line-height: 1.2 !important;
        color: #1e293b !important;
    }

    .note-dropdown-menu h5,
    .note-dropdown-menu .dropdown-item h5 {
        font-size: 13px !important;
        font-weight: 700 !important;
        margin: 0 !important;
        padding: 1px 0 !important;
        line-height: 1.2 !important;
        color: #1e293b !important;
    }

    .note-dropdown-menu h6,
    .note-dropdown-menu .dropdown-item h6 {
        font-size: 12px !important;
        font-weight: 700 !important;
        margin: 0 !important;
        padding: 1px 0 !important;
        line-height: 1.2 !important;
        color: #1e293b !important;
    }
</style>

<!-- jQuery & Summernote Lite Scripts -->
<script src="{{ asset('vendor/summernote/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('vendor/summernote/summernote-lite.min.js') }}?v={{ filemtime(public_path('vendor/summernote/summernote-lite.min.js')) }}"></script>
<script>
    if (typeof jQuery !== 'undefined' && typeof jQuery.summernote !== 'undefined') {
        jQuery.extend(jQuery.summernote.options, {
            dialogsInBody: true,
            dialogsFade: false
        });
    }

    $(document).ready(function() {
        function stripAutoTagAttrs(html) {
            if (!html || typeof html !== 'string') return html;
            return html
                .replace(/<(h[1-6])\b[^>]*>\s*(<(?:p|ul|ol|table|div|blockquote)\b[\s\S]*?<\/(?:p|ul|ol|table|div|blockquote)>)\s*<\/\1>/gi, '$2')
                .replace(/<table\s+class=["'](?:table\s+table-bordered|table-bordered\s+table|table|table-bordered)["']/gi, '<table')
                .replace(/<(h[1-6])\s+id=["'][^"']*["']/gi, '<$1')
                .replace(/\s+(?:id|class)=["']\s*["']/gi, '');
        }

        function cleanupImageModalsAndBackdrops() {
            $('.note-modal').each(function() {
                const $m = $(this);
                const isImageModal = $m.hasClass('image-dialog')
                    || $m.hasClass('note-image-dialog')
                    || $m.find('.note-image-input, .note-image-url, .note-image-btn').length > 0;
                if (isImageModal) {
                    $m.find('input[type="file"]').val('');
                    $m.removeClass('open').css('display', 'none').hide();
                }
            });
            if (!$('.note-modal.open:visible, .note-modal:visible').length) {
                $('.note-modal-backdrop, .modal-backdrop').remove();
                $('body').removeClass('modal-open').css('overflow', '');
            }
        }

        // Keep track of active Summernote editor and its saved range
        window.currentActiveSummernote = null;

        // Ensure active editor and its dropdowns always sit on top of neighboring editors
        $(document).on('click focusin mousedown', '.note-editor', function() {
            $('.note-editor').css('z-index', '10');
            $(this).css('z-index', '9999');
        });

        // Continuously save cursor range and track active editor on every click/typing
        $(document).on('focus in keyup mouseup click', '.note-editable', function() {
            const $ed = $(this).closest('.note-editor').prev('textarea.adm-summernote, textarea.summernote');
            if ($ed.length) {
                window.currentActiveSummernote = $ed;
                $ed.summernote('saveRange');
            }
        });

        // Capture native Range inside a Summernote editable element so images insert at exact cursor position
        function captureNativeRangeForEditor($editor) {
            if (!$editor || !$editor.length || window._insertingSummernoteImg) return;
            const editableEl = $editor.next('.note-editor').find('.note-editable')[0];
            if (!editableEl) return;
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0) {
                const r = sel.getRangeAt(0);
                if (editableEl.contains(r.commonAncestorContainer)) {
                    $editor.data('saved-native-range', r.cloneRange());
                }
            }
        }

        function insertImageAtSavedRange($editor, imageUrl) {
            const editableEl = $editor.next('.note-editor').find('.note-editable')[0];
            if (!editableEl) {
                $editor.summernote('insertImage', imageUrl);
                return;
            }

            const savedRange = $editor.data('saved-native-range');
            let targetRange = null;

            if (savedRange && editableEl.contains(savedRange.commonAncestorContainer)) {
                targetRange = savedRange.cloneRange();
            } else {
                targetRange = document.createRange();
                targetRange.selectNodeContents(editableEl);
                targetRange.collapse(false);
            }

            window._insertingSummernoteImg = true;
            try {
                editableEl.focus({ preventScroll: true });
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(targetRange);

                const img = document.createElement('img');
                img.src = imageUrl;
                img.loading = 'lazy';
                img.decoding = 'async';
                img.style.maxWidth = '100%';
                img.style.height = 'auto';
                img.style.borderRadius = '8px';
                img.style.margin = '15px 0';
                img.style.display = 'block';

                targetRange.deleteContents();
                targetRange.insertNode(img);

                const afterRange = document.createRange();
                afterRange.setStartAfter(img);
                afterRange.collapse(true);
                sel.removeAllRanges();
                sel.addRange(afterRange);
                $editor.data('saved-native-range', afterRange.cloneRange());
            } finally {
                window._insertingSummernoteImg = false;
            }
        }

        // Shared Client-Side Image -> WebP Converter (used by Summernote + all Admin file inputs)
        window.fsConvertImageFileToWebp = function(file, maxWidth, quality) {
            maxWidth = maxWidth || 1920;
            quality = quality || 0.84;
            return new Promise(function(resolve) {
                if (!file || !file.type || !file.type.startsWith('image/')) return resolve(file);
                const lower = (file.name || '').toLowerCase();
                if (file.type === 'image/webp' || file.type === 'image/svg+xml' || file.type === 'image/gif' || lower.endsWith('.webp') || lower.endsWith('.svg') || lower.endsWith('.gif')) {
                    return resolve(file);
                }
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const img = new Image();
                    img.onload = function() {
                        try {
                            let w = img.naturalWidth || img.width;
                            let h = img.naturalHeight || img.height;
                            if (w > maxWidth) {
                                h = Math.round(h * (maxWidth / w));
                                w = maxWidth;
                            }
                            const canvas = document.createElement('canvas');
                            canvas.width = w;
                            canvas.height = h;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0, w, h);
                            canvas.toBlob(function(blob) {
                                if (!blob) return resolve(file);
                                const baseName = (file.name || 'image').replace(/\.[^/.]+$/, '');
                                const webpFile = new File([blob], baseName + '.webp', { type: 'image/webp', lastModified: Date.now() });
                                resolve(webpFile);
                            }, 'image/webp', quality);
                        } catch (e) {
                            resolve(file);
                        }
                    };
                    img.onerror = function() { resolve(file); };
                    img.src = ev.target.result;
                };
                reader.onerror = function() { resolve(file); };
                reader.readAsDataURL(file);
            });
        };

        // Global Image Upload Handler for Summernote WYSIWYG
        window.uploadAndInsertSummernoteFile = function(file, $editor) {
            if (!file) return;

            // Target the designated editor, or last active, or first visible
            let $target = ($editor && $editor.length) ? $editor : window.currentActiveSummernote;
            if (!$target || !$target.length) {
                $target = $('textarea.adm-summernote:visible:first');
            }
            if (!$target || !$target.length) return;

            // Prevent duplicate simultaneous uploads
            if ($target.data('uploading-image')) return;
            $target.data('uploading-image', true);

            const origCursor = document.body.style.cursor;
            document.body.style.cursor = 'wait';

            window.fsConvertImageFileToWebp(file).then(function(webpFile) {
                const formData = new FormData();
                formData.append('image', webpFile || file);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}');

                $.ajax({
                    url: '{{ route("admin.upload-content-image") }}',
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        document.body.style.cursor = origCursor;
                        $target.data('uploading-image', false);
                        if (res && res.url) {
                            insertImageAtSavedRange($target, res.url);

                            // Keep textarea synchronized
                            const clean = stripAutoTagAttrs($target.summernote('code'));
                            $target.val(clean);

                            // Clean up image dialog if any
                            cleanupImageModalsAndBackdrops();
                        }
                    },
                    error: function(err) {
                        document.body.style.cursor = origCursor;
                        $target.data('uploading-image', false);
                        cleanupImageModalsAndBackdrops();
                        alert('Image upload failed: ' + (err.responseJSON?.message || 'Please check file size and format (max 15MB).'));
                    }
                });
            });
        };

        // Initialize Summernote on all textareas with .adm-summernote or .summernote
        function initSummernote(selector = '.adm-summernote, .summernote') {
            $(selector).each(function() {
                if (!$(this).data('summernote-initialized')) {
                    const customHeight = $(this).data('height') || 200;
                    const $thisTextarea = $(this);
                    let defaultStyleTags = [
                        { title: 'Normal', tag: 'p', className: '', value: 'p' },
                        { title: 'Quote', tag: 'blockquote', className: 'blockquote', value: 'blockquote' },
                        { title: 'Code', tag: 'pre', className: '', value: 'pre' },
                        { title: 'Header 1', tag: 'h1', className: '', value: 'h1' },
                        { title: 'Header 2', tag: 'h2', className: '', value: 'h2' },
                        { title: 'Header 3', tag: 'h3', className: '', value: 'h3' },
                        { title: 'Header 4', tag: 'h4', className: '', value: 'h4' },
                        { title: 'Header 5', tag: 'h5', className: '', value: 'h5' },
                        { title: 'Header 6', tag: 'h6', className: '', value: 'h6' }
                    ];

                    $thisTextarea.summernote({
                        height: customHeight,
                        minHeight: 120,
                        tabsize: 2,
                        dialogsInBody: true,
                        dialogsFade: false,
                        tableClassName: '', // Do NOT add default class="table table-bordered" to tables
                        toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['table', ['table']],
                            ['insert', ['link', 'picture', 'hr']],
                            ['view', ['fullscreen', 'codeview', 'help']]
                        ],
                        styleTags: defaultStyleTags,
                        callbacks: {
                            onInit: function() {
                                const editableEl = $thisTextarea.next('.note-editor').find('.note-editable')[0];
                                if (editableEl) {
                                    ['keyup', 'mouseup', 'click', 'input'].forEach(function(evt) {
                                        editableEl.addEventListener(evt, function() {
                                            captureNativeRangeForEditor($thisTextarea);
                                        });
                                    });
                                }
                                const ctx = $thisTextarea.data('summernote');
                                if (ctx && ctx.modules && ctx.modules.editor) {
                                    const origFormatBlock = ctx.modules.editor.formatBlock.bind(ctx.modules.editor);
                                    ctx.modules.editor.formatBlock = function(tagName, $target) {
                                        const range = ctx.modules.editor.createRange ? ctx.modules.editor.createRange() : null;
                                        if (!range || range.isCollapsed()) {
                                            return origFormatBlock(tagName, $target);
                                        }

                                        const sel = window.getSelection();
                                        if (!sel || !sel.rangeCount) {
                                            return origFormatBlock(tagName, $target);
                                        }

                                        const nativeRange = sel.getRangeAt(0);
                                        const selectedText = (sel.toString() || '').trim();
                                        if (!selectedText) {
                                            return origFormatBlock(tagName, $target);
                                        }

                                        const tag = (tagName || 'p').toLowerCase();

                                        const headingStyles = {
                                            'h1': { fontSize: '28px', fontWeight: '800', lineHeight: '1.2' },
                                            'h2': { fontSize: '24px', fontWeight: '700', lineHeight: '1.25' },
                                            'h3': { fontSize: '20px', fontWeight: '700', lineHeight: '1.3' },
                                            'h4': { fontSize: '17px', fontWeight: '700', lineHeight: '1.35' },
                                            'h5': { fontSize: '15px', fontWeight: '600', lineHeight: '1.4' },
                                            'h6': { fontSize: '13px', fontWeight: '600', lineHeight: '1.4', textTransform: 'uppercase' },
                                            'p':  { fontSize: 'inherit', fontWeight: 'normal', lineHeight: 'inherit', fontStyle: 'normal', textTransform: 'none' },
                                            'blockquote': { fontStyle: 'italic', color: '#475569' },
                                            'pre': { fontFamily: 'monospace', backgroundColor: '#f1f5f9', padding: '2px 4px', borderRadius: '4px' }
                                        };

                                        const conf = headingStyles[tag] || headingStyles['p'];
                                        const span = document.createElement('span');
                                        span.className = 'heading-inline heading-' + tag;
                                        span.style.display = 'inline';
                                        if (conf.fontSize) span.style.fontSize = conf.fontSize;
                                        if (conf.fontWeight) span.style.fontWeight = conf.fontWeight;
                                        if (conf.lineHeight) span.style.lineHeight = conf.lineHeight;
                                        if (conf.textTransform) span.style.textTransform = conf.textTransform;
                                        if (conf.fontStyle) span.style.fontStyle = conf.fontStyle;
                                        if (conf.fontFamily) span.style.fontFamily = conf.fontFamily;
                                        if (conf.backgroundColor) span.style.backgroundColor = conf.backgroundColor;
                                        if (conf.padding) span.style.padding = conf.padding;
                                        if (conf.borderRadius) span.style.borderRadius = conf.borderRadius;
                                        if (conf.color) span.style.color = conf.color;

                                        const extracted = nativeRange.extractContents();
                                        span.appendChild(extracted);

                                        // Unwrap any duplicate nested heading-inline spans
                                        $(span).find('.heading-inline').contents().unwrap();

                                        nativeRange.insertNode(span);

                                        // Keep selection on the newly styled text
                                        const newRange = document.createRange();
                                        newRange.selectNodeContents(span);
                                        sel.removeAllRanges();
                                        sel.addRange(newRange);

                                        ctx.modules.editor.saveRange();
                                        ctx.invoke('editor.afterCommand');
                                        const clean = stripAutoTagAttrs($thisTextarea.summernote('code'));
                                        $thisTextarea.val(clean);
                                    };
                                }
                            },
                            onFocus: function() {
                                window.currentActiveSummernote = $thisTextarea;
                                $thisTextarea.summernote('saveRange');
                            },
                            onImageUpload: function(files) {
                                for (let i = 0; i < files.length; i++) {
                                    window.uploadAndInsertSummernoteFile(files[i], $thisTextarea);
                                }
                            },
                            onChange: function(contents) {
                                const clean = stripAutoTagAttrs(contents);
                                $thisTextarea.val(clean);
                            },
                            onBlur: function() {
                                $thisTextarea.summernote('saveRange');
                            },
                            onKeyUp: function() {
                                $thisTextarea.summernote('saveRange');
                                captureNativeRangeForEditor($thisTextarea);
                            },
                            onMouseUp: function() {
                                $thisTextarea.summernote('saveRange');
                                captureNativeRangeForEditor($thisTextarea);
                            }
                        }
                    });
                    $thisTextarea.data('summernote-initialized', true);
                }
            });
        }

        initSummernote();

        // Capture native range before clicking any "Choose File & Insert Image" button
        $(document).on('mousedown', 'label[for^="content_img_file_"], label[for^="content_intro_file_"]', function() {
            const targetId = $(this).attr('for') || '';
            const secId = targetId.replace('content_img_file_', '').replace('content_intro_file_', '');
            const $editor = targetId.startsWith('content_intro_file_')
                ? $('#content_intro_' + secId)
                : $('#content_wysiwyg_' + secId);
            if ($editor.length) {
                window.currentActiveSummernote = $editor;
                captureNativeRangeForEditor($editor);
            }
        });

        // Intercept Summernote toolbar picture button to save range and open OS File Picker directly
        $(document).on('mousedown', '.note-btn[data-original-title="Picture"], .note-btn[aria-label="Picture"], button[data-name="picture"], button[data-event="showImageDialog"]', function() {
            const $editor = $(this).closest('.note-editor').prev('textarea.adm-summernote, textarea.summernote');
            if ($editor.length) {
                window.currentActiveSummernote = $editor;
                $editor.summernote('saveRange');
                captureNativeRangeForEditor($editor);
            }
        });

        $(document).on('click', '.note-btn[data-original-title="Picture"], .note-btn[aria-label="Picture"], button[data-name="picture"], button[data-event="showImageDialog"]', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            const $editor = $(this).closest('.note-editor').prev('textarea.adm-summernote, textarea.summernote');
            if ($editor.length) {
                window.currentActiveSummernote = $editor;
                $editor.summernote('saveRange');
                captureNativeRangeForEditor($editor);
            }
            let $hiddenInput = $('#summernote_global_file_picker');
            if (!$hiddenInput.length) {
                $hiddenInput = $('<input type="file" id="summernote_global_file_picker" accept="image/*" style="display:none;">').appendTo('body');
            }
            $hiddenInput.off('change').on('change', function() {
                if (this.files && this.files[0]) {
                    window.uploadAndInsertSummernoteFile(this.files[0], window.currentActiveSummernote || $editor);
                    this.value = '';
                }
            });
            $hiddenInput.trigger('click');
            cleanupImageModalsAndBackdrops();
            return false;
        });

        // Fallback: If file is selected inside any Summernote modal, upload immediately to active editor
        $(document).on('change', '.note-modal input[type="file"]', function() {
            if (this.files && this.files[0]) {
                window.uploadAndInsertSummernoteFile(this.files[0], window.currentActiveSummernote);
                cleanupImageModalsAndBackdrops();
            }
        });

        // Ensure range is preserved when clicking Link button so selected text and range are captured
        $(document).on('mousedown', '.note-btn[data-original-title*="Link"], .note-btn[aria-label*="Link"], button[data-name="link"], button[data-event="showLinkDialog"]', function() {
            const $editor = $(this).closest('.note-editor').prev('textarea.adm-summernote, textarea.summernote');
            if ($editor.length) {
                window.currentActiveSummernote = $editor;
                $editor.summernote('saveRange');
            }
        });

        // Dismiss modal safely when clicking backdrop
        $(document).on('click', '.note-modal-backdrop', function() {
            $('.note-modal').removeClass('open').hide();
            $(this).hide();
        });

        // Sync textarea and range when link dialog finishes
        $(document).on('note.modal.hide', '.link-dialog', function() {
            if (window.currentActiveSummernote && window.currentActiveSummernote.length) {
                const clean = stripAutoTagAttrs(window.currentActiveSummernote.summernote('code'));
                window.currentActiveSummernote.val(clean);
            }
        });

        // Ensure clean pure tags when toggling Code View
        $(document).on('click', '.note-btn[data-original-title="Code View"], .note-btn[aria-label="Code View"], .btn-codeview', function() {
            const $editor = $(this).closest('.note-editor').prev('textarea.adm-summernote, textarea.summernote');
            if ($editor.length) {
                setTimeout(function() {
                    const $codable = $editor.next('.note-editor').find('textarea.note-codable');
                    if ($codable.length) {
                        const val = stripAutoTagAttrs($codable.val());
                        $codable.val(val);
                        $editor.val(val);
                    }
                }, 30);
            }
        });

        // Ensure cursor location is preserved before toolbar table dropdown or dimension picker is clicked
        $(document).on('mousedown', '.note-btn[aria-label="Table"], .note-btn[data-original-title="Table"], .note-table .dropdown-toggle', function() {
            const $editor = $(this).closest('.note-editor').prev('textarea.adm-summernote, textarea.summernote');
            if ($editor.length) {
                $editor.summernote('saveRange');
            }
        });

        $(document).on('mousedown', '.note-dimension-picker-mousecatcher', function() {
            const $editor = $(this).closest('.note-editor').prev('textarea.adm-summernote, textarea.summernote');
            if ($editor.length) {
                $editor.summernote('restoreRange');
            }
        });

        // Global Auto-WebP Converter for ALL Admin Image File Inputs
        window._fsPendingWebpConversions = 0;
        document.addEventListener('change', async function(e) {
            const input = e.target;
            if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
            if (!input.files || !input.files.length) return;
            if (input.dataset.webpDone === '1' || input.dataset.noWebp === '1') {
                input.dataset.webpDone = '0';
                return;
            }
            const inlineOnChange = input.getAttribute('onchange') || '';
            if (inlineOnChange.includes('convertFileInputToWebp')) return;
            if (input.id === 'summernote_global_file_picker' || input.closest('.note-modal')) return;

            const files = Array.from(input.files);
            const needsConversion = files.some(f => f.type && f.type.startsWith('image/') && !['image/webp', 'image/svg+xml', 'image/gif'].includes(f.type));
            if (!needsConversion) return;

            e.stopImmediatePropagation();
            window._fsPendingWebpConversions++;
            input.dataset.webpConverting = '1';
            try {
                const dt = new DataTransfer();
                for (const f of files) {
                    const converted = await window.fsConvertImageFileToWebp(f);
                    dt.items.add(converted);
                }
                input.dataset.webpDone = '1';
                input.files = dt.files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            } finally {
                delete input.dataset.webpConverting;
                window._fsPendingWebpConversions = Math.max(0, window._fsPendingWebpConversions - 1);
            }
        }, true);

        // Ensure Summernote code is cleaned and synced before any form submission
        $('form').on('submit', function(e) {
            if (window._fsPendingWebpConversions > 0) {
                e.preventDefault();
                const form = this;
                const waitTimer = setInterval(function() {
                    if (window._fsPendingWebpConversions <= 0) {
                        clearInterval(waitTimer);
                        form.submit();
                    }
                }, 100);
                return false;
            }
            $('.adm-summernote, .summernote').each(function() {
                if ($(this).data('summernote')) {
                    const clean = stripAutoTagAttrs($(this).summernote('code'));
                    $(this).val(clean);
                }
            });
        });

        // Expose initSummernote globally for dynamically shown elements/tabs
        window.initSummernote = initSummernote;
    });
</script>
@stack('scripts')
</body>
</html>
