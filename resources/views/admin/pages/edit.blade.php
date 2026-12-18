@extends('admin.layouts.app')

@php
    $isProjectEdit = request()->routeIs('admin.projects.*') || !empty($isProjectContext) || request('from') === 'project';
    $isGuideEdit = !empty($isGuideEdit) || request()->routeIs('admin.guides.*');
    $isPlotEdit = !empty($isPlotEdit) || request()->routeIs('admin.plots.*');
    $isListingEdit = !empty($isListingEdit) || request()->routeIs('admin.listings.*');
    $projectObj = $linkedProject ?? ($project ?? null);
    $guideObj = $guideObj ?? null;
    $plotObj = $plotObj ?? null;
    $listingObj = $listingObj ?? null;
    $isGuidesMainPage = !$isGuideEdit && (($page->slug ?? '') === 'guides');
    $isPlotsMainPage = !$isPlotEdit && (($page->slug ?? '') === 'plots');
    if (!isset($allAmenities) || $allAmenities->isEmpty()) {
        try {
            $allAmenities = \App\Models\Amenity::where('is_active', true)->orderBy('order', 'asc')->orderBy('name', 'asc')->get();
        } catch (\Throwable $e) {
            $allAmenities = collect();
        }
    }
@endphp

@section('title', $isListingEdit ? ($listingObj ? 'Manage ' . $listingObj->title : 'Add Listing') : ($isPlotEdit ? ($plotObj ? 'Manage ' . $plotObj->title : 'Add Plot') : ($isGuideEdit ? ($guideObj ? 'Manage ' . $guideObj->title : 'Add Guide') : ('Manage ' . ($isProjectEdit && $projectObj ? $projectObj->title : $page->title)))))

@push('styles')
<style>
    /* Hide old bulky topbar on edit page */
    .adm-topbar { display: none !important; }

    /* Screenshot 2 Clean Edit Layout Container */
    .adm-edit-layout {
        display: flex;
        align-items: flex-start;
        gap: 32px;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        padding: 28px 32px 36px;
    }

    /* Left Sidebar Tabs (Screenshot 2 Clean Vertical Style) */
    .adm-edit-layout > #pageSectionTabs {
        flex: 0 0 240px !important;
        width: 240px !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 4px !important;
        margin: 0 !important;
        position: sticky !important;
        top: 20px !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }

    .adm-edit-layout > #pageSectionTabs .adm-tab {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        border-radius: 10px !important;
        padding: 12px 16px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        display: flex;
        align-items: center !important;
        gap: 12px !important;
        width: 100% !important;
        text-align: left !important;
        cursor: pointer !important;
        transition: all 0.18s ease !important;
        position: relative !important;
    }

    .adm-edit-layout > #pageSectionTabs .adm-tab.is-hidden,
    .adm-edit-layout > #pageSectionTabs .adm-tab-draggable.is-hidden {
        display: none !important;
    }

    .adm-edit-layout > #pageSectionTabs .adm-tab svg {
        width: 17px !important;
        height: 17px !important;
        stroke: #94a3b8 !important;
        flex-shrink: 0 !important;
        transition: stroke 0.18s ease !important;
    }

    .adm-edit-layout > #pageSectionTabs .adm-tab:hover {
        background: #f8fafc !important;
        color: #1e293b !important;
        transform: none !important;
    }

    .adm-edit-layout > #pageSectionTabs .adm-tab:hover svg {
        stroke: #64748b !important;
    }

    /* Active Tab (FS Brand Golden Accent) */
    .adm-edit-layout > #pageSectionTabs .adm-tab.is-active {
        background: #faf6f0 !important;
        color: #BFA16A !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        border-radius: 10px !important;
    }

    .adm-edit-layout > #pageSectionTabs .adm-tab.is-active svg {
        stroke: #BFA16A !important;
    }

    .adm-edit-layout > #pageSectionTabs .adm-tab.is-active::after {
        content: '';
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 6px;
        height: 6px;
        border-top: 2px solid #BFA16A;
        border-right: 2px solid #BFA16A;
        transform: translateY(-50%) rotate(45deg);
    }

    .adm-tab-drag-handle {
        display: none !important;
    }

    .adm-tab-draggable {
        cursor: pointer !important;
    }

    /* Right Form Area */
    .adm-edit-layout > #pageEditForm {
        flex: 1 1 0 !important;
        min-width: 0 !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 0 20px 0 !important;
        height: auto !important;
        max-height: calc(100vh - 140px) !important;
        overflow-y: auto !important;
    }

    /* Simplified Content Cards */
    .adm-edit-layout .adm-card {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }

    .adm-edit-layout .adm-card-head {
        background: transparent !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 0 0 16px 0 !important;
        margin-bottom: 24px !important;
    }

    .adm-edit-layout .adm-card-head h2 {
        font-size: 17px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        margin: 0 0 4px 0 !important;
    }

    .adm-edit-layout .adm-card-head p {
        font-size: 13px !important;
        color: #8c9ba5 !important;
        margin: 0 !important;
    }

    .adm-edit-layout .adm-card-body {
        padding: 0 !important;
    }

    /* Clean Input Fields matching Screenshot 2 */
    .adm-edit-layout .adm-input,
    .adm-edit-layout .adm-textarea,
    .adm-edit-layout .adm-select {
        background: #f8fafc !important;
        border: 1px solid #f1f5f9 !important;
        border-radius: 8px !important;
        padding: 10px 14px !important;
        font-size: 14px !important;
        color: #1e293b !important;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
    }

    .adm-edit-layout .adm-input:focus,
    .adm-edit-layout .adm-textarea:focus,
    .adm-edit-layout .adm-select:focus {
        background: #ffffff !important;
        border-color: #BFA16A !important;
        outline: none !important;
        box-shadow: 0 0 0 3px rgba(191, 161, 106, 0.18) !important;
    }

    .adm-edit-layout .adm-label {
        font-size: 13.5px !important;
        font-weight: 500 !important;
        color: #334155 !important;
        margin-bottom: 6px !important;
    }

    .adm-edit-layout .adm-help {
        font-size: 12px !important;
        color: #94a3b8 !important;
        margin-top: 4px !important;
    }

    /* Save Changes Button Bar */
    .adm-edit-layout .adm-sticky-save {
        position: sticky !important;
        bottom: 14px !important;
        z-index: 99 !important;
        background: #ffffff !important;
        border: 1.5px solid #d4c7b5 !important;
        border-radius: 12px !important;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.14), 0 2px 6px rgba(0, 0, 0, 0.05) !important;
        padding: 12px 22px !important;
        margin-top: 20px !important;
        margin-bottom: 8px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }

    .adm-edit-layout .adm-btn-primary,
    #savePageBtn {
        background: #BFA16A !important;
        border-color: #BFA16A !important;
        border-radius: 8px !important;
        padding: 10px 24px !important;
        font-weight: 700 !important;
        font-size: 13.5px !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(191, 161, 106, 0.35) !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        cursor: pointer !important;
        transition: background 0.2s ease, transform 0.15s ease !important;
    }

    .adm-edit-layout .adm-btn-primary:hover,
    #savePageBtn:hover {
        background: #aa8d58 !important;
        border-color: #aa8d58 !important;
        transform: translateY(-1px) !important;
    }

    #savePageBtn *,
    #savePageBtn span,
    #saveBtnText,
    #savePageBtn svg {
        color: #ffffff !important;
        fill: none !important;
        stroke: #ffffff !important;
    }
</style>
@endpush

@section('content')
<!-- Screenshot 2 Pattern: Breadcrumbs & Page Heading -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:14px;">
    <div>
        <h1 style="font-size:20px; font-weight:700; color:#1e293b; margin:0 0 4px 0; font-family:var(--font-display, 'Outfit', sans-serif); letter-spacing:-0.01em;">
            @if($isListingEdit)
                {{ $listingObj ? 'Manage ' . $listingObj->title : 'Add Listing' }}
            @elseif($isPlotEdit)
                {{ $plotObj ? 'Manage ' . $plotObj->title : 'Add Plot' }}
            @elseif($isGuideEdit)
                {{ $guideObj ? 'Manage ' . $guideObj->title : 'Add Guide' }}
            @else
                Manage {{ $isProjectEdit && $projectObj ? $projectObj->title : $page->title }}
            @endif
        </h1>
        <div style="font-size:13px; color:#8c9ba5; font-weight:400;">
            @if($isListingEdit)
                Home &ndash; Listing &ndash; {{ $listingObj ? 'Manage ' . $listingObj->title : 'Add Listing' }}
            @elseif($isPlotEdit)
                Home &ndash; Plot &ndash; {{ $plotObj ? 'Manage ' . $plotObj->title : 'Add Plot' }}
            @elseif($isGuideEdit)
                Home &ndash; Guide &ndash; {{ $guideObj ? 'Manage ' . $guideObj->title : 'Add Guide' }}
            @elseif($isProjectEdit)
                Home &ndash; Projects &ndash; Manage {{ $projectObj ? $projectObj->title : $page->title }}
            @else
                Home &ndash; Pages &ndash; Manage {{ $page->title }}
            @endif
        </div>
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
        @if($isListingEdit)
            <a href="{{ route('admin.listings.index') }}" class="adm-btn" style="background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-size:13px; font-weight:600; padding:8px 16px; border-radius:8px; display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Back to Listings
            </a>
        @elseif($isPlotEdit)
            <a href="{{ route('admin.plots.index') }}" class="adm-btn" style="background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-size:13px; font-weight:600; padding:8px 16px; border-radius:8px; display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Back to Plots
            </a>
        @elseif($isGuideEdit)
            <a href="{{ route('admin.guides.index') }}" class="adm-btn" style="background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-size:13px; font-weight:600; padding:8px 16px; border-radius:8px; display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Back to Guides
            </a>
        @elseif($isProjectEdit)
            <a href="{{ route('admin.projects.index') }}" class="adm-btn" style="background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-size:13px; font-weight:600; padding:8px 16px; border-radius:8px; display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Back to Projects
            </a>
        @else
            <a href="{{ route('admin.pages.index') }}" class="adm-btn" style="background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-size:13px; font-weight:600; padding:8px 16px; border-radius:8px; display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Back to Pages
            </a>
        @endif
        @php
            $rawPageSlug = trim($page->slug ?? '', '/');
            $cleanProjSlug = ltrim(preg_replace('#^project/#', '', $rawPageSlug), '/');
            $cleanGuideSlug = $guideObj ? ltrim($guideObj->slug, '/') : ltrim(preg_replace('#^guide/#', '', $rawPageSlug), '/');
            $cleanPlotSlug = $plotObj ? ltrim($plotObj->slug, '/') : ltrim(preg_replace('#^plot/#', '', $rawPageSlug), '/');
            $listingsMainSlug = ltrim(\App\Models\Page::listingsMainSlug(), '/');
            $cleanListingSlug = $listingObj ? ltrim($listingObj->slug, '/') : ltrim(preg_replace('#^listing/#', '', $rawPageSlug), '/');
            $isProjPage = !$isGuideEdit && !$isPlotEdit && !$isListingEdit && (($isProjectEdit ?? false) || in_array($cleanProjSlug, \App\Models\Page::projectSlugs(), true) || \App\Models\Project::where('page_id', $page->id)->exists());
            $liveUrl = $isListingEdit
                ? ($cleanListingSlug ? url('/' . $listingsMainSlug . '/' . $cleanListingSlug) : url('/' . $listingsMainSlug . '/[slug]'))
                : ($isPlotEdit
                    ? ($cleanPlotSlug ? url('/plot/' . $cleanPlotSlug) : url('/plot/[slug]'))
                    : ($isGuideEdit
                        ? ($cleanGuideSlug ? url('/guide/' . $cleanGuideSlug) : url('/guide/[slug]'))
                        : ($isProjPage ? url('/project/' . $cleanProjSlug) : url($page->slug === '/' ? '' : $page->slug))));
        @endphp
        @if((!$isGuideEdit || $guideObj) && (!$isPlotEdit || $plotObj) && (!$isListingEdit || $listingObj))
        <a href="{{ $liveUrl }}" target="_blank" rel="noopener" class="adm-btn" style="background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-size:13px; font-weight:600; padding:8px 16px; border-radius:8px; display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            View Live Page
        </a>
        @endif
    </div>
</div>

<!-- Page URL Card Banner (FS Brand Golden Accent) -->
<div style="background:#ffffff; border-radius:14px; border:1px solid #f1f5f9; box-shadow:0 1px 3px rgba(0,0,0,0.03); padding:14px 20px; margin-bottom:22px; display:flex; align-items:center; gap:12px; font-size:14px;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#BFA16A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
    </svg>
    <span style="font-weight:600; color:#475569;">Page URL:</span>
    <a href="{{ $liveUrl }}" target="_blank" rel="noopener" style="color:#BFA16A; text-decoration:none; font-weight:600; word-break:break-all;">
        {{ $liveUrl }}
    </a>
</div>

@php
    $currentTab = request('tab', 'general');
    $allSections = $page->sections->sortBy('order');
    if (in_array($page->slug, ['about-us', 'about_us'], true)) {
        $allSections = $allSections->reject(fn($s) => in_array($s->section_key, ['content', 'overview'], true));
    }
    $heroSection = $page->section('hero');
    $otherSections = $allSections->reject(fn($s) => $s->section_key === 'hero');
    $selectedSectionKeysJson = json_encode($allSections->filter(function($s) {
        return $s->is_active !== false && $s->is_active !== 0;
    })->pluck('section_key')->values()->all());
@endphp

<div class="adm-edit-layout">
<!-- Navigation Tabs for Page Sections (Draggable Reorderable) -->
<div class="adm-tabs" id="pageSectionTabs" role="tablist">
    <button type="button" class="adm-tab {{ $currentTab === 'general' ? 'is-active' : '' }}" onclick="switchTab('general')" data-tab-id="general">
        @include('admin.partials.icon', ['name' => 'grid'])
        <span>General Settings</span>
    </button>

    <div class="adm-draggable-tabs-group" id="draggableTabsContainer">
        @foreach($allSections as $sec)
            @php
                $iconName = match($sec->section_key) {
                    'hero'              => 'spark',
                    'highlights'        => 'trend',
                    'watch_stories'     => 'spark',
                    'communities'       => 'grid',
                    'overview', 'content' => 'edit',
                    'investment'        => 'shield',
                    'overview_location' => 'globe',
                    'payment_methods'   => 'lock',
                    'floor_plans'       => 'grid',
                    'floor_plan'        => 'grid',
                    'payment_plan'      => 'trend',
                    'gallery'           => 'spark',
                    'master_plan'       => 'globe',
                    'location'          => 'globe',
                    'about'             => 'book',
                    'amenities'         => 'spark',
                    'faq'               => 'list',
                    'contact'           => 'mail',
                    default             => 'edit'
                };
                $isActiveSec = ($sec->is_active !== false && $sec->is_active !== 0 && in_array($sec->section_key, json_decode($selectedSectionKeysJson, true) ?? [], true));
            @endphp
            <button type="button"
                    class="adm-tab adm-tab-draggable {{ $currentTab === $sec->section_key ? 'is-active' : '' }} {{ $isActiveSec ? '' : 'is-hidden' }}"
                    onclick="handleTabClick(event, '{{ $sec->section_key }}')"
                    data-tab-id="{{ $sec->section_key }}"
                    data-section-key="{{ $sec->section_key }}"
                    style="{{ $isActiveSec ? 'display:flex !important;' : 'display:none !important;' }}"
                    draggable="true"
                    title="Drag to reorder this section on the page">
                <span class="adm-tab-drag-handle" title="Drag to reorder">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                    </svg>
                </span>
                @include('admin.partials.icon', ['name' => $iconName])
                <span>{{ ($sec->section_key === 'about' && $isProjectEdit) ? 'Short Content' : (($isGuidesMainPage && $sec->section_key === 'communities') ? 'Guide Cards' : (($isPlotsMainPage && $sec->section_key === 'communities') ? 'Plot Cards' : $sec->section_name)) }}</span>
            </button>
        @endforeach
    </div>

    <button type="button" class="adm-tab {{ $currentTab === 'seo' ? 'is-active' : '' }}" onclick="switchTab('seo')" data-tab-id="seo">
        @include('admin.partials.icon', ['name' => 'search'])
        <span>SEO &amp; Meta</span>
    </button>

    <span id="tabReorderToast" class="adm-tab-toast" style="display:none;">
        ✓ Section order updated
    </span>
</div>

<!-- Main Edit Form -->
<form method="POST" action="{{ $isListingEdit ? ($listingObj ? route('admin.listings.update', $listingObj) : route('admin.listings.store')) : ($isPlotEdit ? ($plotObj ? route('admin.plots.update', $plotObj) : route('admin.plots.store')) : ($isGuideEdit ? ($guideObj ? route('admin.guides.update', $guideObj) : route('admin.guides.store')) : ($isProjectEdit && $projectObj ? route('admin.projects.update', $projectObj) : route('admin.pages.update', $page)))) }}" id="pageEditForm" enctype="multipart/form-data" novalidate>
    @csrf
    @if((!$isGuideEdit || $guideObj) && (!$isPlotEdit || $plotObj) && (!$isListingEdit || $listingObj))
        @method('PUT')
    @endif
    @if($isProjectEdit && $projectObj)
        <input type="hidden" name="from_project" value="1">
        <input type="hidden" name="project_id" value="{{ $projectObj->id }}">
    @endif
    <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $currentTab }}">
    <div id="sectionOrderInputs">
        @foreach($allSections as $sec)
            <input type="hidden" name="section_order[]" value="{{ $sec->section_key }}" id="so_{{ $sec->section_key }}">
        @endforeach
    </div>
    <div id="sectionVisibleInputs">
        @foreach($allSections as $sec)
            <input type="hidden" name="section_visible[{{ $sec->section_key }}]" value="{{ ($sec->is_visible ?? true) ? 1 : 0 }}" id="sv_{{ $sec->section_key }}">
        @endforeach
    </div>
    <style>
        .adm-visbar { display:flex; justify-content:flex-end; align-items:center; gap:8px; margin: 0 0 10px 0; }
        .adm-vis-label { font-size:11.5px; font-weight:600; color:#64748b; }
        .adm-vis-switch { position:relative; width:34px; height:19px; border-radius:20px; border:none; background:#cbd5e1; cursor:pointer; padding:0; transition:background .2s; flex-shrink:0; }
        .adm-vis-switch::after { content:''; position:absolute; top:2px; left:2px; width:15px; height:15px; border-radius:50%; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.25); transition:transform .2s; }
        .adm-vis-switch.is-on { background:#BFA16A; }
        .adm-vis-switch.is-on::after { transform:translateX(15px); }
        .tab-pane.adm-sec-off .adm-card { opacity:.6; }
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var csrf = document.querySelector('input[name="_token"]')?.value;
        var visUrlTpl = "{{ $page->exists ? route('admin.pages.section-visibility', ['page' => $page, 'sectionKey' => '__KEY__']) : '' }}";
        document.querySelectorAll('.tab-pane[id^="tab-"]').forEach(function (pane) {
            var key = pane.id.replace('tab-', '');
            var input = document.getElementById('sv_' + key);
            if (!input || pane.querySelector('.adm-visbar')) return;
            var on = input.value !== '0';
            var bar = document.createElement('div');
            bar.className = 'adm-visbar';
            bar.innerHTML = '<span class="adm-vis-label"></span><button type="button" class="adm-vis-switch" aria-label="Visible on site"></button>';
            var label = bar.querySelector('.adm-vis-label');
            var sw = bar.querySelector('.adm-vis-switch');
            function paint() {
                sw.classList.toggle('is-on', on);
                pane.classList.toggle('adm-sec-off', !on);
                label.textContent = on ? 'Visible on site' : 'Hidden on site';
            }
            sw.addEventListener('click', function () {
                on = !on;
                input.value = on ? 1 : 0;
                paint();
                if (csrf && visUrlTpl) {
                    var fd = new FormData();
                    fd.append('_token', csrf);
                    fd.append('visible', on ? 1 : 0);
                    fetch(visUrlTpl.replace('__KEY__', encodeURIComponent(key)), { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } }).catch(function () {});
                }
            });
            paint();
            var card = pane.querySelector('.adm-card');
            if (card) card.parentNode.insertBefore(bar, card); else pane.insertBefore(bar, pane.firstChild);
        });
    });
    </script>

    <!-- 1. GENERAL TAB -->
    <div id="tab-general" class="tab-pane {{ $currentTab === 'general' ? 'active' : '' }}">
        <div class="adm-card">
            <div class="adm-card-head" style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <h2>General Configuration</h2>
                    <p>Configure page title, URL routing slug, navbar visibility, and publish state.</p>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="adm-chip" style="font-size:11px; font-weight:600; background:#f1f5f9; color:#64748b; padding:3px 8px; border-radius:6px; text-transform:uppercase;">card &amp; page</span>

                    <!-- Status Dropdown Button -->
                    @php
                        $currStatus = $page->status ?: ($page->is_published ? 'publish' : 'draft');
                        $badgeConfig = match($currStatus) {
                            'sold_out' => ['bg' => '#fef2f2', 'border' => '#fecaca', 'color' => '#b91c1c', 'dot' => '#ef4444', 'label' => 'Sold out'],
                            'draft'    => ['bg' => '#fffbeb', 'border' => '#fde68a', 'color' => '#b45309', 'dot' => '#f59e0b', 'label' => 'Draft'],
                            default    => ['bg' => '#f0fdf4', 'border' => '#bbf7d0', 'color' => '#15803d', 'dot' => '#22c55e', 'label' => 'Publish'],
                        };
                    @endphp
                    <div class="adm-status-dropdown-wrap" style="position:relative; display:inline-block;">
                        <input type="hidden" name="status" id="edit_page_status" value="{{ $currStatus }}">
                        <button type="button" id="edit_page_status_btn" class="adm-status-btn" onclick="toggleStatusDropdown('edit_page_status_menu')" style="display:inline-flex; align-items:center; gap:8px; padding:6px 14px; font-size:12.5px; font-weight:700; border-radius:8px; cursor:pointer; border:1px solid {{ $badgeConfig['border'] }}; background:{{ $badgeConfig['bg'] }}; color:{{ $badgeConfig['color'] }}; transition:all 0.15s ease;">
                            <span class="status-dot" style="width:7px; height:7px; border-radius:50%; background:{{ $badgeConfig['dot'] }};"></span>
                            <span id="edit_page_status_label">{{ $badgeConfig['label'] }}</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-left:2px;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                        <div id="edit_page_status_menu" class="adm-status-menu" style="display:none; position:absolute; right:0; top:calc(100% + 6px); background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.05); min-width:140px; padding:6px; z-index:9999;">
                            <button type="button" onclick="selectFormStatus('publish', 'Publish', '#f0fdf4', '#bbf7d0', '#15803d', '#22c55e', 'edit_page_status', 'edit_page_status_btn', 'edit_page_status_label', 'edit_page_status_menu')" class="adm-status-opt" style="display:flex; align-items:center; gap:8px; width:100%; padding:7px 10px; font-size:13px; font-weight:600; border:none; background:none; border-radius:6px; cursor:pointer; color:#15803d; text-align:left;">
                                <span style="width:7px; height:7px; border-radius:50%; background:#22c55e;"></span> Publish
                            </button>
                            <button type="button" onclick="selectFormStatus('draft', 'Draft', '#fffbeb', '#fde68a', '#b45309', '#f59e0b', 'edit_page_status', 'edit_page_status_btn', 'edit_page_status_label', 'edit_page_status_menu')" class="adm-status-opt" style="display:flex; align-items:center; gap:8px; width:100%; padding:7px 10px; font-size:13px; font-weight:600; border:none; background:none; border-radius:6px; cursor:pointer; color:#b45309; text-align:left;">
                                <span style="width:7px; height:7px; border-radius:50%; background:#f59e0b;"></span> Draft
                            </button>
                            <button type="button" onclick="selectFormStatus('sold_out', 'Sold out', '#fef2f2', '#fecaca', '#b91c1c', '#ef4444', 'edit_page_status', 'edit_page_status_btn', 'edit_page_status_label', 'edit_page_status_menu')" class="adm-status-opt" style="display:flex; align-items:center; gap:8px; width:100%; padding:7px 10px; font-size:13px; font-weight:600; border:none; background:none; border-radius:6px; cursor:pointer; color:#b91c1c; text-align:left;">
                                <span style="width:7px; height:7px; border-radius:50%; background:#ef4444;"></span> Sold out
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="adm-card-body">
                <div class="adm-form-row">
                    <div class="adm-field">
                        <label class="adm-label" for="pageTitle">Page Name</label>
                        <input type="text" id="pageTitle" name="title" value="{{ old('title', $page->title) }}" required class="adm-input">
                        <div class="adm-help">Display name used throughout the admin and browser titles.</div>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="pageSlug">Route Slug</label>
                        <input type="text" id="pageSlug" name="slug" value="{{ old('slug', $isListingEdit ? ($listingObj ? $listingObj->slug : ltrim(preg_replace('#^listing/#i', '', (string)$page->slug), '/')) : ($isPlotEdit ? ($plotObj ? $plotObj->slug : ltrim(preg_replace('#^plot/#i', '', (string)$page->slug), '/')) : ($isGuideEdit ? ($guideObj ? $guideObj->slug : ltrim(preg_replace('#^guide/#i', '', (string)$page->slug), '/')) : $page->slug))) }}" required class="adm-input">
                        <div class="adm-help">URL path (e.g. <code>/</code> for homepage, <code>about-us</code>, <code>wadeem-gardens</code>).</div>
                    </div>
                </div>
                <script>
                (function () {
                    var titleEl = document.getElementById('pageTitle');
                    var slugEl = document.getElementById('pageSlug');
                    if (!titleEl || !slugEl) return;
                    var isGuide = {{ $isGuideEdit ? 'true' : 'false' }};
                    var isPlot = {{ $isPlotEdit ? 'true' : 'false' }};
                    var isListing = {{ $isListingEdit ? 'true' : 'false' }};
                    var manuallyEdited = slugEl.value.trim().length > 0;
                    function slugify(str) {
                        return (str || '').toString().toLowerCase().trim()
                            .replace(/[^a-z0-9\s-]/g, '')
                            .replace(/[\s_-]+/g, '-')
                            .replace(/^-+|-+$/g, '');
                    }
                    function syncTopUrl(val) {
                        if (!isGuide && !isPlot && !isListing) return;
                        var prefix = isListing ? '/{{ $listingsMainSlug }}/' : (isPlot ? '/plot/' : '/guide/');
                        var baseUrl = isListing ? '{{ url('/' . $listingsMainSlug) }}/' : (isPlot ? '{{ url('/plot') }}/' : '{{ url('/guide') }}/');
                        document.querySelectorAll('a').forEach(function (a) {
                            if (a.textContent && a.textContent.indexOf(prefix) !== -1) {
                                var clean = (val || '').replace(/^\/+|(guide|plot|listing)\//gi, '').trim() || '[slug]';
                                var newUrl = baseUrl + clean;
                                a.textContent = newUrl;
                                if (clean !== '[slug]') a.href = newUrl;
                            }
                        });
                    }
                    titleEl.addEventListener('input', function () {
                        if (manuallyEdited) return;
                        var s = slugify(this.value);
                        slugEl.value = s;
                        syncTopUrl(s);
                    });
                    slugEl.addEventListener('input', function () {
                        manuallyEdited = this.value.trim().length > 0;
                        syncTopUrl(this.value);
                    });
                })();
                </script>

                @if($isGuideEdit)
                <div class="adm-form-row">
                    <div class="adm-field">
                        <label class="adm-label" for="guideCategory">Category</label>
                        @php
                            $currGuideCat = old('category', $guideObj->category ?? '');
                            $guideCategories = ['Buying', 'Investing', 'Areas', 'Legal and Documents', 'Payment Plans'];
                        @endphp
                        <select id="guideCategory" name="category" class="adm-select" style="width:100%;">
                            <option value="">-- Select Category --</option>
                            @foreach($guideCategories as $gCat)
                                <option value="{{ $gCat }}" {{ $currGuideCat === $gCat ? 'selected' : '' }}>{{ $gCat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @elseif(!$isPlotEdit && !$isListingEdit)
                <div class="adm-form-row">
                    <div class="adm-field">
                        <label class="adm-label" for="navbarOrder">Navbar Order Position</label>
                        <input type="number" id="navbarOrder" name="navbar_order" value="{{ old('navbar_order', $page->navbar_order) }}" class="adm-input" min="0">
                        <div class="adm-help">Sorting sequence when displayed in menus (lower numbers first).</div>
                    </div>

                    <div class="adm-field" style="display:flex; flex-direction:column; justify-content:center; gap:8px; margin-top:10px;">
                        <span style="font-size:12px; font-weight:700; color:#475569; text-transform:uppercase;">Navbar Dropdown Placement</span>
                        <div style="display:flex; gap:16px; flex-wrap:wrap;">
                            <label class="adm-check">
                                <input type="checkbox" name="show_in_projects" value="1" {{ old('show_in_projects', $page->show_in_projects ?? true) ? 'checked' : '' }}>
                                <strong>Show in Projects</strong>
                            </label>
                            <label class="adm-check">
                                <input type="checkbox" name="show_in_commercial" value="1" {{ old('show_in_commercial', $page->show_in_commercial ?? false) ? 'checked' : '' }}>
                                <strong>Show in Commercial</strong>
                            </label>
                        </div>
                    </div>
                </div>
                @endif

                @if($isListingEdit)
                <div class="adm-form-row" style="margin-top: 16px;">
                    <div class="adm-field">
                        <label class="adm-label" for="listingCategory">Category</label>
                        @php
                            $currListingCat = old('category', $listingObj->category ?? '');
                            $propertyCategories = ['Residential', 'Villas', 'Bungalows', 'Plots'];
                        @endphp
                        <select id="listingCategory" name="category" class="adm-select" style="width: 100%; border-radius: 8px; background: #ffffff; cursor: pointer;">
                            <option value="">-- Select Category --</option>
                            @foreach($propertyCategories as $catOpt)
                                <option value="{{ $catOpt }}" {{ strcasecmp((string)$currListingCat, $catOpt) === 0 ? 'selected' : '' }}>{{ $catOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="margin-top: 18px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; flex-wrap: wrap;">
                        <label class="adm-label" style="margin: 0;">Attributes</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="text" id="customPlotBadgeInput" placeholder="Add attribute..." class="adm-input" style="height: 36px; width: 200px; font-size: 13px;" onkeydown="if(event.key==='Enter'){event.preventDefault();addCustomPlotBadge();}">
                            <button type="button" onclick="addCustomPlotBadge()" class="adm-btn adm-btn-primary" style="height: 36px; padding: 0 14px; font-size: 12.5px;">+ Add</button>
                        </div>
                    </div>

                    <div id="page_selected_badges" class="badge-drag-box badge-selected-box"
                         ondragover="handleBadgeDragOver(event)"
                         ondragleave="handleBadgeDragLeave(event)"
                         ondrop="handleBadgeDrop(event, 'page', 'selected')"
                         style="min-height: 48px; background: #f8fafc; border: 2px dashed #94a3b8; border-radius: 10px; padding: 10px 14px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 10px;">
                    </div>
                    <input type="hidden" name="badges" id="page_badges_input" value="{{ json_encode(old('badges', $listingObj->badges ?? [])) }}">

                    <div id="page_available_badges" class="badge-drag-box badge-available-box"
                         ondragover="handleBadgeDragOver(event)"
                         ondragleave="handleBadgeDragLeave(event)"
                         ondrop="handleBadgeDrop(event, 'page', 'available')"
                         style="min-height: 48px; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 10px 14px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                    </div>
                </div>
                @endif

                @if($isPlotEdit)
                <div class="adm-form-row" style="margin-top: 16px;">
                    <div class="adm-field">
                        <label class="adm-label" for="plotPrice">Price</label>
                        <input type="text" id="plotPrice" name="price" value="{{ old('price', $plotObj->price ?? '') }}" placeholder="e.g. PKR 2.85 Crore" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="plotSq">Sq</label>
                        <input type="text" id="plotSq" name="sq" value="{{ old('sq', $plotObj->sq ?? '') }}" placeholder="e.g. 240 Sq. Yds" class="adm-input">
                    </div>
                </div>

                <div class="adm-form-row" style="margin-top: 14px;">
                    <div class="adm-field">
                        <label class="adm-label" for="plotCommunity">Community</label>
                        @php
                            $currPlotCommId = old('community_id', $plotObj->community_id ?? null);
                        @endphp
                        <select id="plotCommunity" name="community_id" class="adm-select" style="width: 100%; border-radius: 8px; background: #ffffff; cursor: pointer;">
                            <option value="">-- Select Community --</option>
                            @foreach($communities ?? [] as $comm)
                                <option value="{{ $comm->id }}" {{ (int)$currPlotCommId === (int)$comm->id ? 'selected' : '' }}>
                                    {{ $comm->name }}{{ $comm->city ? ', ' . $comm->city->name : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="plotCategory">Category</label>
                        @php
                            $currPlotCat = old('category', $plotObj->category ?? '');
                            $plotCategories = ['Residential Plot', 'Commercial Plot', 'Corner Plot', 'Park Facing Plot', 'Main Boulevard Plot'];
                        @endphp
                        <select id="plotCategory" name="category" class="adm-select" style="width: 100%; border-radius: 8px; background: #ffffff; cursor: pointer;">
                            <option value="">-- Select Category --</option>
                            @foreach($plotCategories as $pCat)
                                <option value="{{ $pCat }}" {{ $currPlotCat === $pCat ? 'selected' : '' }}>{{ $pCat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="margin-top: 18px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; flex-wrap: wrap;">
                        <label class="adm-label" style="margin: 0;">Attributes</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="text" id="customPlotBadgeInput" placeholder="Add attribute..." class="adm-input" style="height: 36px; width: 200px; font-size: 13px;" onkeydown="if(event.key==='Enter'){event.preventDefault();addCustomPlotBadge();}">
                            <button type="button" onclick="addCustomPlotBadge()" class="adm-btn adm-btn-primary" style="height: 36px; padding: 0 14px; font-size: 12.5px;">+ Add</button>
                        </div>
                    </div>

                    <div id="page_selected_badges" class="badge-drag-box badge-selected-box"
                         ondragover="handleBadgeDragOver(event)"
                         ondragleave="handleBadgeDragLeave(event)"
                         ondrop="handleBadgeDrop(event, 'page', 'selected')"
                         style="min-height: 48px; background: #f8fafc; border: 2px dashed #94a3b8; border-radius: 10px; padding: 10px 14px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 10px;">
                    </div>
                    <input type="hidden" name="badges" id="page_badges_input" value="{{ json_encode(old('badges', $plotObj->badges ?? [])) }}">

                    <div id="page_available_badges" class="badge-drag-box badge-available-box"
                         ondragover="handleBadgeDragOver(event)"
                         ondragleave="handleBadgeDragLeave(event)"
                         ondrop="handleBadgeDrop(event, 'page', 'available')"
                         style="min-height: 48px; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 10px 14px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                    </div>
                </div>
                @endif

                @if($linkedProject || in_array($page->slug, $projectSlugs ?? [], true))
                    <div style="margin-top: 28px; padding-top: 24px; border-top: 1px dashed #cbd5e1;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; background: #faf6f0; border-radius: 8px; color: #BFA16A;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                                </span>
                                <div>
                                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #1e293b;">Property Card Settings &amp; Attributes</h3>
                                    <div style="font-size: 12.5px; color: #64748b;">Configure attributes, city location, and card display for this project.</div>
                                </div>
                            </div>
                            <span style="font-size: 11px; font-weight: 700; background: #faf6f0; color: #BFA16A; border: 1px solid rgba(191,161,106,0.3); padding: 4px 10px; border-radius: 999px; text-transform: uppercase;">
                                Project Card
                            </span>
                        </div>

                        <div class="adm-form-row">
                            <!-- Neighbourhood / Community Dropdown (Matching Add Property) -->
                            <div class="adm-field">
                                <label class="adm-label" for="projectCommunity">Neighbourhood/Community <span style="font-weight: 400; color: #64748b; font-size: 12px;">(Select Community)</span></label>
                                @php
                                    $currLoc = old('location', $linkedProject->location ?? '');
                                    $currCommId = old('community_id', $linkedProject->community_id ?? null);
                                @endphp
                                <select id="projectCommunity" name="community_id" class="adm-select" style="width: 100%; border-radius: 8px; background: #ffffff; cursor: pointer;" onchange="syncProjectLocation(this)">
                                    <option value="">-- Select Neighbourhood/Community --</option>
                                    @forelse($communities ?? [] as $comm)
                                        @php
                                            $locValue = $comm->name . ($comm->city ? ', ' . $comm->city->name : '');
                                        @endphp
                                        <option value="{{ $comm->id }}" data-location="{{ $locValue }}" {{ ((int)$currCommId === (int)$comm->id || strcasecmp($currLoc, $locValue) === 0 || strcasecmp($currLoc, $comm->name) === 0) ? 'selected' : '' }}>
                                            {{ $locValue }}
                                        </option>
                                    @empty
                                        <option value="" disabled>No communities found. Please add a community from sidebar first.</option>
                                    @endforelse
                                </select>
                                <input type="hidden" name="location" id="projectLocationHidden" value="{{ $currLoc }}">
                            </div>

                            <!-- Developer Dropdown -->
                            <div class="adm-field" style="margin-top: 14px;">
                                <label class="adm-label" for="projectDeveloper">Developer <span style="font-weight: 400; color: #64748b; font-size: 12px;">(Select Developer)</span></label>
                                @php
                                    $currDevId = old('developer_id', $linkedProject->developer_id ?? null);
                                    $currDevName = old('developer', $linkedProject->developer ?? '');
                                    $devList = (isset($developers) && count($developers)) ? $developers : \App\Models\Developer::orderBy('name', 'asc')->get();
                                @endphp
                                <select id="projectDeveloper" name="developer_id" class="adm-select" style="width: 100%; border-radius: 8px; background: #ffffff; cursor: pointer;">
                                    <option value="">-- Select Developer --</option>
                                    @forelse($devList as $dev)
                                        <option value="{{ $dev->id }}" {{ ($currDevId == $dev->id || strcasecmp($currDevName, $dev->name) === 0) ? 'selected' : '' }}>
                                            {{ $dev->name }}
                                        </option>
                                    @empty
                                        <option value="" disabled>No developers found. Please add a developer from sidebar first.</option>
                                    @endforelse
                                </select>
                            </div>

                            <!-- Latitude & Longitude (Map Coordinates) -->
                            <div class="adm-field" style="margin-top: 14px;">
                                <label class="adm-label" for="projectLatitude">Latitude <span style="font-weight: 400; color: #64748b; font-size: 12px;">(Map Pin)</span></label>
                                <input type="number" step="any" id="projectLatitude" name="latitude" value="{{ old('latitude', $linkedProject->latitude ?? '') }}" placeholder="e.g. 24.8138" class="adm-input" style="width: 100%; border-radius: 8px;">
                            </div>
                            <div class="adm-field" style="margin-top: 14px;">
                                <label class="adm-label" for="projectLongitude">Longitude <span style="font-weight: 400; color: #64748b; font-size: 12px;">(Map Pin)</span></label>
                                <input type="number" step="any" id="projectLongitude" name="longitude" value="{{ old('longitude', $linkedProject->longitude ?? '') }}" placeholder="e.g. 67.0299" class="adm-input" style="width: 100%; border-radius: 8px;">
                            </div>

                            <!-- Category Dropdown -->
                            <div class="adm-field" style="margin-top: 14px;">
                                <label class="adm-label" for="projectCategory">Category <span style="font-weight: 400; color: #64748b; font-size: 12px;">(Filter Category)</span></label>
                                @php
                                    $currProjCat = old('category', $linkedProject->category ?? '');
                                    $projCategoryOpts = ['Residential', 'Villas', 'Bungalows', 'Plots'];
                                @endphp
                                <select id="projectCategory" name="category" class="adm-select" style="width: 100%; border-radius: 8px; background: #ffffff; cursor: pointer;">
                                    <option value="">-- Select Category --</option>
                                    @foreach($projCategoryOpts as $catOpt)
                                        <option value="{{ $catOpt }}" {{ strcasecmp((string)$currProjCat, $catOpt) === 0 ? 'selected' : '' }}>{{ $catOpt }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <!-- Card Badges / Attributes Drag & Drop (City ke neeche do input field) -->
                        <div style="margin-top: 16px;">
                            <label style="display: flex; align-items: center; justify-content: space-between; font-size: 11.5px; font-weight: 700; color: #1e293b; margin-bottom: 6px; text-transform: uppercase;">
                                <span style="display: flex; align-items: center; gap: 6px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#BFA16A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                                    </svg>
                                    Card Badges (Selected &ndash; Active on Card)
                                </span>
                                <span style="font-size: 11px; font-weight: 600; color: #BFA16A; background: #faf6f0; padding: 2px 8px; border-radius: 999px; border: 1px solid rgba(191,161,106,0.3); text-transform: none;">
                                    Box 1 &bull; Active on Property Card
                                </span>
                            </label>
                            
                            <div id="page_selected_badges" class="badge-drag-box badge-selected-box"
                                 ondragover="handleBadgeDragOver(event)"
                                 ondragleave="handleBadgeDragLeave(event)"
                                 ondrop="handleBadgeDrop(event, 'page', 'selected')"
                                 style="min-height: 50px; background: #f8fafc; border: 2px dashed #94a3b8; border-radius: 10px; padding: 10px 14px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; transition: all 0.2s ease;">
                                <span class="badge-empty-hint" style="color: #94a3b8; font-size: 12.5px; font-style: italic; pointer-events: none; user-select: none;">
                                    Drag attributes here from Box 2 below (or click them) to display on this card
                                </span>
                            </div>
                            <input type="hidden" name="badges" id="page_badges_input" value="{{ json_encode($linkedProject->badges ?? []) }}">
                            <div style="font-size: 11.5px; color: #64748b; margin-top: 4px; margin-bottom: 14px;">Whichever attribute you place in this first box will appear directly on the property card (replaces old price/delivery date).</div>

                            <label style="display: flex; align-items: center; justify-content: space-between; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 6px; text-transform: uppercase;">
                                <span style="display: flex; align-items: center; gap: 6px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>
                                    Available Attributes
                                </span>
                                <span style="font-size: 11px; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 999px; text-transform: none;">
                                    Box 2 &bull; Drag with mouse to Box 1
                                </span>
                            </label>
                            
                            <div id="page_available_badges" class="badge-drag-box badge-available-box"
                                 ondragover="handleBadgeDragOver(event)"
                                 ondragleave="handleBadgeDragLeave(event)"
                                 ondrop="handleBadgeDrop(event, 'page', 'available')"
                                 style="min-height: 50px; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 10px 14px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; transition: all 0.2s ease;">
                            </div>
                            <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">Click or drag any attribute into Box 1 above with your mouse. Drag back to remove.</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- SECTION LAYOUT & COMPONENT MANAGER (IMAGE 1 & 2 IMPLEMENTATION)           -->
        <!-- ========================================================================= -->
        <div class="adm-card" style="margin-top: 24px; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.04); overflow: visible;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; background: #faf6f0; border-radius: 6px; color: #BFA16A;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        </span>
                        <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.03em;">
                            Page Components &amp; Layout
                        </h3>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span id="activeSectionsCountBadge" style="background: #BFA16A; color: #ffffff; font-size: 11.5px; font-weight: 700; padding: 4px 12px; border-radius: 999px;">
                        0 Active
                    </span>
                </div>
            </div>

            <div style="padding: 20px;">
                <!-- UPPER ROW: ACTIVE SELECTED SECTIONS (IMAGE 1 TOP STRIP) -->
                <div style="margin-bottom: 22px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.04em;">
                            Selected Page Sections:
                        </label>
                    </div>

                    <!-- Draggable Cards Container -->
                    <div id="compSelectedCardsRow" style="display: flex; flex-wrap: wrap; gap: 12px; min-height: 60px; padding: 12px; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 10px; align-items: center;">
                        <!-- Dynamically populated -->
                    </div>
                    <div id="compSelectedCardsEmptyNotice" style="display: none; text-align: center; padding: 18px; color: #94a3b8; font-size: 13px;">
                        No sections currently selected for this page. Add sections below.
                    </div>
                </div>

                <!-- LOWER COMPONENT: "SELECT COMPONENTS" DROPDOWN (IMAGE 1 BOTTOM) -->
                <div style="position: relative;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label style="font-size: 12px; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.04em;">
                            Select Components
                        </label>
                        <span style="font-size: 11.5px; color: #64748b;">Click input to open available sections dropdown</span>
                    </div>

                    <!-- Select Box Container with Tags -->
                    <div id="componentSelectBox" onclick="toggleComponentDropdown(event)"
                         style="min-height: 48px; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #ffffff; padding: 6px 12px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: border-color 0.15s ease, box-shadow 0.15s ease;">
                        
                        <!-- Chips container -->
                        <div id="componentChipsContainer" style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; flex: 1;">
                            <!-- Populated with tags -->
                        </div>

                        <!-- Right icons -->
                        <div style="display: flex; align-items: center; gap: 8px; padding-left: 8px;">
                            <button type="button" id="compClearAllBtn" onclick="event.stopPropagation(); clearAllSelectedSections();" title="Clear all"
                                    style="border: none; background: transparent; color: #94a3b8; font-size: 15px; cursor: pointer; padding: 0 4px; line-height: 1;">
                                ✕
                            </button>
                            <span style="color: #cbd5e1;">|</span>
                            <span id="compDropdownChevron" style="color: #64748b; font-size: 11px; transition: transform 0.2s ease; display: inline-block;">
                                ▼
                            </span>
                        </div>
                    </div>

                    <!-- Dropdown Menu (Image 1 Dropdown with Image 2 Sections) -->
                    <div id="componentsDropdownMenu"
                         style="display: none; position: relative; margin-top: 10px; width: 100%; max-height: 420px; overflow-y: auto; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); z-index: 1000; padding: 6px;">
                        <!-- Populated by JavaScript from catalog -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. HERO SECTION TAB -->
    @if($heroSection)
        @php $hContent = $heroSection->content ?? []; @endphp
        <div id="tab-hero" class="tab-pane {{ $currentTab === 'hero' ? 'active' : '' }}">
            <div class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h2>Hero Banner Content</h2>
                        <p>Manage the large header visual, main heading, badge, and callback card.</p>
                    </div>
                    <span class="adm-chip">hero section</span>
                </div>
                <div class="adm-card-body">
                    <div class="adm-field">
                        <label class="adm-label">Hero Background Image (Change Photo / Upload)</label>
                        @php
                            $heroBgImg = $hContent['bg_image'] ?? '';
                            if ($heroBgImg && !str_starts_with($heroBgImg, 'http') && !str_starts_with($heroBgImg, '/')) {
                                $heroBgImg = asset($heroBgImg);
                            }
                        @endphp
                        <div class="adm-img-box">
                            <img src="{{ $heroBgImg ?: '/images/placeholder.svg' }}" class="adm-img-thumb-lg" alt="{{ $hContent['bg_image_alt'] ?? ($hContent['image_alt'] ?? 'Hero Background Preview') }}">
                            <div class="adm-img-controls">
                                <div class="adm-file-row">
                                    <input type="file" name="section_files[hero][bg_image]" accept="image/*" class="adm-file-input" onchange="previewItemImage(this)">
                                </div>
                                <input type="text" name="sections[hero][bg_image]" value="{{ $hContent['bg_image'] ?? '' }}" class="adm-input" placeholder="Or enter image path / URL (e.g. /images/hero/slide-1.webp)">
                                <div class="adm-help" style="color: #BFA16A; font-weight: 600;">✓ Hero banner image will automatically sync with the property card.</div>
                            </div>
                        </div>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="heroBgImageAlt">Hero Image Alt Text (SEO)</label>
                        <input type="text" id="heroBgImageAlt" name="sections[hero][bg_image_alt]" value="{{ $hContent['bg_image_alt'] ?? ($hContent['image_alt'] ?? '') }}" class="adm-input" placeholder="e.g. Saima Waterfront Sanctuary">
                        <div class="adm-help">Descriptive alternative text rendered inside the hero &lt;img alt="..."&gt; tag for search engine optimization (SEO) and accessibility.</div>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="heroBadge">Badge / Pretitle</label>
                        @php
                            $badgeVal = $hContent['badge'] ?? '';
                            if (($badgeVal === '' || $badgeVal === null) && in_array($page->slug, ['about-us', 'about_us'], true)) {
                                $badgeVal = 'Saima • ABU DHABI';
                            }
                        @endphp
                        <input type="text" id="heroBadge" name="sections[hero][badge]" value="{{ $badgeVal }}" class="adm-input" placeholder="e.g. Freehold for All Nationalities (leave blank to hide)">
                        <div class="adm-help">Optional hero badge text (e.g. "Freehold for All Nationalities"). Leave empty to hide the badge completely on the page.</div>
                    </div>

                    <div class="adm-form-row">
                        <div class="adm-field">
                            <label class="adm-label" for="heroTitle">Main Heading (H1)</label>
                            <textarea id="heroTitle" name="sections[hero][title]" class="adm-textarea" rows="2" placeholder="Saima&#10;Island" oninput="syncHeroTitleToAlt(this.value)">{{ $hContent['title'] ?? '' }}</textarea>
                            <div class="adm-help">Line breaks render as visual breaks on the frontend.</div>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="heroSubtitle">Subtitle / Tagline</label>
                            <textarea id="heroSubtitle" name="sections[hero][subtitle]" class="adm-textarea" rows="2" placeholder="Abu Dhabi’s Most Exclusive Coastal Lifestyle Destination">{{ $hContent['subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    @endif

    <!-- 3. OTHER SECTION TABS -->
    @foreach($otherSections as $sec)
        @php $sContent = $sec->content ?? []; @endphp

        @if($sec->section_key === 'highlights')
            <!-- PROJECT HIGHLIGHTS TAB (DRAG & DROP REORDERABLE) -->
            <div id="tab-highlights" class="tab-pane {{ $currentTab === 'highlights' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>{{ $isListingEdit ? 'Listing Highlights' : 'Project Highlights' }}</h2>
                            <p>Configure and reorder the key highlight cards. Drag any card up or down with the ⇅ handle.</p>
                        </div>
                        <span class="adm-chip">highlights</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[highlights][_has_items]" value="1">
                        @php
                            $hlItems = (!empty($sContent['items']) && is_array($sContent['items']))
                                ? $sContent['items']
                                : [
                                    ['key' => 'highlight_0', 'label' => '', 'value' => '', 'icon' => ''],
                                ];

                            $metricPresets = [
                                ['label' => 'Developer', 'key' => 'developer', 'icon' => 'building', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg>'],
                                ['label' => 'Price', 'key' => 'price', 'icon' => 'price', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><circle cx="12" cy="13" r="3"/><path d="M12 11v4"/></svg>'],
                                ['label' => 'Price From', 'key' => 'price', 'icon' => 'price', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><circle cx="12" cy="13" r="3"/><path d="M12 11v4"/></svg>'],
                                ['label' => 'Handover Date', 'key' => 'handover', 'icon' => 'date', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>'],
                                ['label' => 'Property Type', 'key' => 'property_type', 'icon' => 'property_type', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>'],
                                ['label' => 'Ownership', 'key' => 'ownership', 'icon' => 'shield', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>'],
                                ['label' => 'Bedrooms', 'key' => 'bedrooms', 'icon' => 'bed', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'],
                                ['label' => 'Location', 'key' => 'location', 'icon' => 'map-pin', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>'],
                                ['label' => 'Plot Size', 'key' => 'plot_size', 'icon' => 'plot_size', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>'],
                                ['label' => 'Down Payment', 'key' => 'down_payment', 'icon' => 'down_payment', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>'],
                                ['label' => 'Featured Highlight', 'key' => 'featured', 'icon' => 'star', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>'],
                            ];
                        @endphp

                        <div class="adm-repeater-wrap">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Highlight Cards (<span id="repeaterCount_highlights">{{ count($hlItems) }}</span>)</h3>
                                    <p>Drag any highlight up or down using the ⇅ handle to change the order.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addHighlightItem()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Highlight Item
                                </button>
                            </div>

                            <div class="adm-repeater-toolbar">
                                <div class="adm-collapse-links">
                                    <button type="button" class="adm-link-btn" onclick="toggleCollapseAll(this, 'repeater_highlights_items')">Collapse all</button>
                                    <span>|</span>
                                    <button type="button" class="adm-link-btn" onclick="toggleExpandAll(this, 'repeater_highlights_items')">Expand all</button>
                                </div>
                            </div>

                            <div class="adm-repeater-list" id="repeater_highlights_items">
                                @foreach($hlItems as $idx => $hl)
                                    <div class="adm-repeater-item" id="hl_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $hl['label'] ?? ('Highlight ' . ($idx + 1)) }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'highlights')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            @php
                                                $curLabel = $hl['label'] ?? '';
                                                $matchedHlAmenity = null;
                                                if (isset($allAmenities) && $allAmenities->isNotEmpty() && !empty($curLabel)) {
                                                    $matchedHlAmenity = $allAmenities->first(fn($am) => strtolower(trim($am->name)) === strtolower(trim($curLabel)));
                                                }
                                                $curIcon = $matchedHlAmenity ? trim((string)($matchedHlAmenity->icon ?? '')) : trim((string)($hl['icon'] ?? ''));
                                                $curIconSrc = !empty($curIcon) && (str_starts_with($curIcon, '/') || str_starts_with($curIcon, 'http') || str_contains($curIcon, '.'))
                                                    ? (str_starts_with($curIcon, 'http') ? $curIcon : asset(ltrim($curIcon, '/')))
                                                    : '';
                                            @endphp
                                            <input type="hidden" name="sections[highlights][items][{{ $idx }}][key]" value="{{ $hl['key'] ?? ('highlight_' . $idx) }}">
                                            <input type="hidden" class="adm-hl-icon-input" name="sections[highlights][items][{{ $idx }}][icon]" value="{{ $curIcon }}">
                                            <div class="adm-grid-2-col" style="align-items: flex-end;">
                                                <div class="adm-field">
                                                    @if($isListingEdit || $isProjPage || $isProjectEdit)
                                                        @php
                                                            $fixedHighlightOptions = $isListingEdit
                                                                ? ['Price', 'Size', 'Bedrooms', 'Bathrooms', 'Type', 'Area', 'City', 'Status']
                                                                : ['Developer', 'Launch Price', 'Handover Date', 'Property Type', 'Bedrooms'];
                                                            $normalizedCurLabel = ($isListingEdit && strtolower(trim((string) $curLabel)) === 'launch price')
                                                                ? 'Price'
                                                                : trim((string) $curLabel);
                                                        @endphp
                                                        <label class="adm-label" style="font-size: 11px; margin-bottom: 4px; color: #BFA16A; font-weight: 700;">Select Highlight</label>
                                                        <select name="sections[highlights][items][{{ $idx }}][label]"
                                                                class="adm-select adm-hl-label-input"
                                                                style="width: 100%; border-radius: 8px; background: #ffffff; cursor: pointer;"
                                                                onchange="onListingHighlightLabelChange(this)">
                                                            <option value="">-- Select Highlight --</option>
                                                            @foreach($fixedHighlightOptions as $lhOpt)
                                                                <option value="{{ $lhOpt }}" {{ strcasecmp($normalizedCurLabel, $lhOpt) === 0 ? 'selected' : '' }}>{{ $lhOpt }}</option>
                                                            @endforeach
                                                            @if($normalizedCurLabel !== '' && !collect($fixedHighlightOptions)->contains(fn($o) => strcasecmp($o, $normalizedCurLabel) === 0))
                                                                <option value="{{ $normalizedCurLabel }}" selected>{{ $normalizedCurLabel }}</option>
                                                            @endif
                                                        </select>
                                                    @else
                                                        <label class="adm-label" style="font-size: 11px; margin-bottom: 4px; color: #BFA16A; font-weight: 700;">Choose Amenity</label>
                                                        <div class="adm-metric-input-wrap">
                                                            <div class="adm-metric-input-group">
                                                                <span class="adm-metric-prefix-icon" title="Amenity Icon">
                                                                    @if(!empty($curIconSrc))
                                                                        <img src="{{ $curIconSrc }}" alt="" style="width: 18px; height: 18px; object-fit: contain;">
                                                                    @else
                                                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                                    @endif
                                                                </span>
                                                                <input type="text"
                                                                       name="sections[highlights][items][{{ $idx }}][label]"
                                                                       value="{{ $curLabel }}"
                                                                       class="adm-input adm-metric-input adm-hl-label-input"
                                                                       placeholder="-- Choose Amenity --"
                                                                       onclick="toggleMetricDropdown(this)"
                                                                       oninput="onAmenityMetricInputChange(this)">
                                                                <button type="button" class="adm-metric-dropdown-btn" onclick="toggleMetricDropdown(this)" title="Choose Amenity">
                                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                                        <polyline points="6 9 12 15 18 9"></polyline>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            <div class="adm-metric-menu">
                                                                <div class="adm-metric-menu-header">Select Amenity</div>
                                                                @if(isset($allAmenities) && $allAmenities->isNotEmpty())
                                                                    @foreach($allAmenities as $am)
                                                                        @php
                                                                            $amIconSrc = !empty($am->icon) ? (str_starts_with($am->icon, 'http') ? $am->icon : asset(ltrim($am->icon, '/'))) : '';
                                                                        @endphp
                                                                        <div class="adm-metric-menu-item" onclick="selectAmenityMetricOption(this, '{{ addslashes($am->name) }}', '{{ addslashes($am->icon ?? '') }}')">
                                                                            <span class="adm-metric-menu-item-icon">
                                                                                @if(!empty($amIconSrc))
                                                                                    <img src="{{ $amIconSrc }}" alt="{{ $am->name }}" style="width: 18px; height: 18px; object-fit: contain;">
                                                                                @else
                                                                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                                                @endif
                                                                            </span>
                                                                            <span class="adm-metric-menu-item-label">{{ $am->name }}</span>
                                                                        </div>
                                                                    @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="adm-field">
                                                    <label class="adm-label">Highlight Value / Content</label>
                                                    @php
                                                        $isPriceHl = str_contains(strtolower((string) ($curLabel ?? '')), 'price');
                                                        $hlValRaw = trim((string) ($hl['value'] ?? ''));
                                                        if ($isPriceHl && $hlValRaw === '') {
                                                            $hlValRaw = '0';
                                                        }
                                                    @endphp
                                                    <input type="text"
                                                           name="sections[highlights][items][{{ $idx }}][value]"
                                                           value="{{ $hlValRaw }}"
                                                           class="adm-input adm-hl-value-input"
                                                           @if($isPriceHl) placeholder="e.g. 5 Lakh / 5 Crore / 2500000 (0 = Ask for Price)" @else placeholder="e.g. Included / 500 sqm / 2500000" @endif>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addHighlightItem()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Highlight
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'watch_stories')
            <!-- WATCH / INSTAGRAM STORIES TAB -->
            <div id="tab-watch_stories" class="tab-pane {{ $currentTab === 'watch_stories' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Watch / Instagram Stories</h2>
                            <p>Circular story thumbnails with Instagram/video links and short captions shown below Project Highlights.</p>
                        </div>
                        <div style="display:flex; align-items:center; gap:12px;">
                            <label class="adm-toggle-wrap" title="Show or hide this section on the live page">
                                <span style="font-size:12px; font-weight:600; color:#64748b;">Visible on site</span>
                                <input type="hidden" name="section_visible[watch_stories]" value="0">
                                <input type="checkbox" name="section_visible[watch_stories]" value="1" class="adm-toggle-input" {{ ($sec->is_visible ?? true) ? 'checked' : '' }}>
                                <span class="adm-toggle-slider"></span>
                            </label>
                            <span class="adm-chip" style="font-size:11px; font-weight:600; background:#f1f5f9; color:#64748b; padding:3px 8px; border-radius:6px; text-transform:uppercase;">watch_stories</span>
                        </div>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[watch_stories][_has_items]" value="1">
                        <div class="adm-grid-2-col" style="margin-bottom: 18px;">
                            <div class="adm-field">
                                <label class="adm-label">Section Heading</label>
                                <input type="text" name="sections[watch_stories][heading]" value="{{ $sContent['heading'] ?? 'Watch' }}" class="adm-input" placeholder="e.g. Watch">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Section Subtitle</label>
                                <input type="text" name="sections[watch_stories][subtitle]" value="{{ $sContent['subtitle'] ?? '60-second answers from our team' }}" class="adm-input" placeholder="e.g. 60-second answers from our team">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Right Link Label (Optional)</label>
                                <input type="text" name="sections[watch_stories][all_label]" value="{{ $sContent['all_label'] ?? 'All videos' }}" class="adm-input" placeholder="e.g. All videos">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Right Link URL (Optional)</label>
                                <input type="url" name="sections[watch_stories][all_url]" value="{{ $sContent['all_url'] ?? '' }}" class="adm-input" placeholder="https://www.instagram.com/...">
                            </div>
                        </div>

                        <div style="border-top: 1px dashed #cbd5e1; padding-top: 18px;">
                            <label class="adm-label" style="margin-bottom: 10px; display: block;">Instagram / Story Items</label>
                            <div id="repeater_watch_stories_items" class="adm-repeater-list">
                                @php $watchItemsList = is_array($sContent['items'] ?? null) ? $sContent['items'] : []; @endphp
                                @foreach($watchItemsList as $wIdx => $wItem)
                                    @php
                                        $wImgPath = trim((string) ($wItem['image'] ?? ''));
                                        $wPreview = $wImgPath !== ''
                                            ? ((str_starts_with($wImgPath, 'http') || str_starts_with($wImgPath, '/')) ? $wImgPath : asset($wImgPath))
                                            : '';
                                    @endphp
                                    <div class="adm-repeater-item" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <span class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                                                </span>
                                                <span class="adm-repeater-badge">#{{ $wIdx + 1 }}</span>
                                                <span class="adm-repeater-label">{{ $wItem['title'] ?? 'Story Item' }}</span>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'watch_stories')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <div class="adm-grid-2-col" style="margin-bottom: 12px;">
                                                <div class="adm-field" style="margin-bottom:0;">
                                                    <label class="adm-label">Title / Short Para</label>
                                                    <input type="text" name="sections[watch_stories][items][{{ $wIdx }}][title]" value="{{ $wItem['title'] ?? '' }}" class="adm-input" placeholder="e.g. Buying property in Karachi..." oninput="updateCardHeading(this)">
                                                </div>
                                                <div class="adm-field" style="margin-bottom:0;">
                                                    <label class="adm-label">Instagram / Video Link</label>
                                                    <input type="url" name="sections[watch_stories][items][{{ $wIdx }}][url]" value="{{ $wItem['url'] ?? '' }}" class="adm-input" placeholder="https://www.instagram.com/reel/...">
                                                </div>
                                            </div>
                                            <div class="adm-grid-2-col" style="margin-bottom:12px;">
                                                <div class="adm-field" style="margin-bottom:0;">
                                                    <label class="adm-label">Upload Video (.mp4 / .webm — Auto-plays in popup)</label>
                                                    <input type="file" name="section_files[watch_stories][items][{{ $wIdx }}][video]" accept="video/mp4,video/webm,video/*" class="adm-input" style="padding:7px;">
                                                </div>
                                                <div class="adm-field" style="margin-bottom:0;">
                                                    <label class="adm-label">Or Video URL (.mp4 / YouTube Shorts)</label>
                                                    <input type="text" name="sections[watch_stories][items][{{ $wIdx }}][video_url]" value="{{ $wItem['video_url'] ?? '' }}" class="adm-input" placeholder="/uploads/pages/video.mp4 or https://youtube.com/shorts/...">
                                                </div>
                                            </div>
                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">Thumbnail Image</label>
                                                <input type="hidden" name="sections[watch_stories][items][{{ $wIdx }}][image]" value="{{ $wImgPath }}">
                                                <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
                                                    @if($wPreview !== '')
                                                        <img src="{{ $wPreview }}" alt="" style="width:56px; height:56px; border-radius:50%; object-fit:cover; border:2px solid #BFA16A;">
                                                    @endif
                                                    <input type="file" name="section_files[watch_stories][items][{{ $wIdx }}][image]" accept="image/*" class="adm-input" style="max-width:340px; padding:7px;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addWatchStoryCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Story / Reel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'communities')
            <!-- COMMUNITIES SHOWCASE TAB -->
            <div id="tab-communities" class="tab-pane {{ $currentTab === 'communities' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            @if($isGuidesMainPage)
                                <h2>Guide Cards (Guides Main Page)</h2>
                                <p>Choose which guide cards appear above the content on the Guides main page, and set the section heading.</p>
                            @elseif($isPlotsMainPage)
                                <h2>Plot Cards (Plots Main Page)</h2>
                                <p>Choose which plot cards appear on the Plots main page, and set the section heading.</p>
                            @else
                                <h2>Featured Projects (Communities Showcase)</h2>
                                <p>Configure the section heading for property cards displayed on the home page.</p>
                            @endif
                        </div>
                        <span class="adm-chip">communities</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label" for="sec_communities_heading">
                                <span>Section Title</span>
                                <span class="adm-chip">heading</span>
                            </label>
                            <input type="text" id="sec_communities_heading" name="sections[communities][heading]" value="{{ array_key_exists('heading', $sContent) ? ($sContent['heading'] ?? '') : 'Projects' }}" class="adm-input">
                        </div>

                        <!-- Select Property Cards Dual-Box Drag & Drop -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin: 24px 0 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                            <span style="font-size: 13px; font-weight: 700; color: #BFA16A; text-transform: uppercase; letter-spacing: 0.5px;">
                                Select {{ $isGuidesMainPage ? 'Guide' : ($isPlotsMainPage ? 'Plot' : 'Property') }} Cards (Drag &amp; Drop Between Boxes):
                            </span>
                            <span style="font-size: 12px; color: #64748b;">
                                Drag and drop cards between boxes or click (+ Add) / (✕ Remove)
                            </span>
                        </div>

                        <!-- Dual Boxes Grid matching communities/edit.blade.php -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            
                            <!-- BOX 1: Available / Unselected Property Cards -->
                            <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 16px; display: flex; flex-direction: column;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <strong style="font-size: 13.5px; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                            📁 Available {{ $isGuidesMainPage ? 'Guide' : ($isPlotsMainPage ? 'Plot' : 'Property') }} Cards ( <span id="availableCount">0</span> )
                                        </strong>
                                        <span style="font-size: 11.5px; color: #64748b;">{{ $isGuidesMainPage ? 'All published guide cards in your system' : ($isPlotsMainPage ? 'All published plot cards in your system' : 'All created property cards in your system') }}</span>
                                    </div>
                                    <button type="button" onclick="selectAllProjects()" style="background: none; border: none; font-size: 11.5px; color: #15803d; cursor: pointer; text-decoration: underline; font-weight: 600;">+ Select All</button>
                                </div>

                                <div id="box1_availableCards" ondragover="allowDropCard(event)" ondrop="dropCardToAvailable(event)" style="display: flex; flex-direction: column; gap: 8px; min-height: 380px; max-height: 560px; overflow-y: auto; padding: 4px;">
                                    @foreach($allProjects ?? [] as $proj)
                                        @if(!in_array($proj->id, $selectedProjectIds ?? [], true))
                                            <div class="dual-project-card" id="proj_card_{{ $proj->id }}" data-id="{{ $proj->id }}" draggable="true" ondragstart="dragCardStart(event)" ondragend="dragCardEnd(event)" style="display: flex; align-items: center; gap: 10px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 9px 12px; cursor: grab; box-shadow: 0 1px 2px rgba(0,0,0,0.03); transition: all 0.15s ease;">
                                                <span style="color: #94a3b8; font-size: 14px; cursor: grab; user-select: none;">⠿</span>
                                                <img src="{{ $proj->image_url }}" alt="" style="width: 48px; height: 34px; object-fit: cover; border-radius: 5px; border: 1px solid #cbd5e1; flex-shrink: 0; background: #f1f5f9;">
                                                <div style="flex: 1; min-width: 0;">
                                                    <strong class="dual-card-title" style="display: block; font-size: 13px; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $proj->title }}</strong>
                                                    <span style="font-size: 11px; color: #64748b;">{{ $proj->price ?: ($proj->location ?: 'Saima') }}</span>
                                                </div>
                                                <button type="button" onclick="moveCardToSelected({{ $proj->id }})" title="Add to page" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 6px; padding: 5px 11px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px; flex-shrink: 0;">
                                                    + Add
                                                </button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <!-- BOX 2: Selected Cards for This Page -->
                            <div style="background: #ffffff; border: 1.5px solid #BFA16A; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; box-shadow: 0 4px 14px rgba(191, 161, 106, 0.1);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">
                                    <div>
                                        <strong style="font-size: 13.5px; color: #BFA16A; display: flex; align-items: center; gap: 6px;">
                                            ✓ Selected Cards for This Page ( <span id="selectedCount">0</span> )
                                        </strong>
                                        <span style="font-size: 11.5px; color: #64748b;">Cards displayed on this page</span>
                                    </div>
                                    <button type="button" onclick="clearAllSelectedCards()" style="background: none; border: none; font-size: 11.5px; color: #ef4444; cursor: pointer; text-decoration: underline;">Clear All</button>
                                </div>

                                <div id="box2_selectedCards" ondragover="allowDropCard(event)" ondrop="dropCardToSelected(event)" style="display: flex; flex-direction: column; gap: 8px; min-height: 380px; max-height: 560px; overflow-y: auto; padding: 4px; border-radius: 8px;">
                                    <!-- Empty placeholder when 0 cards -->
                                    <div id="selectedCardsEmptyState" style="text-align: center; padding: 80px 20px; border: 2px dashed #e2e8f0; border-radius: 8px; color: #94a3b8; display: none;">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8" style="margin: 0 auto 10px; display: block;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                                        <strong style="display: block; font-size: 14px; color: #475569; margin-bottom: 4px;">Drag Cards Here</strong>
                                        <span style="font-size: 12px; color: #94a3b8;">Drag cards from the available box and drop them here</span>
                                    </div>

                                    @php
                                        $allProjectsById = ($allProjects ?? collect())->keyBy('id');
                                    @endphp
                                    @foreach($selectedProjectIds ?? [] as $pid)
                                        @php $proj = $allProjectsById->get($pid); @endphp
                                        @if($proj)
                                            <div class="dual-project-card" id="proj_card_{{ $proj->id }}" data-id="{{ $proj->id }}" draggable="true" ondragstart="dragCardStart(event)" ondragend="dragCardEnd(event)" style="display: flex; align-items: center; gap: 10px; background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; padding: 9px 12px; cursor: grab; box-shadow: 0 1px 2px rgba(0,0,0,0.03); transition: all 0.15s ease;">
                                                <span style="color: #94a3b8; font-size: 14px; cursor: grab; user-select: none;">⠿</span>
                                                <img src="{{ $proj->image_url }}" alt="" style="width: 48px; height: 34px; object-fit: cover; border-radius: 5px; border: 1px solid #cbd5e1; flex-shrink: 0; background: #f1f5f9;">
                                                <div style="flex: 1; min-width: 0;">
                                                    <strong class="dual-card-title" style="display: block; font-size: 13px; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $proj->title }}</strong>
                                                    <span style="font-size: 11px; color: #64748b;">{{ $proj->price ?: ($proj->location ?: 'Saima') }}</span>
                                                </div>
                                                <button type="button" onclick="moveCardToAvailable({{ $proj->id }})" title="Remove from page" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 6px; padding: 5px 11px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px; flex-shrink: 0;">
                                                    ✕ Remove
                                                </button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <!-- Hidden containers for form inputs -->
                                <div id="selectedCardsInputsContainer"></div>
                                <div id="unselectedCardsInputsContainer"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        @elseif($sec->section_key === 'content' || $sec->section_key === 'overview')
            @php
                $isProjectOrCommunity = ($isProjectEdit ?? false) 
                                     || !empty($linkedProject) 
                                     || in_array($page->slug, $projectSlugs ?? [], true)
                                     || \App\Models\Project::where('page_id', $page->id)->exists()
                                     || \App\Models\City::where('page_id', $page->id)->exists()
                                     || \App\Models\Community::where('page_id', $page->id)->exists();
            @endphp
            <!-- CONTENT TAB -->
            <div id="tab-{{ $sec->section_key }}" class="tab-pane {{ (in_array($currentTab, ['content', 'overview']) && ($currentTab === $sec->section_key || $currentTab === 'content' || $currentTab === 'overview')) ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>{{ $sec->section_name ?: 'Content' }} Editor</h2>
                            @if($isProjectOrCommunity)
                                <p>WYSIWYG editor for page content, headings, and descriptions.</p>
                            @elseif($isGuidesMainPage || $isPlotsMainPage || $isPlotEdit || $isListingEdit)
                                <p>Visual WYSIWYG editor for the Long Content (detailed body).</p>
                            @else
                                <p>Visual WYSIWYG editors for Short Content (beside appointment form) and Long Content (detailed body).</p>
                            @endif
                        </div>
                        <span class="adm-chip">content section</span>
                    </div>
                    <div class="adm-card-body">
                        @if(!$isProjectOrCommunity && !$isGuidesMainPage && !$isPlotsMainPage && !$isPlotEdit && !$isListingEdit)
                            <div class="adm-field" style="margin-bottom: 24px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; flex-wrap: wrap; gap: 8px;">
                                    <label class="adm-label" for="content_intro_{{ $sec->id }}" style="font-weight: 700; font-size: 13px; color: #111827; margin-bottom: 0; display: block;">
                                        Short Content
                                    </label>
                                    <label for="content_intro_file_{{ $sec->id }}" class="adm-btn" onmousedown="$('#content_intro_{{ $sec->id }}').summernote('saveRange'); window.currentActiveSummernote = $('#content_intro_{{ $sec->id }}');" style="background: #BFA16A; color: #ffffff; padding: 5px 12px; font-size: 12px; font-weight: 600; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; margin: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        Choose File &amp; Insert Image
                                    </label>
                                    <input type="file" id="content_intro_file_{{ $sec->id }}" accept="image/*" style="display: none;" onchange="if(this.files && this.files[0]){ window.uploadAndInsertSummernoteFile(this.files[0], $('#content_intro_{{ $sec->id }}')); this.value=''; }">
                                </div>
                                <textarea id="content_intro_{{ $sec->id }}"
                                          name="sections[{{ $sec->section_key }}][intro]"
                                          class="adm-textarea adm-summernote"
                                          data-height="200"
                                          rows="8"
                                          placeholder="Enter short content...">{{ old('sections.' . $sec->section_key . '.intro', $sContent['intro'] ?? '') }}</textarea>
                                <div class="adm-help">Introductory short content displayed beside the appointment form.</div>
                            </div>
                        @endif

                        <!-- Main / Long Content (Summernote) -->
                        <div class="adm-field">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                                @if(!$isProjectOrCommunity)
                                    <label class="adm-label" for="content_wysiwyg_{{ $sec->id }}" style="font-weight: 700; font-size: 13px; color: #111827; margin-bottom: 0;">
                                        Long Content
                                    </label>
                                @else
                                    <label class="adm-label" for="content_wysiwyg_{{ $sec->id }}" style="margin-bottom: 0;">
                                        <span>{{ $sec->section_name ?: 'Content' }} (Summernote Editor)</span>
                                        <span class="adm-chip">html / wysiwyg</span>
                                    </label>
                                @endif
                                <label for="content_img_file_{{ $sec->id }}" class="adm-btn" onmousedown="$('#content_wysiwyg_{{ $sec->id }}').summernote('saveRange'); window.currentActiveSummernote = $('#content_wysiwyg_{{ $sec->id }}');" style="background: #BFA16A; color: #ffffff; padding: 6px 14px; font-size: 12.5px; font-weight: 600; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; margin: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                    Choose File &amp; Insert Image
                                </label>
                                <input type="file" id="content_img_file_{{ $sec->id }}" accept="image/*" style="display: none;" onchange="if(this.files && this.files[0]){ window.uploadAndInsertSummernoteFile(this.files[0], $('#content_wysiwyg_{{ $sec->id }}')); this.value=''; }">
                            </div>
                            <textarea id="content_wysiwyg_{{ $sec->id }}"
                                      name="sections[{{ $sec->section_key }}][html]"
                                      class="adm-textarea adm-summernote"
                                      data-height="450"
                                      rows="20"
                                      placeholder="Enter page content...">{{ old('sections.' . $sec->section_key . '.html', $sContent['html'] ?? ($sContent['body'] ?? $page->body)) }}</textarea>
                            <div class="adm-help">All headings (H1, H2, H3), descriptive paragraphs, image diagrams, and lists for this page are editable here. Changes save directly to the live website.</div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'investment')
            <!-- INVESTMENT & FINANCING TAB (FULL CRUD & DRAG & DROP) -->
            <div id="tab-investment" class="tab-pane {{ $currentTab === 'investment' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Investment Potential &amp; Flexible Financing</h2>
                            <p>Configure investment highlights, key metrics, descriptions, CTA buttons, and flexible financing card options.</p>
                        </div>
                        <span class="adm-chip">investment</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[investment][_has_investment_highlights]" value="1">
                        <input type="hidden" name="sections[investment][_has_financing_highlights]" value="1">

                        <!-- Left Column: Investment Potential Fields -->
                        <div class="adm-field">
                            <label class="adm-label" for="sec_inv_heading">Main Heading</label>
                            <input type="text" id="sec_inv_heading" name="sections[investment][heading]" value="{{ $sContent['heading'] ?? 'Investment Potential' }}" class="adm-input" required>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="sec_inv_desc">Description</label>
                            <textarea id="sec_inv_desc" name="sections[investment][description]" class="adm-textarea adm-summernote" rows="3">{{ $sContent['description'] ?? '' }}</textarea>
                        </div>

                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label" for="sec_inv_hl_heading">Highlights Subheading</label>
                                <input type="text" id="sec_inv_hl_heading" name="sections[investment][highlights_heading]" value="{{ $sContent['highlights_heading'] ?? 'Key Investment Highlights:' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="sec_inv_cta">Left Column CTA Button</label>
                                <input type="text" id="sec_inv_cta" name="sections[investment][cta]" value="{{ $sContent['cta'] ?? 'Contact a Property Investment Consultant' }}" class="adm-input">
                            </div>
                        </div>

                        <!-- 1. Key Investment Highlights Repeater (Drag & Drop) -->
                        <div class="adm-repeater-wrap" style="margin-bottom: 28px;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Key Investment Highlights (<span id="repeaterCount_inv_hl">{{ count($sContent['investment_highlights'] ?? []) }}</span>)</h3>
                                    <p>Drag any highlight bullet using the ⇅ handle to change the order. Add, edit or delete bullet points.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addInvestmentHighlight()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Highlight Bullet
                                </button>
                            </div>

                            <div class="adm-repeater-toolbar">
                                <div class="adm-collapse-links">
                                    <button type="button" class="adm-link-btn" onclick="toggleCollapseAll(this, 'repeater_inv_hl_items')">Collapse all</button>
                                    <span>|</span>
                                    <button type="button" class="adm-link-btn" onclick="toggleExpandAll(this, 'repeater_inv_hl_items')">Expand all</button>
                                </div>
                            </div>

                            <div class="adm-repeater-list" id="repeater_inv_hl_items">
                                @foreach(($sContent['investment_highlights'] ?? []) as $idx => $hl)
                                    @php $hlText = is_array($hl) ? ($hl['text'] ?? $hl['title'] ?? '') : $hl; @endphp
                                    <div class="adm-repeater-item" id="inv_hl_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $hlText ?: 'Highlight ' . ($idx + 1) }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'inv_hl')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">Bullet Point Text</label>
                                                <input type="text" name="sections[investment][investment_highlights][{{ $idx }}][text]" value="{{ $hlText }}" class="adm-input" oninput="updateCardHeading(this)">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addInvestmentHighlight()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Highlight Bullet
                                </button>
                            </div>
                        </div>

                        <!-- Right Column: Featured Image (Replaces Flexible Financing Card) -->
                        <div style="border-top: 1px solid var(--adm-border-subtle, #332d27); padding-top: 24px; margin-top: 10px;">
                            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 16px; color: var(--adm-text, #fff);">Right Column Image (Choose File / Upload)</h3>

                            <div class="adm-field">
                                <label class="adm-label">Investment Featured Image</label>
                                @php
                                    $invImg = $sContent['image'] ?? '';
                                    if ($invImg && !str_starts_with($invImg, 'http') && !str_starts_with($invImg, '/')) {
                                        $invImg = asset($invImg);
                                    }
                                @endphp
                                <div class="adm-img-box">
                                    <img src="{{ $invImg }}" class="adm-img-thumb-lg" alt="Preview" style="max-height: 220px; width: auto; object-fit: cover; border-radius: 8px;">
                                    <div class="adm-img-controls">
                                        <div class="adm-file-row">
                                            <input type="file" name="section_files[investment][image]" accept="image/*" class="adm-file-input" onchange="previewItemImage(this)">
                                        </div>
                                        <input type="text" name="sections[investment][image]" value="{{ $sContent['image'] ?? '' }}" class="adm-input" placeholder="Or enter image path">
                                        <input type="text" name="sections[investment][image_alt]" value="{{ $sContent['image_alt'] ?? '' }}" class="adm-input" placeholder="Image Alt Text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'overview_location')
            <!-- OVERVIEW & LOCATION TAB -->
            <div id="tab-overview_location" class="tab-pane {{ $currentTab === 'overview_location' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Overview &amp; Location</h2>
                            <p>Manage the location overview section, paragraph description, and featured photo.</p>
                        </div>
                        <span class="adm-chip">overview_location</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label" for="sec_loc_heading">Main Heading</label>
                            <input type="text" id="sec_loc_heading" name="sections[overview_location][heading]" value="{{ $sContent['heading'] ?? 'Saima Overview and Location' }}" class="adm-input">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="sec_loc_paragraphs">Overview Paragraphs</label>
                            <textarea id="sec_loc_paragraphs" name="sections[overview_location][paragraphs]" class="adm-textarea adm-summernote" rows="6">{{ $sContent['paragraphs'] ?? '' }}</textarea>
                            <div class="adm-help">Double enter (blank line) creates a new paragraph on the frontend.</div>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Featured Location Photo (Change Image / Upload)</label>
                            @php
                                $locImg = $sContent['image'] ?? '';
                                if ($locImg && !str_starts_with($locImg, 'http') && !str_starts_with($locImg, '/')) {
                                    $locImg = asset($locImg);
                                }
                            @endphp
                            <div class="adm-img-box">
                                <img src="{{ $locImg }}" class="adm-img-thumb-lg" alt="Preview">
                                <div class="adm-img-controls">
                                    <div class="adm-file-row">
                                        <input type="file" name="section_files[overview_location][image]" accept="image/*" class="adm-file-input" onchange="previewItemImage(this)">
                                    </div>
                                    <input type="text" name="sections[overview_location][image]" value="{{ $sContent['image'] ?? '' }}" class="adm-input" placeholder="Or enter image path">
                                    <input type="text" name="sections[overview_location][image_alt]" value="{{ $sContent['image_alt'] ?? '' }}" class="adm-input" placeholder="Image Alt Text">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'payment_methods')
            <!-- PAYMENT METHODS TAB -->
            <div id="tab-payment_methods" class="tab-pane {{ $currentTab === 'payment_methods' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Accepted Payment Methods</h2>
                            <p>Configure accepted payment options, cards, and icons.</p>
                        </div>
                        <span class="adm-chip">payment_methods</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[payment_methods][_has_items]" value="1">
                        <div class="adm-field">
                            <label class="adm-label" for="sec_pay_heading">Heading</label>
                            <input type="text" id="sec_pay_heading" name="sections[payment_methods][heading]" value="{{ $sContent['heading'] ?? 'Saima Payment Methods' }}" class="adm-input">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="sec_pay_subtitle">Subtitle</label>
                            <input type="text" id="sec_pay_subtitle" name="sections[payment_methods][subtitle]" value="{{ $sContent['subtitle'] ?? 'We accept all the following payment methods' }}" class="adm-input">
                        </div>

                        <div class="adm-repeater-wrap">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Payment Options (<span id="repeaterCount_payments">{{ count($sContent['items'] ?? []) }}</span>)</h3>
                                    <p>Drag any payment card with the ⇅ handle to change the order. Manage accepted payment methods.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addPaymentMethod()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Payment Method
                                </button>
                            </div>

                            <div class="adm-repeater-toolbar">
                                <div class="adm-collapse-links">
                                    <button type="button" class="adm-link-btn" onclick="toggleCollapseAll(this, 'repeater_payments_items')">Collapse all</button>
                                    <span>|</span>
                                    <button type="button" class="adm-link-btn" onclick="toggleExpandAll(this, 'repeater_payments_items')">Expand all</button>
                                </div>
                            </div>

                            <div class="adm-repeater-list" id="repeater_payments_items">
                                @foreach(($sContent['items'] ?? []) as $idx => $pay)
                                    @php
                                        $iconSrc = $pay['icon'] ?? '/images/payments/card.webp';
                                        if ($iconSrc && !str_starts_with($iconSrc, 'http') && !str_starts_with($iconSrc, '/')) {
                                            $iconSrc = asset($iconSrc);
                                        }
                                    @endphp
                                    <div class="adm-repeater-item" id="pay_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $pay['name'] ?? 'Payment ' . ($idx + 1) }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'payments')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <div class="adm-field">
                                                <label class="adm-label">Payment Method Name</label>
                                                <input type="text" name="sections[payment_methods][items][{{ $idx }}][name]" value="{{ $pay['name'] ?? '' }}" class="adm-input"  oninput="updateCardHeading(this)">
                                            </div>

                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">Icon / Image (Change Icon / Upload)</label>
                                                <div class="adm-img-box">
                                                    <img src="{{ $iconSrc }}" class="adm-img-thumb-icon" alt="Icon">
                                                    <div class="adm-img-controls">
                                                        <div class="adm-file-row">
                                                            <input type="file" name="section_files[payment_methods][items][{{ $idx }}][icon]" accept="image/*" class="adm-file-input" onchange="previewItemImage(this)">
                                                        </div>
                                                        <input type="text" name="sections[payment_methods][items][{{ $idx }}][icon]" value="{{ $pay['icon'] ?? '' }}" class="adm-input" placeholder="Or enter icon path / URL">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addPaymentMethod()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Payment Method
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'plot_cards')
            <!-- PLOT CARDS TAB -->
            <div id="tab-plot_cards" class="tab-pane {{ $currentTab === 'plot_cards' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Plot Cards</h2>
                        </div>
                        <label class="adm-check">
                            <input type="checkbox" name="section_visible[plot_cards]" value="1" {{ old('section_visible.plot_cards', $sec->is_visible ?? true) ? 'checked' : '' }}>
                            <strong>Show on Page</strong>
                        </label>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-form-row">
                            @php
                                $pcSecContent = is_array($sContent ?? null) ? $sContent : [];
                                $pcHeadingVal = array_key_exists('heading', $pcSecContent) ? (string) ($pcSecContent['heading'] ?? '') : 'Available Plots';
                            @endphp
                            <div class="adm-field">
                                <label class="adm-label">Section Heading</label>
                                <input type="text" name="sections[plot_cards][heading]" value="{{ old('sections.plot_cards.heading', $pcHeadingVal) }}" class="adm-input" placeholder="Leave blank to hide heading">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Section Subtitle</label>
                                <input type="text" name="sections[plot_cards][subtitle]" value="{{ old('sections.plot_cards.subtitle', $pcSecContent['subtitle'] ?? '') }}" class="adm-input">
                            </div>
                        </div>

                        @php
                            $plotsList = $allPlots ?? \App\Models\Plot::where('is_active', true)->orderBy('order', 'asc')->orderBy('id', 'desc')->get();
                            $hasPlotDualSubmitted = !empty($pcSecContent['dual_boxes_submitted']) || isset($pcSecContent['unselected_ids']);
                            $rawSelectedPlotIds = old('sections.plot_cards.selected_ids', $pcSecContent['selected_ids'] ?? null);
                            if (is_array($rawSelectedPlotIds)) {
                                $selectedPlotIds = array_values(array_filter(array_map('intval', $rawSelectedPlotIds)));
                            } elseif (!$hasPlotDualSubmitted) {
                                // By default, all active plots are selected
                                $selectedPlotIds = $plotsList->pluck('id')->map(fn($id) => (int) $id)->values()->all();
                            } else {
                                $selectedPlotIds = [];
                            }
                            if (!$hasPlotDualSubmitted && empty($selectedPlotIds) && $plotsList->isNotEmpty()) {
                                $selectedPlotIds = $plotsList->pluck('id')->map(fn($id) => (int) $id)->values()->all();
                            }
                            $plotsById = $plotsList->keyBy('id');
                        @endphp

                        <!-- Select Plot Cards Dual-Box Drag & Drop -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin: 24px 0 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                            <span style="font-size: 13px; font-weight: 700; color: #BFA16A; text-transform: uppercase; letter-spacing: 0.5px;">
                                Select Plot Cards (Drag &amp; Drop Between Boxes):
                            </span>
                            <span style="font-size: 12px; color: #64748b;">
                                Drag and drop cards between boxes or click (+ Add) / (✕ Remove)
                            </span>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <!-- BOX 1: Available / Unselected Plot Cards -->
                            <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 16px; display: flex; flex-direction: column;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <strong style="font-size: 13.5px; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                            📁 Available Plot Cards ( <span id="plotAvailableCount">0</span> )
                                        </strong>
                                        <span style="font-size: 11.5px; color: #64748b;">All created plot cards in your system</span>
                                    </div>
                                    <button type="button" onclick="plotSelectAllCards()" style="background: none; border: none; font-size: 11.5px; color: #15803d; cursor: pointer; text-decoration: underline; font-weight: 600;">+ Select All</button>
                                </div>

                                <div id="box1_plotAvailableCards" ondragover="plotAllowDropCard(event)" ondrop="plotDropCardToAvailable(event)" style="display: flex; flex-direction: column; gap: 8px; min-height: 320px; max-height: 520px; overflow-y: auto; padding: 4px;">
                                    @foreach($plotsList as $pl)
                                        @if(!in_array((int) $pl->id, $selectedPlotIds, true))
                                            <div class="dual-plot-card" id="plot_dual_card_{{ $pl->id }}" data-id="{{ $pl->id }}" draggable="true" ondragstart="plotDragCardStart(event)" ondragend="plotDragCardEnd(event)" style="display: flex; align-items: center; gap: 10px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 9px 12px; cursor: grab; box-shadow: 0 1px 2px rgba(0,0,0,0.03); transition: all 0.15s ease;">
                                                <span style="color: #94a3b8; font-size: 14px; cursor: grab; user-select: none;">⠿</span>
                                                <img src="{{ $pl->image_url }}" alt="" style="width: 48px; height: 34px; object-fit: cover; border-radius: 5px; border: 1px solid #cbd5e1; flex-shrink: 0; background: #f1f5f9;">
                                                <div style="flex: 1; min-width: 0;">
                                                    <strong class="dual-card-title" style="display: block; font-size: 13px; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $pl->title }}</strong>
                                                    <span style="font-size: 11px; color: #64748b;">{{ $pl->price ?: ($pl->sq ?: ($pl->location_label ?: 'Plot')) }}</span>
                                                </div>
                                                <button type="button" onclick="plotMoveCardToSelected({{ $pl->id }})" title="Add to page" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 6px; padding: 5px 11px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px; flex-shrink: 0;">
                                                    + Add
                                                </button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <!-- BOX 2: Selected Plot Cards for This Page -->
                            <div style="background: #ffffff; border: 1.5px solid #BFA16A; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; box-shadow: 0 4px 14px rgba(191, 161, 106, 0.1);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">
                                    <div>
                                        <strong style="font-size: 13.5px; color: #BFA16A; display: flex; align-items: center; gap: 6px;">
                                            ✓ Selected Cards for This Page ( <span id="plotSelectedCount">0</span> )
                                        </strong>
                                        <span style="font-size: 11.5px; color: #64748b;">Cards displayed on this page</span>
                                    </div>
                                    <button type="button" onclick="plotClearAllSelectedCards()" style="background: none; border: none; font-size: 11.5px; color: #ef4444; cursor: pointer; text-decoration: underline;">Clear All</button>
                                </div>

                                <div id="box2_plotSelectedCards" ondragover="plotAllowDropCard(event)" ondrop="plotDropCardToSelected(event)" style="display: flex; flex-direction: column; gap: 8px; min-height: 320px; max-height: 520px; overflow-y: auto; padding: 4px; border-radius: 8px;">
                                    <div id="plotSelectedCardsEmptyState" style="text-align: center; padding: 70px 20px; border: 2px dashed #e2e8f0; border-radius: 8px; color: #94a3b8; display: none;">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8" style="margin: 0 auto 10px; display: block;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                                        <strong style="display: block; font-size: 14px; color: #475569; margin-bottom: 4px;">Drag Cards Here</strong>
                                        <span style="font-size: 12px; color: #94a3b8;">Drag cards from the available box or click (+ Add)</span>
                                    </div>

                                    @foreach($selectedPlotIds as $pid)
                                        @php $pl = $plotsById->get($pid); @endphp
                                        @if($pl)
                                            <div class="dual-plot-card" id="plot_dual_card_{{ $pl->id }}" data-id="{{ $pl->id }}" draggable="true" ondragstart="plotDragCardStart(event)" ondragend="plotDragCardEnd(event)" style="display: flex; align-items: center; gap: 10px; background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; padding: 9px 12px; cursor: grab; box-shadow: 0 1px 2px rgba(0,0,0,0.03); transition: all 0.15s ease;">
                                                <span style="color: #94a3b8; font-size: 14px; cursor: grab; user-select: none;">⠿</span>
                                                <img src="{{ $pl->image_url }}" alt="" style="width: 48px; height: 34px; object-fit: cover; border-radius: 5px; border: 1px solid #cbd5e1; flex-shrink: 0; background: #f1f5f9;">
                                                <div style="flex: 1; min-width: 0;">
                                                    <strong class="dual-card-title" style="display: block; font-size: 13px; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $pl->title }}</strong>
                                                    <span style="font-size: 11px; color: #64748b;">{{ $pl->price ?: ($pl->sq ?: ($pl->location_label ?: 'Plot')) }}</span>
                                                </div>
                                                <button type="button" onclick="plotMoveCardToAvailable({{ $pl->id }})" title="Remove from page" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 6px; padding: 5px 11px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px; flex-shrink: 0;">
                                                    ✕ Remove
                                                </button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div id="plotSelectedCardsInputsContainer"></div>
                                <div id="plotUnselectedCardsInputsContainer"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'listing_cards')
            <!-- LISTING CARDS TAB -->
            <div id="tab-listing_cards" class="tab-pane {{ $currentTab === 'listing_cards' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Listing Cards</h2>
                        </div>
                        <label class="adm-check">
                            <input type="checkbox" name="section_visible[listing_cards]" value="1" {{ old('section_visible.listing_cards', $sec->is_visible ?? true) ? 'checked' : '' }}>
                            <strong>Show on Page</strong>
                        </label>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-form-row">
                            @php
                                $lcSecContent = is_array($sContent ?? null) ? $sContent : [];
                                $lcHeadingVal = array_key_exists('heading', $lcSecContent) ? (string) ($lcSecContent['heading'] ?? '') : 'More Properties';
                            @endphp
                            <div class="adm-field">
                                <label class="adm-label">Section Heading</label>
                                <input type="text" name="sections[listing_cards][heading]" value="{{ old('sections.listing_cards.heading', $lcHeadingVal) }}" class="adm-input" placeholder="Leave blank to hide heading">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Section Kicker / Subtitle</label>
                                <input type="text" name="sections[listing_cards][subtitle]" value="{{ old('sections.listing_cards.subtitle', $lcSecContent['subtitle'] ?? 'READY PROPERTIES') }}" class="adm-input">
                            </div>
                        </div>

                        @php
                            $listingsList = $allListings ?? \App\Models\Listing::where('is_active', true)->orderBy('order', 'asc')->orderBy('id', 'desc')->get();
                            $hasListingDualSubmitted = !empty($lcSecContent['dual_boxes_submitted']) || isset($lcSecContent['unselected_ids']);
                            $unselectedListingIds = array_values(array_filter(array_map('intval', (array) ($lcSecContent['unselected_ids'] ?? []))));
                            $allListingIds = $listingsList->pluck('id')->map(fn($id) => (int) $id)->values()->all();
                            $rawSelectedListingIds = old('sections.listing_cards.selected_ids', $lcSecContent['selected_ids'] ?? null);
                            if (is_array($rawSelectedListingIds) && ($hasListingDualSubmitted || !empty($rawSelectedListingIds))) {
                                $savedSel = array_values(array_diff(array_filter(array_map('intval', $rawSelectedListingIds)), $unselectedListingIds));
                                $newlyAdded = array_values(array_diff($allListingIds, $savedSel, $unselectedListingIds));
                                $selectedListingIds = array_values(array_unique(array_merge($savedSel, $newlyAdded)));
                            } elseif (!$hasListingDualSubmitted) {
                                // By default, all active listings are selected
                                $selectedListingIds = $allListingIds;
                            } else {
                                $selectedListingIds = [];
                            }
                            $listingsById = $listingsList->keyBy('id');
                        @endphp

                        <!-- Select Listing Cards Dual-Box Drag & Drop -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin: 24px 0 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                            <span style="font-size: 13px; font-weight: 700; color: #BFA16A; text-transform: uppercase; letter-spacing: 0.5px;">
                                Select Listing Cards (Drag &amp; Drop Between Boxes):
                            </span>
                            <span style="font-size: 12px; color: #64748b;">
                                By default all listings are selected; remove any you want to hide
                            </span>
                        </div>

                        <div style="display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 20px;">
                            <!-- BOX 1: Available / Unselected Listing Cards -->
                            <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; min-width: 0; overflow: hidden;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <strong style="font-size: 13.5px; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                            📁 Available Listing Cards ( <span id="listingAvailableCount">0</span> )
                                        </strong>
                                        <span style="font-size: 11.5px; color: #64748b;">All created listing cards in your system</span>
                                    </div>
                                    <button type="button" onclick="listingSelectAllCards()" style="background: none; border: none; font-size: 11.5px; color: #15803d; cursor: pointer; text-decoration: underline; font-weight: 600;">+ Select All</button>
                                </div>

                                <div id="box1_listingAvailableCards" ondragover="listingAllowDropCard(event)" ondrop="listingDropCardToAvailable(event)" style="display: flex; flex-direction: column; gap: 8px; min-height: 320px; max-height: 520px; overflow-y: auto; padding: 4px;">
                                    @foreach($listingsList as $ls)
                                        @if(!in_array((int) $ls->id, $selectedListingIds, true))
                                            <div class="dual-listing-card" id="listing_dual_card_{{ $ls->id }}" data-id="{{ $ls->id }}" draggable="true" ondragstart="listingDragCardStart(event)" ondragend="listingDragCardEnd(event)" style="display: flex; align-items: center; gap: 10px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 9px 12px; cursor: grab; box-shadow: 0 1px 2px rgba(0,0,0,0.03); transition: all 0.15s ease;">
                                                <span style="color: #94a3b8; font-size: 14px; cursor: grab; user-select: none;">⠿</span>
                                                <img src="{{ $ls->image_url }}" alt="" style="width: 48px; height: 34px; object-fit: cover; border-radius: 5px; border: 1px solid #cbd5e1; flex-shrink: 0; background: #f1f5f9;">
                                                <div style="flex: 1; min-width: 0;">
                                                    <strong class="dual-card-title" style="display: block; font-size: 13px; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $ls->title }}</strong>
                                                    <span style="font-size: 11px; color: #64748b; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $ls->short_description ?: ($ls->location ?: 'Listing') }}</span>
                                                </div>
                                                <button type="button" onclick="listingMoveCardToSelected({{ $ls->id }})" title="Add to page" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 6px; padding: 5px 11px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px; flex-shrink: 0;">
                                                    + Add
                                                </button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <!-- BOX 2: Selected Listing Cards for This Page -->
                            <div style="background: #ffffff; border: 1.5px solid #BFA16A; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; min-width: 0; overflow: hidden; box-shadow: 0 4px 14px rgba(191, 161, 106, 0.1);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">
                                    <div>
                                        <strong style="font-size: 13.5px; color: #BFA16A; display: flex; align-items: center; gap: 6px;">
                                            ✓ Selected Cards for This Page ( <span id="listingSelectedCount">0</span> )
                                        </strong>
                                        <span style="font-size: 11.5px; color: #64748b;">Cards displayed on this page</span>
                                    </div>
                                    <button type="button" onclick="listingClearAllSelectedCards()" style="background: none; border: none; font-size: 11.5px; color: #ef4444; cursor: pointer; text-decoration: underline;">Clear All</button>
                                </div>

                                <div id="box2_listingSelectedCards" ondragover="listingAllowDropCard(event)" ondrop="listingDropCardToSelected(event)" style="display: flex; flex-direction: column; gap: 8px; min-height: 320px; max-height: 520px; overflow-y: auto; padding: 4px; border-radius: 8px;">
                                    <div id="listingSelectedCardsEmptyState" style="text-align: center; padding: 70px 20px; border: 2px dashed #e2e8f0; border-radius: 8px; color: #94a3b8; display: none;">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8" style="margin: 0 auto 10px; display: block;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                                        <strong style="display: block; font-size: 14px; color: #475569; margin-bottom: 4px;">Drag Cards Here</strong>
                                        <span style="font-size: 12px; color: #94a3b8;">Drag cards from the available box or click (+ Add)</span>
                                    </div>

                                    @foreach($selectedListingIds as $lid)
                                        @php $ls = $listingsById->get($lid); @endphp
                                        @if($ls)
                                            <div class="dual-listing-card" id="listing_dual_card_{{ $ls->id }}" data-id="{{ $ls->id }}" draggable="true" ondragstart="listingDragCardStart(event)" ondragend="listingDragCardEnd(event)" style="display: flex; align-items: center; gap: 10px; background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; padding: 9px 12px; cursor: grab; box-shadow: 0 1px 2px rgba(0,0,0,0.03); transition: all 0.15s ease;">
                                                <span style="color: #94a3b8; font-size: 14px; cursor: grab; user-select: none;">⠿</span>
                                                <img src="{{ $ls->image_url }}" alt="" style="width: 48px; height: 34px; object-fit: cover; border-radius: 5px; border: 1px solid #cbd5e1; flex-shrink: 0; background: #f1f5f9;">
                                                <div style="flex: 1; min-width: 0;">
                                                    <strong class="dual-card-title" style="display: block; font-size: 13px; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $ls->title }}</strong>
                                                    <span style="font-size: 11px; color: #64748b; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $ls->short_description ?: ($ls->location ?: 'Listing') }}</span>
                                                </div>
                                                <button type="button" onclick="listingMoveCardToAvailable({{ $ls->id }})" title="Remove from page" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 6px; padding: 5px 11px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px; flex-shrink: 0;">
                                                    ✕ Remove
                                                </button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div id="listingSelectedCardsInputsContainer"></div>
                                <div id="listingUnselectedCardsInputsContainer"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'faq')
            <!-- FAQ TAB -->
            <div id="tab-faq" class="tab-pane {{ $currentTab === 'faq' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Frequently Asked Questions (FAQ)</h2>
                            <p>Manage common questions and answers displayed in the interactive accordion on the home page.</p>
                        </div>
                        <span class="adm-chip">faq</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[faq][_has_items]" value="1">
                        <div class="adm-field">
                            <label class="adm-label" for="sec_faq_heading">Section Title</label>
                            <input type="text" id="sec_faq_heading" name="sections[faq][heading]" value="{{ array_key_exists('heading', $sContent) ? ($sContent['heading'] ?? '') : 'Frequently Asked Questions' }}" class="adm-input">
                        </div>

                        <div class="adm-faq-wrap">
                            <div class="adm-faq-intro">
                                <h3>Questions &amp; Answers (<span id="repeaterCount_faq">{{ count($sContent['items'] ?? []) }}</span>)</h3>
                                <p>Drag <strong>⇅</strong> to reorder, <strong>✕</strong> to delete a row.</p>
                            </div>

                            <div class="adm-faq-cols" aria-hidden="true">
                                <span></span><span>Question</span><span>Answer</span><span></span>
                            </div>

                            <div class="adm-repeater-list adm-faq-list" id="repeater_faq_items">
                                @foreach(($sContent['items'] ?? []) as $idx => $faq)
                                    <div class="adm-repeater-item adm-faq-row" id="faq_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head adm-faq-handle">
                                            <div class="adm-drag-handle" title="Drag to reorder">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                    <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <input type="text" name="sections[faq][items][{{ $idx }}][q]" value="{{ $faq['q'] ?? ($faq['question'] ?? '') }}" class="adm-input" placeholder="Question">
                                        <textarea name="sections[faq][items][{{ $idx }}][a]" class="adm-textarea" rows="1" placeholder="Answer">{{ trim(html_entity_decode(strip_tags($faq['a'] ?? ($faq['answer'] ?? '')), ENT_QUOTES)) }}</textarea>
                                        <button type="button" class="adm-faq-del" onclick="removeFaqRow(this)" title="Delete row" aria-label="Delete row">&#10005;</button>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="adm-faq-add" onclick="addFaqQuestion()">+ Add Row</button>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'contact')
            <!-- CONTACT SECTION TAB -->
            <div id="tab-contact" class="tab-pane {{ $currentTab === 'contact' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Contact &amp; Callback Section</h2>
                            <p>Configure contact section headings, form labels, submit button, and background image.</p>
                        </div>
                        <span class="adm-chip">contact</span>
                    </div>
                    <div class="adm-card-body">
                        @php
                            $cPreVal = trim((string) ($sContent['pretitle'] ?? '')) ?: "LET'S CONNECT";
                            $cHeadVal = trim((string) ($sContent['heading'] ?? '')) ?: 'Invest in Your Future';
                            $cSubVal = trim((string) ($sContent['subtitle'] ?? ''));
                            if ($cSubVal === '' && ($isPlotEdit ?? false)) {
                                $cSubVal = 'Discover residential and commercial properties across Pakistan. Connect with our team to explore available properties that suit your needs.';
                            }
                            $cFSmallVal = trim((string) ($sContent['form_small'] ?? '')) ?: 'REQUEST';
                            $cFLargeVal = trim((string) ($sContent['form_large'] ?? '')) ?: 'A CALL BACK';
                            $cSubmitVal = trim((string) ($sContent['submit_button'] ?? '')) ?: 'REQUEST NOW';
                            $cBgRaw = trim((string) ($sContent['bg_image'] ?? ''));
                            if ($cBgRaw === '' && ($isPlotEdit ?? false)) {
                                $cBgRaw = '/images/form image.webp';
                            }
                        @endphp
                        <div class="adm-field">
                            <label class="adm-label" for="sec_contact_pretitle">Pretitle / Eyebrow</label>
                            <input type="text" id="sec_contact_pretitle" name="sections[contact][pretitle]" value="{{ $cPreVal }}" class="adm-input">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="sec_contact_heading">Main Heading</label>
                            <input type="text" id="sec_contact_heading" name="sections[contact][heading]" value="{{ $cHeadVal }}" class="adm-input" required>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="sec_contact_subtitle">Subtitle / Description</label>
                            <textarea id="sec_contact_subtitle" name="sections[contact][subtitle]" class="adm-textarea" rows="3">{{ $cSubVal }}</textarea>
                        </div>

                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label" for="sec_contact_f_small">Form Small Title</label>
                                <input type="text" id="sec_contact_f_small" name="sections[contact][form_small]" value="{{ $cFSmallVal }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="sec_contact_f_large">Form Large Title</label>
                                <input type="text" id="sec_contact_f_large" name="sections[contact][form_large]" value="{{ $cFLargeVal }}" class="adm-input">
                            </div>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="sec_contact_submit">Submit Button Label</label>
                            <input type="text" id="sec_contact_submit" name="sections[contact][submit_button]" value="{{ $cSubmitVal }}" class="adm-input">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Section Background Image (Upload / Change)</label>
                            @php
                                $cBg = $cBgRaw;
                                if ($cBg && !str_starts_with($cBg, 'http') && !str_starts_with($cBg, '/')) {
                                    $cBg = asset($cBg);
                                }
                            @endphp
                            <div class="adm-img-box">
                                <img src="{{ $cBg }}" class="adm-img-thumb-lg" alt="Preview">
                                <div class="adm-img-controls">
                                    <div class="adm-file-row">
                                        <input type="file" name="section_files[contact][bg_image]" accept="image/*" class="adm-file-input" onchange="previewItemImage(this)">
                                    </div>
                                    <input type="text" name="sections[contact][bg_image]" value="{{ $cBgRaw }}" class="adm-input" placeholder="Or enter image path">
                                    <div class="adm-help">Upload a photo from your computer or enter an image path / URL.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'intro')
            <!-- INTRODUCTION & PHOTO TAB -->
            <div id="tab-intro" class="tab-pane {{ $currentTab === 'intro' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Introduction &amp; Featured Photo</h2>
                            <p>Configure introductory text paragraphs and featured photography.</p>
                        </div>
                        <span class="adm-chip">intro</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label" for="introLead">Hightlight Paragraph</label>
                            <textarea id="introLead" name="sections[intro][lead]" class="adm-textarea" rows="3" placeholder="Highlight summary paragraph...">{{ $sContent['lead'] ?? '' }}</textarea>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="introBody">Body Paragraph</label>
                            <textarea id="introBody" name="sections[intro][body]" class="adm-textarea adm-summernote" rows="4" placeholder="Detailed body paragraph...">{{ $sContent['body'] ?? '' }}</textarea>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Featured Image (Upload / Change)</label>
                            @php
                                $introImgVal = $sContent['image'] ?? '';
                                if ($introImgVal && !str_starts_with($introImgVal, 'http') && !str_starts_with($introImgVal, '/')) {
                                    $introImgVal = asset($introImgVal);
                                }
                            @endphp
                            <div class="adm-img-box">
                                <img src="{{ $introImgVal }}" class="adm-img-thumb-lg" alt="Preview">
                                <div class="adm-img-controls">
                                    <div class="adm-file-row">
                                        <input type="file" name="section_files[intro][image]" accept="image/*" class="adm-file-input" onchange="previewItemImage(this)">
                                    </div>
                                    <input type="text" name="sections[intro][image]" value="{{ $sContent['image'] ?? '' }}" class="adm-input" placeholder="Or enter image path">
                                    <div class="adm-help">Upload a photo from your computer or enter an image path / URL.</div>
                                </div>
                            </div>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="introAlt">Image Alt Text (SEO)</label>
                            <input type="text" id="introAlt" name="sections[intro][image_alt]" value="{{ $sContent['image_alt'] ?? '' }}" class="adm-input" placeholder="Saima Waterfront Luxury Architecture">
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'services')
            <!-- CORE SERVICES TAB -->
            <div id="tab-services" class="tab-pane {{ $currentTab === 'services' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Core Services</h2>
                            <p>Manage the services cards list. Drag any service card with the ⇅ handle to reorder.</p>
                        </div>
                        <span class="adm-chip">services</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[services][_has_items]" value="1">
                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label" for="srvTag">Section Tag / Eyebrow</label>
                                <input type="text" id="srvTag" name="sections[services][tag]" value="{{ $sContent['tag'] ?? 'WHAT WE DO' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="srvHeading">Section Heading</label>
                                <input type="text" id="srvHeading" name="sections[services][heading]" value="{{ $sContent['heading'] ?? 'Our Core Services' }}" class="adm-input">
                            </div>
                        </div>

                        @php $srvItems = $sContent['items'] ?? []; @endphp
                        <div class="adm-repeater-wrap">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Service Cards (<span id="repeaterCount_services">{{ count($srvItems) }}</span>)</h3>
                                    <p>Drag any service card using the ⇅ handle to reorder.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addServiceCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Service
                                </button>
                            </div>

                            <div class="adm-repeater-toolbar">
                                <div class="adm-collapse-links">
                                    <button type="button" class="adm-link-btn" onclick="toggleCollapseAll(this, 'repeater_services_items')">Collapse all</button>
                                    <span>|</span>
                                    <button type="button" class="adm-link-btn" onclick="toggleExpandAll(this, 'repeater_services_items')">Expand all</button>
                                </div>
                            </div>

                            <div class="adm-repeater-list" id="repeater_services_items">
                                @foreach($srvItems as $idx => $item)
                                    <div class="adm-repeater-item" id="srv_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $item['title'] ?? ('Service ' . ($idx + 1)) }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'services')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <div class="adm-grid-2-col">
                                                <div class="adm-field">
                                                    <label class="adm-label">Service Title</label>
                                                    <input type="text" name="sections[services][items][{{ $idx }}][title]" value="{{ $item['title'] ?? '' }}" class="adm-input"  oninput="updateCardHeading(this)">
                                                </div>
                                                <div class="adm-field">
                                                    <label class="adm-label">Icon (compass / building / trending-up)</label>
                                                    <input type="text" name="sections[services][items][{{ $idx }}][icon]" value="{{ $item['icon'] ?? 'compass' }}" class="adm-input">
                                                </div>
                                            </div>
                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">Service Description</label>
                                                <textarea name="sections[services][items][{{ $idx }}][description]" class="adm-textarea adm-summernote" rows="3" >{{ $item['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addServiceCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Service
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'pillars')
            <!-- PILLARS TAB -->
            <div id="tab-pillars" class="tab-pane {{ $currentTab === 'pillars' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Mission, Vision &amp; Values</h2>
                            <p>Configure core pillar cards. Drag cards using the ⇅ handle to reorder.</p>
                        </div>
                        <span class="adm-chip">pillars</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[pillars][_has_items]" value="1">
                        @php $pillarItems = $sContent['items'] ?? []; @endphp
                        <div class="adm-repeater-wrap">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Pillar Cards (<span id="repeaterCount_pillars">{{ count($pillarItems) }}</span>)</h3>
                                    <p>Drag any pillar using the ⇅ handle to reorder.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addPillarCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Pillar
                                </button>
                            </div>

                            <div class="adm-repeater-list" id="repeater_pillars_items">
                                @foreach($pillarItems as $idx => $item)
                                    <div class="adm-repeater-item" id="pillar_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $item['title'] ?? ('Pillar ' . ($idx + 1)) }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'pillars')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <div class="adm-grid-2-col">
                                                <div class="adm-field">
                                                    <label class="adm-label">Pillar Title (e.g. Our Mission)</label>
                                                    <input type="text" name="sections[pillars][items][{{ $idx }}][title]" value="{{ $item['title'] ?? '' }}" class="adm-input"  oninput="updateCardHeading(this)">
                                                </div>
                                                <div class="adm-field">
                                                    <label class="adm-label">Icon (target / eye / shield)</label>
                                                    <input type="text" name="sections[pillars][items][{{ $idx }}][icon]" value="{{ $item['icon'] ?? 'target' }}" class="adm-input">
                                                </div>
                                            </div>
                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">Pillar Description</label>
                                                <textarea name="sections[pillars][items][{{ $idx }}][description]" class="adm-textarea adm-summernote" rows="3" >{{ $item['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addPillarCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Pillar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'why_us')
            <!-- WHY CHOOSE US TAB -->
            <div id="tab-why_us" class="tab-pane {{ $currentTab === 'why_us' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Why Choose Us</h2>
                            <p>Configure reasons to choose and key advantages. Drag cards using the ⇅ handle to reorder.</p>
                        </div>
                        <span class="adm-chip">why_us</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[why_us][_has_items]" value="1">
                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label" for="whyTag">Section Tag / Eyebrow</label>
                                <input type="text" id="whyTag" name="sections[why_us][tag]" value="{{ $sContent['tag'] ?? 'THE ADVANTAGE' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="whyHeading">Section Heading</label>
                                <input type="text" id="whyHeading" name="sections[why_us][heading]" value="{{ $sContent['heading'] ?? 'Why Choose Us?' }}" class="adm-input">
                            </div>
                        </div>

                        @php $whyItems = $sContent['items'] ?? []; @endphp
                        <div class="adm-repeater-wrap">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Advantage Cards (<span id="repeaterCount_why_us">{{ count($whyItems) }}</span>)</h3>
                                    <p>Drag any card using the ⇅ handle to reorder.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addWhyUsCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Advantage
                                </button>
                            </div>

                            <div class="adm-repeater-list" id="repeater_why_us_items">
                                @foreach($whyItems as $idx => $item)
                                    <div class="adm-repeater-item" id="why_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $item['title'] ?? ('Advantage ' . ($idx + 1)) }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'why_us')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <div class="adm-grid-2-col">
                                                <div class="adm-field">
                                                    <label class="adm-label">Advantage Title</label>
                                                    <input type="text" name="sections[why_us][items][{{ $idx }}][title]" value="{{ $item['title'] ?? '' }}" class="adm-input"  oninput="updateCardHeading(this)">
                                                </div>
                                                <div class="adm-field">
                                                    <label class="adm-label">Icon (map-pin / heart / search)</label>
                                                    <input type="text" name="sections[why_us][items][{{ $idx }}][icon]" value="{{ $item['icon'] ?? 'map-pin' }}" class="adm-input">
                                                </div>
                                            </div>
                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">Advantage Description</label>
                                                <textarea name="sections[why_us][items][{{ $idx }}][description]" class="adm-textarea adm-summernote" rows="3" >{{ $item['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addWhyUsCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Advantage
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'cta')
            <!-- CTA TAB -->
            <div id="tab-cta" class="tab-pane {{ $currentTab === 'cta' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>CTA &amp; Contact Form</h2>
                            <p>Configure call to action messaging, benefit bullets, and form prompts.</p>
                        </div>
                        <span class="adm-chip">cta</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[cta][_has_benefits]" value="1">
                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label" for="ctaTag">Section Tag / Eyebrow</label>
                                <input type="text" id="ctaTag" name="sections[cta][tag]" value="{{ $sContent['tag'] ?? 'START YOUR JOURNEY' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="ctaHeading">Heading</label>
                                <input type="text" id="ctaHeading" name="sections[cta][heading]" value="{{ $sContent['heading'] ?? 'Looking for Your Dream Property?' }}" class="adm-input">
                            </div>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="ctaBody">Description Body</label>
                            <textarea id="ctaBody" name="sections[cta][body]" class="adm-textarea adm-summernote" rows="3">{{ $sContent['body'] ?? '' }}</textarea>
                        </div>

                        @php $benefits = $sContent['benefits'] ?? []; @endphp
                        <div class="adm-repeater-wrap" style="margin-top:16px;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Benefit Highlights (<span id="repeaterCount_cta_ben">{{ count($benefits) }}</span>)</h3>
                                    <p>Drag bullet points using the ⇅ handle to reorder.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addCtaBenefit()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Benefit Bullet
                                </button>
                            </div>

                            <div class="adm-repeater-list" id="repeater_cta_ben_items">
                                @foreach($benefits as $idx => $bItem)
                                    @php $bText = is_array($bItem) ? ($bItem['text'] ?? '') : $bItem; @endphp
                                    <div class="adm-repeater-item" id="cta_ben_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $bText }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'cta_ben')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">Benefit Bullet Text</label>
                                                <input type="text" name="sections[cta][benefits][{{ $idx }}][text]" value="{{ $bText }}" class="adm-input"  oninput="updateCardHeading(this)">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addCtaBenefit()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Benefit
                                </button>
                            </div>
                        </div>

                        <div class="adm-form-row" style="margin-top:16px;">
                            <div class="adm-field">
                                <label class="adm-label" for="ctaFormTitle">Form Title</label>
                                <input type="text" id="ctaFormTitle" name="sections[cta][form_title]" value="{{ $sContent['form_title'] ?? 'Get in Touch' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="ctaFormSubtitle">Form Subtitle</label>
                                <input type="text" id="ctaFormSubtitle" name="sections[cta][form_subtitle]" value="{{ $sContent['form_subtitle'] ?? 'Enter your details and our team will contact you shortly.' }}" class="adm-input">
                            </div>
                        </div>

                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label" for="ctaSubmit">Submit Button Label</label>
                                <input type="text" id="ctaSubmit" name="sections[cta][submit_button]" value="{{ $sContent['submit_button'] ?? 'SUBMIT NOW' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="ctaTerms">Terms Note</label>
                                <input type="text" id="ctaTerms" name="sections[cta][terms_note]" value="{{ $sContent['terms_note'] ?? 'By submitting, you agree to our Terms & Privacy Policy.' }}" class="adm-input">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'channels')
            <!-- DIRECT CONTACT CHANNELS TAB -->
            <div id="tab-channels" class="tab-pane {{ $currentTab === 'channels' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Direct Contact Channels</h2>
                            <p>Configure direct contact options (WhatsApp, Phone, Email, Location). Drag cards using the ⇅ handle to reorder.</p>
                        </div>
                        <span class="adm-chip">channels</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[channels][_has_items]" value="1">
                        @php
                            $channelItems = $sContent['items'] ?? [];
                            $channelPresets = [
                                [
                                    'label' => 'WhatsApp Us',
                                    'icon'  => 'whatsapp',
                                    'svg'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>'
                                ],
                                [
                                    'label' => 'Direct Call',
                                    'icon'  => 'phone',
                                    'svg'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>'
                                ],
                                [
                                    'label' => 'Email Inquiries',
                                    'icon'  => 'email',
                                    'svg'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>'
                                ],
                                [
                                    'label' => 'Location',
                                    'icon'  => 'location',
                                    'svg'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>'
                                ],
                            ];
                        @endphp
                        <div class="adm-repeater-wrap">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Channel Cards (<span id="repeaterCount_channels">{{ count($channelItems) }}</span>)</h3>
                                    <p>Drag any channel card using the ⇅ handle to reorder.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addChannelCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Contact Channel
                                </button>
                            </div>

                            <div class="adm-repeater-list" id="repeater_channels_items">
                                @foreach($channelItems as $idx => $item)
                                    @php
                                        $curTitle = $item['title'] ?? '';
                                        $curIcon = $item['icon'] ?? 'phone';
                                        $matchedChAmenity = null;
                                        if (isset($allAmenities) && $allAmenities->isNotEmpty() && !empty($curTitle)) {
                                            $matchedChAmenity = $allAmenities->first(fn($am) => strtolower(trim($am->name)) === strtolower(trim($curTitle)));
                                        }
                                        if ($matchedChAmenity && !empty($matchedChAmenity->icon)) {
                                            $curIcon = $matchedChAmenity->icon;
                                        }
                                        $matchedSvg = $channelPresets[1]['svg'];
                                        if (!empty($curIcon) && (str_starts_with($curIcon, '/') || str_starts_with($curIcon, 'http') || str_contains($curIcon, '.'))) {
                                            $chIconSrc = str_starts_with($curIcon, 'http') ? $curIcon : asset(ltrim($curIcon, '/'));
                                            $matchedSvg = '<img src="' . e($chIconSrc) . '" alt="" style="width:18px;height:18px;object-fit:contain;">';
                                        } else {
                                            foreach ($channelPresets as $cp) {
                                                if ($cp['icon'] === $curIcon) {
                                                    $matchedSvg = $cp['svg'];
                                                    break;
                                                }
                                            }
                                            if ($curIcon === 'phone' && !empty($curTitle)) {
                                                $lowTitle = strtolower($curTitle);
                                                if (str_contains($lowTitle, 'whatsapp')) {
                                                    $matchedSvg = $channelPresets[0]['svg'];
                                                    $curIcon = 'whatsapp';
                                                } elseif (str_contains($lowTitle, 'email') || str_contains($lowTitle, 'mail')) {
                                                    $matchedSvg = $channelPresets[2]['svg'];
                                                    $curIcon = 'email';
                                                } elseif (str_contains($lowTitle, 'location') || str_contains($lowTitle, 'address')) {
                                                    $matchedSvg = $channelPresets[3]['svg'];
                                                    $curIcon = 'location';
                                                }
                                            }
                                        }
                                    @endphp
                                    <div class="adm-repeater-item" id="channel_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $item['title'] ?? ('Channel ' . ($idx + 1)) }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'channels')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <input type="hidden" class="adm-ch-icon-input" name="sections[channels][items][{{ $idx }}][icon]" value="{{ $curIcon }}">
                                            <div class="adm-field">
                                                <label class="adm-label">Channel Title</label>
                                                <div class="adm-metric-input-wrap adm-channel-input-wrap">
                                                    <div class="adm-metric-input-group">
                                                        <span class="adm-metric-prefix-icon" title="Channel Icon">
                                                            {!! $matchedSvg !!}
                                                        </span>
                                                        <input type="text" name="sections[channels][items][{{ $idx }}][title]" value="{{ $curTitle }}" class="adm-input adm-metric-input adm-ch-title-input" onclick="toggleChannelDropdown(this)" oninput="onChannelInputChange(this)" placeholder="e.g. Choose Amenity / Channel...">
                                                        <button type="button" class="adm-metric-dropdown-btn" onclick="toggleChannelDropdown(this)" title="Choose Amenity / Contact Channel">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                                <polyline points="6 9 12 15 18 9"></polyline>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    <div class="adm-metric-menu adm-channel-menu">
                                                        <div class="adm-metric-menu-header">Select Amenity</div>
                                                        @if(isset($allAmenities) && $allAmenities->isNotEmpty())
                                                            @foreach($allAmenities as $am)
                                                                @php
                                                                    $amIconSrc = !empty($am->icon) ? (str_starts_with($am->icon, 'http') ? $am->icon : asset(ltrim($am->icon, '/'))) : '';
                                                                @endphp
                                                                <div class="adm-metric-menu-item" onclick="selectChannelOption(this, '{{ addslashes($am->name) }}', '{{ addslashes($am->icon ?? '') }}')">
                                                                    <span class="adm-metric-menu-item-icon">
                                                                        @if(!empty($amIconSrc))
                                                                            <img src="{{ $amIconSrc }}" alt="{{ $am->name }}" style="width:18px;height:18px;object-fit:contain;">
                                                                        @else
                                                                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                                        @endif
                                                                    </span>
                                                                    <span class="adm-metric-menu-item-label">{{ $am->name }}</span>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            @foreach($channelPresets as $preset)
                                                                <div class="adm-metric-menu-item" onclick="selectChannelOption(this, '{{ $preset['label'] }}', '{{ $preset['icon'] }}')">
                                                                    <span class="adm-metric-menu-item-icon">{!! $preset['svg'] !!}</span>
                                                                    <span class="adm-metric-menu-item-label">{{ $preset['label'] }}</span>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="adm-grid-2-col">
                                                <div class="adm-field">
                                                    <label class="adm-label">Info / Phone / Address</label>
                                                    <input type="text" name="sections[channels][items][{{ $idx }}][info]" value="{{ $item['info'] ?? '' }}" class="adm-input" placeholder="+971 50 000 0000">
                                                </div>
                                                <div class="adm-field">
                                                    <label class="adm-label">Action Text</label>
                                                    <input type="text" name="sections[channels][items][{{ $idx }}][action]" value="{{ $item['action'] ?? '' }}" class="adm-input" placeholder="Call an Advisor →">
                                                </div>
                                            </div>
                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">URL / Link (wa.me / tel: / mailto: / blank)</label>
                                                <input type="text" name="sections[channels][items][{{ $idx }}][url]" value="{{ $item['url'] ?? '' }}" class="adm-input" placeholder="tel:+971500000000">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addChannelCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Channel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'info')
            <!-- EMERGING PROPERTIES & CONTACT FORM TAB -->
            <div id="tab-info" class="tab-pane {{ $currentTab === 'info' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Emerging Properties &amp; Contact Form</h2>
                            <p>Configure informational copy, feature highlights badges, and contact form settings.</p>
                        </div>
                        <span class="adm-chip">info</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[info][_has_features]" value="1">
                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label" for="infoTag">Section Tag / Eyebrow</label>
                                <input type="text" id="infoTag" name="sections[info][tag]" value="{{ $sContent['tag'] ?? 'PREMIER OPPORTUNITY' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="infoHeading">Section Heading</label>
                                <input type="text" id="infoHeading" name="sections[info][heading]" value="{{ $sContent['heading'] ?? 'Discover Emerging Properties on Saima' }}" class="adm-input">
                            </div>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="infoLead">Lead Paragraph</label>
                            <textarea id="infoLead" name="sections[info][lead]" class="adm-textarea" rows="3">{{ $sContent['lead'] ?? '' }}</textarea>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="infoBody">Body Paragraph</label>
                            <textarea id="infoBody" name="sections[info][body]" class="adm-textarea adm-summernote" rows="3">{{ $sContent['body'] ?? '' }}</textarea>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label" for="infoHighlight">Highlight Paragraph</label>
                            <textarea id="infoHighlight" name="sections[info][highlight]" class="adm-textarea" rows="2">{{ $sContent['highlight'] ?? '' }}</textarea>
                        </div>

                        @php $featuresList = $sContent['features'] ?? []; @endphp
                        <div class="adm-repeater-wrap" style="margin-top:16px;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Feature Badges (<span id="repeaterCount_info_feat">{{ count($featuresList) }}</span>)</h3>
                                    <p>Drag badge cards using the ⇅ handle to reorder.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addFeatureCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Feature Badge
                                </button>
                            </div>

                            <div class="adm-repeater-list" id="repeater_info_feat_items">
                                @foreach($featuresList as $idx => $feat)
                                    <div class="adm-repeater-item" id="feat_item_{{ $idx }}" draggable="true">
                                        <div class="adm-repeater-head">
                                            <div class="adm-repeater-title-wrap">
                                                <div class="adm-drag-handle" title="Drag to reorder">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                <strong class="adm-repeater-heading-text">{{ $feat['title'] ?? ('Feature ' . ($idx + 1)) }}</strong>
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                                <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'info_feat')">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-repeater-body">
                                            <div class="adm-grid-2-col">
                                                <div class="adm-field">
                                                    <label class="adm-label">Feature Title</label>
                                                    <input type="text" name="sections[info][features][{{ $idx }}][title]" value="{{ $feat['title'] ?? '' }}" class="adm-input"  oninput="updateCardHeading(this)">
                                                </div>
                                                <div class="adm-field">
                                                    <label class="adm-label">Icon (building / sparkles / clock)</label>
                                                    <input type="text" name="sections[info][features][{{ $idx }}][icon]" value="{{ $feat['icon'] ?? 'building' }}" class="adm-input">
                                                </div>
                                            </div>
                                            <div class="adm-field" style="margin-bottom:0;">
                                                <label class="adm-label">Description</label>
                                                <input type="text" name="sections[info][features][{{ $idx }}][desc]" value="{{ $feat['desc'] ?? ($feat['description'] ?? '') }}" class="adm-input" >
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="adm-repeater-actions">
                                <button type="button" class="adm-btn adm-btn-ghost" onclick="addFeatureCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Another Feature
                                </button>
                            </div>
                        </div>

                        <div class="adm-form-row" style="margin-top:16px;">
                            <div class="adm-field">
                                <label class="adm-label" for="infoFormTitle">Form Title</label>
                                <input type="text" id="infoFormTitle" name="sections[info][form_title]" value="{{ $sContent['form_title'] ?? 'Get in Touch' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="infoFormSubtitle">Form Subtitle</label>
                                <input type="text" id="infoFormSubtitle" name="sections[info][form_subtitle]" value="{{ $sContent['form_subtitle'] ?? 'Enter your details and our team will contact you shortly.' }}" class="adm-input">
                            </div>
                        </div>

                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label" for="infoSubmit">Submit Button Label</label>
                                <input type="text" id="infoSubmit" name="sections[info][submit_button]" value="{{ $sContent['submit_button'] ?? 'SUBMIT NOW' }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="infoTerms">Terms Note</label>
                                <input type="text" id="infoTerms" name="sections[info][terms_note]" value="{{ $sContent['terms_note'] ?? 'By submitting, you agree to our Terms & Privacy Policy.' }}" class="adm-input">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                @elseif($sec->section_key === 'location')
            <!-- LOCATION & CONNECTIVITY TAB -->
            <div id="tab-location" class="tab-pane {{ $currentTab === 'location' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Location &amp; Connectivity</h2>
                            <p>Manage section title, description, map visual / photograph, and nearby destination categories.</p>
                        </div>
                        <span class="adm-chip">location</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label">Section Title</label>
                            <input type="text" name="sections[location][title]" value="{{ old('sections.location.title', $sContent['title'] ?? '') }}" class="adm-input" placeholder="e.g. {{ $page->title }} Location & Attractions">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Section Subtitle / Description</label>
                            <textarea name="sections[location][subtitle]" class="adm-textarea" rows="3" placeholder="Describe the location, proximity, and surroundings...">{{ old('sections.location.subtitle', $sContent['subtitle'] ?? '') }}</textarea>
                        </div>

                        @if(!$isListingEdit)
                        <!-- Location Image with Live Preview and File Upload -->
                        <div class="adm-field">
                            <label class="adm-label">Location Graphic / Signboard Photo</label>
                            <div style="display: flex; gap: 20px; align-items: flex-start; background: #faf8f5; border: 1px solid #e8e1d7; border-radius: 8px; padding: 16px;">
                                <div style="width: 140px; height: 95px; border-radius: 6px; overflow: hidden; background: #1a1a1a; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #d4c7b5;">
                                    <img id="preview_location_img" src="{{ $sContent['image'] ?? '' }}" alt="Location Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div style="flex: 1;">
                                    <label class="adm-label" style="font-size: 12px; margin-bottom: 4px;">Image URL / Path</label>
                                    <input type="text" name="sections[location][image]" id="input_location_img" value="{{ $sContent['image'] ?? '' }}" class="adm-input" placeholder="/images/20231014_191447.webp" oninput="document.getElementById('preview_location_img').src = this.value">
                                    <div style="margin-top: 10px;">
                                        <label class="adm-label" style="font-size: 12px; margin-bottom: 4px;">Or Upload New Image</label>
                                        <input type="file" name="section_files[location][image]" class="adm-input" accept="image/*" onchange="previewUploadedImage(this, 'preview_location_img', 'input_location_img')">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Accordion Categories & Places Repeater -->
                        @php
                            $locCategories = $sContent['categories'] ?? [];
                        @endphp
                        <div class="adm-repeater-wrap" style="margin-top: 24px;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Attraction Categories &amp; Destinations</h3>
                                    <p>Configure accordion categories (Restaurants, Hospitals, Schools, Landmarks) and individual destination rows with travel times.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addLocationCategory()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Category
                                </button>
                            </div>

                            <div id="location_categories_container" style="display: flex; flex-direction: column; gap: 16px;">
                                @foreach($locCategories as $catIdx => $cat)
                                    <div class="adm-card" id="loc_cat_{{ $catIdx }}" style="border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0;">
                                        <div class="adm-card-head" style="padding: 12px 16px; background: #fdfcfb;">
                                            <div style="display: flex; align-items: center; gap: 10px; flex: 1;">
                                                <span class="adm-chip" style="font-weight: 700;">#{{ $catIdx + 1 }}</span>
                                                <input type="text" name="sections[location][categories][{{ $catIdx }}][name]" value="{{ $cat['name'] ?? '' }}" class="adm-input" placeholder="Category Name (e.g. Restaurants)" style="font-weight: 700; max-width: 320px;">
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('loc_cat_{{ $catIdx }}').remove()">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete Category
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-card-body" style="padding: 16px;">
                                            <div style="margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                                                <label class="adm-label" style="margin-bottom: 0;">Places &amp; Estimated Travel Times:</label>
                                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addLocationItem({{ $catIdx }})" style="font-size: 11px; padding: 4px 10px;">
                                                    + Add Destination
                                                </button>
                                            </div>
                                            <div id="loc_cat_{{ $catIdx }}_items" style="display: flex; flex-direction: column; gap: 8px;">
                                                @foreach($cat['items'] ?? [] as $itmIdx => $itm)
                                                    <div class="adm-form-row" id="loc_cat_{{ $catIdx }}_item_{{ $itmIdx }}" style="gap: 12px; align-items: center; margin-bottom: 4px;">
                                                        <div style="flex: 2;">
                                                            <input type="text" name="sections[location][categories][{{ $catIdx }}][items][{{ $itmIdx }}][name]" value="{{ $itm['name'] ?? '' }}" class="adm-input" placeholder="Destination Name (e.g. Marmoura Restaurant)">
                                                        </div>
                                                        <div style="flex: 1.2;">
                                                            <input type="text" name="sections[location][categories][{{ $catIdx }}][items][{{ $itmIdx }}][time]" value="{{ $itm['time'] ?? '' }}" class="adm-input" placeholder="e.g. 4 mins">
                                                        </div>
                                                        <button type="button" class="adm-btn-item-delete" style="padding: 8px;" onclick="document.getElementById('loc_cat_{{ $catIdx }}_item_{{ $itmIdx }}').remove()" title="Delete Destination">
                                                            ✕
                                                        </button>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'payment_plan')
            <!-- PAYMENT PLAN TAB -->
            <div id="tab-payment_plan" class="tab-pane {{ $currentTab === 'payment_plan' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Payment Plan &amp; Milestone Schedule</h2>
                            <p>Manage payment plan breakdown cards and small plan images (click opens full size on site).</p>
                        </div>
                        <span class="adm-chip">payment_plan</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[payment_plan][_has_breakdown]" value="1">
                        <input type="hidden" name="sections[payment_plan][_has_plan_images]" value="1">
                        <div class="adm-field">
                            <label class="adm-label">Section Title</label>
                            <input type="text" name="sections[payment_plan][title]" value="{{ old('sections.payment_plan.title', array_key_exists('title', $sContent) ? ($sContent['title'] ?? '') : 'Payment plan') }}" class="adm-input" placeholder="e.g. Payment plan">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Description / Subtitle</label>
                            <textarea name="sections[payment_plan][description]" class="adm-textarea" rows="2" placeholder="Flexible milestone payment terms tailored for real estate investment...">{{ old('sections.payment_plan.description', $sContent['description'] ?? '') }}</textarea>
                        </div>

                        <!-- 1. Breakdown Cards & Progress Bar (Image 1 Style) -->
                        @php
                            $rawBreakdown = array_key_exists('breakdown', $sContent) ? $sContent['breakdown'] : ($sContent['items'] ?? []);
                            $breakdownItems = is_array($rawBreakdown) ? $rawBreakdown : [];
                        @endphp
                        <div class="adm-repeater-wrap" style="margin-top: 24px;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Payment Breakdown Cards (<span id="payBreakdownCount">{{ count($breakdownItems) }}</span>)</h3>
                                    <p>Configure dynamic cards (e.g. Down payment, Instalments, On possession) with percentages and milestone notes.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addPaymentBreakdownCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Breakdown Card
                                </button>
                            </div>

                            <div id="payment_breakdown_container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 14px;">
                                @foreach($breakdownItems as $bIdx => $bItem)
                                    @php
                                        $stageNum = $loop->iteration;
                                        $defColor = $loop->first ? '#0B2545' : ($stageNum === 2 ? '#BFA16A' : '#4B6B94');
                                    @endphp
                                    <div class="adm-card adm-repeater-item" id="pay_bcard_{{ $bIdx }}" style="border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0; padding: 14px; border-radius: 8px;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                            <strong style="font-size: 13px; color: #1e293b;">Stage #{{ $stageNum }}</strong>
                                            <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('pay_bcard_{{ $bIdx }}').remove(); updatePayBreakdownCount();" style="padding: 4px 8px; font-size: 11px;">✕</button>
                                        </div>
                                        <div style="display: flex; flex-direction: column; gap: 8px;">
                                            <div>
                                                <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Stage Title</label>
                                                <input type="text" name="sections[payment_plan][breakdown][{{ $bIdx }}][title]" value="{{ $bItem['title'] ?? '' }}" class="adm-input" placeholder="e.g. Down payment" style="font-size: 13px; padding: 7px 10px;">
                                            </div>
                                            <div style="display: flex; gap: 8px;">
                                                <div style="flex: 1;">
                                                    <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Percentage</label>
                                                    <input type="text" name="sections[payment_plan][breakdown][{{ $bIdx }}][percentage]" value="{{ $bItem['percentage'] ?? '' }}" class="adm-input" placeholder="e.g. 10%" style="font-weight: 700; color: #BFA16A; font-size: 13px; padding: 7px 10px;">
                                                </div>
                                                <div style="width: 85px;">
                                                    <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Color</label>
                                                    <input type="color" name="sections[payment_plan][breakdown][{{ $bIdx }}][color]" value="{{ $bItem['color'] ?? $defColor }}" style="width: 100%; height: 34px; padding: 2px; border: 1px solid #cbd5e1; border-radius: 6px; cursor: pointer;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 2. Payment Plan Sheets Gallery (Image 2 & 3 Style) -->
                        @php
                            $rawPlanImages = array_key_exists('plan_images', $sContent) ? $sContent['plan_images'] : ($sContent['images'] ?? []);
                            $planImages = is_array($rawPlanImages) ? $rawPlanImages : [];
                        @endphp
                        <div class="adm-repeater-wrap" style="margin-top: 28px; padding-top: 24px; border-top: 1px solid #f1f5f9;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Payment Plan Sheets &amp; Floor Images (<span id="payImgCount">{{ count($planImages) }}</span>)</h3>
                                    <p>Upload high-resolution payment plan sheets. Users can click any plan on the front-end to view full size with zoom lightbox.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addPaymentPlanImage()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Plan Sheet
                                </button>
                            </div>

                            <div id="payment_images_container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 14px;">
                                @foreach($planImages as $pIdx => $pItem)
                                    @php
                                        $sheetNum = $loop->iteration;
                                        $pSrc = is_string($pItem) ? $pItem : ($pItem['image'] ?? ($pItem['src'] ?? ''));
                                    @endphp
                                    <div class="adm-card adm-repeater-item" id="pay_img_card_{{ $pIdx }}" style="border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0; padding: 12px; border-radius: 8px;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                            <strong style="font-size: 12.5px; color: #1e293b;">Sheet #{{ $sheetNum }}</strong>
                                            <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('pay_img_card_{{ $pIdx }}').remove(); updatePayImgCount();" style="padding: 4px 8px; font-size: 11px;">✕</button>
                                        </div>
                                        @if(!empty($pSrc))
                                            <div id="pay_img_preview_{{ $pIdx }}" style="width: 100%; height: 140px; border-radius: 6px; overflow: hidden; margin-bottom: 8px; border: 1px solid #e2e8f0; background: #f8fafc;">
                                                <img id="pay_img_thumb_{{ $pIdx }}" src="{{ str_starts_with($pSrc, 'http') ? $pSrc : asset(ltrim($pSrc, '/')) }}" style="width: 100%; height: 100%; object-fit: cover; object-position: top;" alt="Preview">
                                            </div>
                                        @else
                                            <div id="pay_img_preview_{{ $pIdx }}" style="display:none; width:100%; height:120px; border-radius:6px; overflow:hidden; margin-bottom:8px; border:1px solid #e2e8f0; background:#f8fafc;">
                                                <img id="pay_img_thumb_{{ $pIdx }}" src="" style="width:100%;height:100%;object-fit:cover;object-position:top;" alt="Preview">
                                            </div>
                                        @endif
                                        <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Upload Image File</label>
                                        <input type="file" name="section_files[payment_plan][plan_images][{{ $pIdx }}][file]" accept="image/*" class="adm-input" style="font-size: 12px; padding: 6px 10px; margin-bottom: 6px;" onchange="window.convertFileInputToWebp(this, 'pay_img_preview_{{ $pIdx }}', 'pay_img_thumb_{{ $pIdx }}')">
                                        <input type="hidden" name="sections[payment_plan][plan_images][{{ $pIdx }}][image]" value="{{ $pSrc }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'floor_plan')
            <!-- FLOOR PLAN TAB (Simple: Title + Description + Images) -->
            <div id="tab-floor_plan" class="tab-pane {{ $currentTab === 'floor_plan' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Floor Plan</h2>
                            <p>Section title, description aur floor plan images manage karo. Images UI par small thumbnails mein show hongi (click se full size).</p>
                        </div>
                        <span class="adm-chip">floor_plan</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[floor_plan][_has_plan_images]" value="1">
                        <div class="adm-field">
                            <label class="adm-label">Section Title</label>
                            <input type="text" name="sections[floor_plan][title]" value="{{ old('sections.floor_plan.title', html_entity_decode($sContent['title'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" class="adm-input" placeholder="e.g. Floor Plan">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Description / Subtitle</label>
                            <textarea name="sections[floor_plan][description]" class="adm-textarea" rows="2" placeholder="Spacious layouts designed for modern living...">{{ old('sections.floor_plan.description', $sContent['description'] ?? '') }}</textarea>
                        </div>

                        <!-- Floor Plan Images (same as Payment Plan Sheets) -->
                        @php
                            $rawFpImgs = $sContent['plan_images'] ?? [];
                            $fpImgs = is_array($rawFpImgs) ? $rawFpImgs : [];
                        @endphp
                        <div class="adm-repeater-wrap" style="margin-top: 28px; padding-top: 24px; border-top: 1px solid #f1f5f9;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Floor Plan Images (<span id="fpImgCount">{{ count($fpImgs) }}</span>)</h3>
                                    <p>Floor plan sheets ya images upload karo. Click se full size lightbox mein open hoti hain.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addFloorPlanImage()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Image
                                </button>
                            </div>

                            <div id="floor_plan_images_container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 14px;">
                                @foreach($fpImgs as $fpIdx => $fpItem)
                                    @php
                                        $fpNum = $loop->iteration;
                                        $fpSrc = is_string($fpItem) ? $fpItem : ($fpItem['image'] ?? ($fpItem['src'] ?? ''));
                                    @endphp
                                    <div class="adm-card adm-repeater-item" id="fp_img_card_{{ $fpIdx }}" style="border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0; padding: 12px; border-radius: 8px;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                            <strong style="font-size: 12.5px; color: #1e293b;">Image #{{ $fpNum }}</strong>
                                            <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('fp_img_card_{{ $fpIdx }}').remove(); updateFpImgCount();" style="padding: 4px 8px; font-size: 11px;">✕</button>
                                        </div>
                                        @if(!empty($fpSrc))
                                            <div style="width: 100%; height: 140px; border-radius: 6px; overflow: hidden; margin-bottom: 8px; border: 1px solid #e2e8f0; background: #f8fafc;">
                                                <img id="fp_img_thumb_{{ $fpIdx }}" src="{{ str_starts_with($fpSrc, 'http') ? $fpSrc : asset(ltrim($fpSrc, '/')) }}" style="width: 100%; height: 100%; object-fit: cover; object-position: top;" alt="Preview">
                                            </div>
                                        @else
                                            <div id="fp_img_preview_{{ $fpIdx }}" style="display:none; width:100%; height:120px; border-radius:6px; overflow:hidden; margin-bottom:8px; border:1px solid #e2e8f0; background:#f8fafc;">
                                                <img id="fp_img_thumb_{{ $fpIdx }}" src="" style="width:100%;height:100%;object-fit:cover;object-position:top;" alt="Preview">
                                            </div>
                                        @endif
                                        <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Upload Image File</label>
                                        <input type="file" name="section_files[floor_plan][plan_images][{{ $fpIdx }}][file]" accept="image/*" class="adm-input" style="font-size: 12px; padding: 6px 10px; margin-bottom: 6px;" onchange="window.convertFileInputToWebp(this, 'fp_img_preview_{{ $fpIdx }}', 'fp_img_thumb_{{ $fpIdx }}')">
                                        <input type="hidden" name="sections[floor_plan][plan_images][{{ $fpIdx }}][image]" value="{{ $fpSrc }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'floor_plans')
            <!-- FLOOR PLANS TAB (Complex: Legacy) -->
            <div id="tab-floor_plans" class="tab-pane {{ $currentTab === 'floor_plans' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Floor Plans</h2>
                            <p>Configure floor plan layouts, specifications, unit images, and downloadable brochure.</p>
                        </div>
                        <span class="adm-chip">floor_plans</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-form-row">
                            <div class="adm-field">
                                <label class="adm-label">Section Title</label>
                                <input type="text" name="sections[floor_plans][title]" value="{{ old('sections.floor_plans.title', html_entity_decode($sContent['title'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" class="adm-input" placeholder="e.g. {{ $page->title }} Floor Plan">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Download Button Text</label>
                                <input type="text" name="sections[floor_plans][download_text]" value="{{ $sContent['download_text'] ?? '' }}" class="adm-input" placeholder="Download Floor Plan">
                            </div>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Section Subtitle / Description</label>
                            <textarea name="sections[floor_plans][subtitle]" class="adm-textarea" rows="2" placeholder="Spacious layouts designed across multiple levels with premium specifications...">{{ $sContent['subtitle'] ?? '' }}</textarea>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Brochure Download URL / File Upload</label>
                            <div style="display: flex; gap: 12px;">
                                <input type="text" name="sections[floor_plans][download_url]" id="input_floor_download_url" value="{{ $sContent['download_url'] ?? '' }}" class="adm-input" placeholder="https://... or /downloads/floor-plans.pdf" style="flex:1;">
                                <input type="file" name="section_files[floor_plans][download_file]" class="adm-input" accept=".pdf,.png,.jpg,.jpeg" style="max-width: 280px;" onchange="if(this.files[0]) document.getElementById('input_floor_download_url').value = '/uploads/pages/' + this.files[0].name">
                            </div>
                        </div>

                        <!-- Floor Plans Repeater -->
                        @php
                            $floorItems = $sContent['items'] ?? [];
                        @endphp
                        <div class="adm-repeater-wrap" style="margin-top: 24px;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Floor Plan Layouts (<span id="floorPlansCount">{{ count($floorItems) }}</span>)</h3>
                                    <p>Add, edit, or delete floor plan configurations with live blueprint previews.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addFloorPlanItem()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Floor Plan
                                </button>
                            </div>

                            <div id="floor_plans_container" style="display: flex; flex-direction: column; gap: 16px;">
                                @foreach($floorItems as $fIdx => $plan)
                                    <div class="adm-card" id="floor_plan_card_{{ $fIdx }}" style="border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0;">
                                        <div class="adm-card-head" style="padding: 10px 16px; background: #fdfcfb;">
                                            <div style="display: flex; align-items: center; gap: 10px; flex: 1;">
                                                <span class="adm-chip" style="font-weight: 700;">#{{ $fIdx + 1 }}</span>
                                                <input type="text" name="sections[floor_plans][items][{{ $fIdx }}][title]" value="{{ $plan['title'] ?? '' }}" class="adm-input" placeholder="Layout Title (e.g. 1 Bedroom Apartment – Type A)" style="font-weight: 700; max-width: 360px;">
                                            </div>
                                            <div class="adm-repeater-actions-head">
                                                <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('floor_plan_card_{{ $fIdx }}').remove()">
                                                    @include('admin.partials.icon', ['name' => 'trash']) Delete Layout
                                                </button>
                                            </div>
                                        </div>
                                        <div class="adm-card-body" style="padding: 16px;">
                                            <div style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 14px;">
                                                <div style="width: 140px; height: 100px; border-radius: 6px; overflow: hidden; background: #f5f2ed; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #d4c7b5;">
                                                    <img id="preview_floor_{{ $fIdx }}" src="{{ $plan['image'] ?? '/images/placeholder.svg' }}" alt="Floor Plan Preview" style="width: 100%; height: 100%; object-fit: contain;">
                                                </div>
                                                <div style="flex: 1;">
                                                    <label class="adm-label" style="font-size: 11px; margin-bottom: 2px;">Blueprint Image URL / Path</label>
                                                    <input type="text" name="sections[floor_plans][items][{{ $fIdx }}][image]" id="input_floor_{{ $fIdx }}" value="{{ $plan['image'] ?? '' }}" class="adm-input" placeholder="/images/nawayef-park-views/asset_48.webp" oninput="document.getElementById('preview_floor_{{ $fIdx }}').src = this.value">
                                                    <label class="adm-label" style="font-size: 11px; margin-top: 8px; margin-bottom: 2px;">Or Upload New Blueprint Image</label>
                                                    <input type="file" name="section_files[floor_plans][items][{{ $fIdx }}][image]" class="adm-input" accept="image/*" onchange="previewUploadedImage(this, 'preview_floor_{{ $fIdx }}', 'input_floor_{{ $fIdx }}')">
                                                </div>
                                            </div>

                                            <div class="adm-field">
                                                <label class="adm-label">Layout Description</label>
                                                <textarea name="sections[floor_plans][items][{{ $fIdx }}][description]" class="adm-textarea adm-summernote" rows="2" placeholder="Description of this apartment/villa floor plan...">{{ $plan['description'] ?? '' }}</textarea>
                                            </div>

                                            <div class="adm-grid-4-col" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;">
                                                <div class="adm-field" style="margin-bottom:0;">
                                                    <label class="adm-label" style="font-size:11px;">Bedrooms</label>
                                                    <input type="text" name="sections[floor_plans][items][{{ $fIdx }}][bedrooms]" value="{{ $plan['bedrooms'] ?? '' }}" class="adm-input" placeholder="e.g. 1">
                                                </div>
                                                <div class="adm-field" style="margin-bottom:0;">
                                                    <label class="adm-label" style="font-size:11px;">Bathrooms</label>
                                                    <input type="text" name="sections[floor_plans][items][{{ $fIdx }}][bathrooms]" value="{{ $plan['bathrooms'] ?? '' }}" class="adm-input" placeholder="e.g. 2">
                                                </div>
                                                <div class="adm-field" style="margin-bottom:0;">
                                                    <label class="adm-label" style="font-size:11px;">Parking Spaces</label>
                                                    <input type="text" name="sections[floor_plans][items][{{ $fIdx }}][parking]" value="{{ $plan['parking'] ?? '' }}" class="adm-input" placeholder="e.g. 1">
                                                </div>
                                                <div class="adm-field" style="margin-bottom:0;">
                                                    <label class="adm-label" style="font-size:11px;">Total Area (sqft)</label>
                                                    <input type="text" name="sections[floor_plans][items][{{ $fIdx }}][area]" value="{{ $plan['area'] ?? '' }}" class="adm-input" placeholder="e.g. 1090">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'gallery')
            <!-- PROJECT GALLERY TAB -->
            <div id="tab-gallery" class="tab-pane {{ $currentTab === 'gallery' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Project Gallery</h2>
                            <p>Manage high-resolution gallery images, photography captions, and carousel views.</p>
                        </div>
                        <span class="adm-chip">gallery</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label">Gallery Heading</label>
                            <input type="text" name="sections[gallery][title]" value="{{ old('sections.gallery.title', $sContent['title'] ?? '') }}" class="adm-input" placeholder="e.g. {{ $page->title }} Gallery">
                            <input type="hidden" name="sections[gallery][_has_images]" value="1">
                        </div>

                        @php
                            $galImages = $sContent['images'] ?? [];
                            if (!is_array($galImages)) $galImages = [];
                            $galImages = array_slice($galImages, 0, 10);
                        @endphp
                        <div class="adm-repeater-wrap" style="margin-top: 20px;">
                            <div class="adm-repeater-intro" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                                <div>
                                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #1a1a1a;">
                                        Gallery Photos (<span id="galleryCount">{{ count($galImages) }}</span>/10)
                                    </h3>
                                    <p style="margin: 3px 0 0; font-size: 12.5px; color: #736b5e;">
                                        Drag &amp; drop images to reorder. Supported: JPG, PNG, WEBP (Max 2MB, up to 10 photos).
                                    </p>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <input type="file" id="galleryFileInput" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple style="display: none;" onchange="handleGalleryFilesSelected(this)">
                                    <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" id="addGalleryBtn" onclick="triggerGalleryUpload()" style="display: inline-flex; align-items: center; gap: 6px;">
                                        @include('admin.partials.icon', ['name' => 'plus']) Add Gallery Photo
                                    </button>
                                </div>
                            </div>

                            <div id="gallery_images_container" style="display: flex; flex-direction: column; gap: 10px;">
                                @foreach($galImages as $gIdx => $gImg)
                                    <div class="adm-gal-row" id="gal_row_{{ $gIdx }}" draggable="true" data-index="{{ $gIdx }}" style="display: flex; align-items: center; gap: 14px; background: #fff; border: 1px solid #e2dad0; border-radius: 8px; padding: 10px 14px; transition: all 0.2s; cursor: default;">
                                        <div class="adm-gal-handle" title="Drag to reorder" style="cursor: grab; color: #9c9182; font-size: 18px; user-select: none; display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 4px; background: #faf8f5;">
                                            ⇅
                                        </div>
                                        <div class="adm-gal-num" style="font-size: 12px; font-weight: 700; color: #847565; min-width: 28px;">
                                            #{{ $gIdx + 1 }}
                                        </div>
                                        <div style="width: 120px; height: 75px; border-radius: 6px; overflow: hidden; background: #1a1a1a; flex-shrink: 0; border: 1px solid #dcd3c6; display: flex; align-items: center; justify-content: center;">
                                            <img class="adm-gal-thumb" src="{{ $gImg['src'] ?? '' }}" alt="Photo {{ $gIdx + 1 }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div style="flex: 1; min-width: 0;">
                                            <div class="adm-gal-name" style="font-size: 13px; font-weight: 600; color: #2d261e; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 6px;">
                                                {{ basename($gImg['src'] ?? ('Photo ' . ($gIdx + 1))) }}
                                            </div>
                                            <input type="file" class="adm-input adm-gal-file" name="section_files[gallery][images][{{ $gIdx }}][file]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" onchange="handleRowGalleryFileChange(this)" style="font-size: 11px; padding: 5px 8px; max-width: 260px;">
                                        </div>
                                        <input type="hidden" class="adm-gal-src" name="sections[gallery][images][{{ $gIdx }}][src]" value="{{ $gImg['src'] ?? '' }}">
                                        <input type="hidden" class="adm-gal-alt" name="sections[gallery][images][{{ $gIdx }}][alt]" value="{{ $gImg['alt'] ?? 'Project Photo' }}">
                                        <input type="hidden" class="adm-gal-cat" name="sections[gallery][images][{{ $gIdx }}][category]" value="{{ $gImg['category'] ?? '' }}">
                                        <button type="button" class="adm-gal-del" onclick="deleteGalleryRow(this)" title="Delete Image" style="background: #fbf7f4; border: 1px solid #eddcd0; color: #b43b3b; width: 34px; height: 34px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 15px; font-weight: bold; transition: all 0.2s;">
                                            ✕
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'master_plan')
            <!-- MASTER PLAN TAB -->
            <div id="tab-master_plan" class="tab-pane {{ $currentTab === 'master_plan' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Master Plan</h2>
                            <p>Manage the master layout blueprint graphic, title, and modal zoom settings.</p>
                        </div>
                        <span class="adm-chip">master_plan</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label">Section Title</label>
                            <input type="text" name="sections[master_plan][title]" value="{{ old('sections.master_plan.title', $sContent['title'] ?? '') }}" class="adm-input" placeholder="e.g. {{ $page->title }} Master Plan">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Zoom Button Text</label>
                            <input type="text" name="sections[master_plan][badge]" value="{{ $sContent['badge'] ?? '' }}" class="adm-input" placeholder="Click to Enlarge">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Master Plan Blueprint Image</label>
                            <div style="background: #faf8f5; border: 1px solid #e8e1d7; border-radius: 8px; padding: 18px;">
                                <div style="width: 100%; max-height: 280px; background: #1a1a1a; border-radius: 6px; overflow: hidden; display: flex; align-items: center; justify-content: center; margin-bottom: 14px;">
                                    <img id="preview_master_img" src="{{ $sContent['image'] ?? '' }}" alt="Master Plan Preview" style="max-width: 100%; max-height: 280px; object-fit: contain;">
                                </div>
                                <div class="adm-help" style="margin-bottom: 12px; font-size: 12px; color: #6b7280;">Recommended ratio: 16:9 (e.g. 1600x900px). Any image size uploaded will be automatically managed inside the standard 16:9 container on the live page.</div>
                                <div class="adm-grid-2-col">
                                    <div>
                                        <label class="adm-label" style="font-size: 12px;">Image Path / URL</label>
                                        <input type="text" name="sections[master_plan][image]" id="input_master_img" value="{{ $sContent['image'] ?? '' }}" class="adm-input" placeholder="/images/{{ $page->slug }}/master-plan.png" oninput="document.getElementById('preview_master_img').src = this.value">
                                    </div>
                                    <div>
                                        <label class="adm-label" style="font-size: 12px;">Upload New Master Plan File</label>
                                        <input type="file" name="section_files[master_plan][image]" class="adm-input" accept="image/*" onchange="previewUploadedImage(this, 'preview_master_img', 'input_master_img')">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'about')
            @if($isProjectEdit)
            <!-- SHORT CONTENT TAB (Project Detail Pages only) -->
            <div id="tab-about" class="tab-pane {{ $currentTab === 'about' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Short Content</h2>
                            <p>Short introductory content for this project.</p>
                        </div>
                        <span class="adm-chip">about</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label">Short Content</label>
                            <textarea name="sections[about][description]" class="adm-textarea adm-summernote" rows="8" placeholder="Enter short introductory content...">{{ old('sections.about.description', $sContent['description'] ?? '') }}</textarea>
                        </div>
                        {{-- For project pages, Short Content is pure Summernote without separate title or video poster --}}
                        <input type="hidden" name="sections[about][title]" value="">
                        <input type="hidden" name="sections[about][video_poster]" value="">
                        <input type="hidden" name="sections[about][video_src]" value="">
                    </div>
                </div>
            </div>
            @else
            <!-- ABOUT COMMUNITY & VIDEO TAB (Non-Project Pages) -->
            <div id="tab-about" class="tab-pane {{ $currentTab === 'about' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>About Community &amp; Video</h2>
                            <p>Manage community story, detailed narrative paragraphs, video stream URL, and cover poster.</p>
                        </div>
                        <span class="adm-chip">about</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label">Headline / Title</label>
                            <input type="text" name="sections[about][title]" value="{{ old('sections.about.title', $sContent['title'] ?? '') }}" class="adm-input" placeholder="e.g. {{ $page->title }} by Modon">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Community Overview &amp; Narrative</label>
                            <textarea name="sections[about][description]" class="adm-textarea adm-summernote" rows="6" placeholder="Detailed story, architectural styling, villa sizes, and lifestyle details...">{{ old('sections.about.description', $sContent['description'] ?? '') }}</textarea>
                            <div class="adm-help">Line breaks create clean separate paragraphs on the live page.</div>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Video Poster / Cover Image</label>
                            <div style="display: flex; gap: 16px; align-items: flex-start; background: #faf8f5; border: 1px solid #e8e1d7; border-radius: 8px; padding: 14px;">
                                <div style="width: 130px; height: 85px; border-radius: 6px; overflow: hidden; background: #1a1a1a; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <img id="preview_about_poster" src="{{ $sContent['video_poster'] ?? '' }}" alt="Poster" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div style="flex: 1;">
                                    <label class="adm-label" style="font-size: 11px;">Poster Image URL</label>
                                    <input type="text" name="sections[about][video_poster]" id="input_about_poster" value="{{ $sContent['video_poster'] ?? '' }}" class="adm-input" placeholder="/images/{{ $page->slug }}/video-poster.png" oninput="document.getElementById('preview_about_poster').src = this.value">
                                    <div style="margin-top: 8px;">
                                        <label class="adm-label" style="font-size: 11px;">Upload New Poster</label>
                                        <input type="file" name="section_files[about][video_poster]" class="adm-input" accept="image/*" onchange="previewUploadedImage(this, 'preview_about_poster', 'input_about_poster')">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        @elseif($sec->section_key === 'amenities')
            <!-- AMENITIES & FACILITIES TAB -->
            <div id="tab-amenities" class="tab-pane {{ $currentTab === 'amenities' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Amenities &amp; Facilities</h2>
                            <p>Manage community amenities heading, lifestyle subtitle, and interactive facility cards with icons.</p>
                        </div>
                        <span class="adm-chip">amenities</span>
                    </div>
                    <div class="adm-card-body">
                        <input type="hidden" name="sections[amenities][_has_items]" value="1">
                        <div class="adm-field">
                            <label class="adm-label">Section Title</label>
                            <input type="text" name="sections[amenities][title]" value="{{ old('sections.amenities.title', array_key_exists('title', $sContent) ? ($sContent['title'] ?? '') : 'Features and amenities') }}" class="adm-input" placeholder="e.g. Features and amenities">
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Subtitle / Lifestyle Description</label>
                            <textarea name="sections[amenities][subtitle]" class="adm-textarea" rows="3" placeholder="Describe the lifestyle amenities and resident conveniences...">{{ old('sections.amenities.subtitle', $sContent['subtitle'] ?? '') }}</textarea>
                        </div>

                        @php
                            $amenitiesItems = $sContent['items'] ?? [];
                        @endphp
                        <div class="adm-repeater-wrap" style="margin-top: 20px;">
                            <div class="adm-repeater-intro">
                                <div>
                                    <h3>Amenities Grid Cards (<span id="amenitiesCount">{{ count($amenitiesItems) }}</span>)</h3>
                                    <p>Add, edit, or remove amenities with custom icon images.</p>
                                </div>
                                <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addAmenityCard()">
                                    @include('admin.partials.icon', ['name' => 'plus']) Add Amenity
                                </button>
                            </div>

                            <div id="amenities_cards_container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 14px;">
                                @foreach($amenitiesItems as $aIdx => $aItem)
                                    @php
                                        $matchedAm = null;
                                        if (isset($allAmenities) && !empty(trim($aItem['name'] ?? ''))) {
                                            foreach ($allAmenities as $am) {
                                                if (strtolower(trim($aItem['name'] ?? '')) === strtolower(trim($am->name))) {
                                                    $matchedAm = $am;
                                                    break;
                                                }
                                            }
                                        }
                                        $curAmIcon = $matchedAm ? ($matchedAm->icon ?: ($aItem['icon'] ?? '')) : ($aItem['icon'] ?? '');
                                        $curAmIconSrc = !empty($curAmIcon) ? (str_starts_with($curAmIcon, 'http') ? $curAmIcon : asset(ltrim($curAmIcon, '/'))) : '';
                                    @endphp
                                    <div class="adm-card adm-repeater-item" id="amenity_card_{{ $aIdx }}" style="border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0; padding: 10px 14px; border-radius: 8px; overflow: visible;">
                                        <div style="display: flex; gap: 10px; align-items: center;">
                                            <div class="adm-metric-input-wrap" style="flex: 1; min-width: 150px;">
                                                <div class="adm-metric-input-group">
                                                    <span class="adm-metric-prefix-icon" title="Amenity Icon">
                                                        @if(!empty($curAmIconSrc))
                                                            <img id="preview_amenity_{{ $aIdx }}" src="{{ $curAmIconSrc }}" alt="Icon" style="width: 18px; height: 18px; object-fit: contain;">
                                                        @else
                                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="11" fill="#FAF5EB" stroke="#DFCFB2" stroke-width="1.2"/><path d="M7.5 12.5L10.5 15.5L16.5 9.5" stroke="#BFA16A" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        @endif
                                                    </span>
                                                    <input type="text"
                                                           name="sections[amenities][items][{{ $aIdx }}][name]"
                                                           value="{{ $aItem['name'] ?? '' }}"
                                                           class="adm-input adm-metric-input"
                                                           placeholder="-- Choose Amenity --"
                                                           onclick="toggleMetricDropdown(this)"
                                                           oninput="onAmenityMetricInputChange(this)">
                                                    <button type="button" class="adm-metric-dropdown-btn" onclick="toggleMetricDropdown(this)" title="Choose Amenity">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                            <polyline points="6 9 12 15 18 9"></polyline>
                                                        </svg>
                                                    </button>
                                                </div>
                                                <div class="adm-metric-menu">
                                                    <div class="adm-metric-menu-header">Select Amenity</div>
                                                    @if(isset($allAmenities) && $allAmenities->isNotEmpty())
                                                        @foreach($allAmenities as $am)
                                                            @php
                                                                $amIconSrc = !empty($am->icon) ? (str_starts_with($am->icon, 'http') ? $am->icon : asset(ltrim($am->icon, '/'))) : '';
                                                            @endphp
                                                            <div class="adm-metric-menu-item" onclick="selectAmenityMetricOption(this, '{{ addslashes($am->name) }}', '{{ addslashes($am->icon ?? '') }}')">
                                                                <span class="adm-metric-menu-item-icon">
                                                                    @if(!empty($amIconSrc))
                                                                        <img src="{{ $amIconSrc }}" alt="{{ $am->name }}" style="width: 18px; height: 18px; object-fit: contain;">
                                                                    @else
                                                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="11" fill="#FAF5EB" stroke="#DFCFB2" stroke-width="1.2"/><path d="M7.5 12.5L10.5 15.5L16.5 9.5" stroke="#BFA16A" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                                    @endif
                                                                </span>
                                                                <span class="adm-metric-menu-item-label">{{ $am->name }}</span>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                            <input type="hidden" class="adm-hl-icon-input" name="sections[amenities][items][{{ $aIdx }}][icon]" id="input_amenity_{{ $aIdx }}" value="{{ !empty($curAmIcon) ? $curAmIcon : '' }}">
                                            <button type="button" class="adm-btn-item-delete" onclick="removeAmenityCard(this)" style="padding: 4px 8px; font-size: 11px; flex-shrink: 0;" title="Delete Amenity">
                                                ✕
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($sec->section_key === 'payment_methods' && $page->slug !== '/')
            <!-- PAYMENT METHODS TAB (COMMUNITIES) -->
            <div id="tab-payment_methods" class="tab-pane {{ $currentTab === 'payment_methods' ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>Payment Methods</h2>
                            <p>Manage accepted payment gateways and icons (Card, Cheque, Cash, Bitcoin).</p>
                        </div>
                        <span class="adm-chip">payment_methods</span>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-field">
                            <label class="adm-label">Section Title</label>
                            <input type="text" name="sections[payment_methods][title]" value="{{ old('sections.payment_methods.title', $sContent['title'] ?? '') }}" class="adm-input" placeholder="e.g. {{ $page->title }} Payment Methods">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Subtitle</label>
                            <input type="text" name="sections[payment_methods][subtitle]" value="{{ old('sections.payment_methods.subtitle', $sContent['subtitle'] ?? '') }}" class="adm-input" placeholder="We accept all the following payment methods.">
                        </div>
                        @php
                            $payMethods = $sContent['items'] ?? [
                                ['name' => 'Card', 'icon' => '/images/payments/card.webp'],
                                ['name' => 'Cheque', 'icon' => '/images/payments/cheque.webp'],
                                ['name' => 'Cash', 'icon' => '/images/payments/cash.webp'],
                                ['name' => 'Bitcoin', 'icon' => '/images/payments/bitcoin.webp'],
                            ];
                        @endphp
                        <div class="adm-grid-2-col" style="margin-top: 16px;">
                            @foreach($payMethods as $pmIdx => $pm)
                                <div class="adm-card" style="border: 1px solid #e0d7cb; background: #fff; margin-bottom: 0; padding: 14px; display: flex; gap: 14px; align-items: center;">
                                    <div style="width: 50px; height: 50px; background: #faf8f5; border: 1px solid #d4c7b5; border-radius: 6px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <img id="preview_pm_{{ $pmIdx }}" src="{{ $pm['icon'] ?? '' }}" alt="{{ $pm['name'] ?? '' }}" style="width: 38px; height: 38px; object-fit: contain;">
                                    </div>
                                    <div style="flex: 1;">
                                        <label class="adm-label" style="font-size: 11px; margin-bottom: 2px;">Method Name</label>
                                        <input type="text" name="sections[payment_methods][items][{{ $pmIdx }}][name]" value="{{ $pm['name'] ?? '' }}" class="adm-input" style="font-size: 12px; font-weight: 700; margin-bottom: 6px;">
                                        <label class="adm-label" style="font-size: 11px; margin-bottom: 2px;">Icon URL</label>
                                        <input type="text" name="sections[payment_methods][items][{{ $pmIdx }}][icon]" id="input_pm_{{ $pmIdx }}" value="{{ $pm['icon'] ?? '' }}" class="adm-input" style="font-size: 11px;" oninput="document.getElementById('preview_pm_{{ $pmIdx }}').src = this.value">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        @else
            <!-- DEFAULT / OVERVIEW / GENERIC SECTION TAB -->
            <div id="tab-{{ $sec->section_key }}" class="tab-pane {{ $currentTab === $sec->section_key ? 'active' : '' }}">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2>{{ $sec->section_name }}</h2>
                            <p>Configure text, key values and content blocks for this section.</p>
                        </div>
                        <span class="adm-chip">{{ $sec->section_key }}</span>
                    </div>
                    <div class="adm-card-body">
                        @forelse($sContent as $fieldKey => $fieldVal)
                            <div class="adm-field">
                                <label class="adm-label" for="sec_{{ $sec->section_key }}_{{ $fieldKey }}">
                                    <span>{{ ucwords(str_replace('_', ' ', $fieldKey)) }}</span>
                                    <span class="adm-chip">{{ $fieldKey }}</span>
                                </label>

                                @if($fieldKey === 'items' && is_array($fieldVal))
                                    <div class="adm-repeater-wrap">
                                        <input type="hidden" name="sections[{{ $sec->section_key }}][_has_items]" value="1">
                                        <div class="adm-repeater-intro">
                                            <div>
                                                <h3>Community Rundown Items (<span id="repeaterCount_{{ $sec->section_key }}">{{ count($fieldVal) }}</span>)</h3>
                                                <p>Drag any community card using the ⇅ handle to change the order. Add, edit, or delete items.</p>
                                            </div>
                                            <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addRepeaterItem('{{ $sec->section_key }}')">
                                                @include('admin.partials.icon', ['name' => 'plus']) Add Community
                                            </button>
                                        </div>

                                        <div class="adm-repeater-toolbar">
                                            <div class="adm-collapse-links">
                                                <button type="button" class="adm-link-btn" onclick="toggleCollapseAll(this, 'repeater_{{ $sec->section_key }}_items')">Collapse all</button>
                                                <span>|</span>
                                                <button type="button" class="adm-link-btn" onclick="toggleExpandAll(this, 'repeater_{{ $sec->section_key }}_items')">Expand all</button>
                                            </div>
                                        </div>

                                        <div class="adm-repeater-list" id="repeater_{{ $sec->section_key }}_items">
                                            @foreach($fieldVal as $idx => $item)
                                                <div class="adm-repeater-item" id="repeater_item_{{ $sec->section_key }}_{{ $idx }}" draggable="true">
                                                    <div class="adm-repeater-head">
                                                        <div class="adm-repeater-title-wrap">
                                                            <div class="adm-drag-handle" title="Drag to reorder">
                                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                                                                    <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                                                                </svg>
                                                            </div>
                                                            <span class="adm-repeater-badge">#{{ $idx + 1 }}</span>
                                                            <strong class="adm-repeater-heading-text">{{ $item['title'] ?? ('Community ' . ($idx + 1)) }}</strong>
                                                        </div>
                                                        <div class="adm-repeater-actions-head">
                                                            <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                                            </button>
                                                            <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, '{{ $sec->section_key }}')">
                                                                @include('admin.partials.icon', ['name' => 'trash']) Delete
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="adm-repeater-body">
                                                        <div class="adm-field">
                                                            <label class="adm-label">Community / Project Title</label>
                                                            <input type="text"
                                                                   name="sections[{{ $sec->section_key }}][items][{{ $idx }}][title]"
                                                                   value="{{ $item['title'] ?? '' }}"
                                                                   class="adm-input adm-repeater-title-input"
                                                                   placeholder="e.g. Wadeem Gardens"
                                                                   
                                                                   oninput="updateCardHeading(this)">
                                                        </div>
                                                        <div class="adm-field" style="margin-top:12px; margin-bottom:0;">
                                                            <label class="adm-label">Community Description &amp; Details</label>
                                                            <textarea name="sections[{{ $sec->section_key }}][items][{{ $idx }}][description]"
                                                                      class="adm-textarea adm-summernote"
                                                                      rows="4"
                                                                      placeholder="Full details and description for this community..."
                                                                      >{{ $item['description'] ?? '' }}</textarea>
                                                            <div class="adm-help">Double enter (blank line) creates a new paragraph on the website.</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="adm-repeater-actions">
                                            <button type="button" class="adm-btn adm-btn-ghost" onclick="addRepeaterItem('{{ $sec->section_key }}')">
                                                @include('admin.partials.icon', ['name' => 'plus']) Add Another Community
                                            </button>
                                        </div>
                                    </div>
                                @elseif(is_array($fieldVal))
                                    <textarea id="sec_{{ $sec->section_key }}_{{ $fieldKey }}" name="sections[{{ $sec->section_key }}][{{ $fieldKey }}]" class="adm-textarea" rows="4">{{ json_encode($fieldVal, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</textarea>
                                    <div class="adm-help">JSON format</div>
                                @elseif(strlen($fieldVal ?? '') > 80 || str_contains($fieldVal ?? '', "\n"))
                                    <textarea id="sec_{{ $sec->section_key }}_{{ $fieldKey }}" name="sections[{{ $sec->section_key }}][{{ $fieldKey }}]" class="adm-textarea" rows="3">{{ $fieldVal }}</textarea>
                                @else
                                    <input type="text" id="sec_{{ $sec->section_key }}_{{ $fieldKey }}" name="sections[{{ $sec->section_key }}][{{ $fieldKey }}]" value="{{ $fieldVal }}" class="adm-input">
                                @endif
                            </div>
                        @empty
                            <div class="adm-empty">
                                @include('admin.partials.icon', ['name' => 'edit'])
                                <h3>No dynamic fields registered yet</h3>
                                <p>This section is active. You can add custom fields using the tool below.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <!-- 4. SEO & META TAB -->
    <div id="tab-seo" class="tab-pane {{ $currentTab === 'seo' ? 'active' : '' }}">
        <div class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h2>SEO &amp; Social Metadata</h2>
                    <p>Optimize search engine presence, page titles, and OpenGraph social preview sharing.</p>
                </div>
            </div>
            <div class="adm-card-body">
                <div class="adm-field">
                    <label class="adm-label" for="metaTitle">Meta Title (&lt;title&gt;)</label>
                    <input type="text" id="metaTitle" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="adm-input" placeholder="e.g. Saima – Luxury Villas in Abu Dhabi">
                    <div class="adm-help">Optimal length: 50–60 characters.</div>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="metaDesc">Meta Description</label>
                    <textarea id="metaDesc" name="meta_description" class="adm-textarea" rows="3" placeholder="Brief summary for search engine snippets (120–160 characters)...">{{ old('meta_description', $page->meta_description) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="metaKeywords">Meta Keywords</label>
                    <input type="text" id="metaKeywords" name="meta_keywords" value="{{ old('meta_keywords', $page->meta_keywords) }}" class="adm-input" placeholder="Saima, Luxury Villas, Modon Properties">
                    <div class="adm-help">Comma-separated keyword list.</div>
                </div>


            </div>
        </div>
    </div>

    <!-- Sticky Save Bar -->
    <div class="adm-sticky-save">
        <span>Saving changes for <strong>{{ $isProjectEdit && $projectObj ? $projectObj->title : $page->title }}</strong></span>
        <button type="button" class="adm-btn adm-btn-primary" id="savePageBtn" onclick="submitEditForm(event)" style="background: #BFA16A !important; color: #ffffff !important;">
            @include('admin.partials.icon', ['name' => 'check']) <span id="saveBtnText" style="color: #ffffff !important;">Save Changes</span>
        </button>
    </div>
</form>
</div>

<style>
    .tab-pane { display: none; }
    .tab-pane.active { display: block; animation: admFadeUp .35s ease both; }

    /* FAQ: simple one-row-per-FAQ editor */
    .adm-faq-wrap { margin-top: 6px; }
    .adm-faq-intro h3 { margin: 0 0 2px; font-size: 14px; }
    .adm-faq-intro p { margin: 0 0 12px; font-size: 12px; color: var(--text-muted); }
    .adm-faq-cols, .adm-faq-row {
        display: grid;
        grid-template-columns: 34px minmax(0, 1fr) minmax(0, 1.6fr) 34px;
        gap: 10px;
        align-items: start;
    }
    .adm-faq-cols { padding: 0 10px; margin-bottom: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--text-muted); }
    .adm-faq-list { display: flex; flex-direction: column; gap: 8px; }
    .adm-faq-row { padding: 8px 10px; overflow: visible; }
    .adm-faq-row .adm-repeater-head.adm-faq-handle { padding: 0; background: none; border: 0; display: block; }
    .adm-faq-row .adm-drag-handle { width: 34px; height: 36px; }
    .adm-faq-row .adm-input, .adm-faq-row .adm-textarea { margin: 0; width: 100%; min-height: 36px; font-size: 13px; }
    .adm-faq-row .adm-textarea { resize: vertical; line-height: 1.4; }
    .adm-faq-del {
        width: 34px; height: 36px; border: 1px solid #fecaca; background: #fef2f2; color: #b91c1c;
        border-radius: 8px; cursor: pointer; font-size: 14px; line-height: 1; transition: all .15s ease;
    }
    .adm-faq-del:hover { background: #b91c1c; color: #fff; border-color: #b91c1c; }
    .adm-faq-add {
        margin-top: 12px; padding: 6px 14px; font-size: 12.5px; font-weight: 600; cursor: pointer;
        border: 1px dashed #BFA16A; color: #BFA16A; background: #faf8f5; border-radius: 8px; transition: all .15s ease;
    }
    .adm-faq-add:hover { background: #BFA16A; color: #fff; border-style: solid; }
    @media (max-width: 700px) {
        .adm-faq-cols { display: none; }
        .adm-faq-row { grid-template-columns: 34px 1fr 34px; }
        .adm-faq-row .adm-textarea { grid-column: 2 / 3; }
    }

    /* Gallery: single vertical list */
    .adm-gal-row {
        transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
    }
    .adm-gal-row:hover {
        border-color: #bfa88f !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .adm-gal-handle:hover {
        background: #f0ebe1 !important;
        color: #4a3f35 !important;
    }
    .adm-gal-del:hover {
        background: #a93333 !important;
        border-color: #a93333 !important;
        color: #ffffff !important;
    }

    /* Vertical sidebar tabs (Pages & Projects editor) */
    .adm-edit-layout {
        display: flex;
        align-items: flex-start;
        gap: 20px;
    }
    .adm-edit-layout > #pageSectionTabs {
        flex: 0 0 250px;
        width: 250px;
        flex-direction: column;
        flex-wrap: nowrap;
        gap: 6px;
        margin-bottom: 0;
        position: sticky;
        top: 16px;
        height: auto;
        max-height: none;
        overflow: visible;
    }
    .adm-edit-layout > #pageSectionTabs .adm-tab {
        display: flex;
        width: 100%;
        justify-content: flex-start;
        white-space: normal;
        text-align: left;
    }
    .adm-edit-layout > #pageSectionTabs .adm-tab.is-hidden {
        display: none !important;
    }
    .adm-edit-layout > #pageSectionTabs .adm-tab:hover { transform: none; }
    .adm-edit-layout > #pageSectionTabs .adm-draggable-tabs-group {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        flex-wrap: nowrap;
        gap: 6px;
        width: 100%;
    }
    .adm-edit-layout > #pageSectionTabs .adm-tab-toast { align-self: flex-start; }
    .adm-edit-layout > #pageEditForm {
        flex: 1 1 0;
        min-width: 0;
        position: sticky;
        top: 16px;
        height: calc(100vh - 190px);
        max-height: calc(100vh - 190px);
        overflow-y: auto;
        overscroll-behavior: contain;
        padding-right: 8px;
        padding-bottom: 24px;
        box-sizing: border-box;
        scrollbar-width: thin;
        scrollbar-color: #c9b9a4 transparent;
    }
    .adm-edit-layout > #pageEditForm::-webkit-scrollbar { width: 8px; }
    .adm-edit-layout > #pageEditForm::-webkit-scrollbar-thumb { background: #c9b9a4; border-radius: 8px; }

    .adm-edit-layout .tab-pane {
        padding-bottom: 180px;
    }

    .adm-edit-layout .adm-sticky-save {
        position: sticky;
        bottom: 14px !important;
        z-index: 99;
        margin-top: 20px;
        margin-bottom: 8px;
        background: #ffffff !important;
        border: 1.5px solid #d4c7b5 !important;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.14), 0 2px 6px rgba(0, 0, 0, 0.05) !important;
    }

    @media (max-width: 900px) {
        .adm-edit-layout { flex-direction: column; }
        .adm-edit-layout > #pageSectionTabs {
            flex: none; width: 100%; position: static; height: auto; max-height: none;
            flex-direction: row; flex-wrap: wrap;
        }
        .adm-edit-layout > #pageSectionTabs .adm-tab { width: auto; }
        .adm-edit-layout > #pageSectionTabs .adm-draggable-tabs-group { flex-direction: row; flex-wrap: wrap; width: auto; }
        .adm-edit-layout > #pageEditForm { width: 100%; position: static; height: auto; max-height: none; overflow: visible; padding-right: 0; }
    }

    /* Highlights & Channels Repeater: Dropdowns with SVG Icons */
    #repeater_highlights_items .adm-repeater-item,
    #repeater_highlights_items .adm-repeater-body,
    #repeater_channels_items .adm-repeater-item,
    #repeater_channels_items .adm-repeater-body {
        overflow: visible !important;
    }
    .adm-metric-input-wrap {
        position: relative;
        width: 100%;
    }
    .adm-metric-input-group {
        display: flex;
        align-items: center;
        position: relative;
        width: 100%;
    }
    .adm-metric-input-wrap {
        position: relative;
    }
    .adm-metric-prefix-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        background: transparent !important;
        pointer-events: none;
        z-index: 3;
        transition: color .2s, background .2s;
    }
    .adm-metric-prefix-icon img {
        width: 26px !important;
        height: 26px !important;
        max-width: 26px !important;
        max-height: 26px !important;
        object-fit: contain !important;
        display: block !important;
    }
    .adm-metric-prefix-icon svg {
        width: 18px;
        height: 18px;
    }
    .adm-edit-layout input.adm-metric-input,
    .adm-edit-layout .adm-metric-input,
    .adm-metric-input {
        padding-left: 54px !important;
        padding-right: 38px !important;
        width: 100% !important;
    }
    .adm-metric-dropdown-btn {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 26px;
        height: 26px;
        border: 1px solid #d2dbe5;
        border-radius: 6px;
        background: #f8fafc;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .15s ease;
        z-index: 2;
    }
    .adm-metric-dropdown-btn:hover {
        background: #e2e8f0;
        color: #1e293b;
        border-color: #94a3b8;
    }
    .adm-metric-menu {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 12px 28px -4px rgba(0,0,0,0.22), 0 8px 10px -6px rgba(0,0,0,0.1);
        z-index: 999999 !important;
        max-height: 250px;
        overflow-y: auto;
        padding: 6px;
    }
    .adm-metric-menu.dropup {
        top: auto !important;
        bottom: calc(100% + 4px) !important;
    }
    .adm-metric-menu.show {
        display: block;
        animation: admMetricFadeIn .15s ease-out;
    }
    @keyframes admMetricFadeIn {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .adm-metric-menu-header {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #64748b;
        padding: 6px 10px 4px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 4px;
    }
    .adm-metric-menu-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13.5px;
        font-weight: 500;
        color: #1e293b;
        transition: background .12s, color .12s;
    }
    .adm-metric-menu-item:hover {
        background: #f1f5f9;
        color: #234937;
    }
    .adm-metric-menu-item-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #234937;
        flex-shrink: 0;
    }
    .adm-metric-menu-item:hover .adm-metric-menu-item-icon {
        background: #eaf1ed;
        color: #1b3d2d;
    }
    .adm-metric-menu-item-icon svg {
        width: 17px;
        height: 17px;
    }
    .adm-metric-menu-item-label {
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

@push('scripts')
<script>
    function switchTab(tabId) {
        // Toggle tab panes
        document.querySelectorAll('.tab-pane').forEach(el => el.classList.remove('active'));
        const activePane = document.getElementById('tab-' + tabId);
        if (activePane) {
            activePane.classList.add('active');
            if (window.initSummernote) window.initSummernote('#tab-' + tabId + ' .adm-summernote');
        }

        // Toggle button states
        document.querySelectorAll('.adm-tabs .adm-tab').forEach(btn => {
            if (btn.getAttribute('data-tab-id') === tabId) {
                btn.classList.add('is-active');
            } else {
                btn.classList.remove('is-active');
            }
        });

        // Update hidden input and URL state
        const tabInput = document.getElementById('activeTabInput');
        if (tabInput) tabInput.value = tabId;
        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('tab', tabId);
        window.history.replaceState({}, '', newUrl);
    }

    // Dynamic viewport height calculation so the bottom save button is always completely visible
    function adjustEditLayoutHeight() {
        if (window.innerWidth <= 900) {
            const form = document.getElementById('pageEditForm');
            const tabs = document.getElementById('pageSectionTabs');
            if (form) { form.style.height = 'auto'; form.style.maxHeight = 'none'; }
            if (tabs) { tabs.style.height = 'auto'; tabs.style.maxHeight = 'none'; }
            return;
        }
        const form = document.getElementById('pageEditForm');
        const tabs = document.getElementById('pageSectionTabs');
        if (!form) return;
        const rect = form.getBoundingClientRect();
        const availableHeight = Math.max(320, Math.floor(window.innerHeight - Math.max(16, rect.top) - 34));
        form.style.height = availableHeight + 'px';
        form.style.maxHeight = availableHeight + 'px';
        if (tabs) {
            tabs.style.height = 'auto';
            tabs.style.maxHeight = 'none';
        }
    }

    window.addEventListener('resize', adjustEditLayoutHeight);
    window.addEventListener('scroll', adjustEditLayoutHeight, { passive: true });
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', adjustEditLayoutHeight);
    } else {
        adjustEditLayoutHeight();
    }
    setTimeout(adjustEditLayoutHeight, 150);

    // Automatically sync Hero Main Heading (H1) text to Hero Image Alt Text (SEO)
    function syncHeroTitleToAlt(val) {
        const altInput = document.getElementById('heroBgImageAlt');
        if (altInput) {
            altInput.value = (val || '').replace(/[\r\n]+/g, ' ').replace(/\s+/g, ' ').trim();
        }
    }

    // Sync location hidden field when community selected (project edit)
    function syncProjectLocation(sel) {
        const opt = sel.options[sel.selectedIndex];
        const locField = document.getElementById('projectLocationHidden');
        if (locField) locField.value = opt ? (opt.getAttribute('data-location') || '') : '';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const heroTitleEl = document.getElementById('heroTitle');
        const heroAltEl = document.getElementById('heroBgImageAlt');
        if (heroTitleEl && heroAltEl) {
            heroTitleEl.addEventListener('input', function() {
                syncHeroTitleToAlt(this.value);
            });
            heroTitleEl.addEventListener('change', function() {
                syncHeroTitleToAlt(this.value);
            });
        }
    });

    let currentDraggedTab = null;
    let isTabDragging = false;

    function handleTabClick(event, sectionKey) {
        if (isTabDragging) {
            event.preventDefault();
            event.stopPropagation();
            return false;
        }
        switchTab(sectionKey);
    }

    function setupDraggableTabs() {
        const container = document.getElementById('draggableTabsContainer');
        if (!container) return;

        const tabs = container.querySelectorAll('.adm-tab-draggable');
        tabs.forEach(tab => {
            tab.setAttribute('draggable', 'true');

            tab.addEventListener('dragstart', function(e) {
                isTabDragging = true;
                currentDraggedTab = tab;
                tab.classList.add('is-dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', tab.getAttribute('data-section-key'));

                setTimeout(() => {
                    if (currentDraggedTab === tab) {
                        tab.style.opacity = '0.35';
                    }
                }, 0);
            });

            tab.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';

                if (!currentDraggedTab || currentDraggedTab === tab) return;
                if (currentDraggedTab.parentNode !== container) return;

                const rect = tab.getBoundingClientRect();
                const midpoint = rect.left + rect.width / 2;

                if (e.clientX < midpoint) {
                    if (tab.previousElementSibling !== currentDraggedTab) {
                        container.insertBefore(currentDraggedTab, tab);
                    }
                } else {
                    if (tab.nextElementSibling !== currentDraggedTab) {
                        container.insertBefore(currentDraggedTab, tab.nextElementSibling);
                    }
                }
            });

            tab.addEventListener('dragend', function() {
                tab.classList.remove('is-dragging');
                tab.style.opacity = '';
                currentDraggedTab = null;

                setTimeout(() => {
                    isTabDragging = false;
                }, 120);

                saveSectionTabOrder();
            });

            tab.addEventListener('drop', function(e) {
                e.preventDefault();
                saveSectionTabOrder();
            });
        });

        container.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
        });

        container.addEventListener('drop', function(e) {
            e.preventDefault();
            saveSectionTabOrder();
        });
    }

    function saveSectionTabOrder() {
        const container = document.getElementById('draggableTabsContainer');
        if (!container) return;

        const visibleOrderedKeys = Array.from(container.querySelectorAll('.adm-tab-draggable'))
            .filter(t => !t.classList.contains('is-hidden') && t.style.display !== 'none')
            .map(t => t.getAttribute('data-section-key'))
            .filter(Boolean);

        if (typeof currentSelectedSectionKeys !== 'undefined') {
            currentSelectedSectionKeys = visibleOrderedKeys;
            if (typeof syncPageSectionLayout === 'function') {
                syncPageSectionLayout();
            }
        }

        saveSectionTabOrderAjax(visibleOrderedKeys);
    }

    function saveSectionTabOrderAjax(keys) {
        const orderedKeys = keys || (typeof currentSelectedSectionKeys !== 'undefined' ? currentSelectedSectionKeys : []);

        // 1. Sync hidden inputs in the form
        const inputsContainer = document.getElementById('sectionOrderInputs');
        if (inputsContainer) {
            inputsContainer.innerHTML = '';
            orderedKeys.forEach(key => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'section_order[]';
                inp.value = key;
                inputsContainer.appendChild(inp);
            });
        }

        // 2. Persist immediately via AJAX
        @if(!$isProjectEdit)
        const csrfToken = document.querySelector('input[name="_token"]')?.value;
        const reorderUrl = "{{ $page->exists ? route('admin.pages.reorder-sections', $page) : '' }}";

        if (reorderUrl && csrfToken) {
            fetch(reorderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ order: orderedKeys })
            })
            .then(res => res.json())
            .then(data => {
                const toast = document.getElementById('tabReorderToast');
                if (toast) {
                    toast.style.display = 'inline-flex';
                    setTimeout(() => {
                        toast.style.display = 'none';
                    }, 2200);
                }
            })
            .catch(err => console.error('Error saving tab order:', err));
        }
        @endif
    }

    function previewItemImage(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                const box = input.closest('.adm-img-box');
                if (box) {
                    const img = box.querySelector('img');
                    if (img) {
                        img.src = e.target.result;
                    }
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function updateCardHeading(input) {
        const card = input.closest('.adm-repeater-item');
        if (!card) return;
        const heading = card.querySelector('.adm-repeater-heading-text');
        if (heading) {
            heading.textContent = input.value.trim() || 'Untitled';
        }
    }

    function updateRepeaterTitle(input) {
        updateCardHeading(input);
    }

    let currentDraggedItem = null;

    function getGroupKeyFromList(list) {
        if (!list || !list.id) return null;
        const match = list.id.match(/^repeater_(.+)_items$/);
        return match ? match[1] : null;
    }

    function setupDraggableItem(item) {
        const head = item.querySelector('.adm-repeater-head');

        // Mousedown control: enable drag when starting on handle or header
        item.addEventListener('mousedown', function(e) {
            if (e.target.closest('button, a, input, textarea, select')) {
                item.setAttribute('draggable', 'false');
            } else if (e.target.closest('.adm-drag-handle') || e.target.closest('.adm-repeater-head')) {
                item.setAttribute('draggable', 'true');
            }
        });

        // Mouse hover control
        if (head) {
            head.addEventListener('mouseenter', function() {
                item.setAttribute('draggable', 'true');
            });
            head.addEventListener('mouseleave', function() {
                if (!currentDraggedItem) {
                    item.setAttribute('draggable', 'false');
                }
            });
            head.querySelectorAll('button, a').forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    item.setAttribute('draggable', 'false');
                });
                btn.addEventListener('mouseleave', function() {
                    if (!currentDraggedItem) {
                        item.setAttribute('draggable', 'true');
                    }
                });
            });
        }

        item.addEventListener('dragstart', function(e) {
            currentDraggedItem = item;
            item.classList.add('is-dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', item.id);

            // Subtle opacity delay so the native drag ghost renders crisp
            setTimeout(() => {
                if (currentDraggedItem === item) {
                    item.style.opacity = '0.35';
                }
            }, 0);
        });

        item.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';

            if (!currentDraggedItem || currentDraggedItem === item) return;
            if (currentDraggedItem.parentNode !== item.parentNode) return;

            const rect = item.getBoundingClientRect();
            const midpoint = rect.top + rect.height / 2;

            if (e.clientY < midpoint) {
                if (item.previousElementSibling !== currentDraggedItem) {
                    item.parentNode.insertBefore(currentDraggedItem, item);
                }
            } else {
                if (item.nextElementSibling !== currentDraggedItem) {
                    item.parentNode.insertBefore(currentDraggedItem, item.nextElementSibling);
                }
            }
        });

        item.addEventListener('dragend', function() {
            item.classList.remove('is-dragging');
            item.style.opacity = '';
            item.setAttribute('draggable', 'false');

            const list = item.parentNode;
            currentDraggedItem = null;

            if (list) {
                const groupKey = getGroupKeyFromList(list);
                if (groupKey) renumberRepeaterCards(groupKey);
            }
        });

        item.addEventListener('drop', function(e) {
            e.preventDefault();
            const list = item.parentNode;
            if (list) {
                const groupKey = getGroupKeyFromList(list);
                if (groupKey) renumberRepeaterCards(groupKey);
            }
        });
    }

    function initDragAndDrop() {
        document.querySelectorAll('.adm-repeater-list').forEach(list => {
            list.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
            });
            list.addEventListener('drop', function(e) {
                e.preventDefault();
                const groupKey = getGroupKeyFromList(list);
                if (groupKey) renumberRepeaterCards(groupKey);
            });

            list.querySelectorAll(':scope > .adm-repeater-item').forEach(item => {
                setupDraggableItem(item);
            });
        });

        // Initialize section tabs drag and drop reordering
        setupDraggableTabs();
    }

    // Initialize drag-drop on page load
    document.addEventListener('DOMContentLoaded', initDragAndDrop);
    initDragAndDrop();

    function toggleCollapseAll(button, listId) {
        const list = document.getElementById(listId);
        if (!list) return;
        list.querySelectorAll('.adm-repeater-item').forEach(item => item.classList.add('is-collapsed'));
    }

    function toggleExpandAll(button, listId) {
        const list = document.getElementById(listId);
        if (!list) return;
        list.querySelectorAll('.adm-repeater-item').forEach(item => item.classList.remove('is-collapsed'));
    }

    function toggleCardCollapse(button) {
        const card = button.closest('.adm-repeater-item');
        if (card) card.classList.toggle('is-collapsed');
    }

    function removeRepeaterCard(button, groupKey) {
        if (!confirm('Are you sure you want to delete this item? Changes will take effect when you click "Save Changes".')) {
            return;
        }
        const card = button.closest('.adm-repeater-item');
        if (!card) return;

        card.style.opacity = '0';
        card.style.transform = 'scale(0.96)';
        setTimeout(() => {
            card.remove();
            renumberRepeaterCards(groupKey);
        }, 200);
    }

    function removeRepeaterItem(button, sectionKey) {
        removeRepeaterCard(button, sectionKey);
    }

    function renumberRepeaterCards(groupKey) {
        const list = document.getElementById('repeater_' + groupKey + '_items');
        if (!list) return;
        const items = list.querySelectorAll(':scope > .adm-repeater-item');
        items.forEach((item, idx) => {
            const badge = item.querySelector('.adm-repeater-badge');
            if (badge) {
                badge.textContent = groupKey === 'faq' ? 'Q#' + (idx + 1) : '#' + (idx + 1);
            }

            // Re-index form field names dynamically so submission order strictly matches visual DOM order
            item.querySelectorAll('input, textarea, select').forEach(input => {
                if (input.name) {
                    input.name = input.name.replace(/\[items\]\[.*?\]/, `[items][${idx}]`);
                    input.name = input.name.replace(/\[locations\]\[.*?\]/, `[locations][${idx}]`);
                    input.name = input.name.replace(/\[investment_highlights\]\[.*?\]/, `[investment_highlights][${idx}]`);
                    input.name = input.name.replace(/\[financing_highlights\]\[.*?\]/, `[financing_highlights][${idx}]`);
                    input.name = input.name.replace(/\[benefits\]\[.*?\]/, `[benefits][${idx}]`);
                    input.name = input.name.replace(/\[features\]\[.*?\]/, `[features][${idx}]`);
                }
            });
        });
        const countBadge = document.getElementById('repeaterCount_' + groupKey);
        if (countBadge) countBadge.textContent = items.length;
    }

    function renumberRepeaterItems(sectionKey) {
        renumberRepeaterCards(sectionKey);
    }

    function addInvestmentHighlight() {
        const list = document.getElementById('repeater_inv_hl_items');
        if (!list) return;

        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;

        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `inv_hl_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';

        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                            <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                        </svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Highlight Bullet</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'inv_hl')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Bullet Point Text</label>
                    <input type="text" name="sections[investment][investment_highlights][${newId}][text]" value="New Investment Highlight" class="adm-input" oninput="updateCardHeading(this)">
                </div>
            </div>
        `;

        list.appendChild(card);
        setupDraggableItem(card);

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);

        renumberRepeaterCards('inv_hl');
    }

    function addFinancingHighlight() {
        const list = document.getElementById('repeater_fin_hl_items');
        if (!list) return;

        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;

        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `fin_hl_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';

        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                            <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                        </svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Financing Bullet</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'fin_hl')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Financing Point Text</label>
                    <input type="text" name="sections[investment][financing_highlights][${newId}][text]" value="New Financing Highlight Point" class="adm-input" oninput="updateCardHeading(this)">
                </div>
            </div>
        `;

        list.appendChild(card);
        setupDraggableItem(card);

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);

        renumberRepeaterCards('fin_hl');
    }

    const METRIC_PRESETS = [
        { label: 'Developer', key: 'developer', icon: 'building', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg>' },
        { label: 'Price', key: 'price', icon: 'price', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><circle cx="12" cy="13" r="3"/><path d="M12 11v4"/></svg>' },
        { label: 'Price From', key: 'price', icon: 'price', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><circle cx="12" cy="13" r="3"/><path d="M12 11v4"/></svg>' },
        { label: 'Handover Date', key: 'handover', icon: 'date', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>' },
        { label: 'Property Type', key: 'property_type', icon: 'property_type', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>' },
        { label: 'Ownership', key: 'ownership', icon: 'shield', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>' },
        { label: 'Bedrooms', key: 'bedrooms', icon: 'bed', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>' },
        { label: 'Location', key: 'location', icon: 'map-pin', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>' },
        { label: 'Plot Size', key: 'plot_size', icon: 'plot_size', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>' },
        { label: 'Down Payment', key: 'down_payment', icon: 'down_payment', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>' },
        { label: 'Featured Highlight', key: 'featured', icon: 'star', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>' }
    ];

    function getMetricSvg(label) {
        if (!label) return METRIC_PRESETS[0].svg;
        const low = label.toLowerCase().trim();
        const match = METRIC_PRESETS.find(p => {
            const pLow = p.label.toLowerCase();
            return low.includes(pLow) || pLow.includes(low);
        });
        return match ? match.svg : METRIC_PRESETS[0].svg;
    }

    function toggleMetricDropdown(btn) {
        const wrap = btn.closest('.adm-metric-input-wrap');
        if (!wrap) return;
        const menu = wrap.querySelector('.adm-metric-menu');
        if (!menu) return;

        const wasOpen = menu.classList.contains('show');
        document.querySelectorAll('.adm-metric-menu.show').forEach(m => {
            m.classList.remove('show');
            m.classList.remove('dropup');
            const pWrap = m.closest('.adm-metric-input-wrap');
            if (pWrap) pWrap.style.zIndex = '';
        });

        if (!wasOpen) {
            const rect = wrap.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            if (spaceBelow < 280 && rect.top > 220) {
                menu.classList.add('dropup');
            } else {
                menu.classList.remove('dropup');
            }
            wrap.style.zIndex = '100000';
            menu.classList.add('show');
        }
    }

    function selectMetricOption(itemEl, label, key, iconType) {
        const wrap = itemEl.closest('.adm-metric-input-wrap');
        if (!wrap) return;
        const card = wrap.closest('.adm-repeater-item');
        const input = wrap.querySelector('.adm-metric-input');
        const prefixIcon = wrap.querySelector('.adm-metric-prefix-icon');
        const menu = wrap.querySelector('.adm-metric-menu');

        if (input) {
            input.value = label;
            updateCardHeading(input);
        }

        const itemSvg = itemEl.querySelector('svg');
        if (prefixIcon && itemSvg) {
            prefixIcon.innerHTML = itemSvg.outerHTML;
        }

        if (card) {
            const keyInput = card.querySelector('input[name*="[key]"]');
            if (keyInput && (!keyInput.value || keyInput.value.startsWith('highlight_'))) {
                keyInput.value = key;
            }
            const iconInput = card.querySelector('.adm-hl-icon-input');
            if (iconInput) {
                iconInput.value = iconType;
            }
        }

        if (menu) {
            menu.classList.remove('show');
            menu.classList.remove('dropup');
        }
        wrap.style.zIndex = '';
    }

    function onMetricInputChange(input) {
        updateCardHeading(input);
        const wrap = input.closest('.adm-metric-input-wrap');
        if (!wrap) return;
        const prefixIcon = wrap.querySelector('.adm-metric-prefix-icon');
        if (prefixIcon) {
            prefixIcon.innerHTML = getMetricSvg(input.value);
        }
    }

    /* Contact Channel Presets & Dropdown Handler */
    const CHANNEL_PRESETS = [
        {
            label: 'WhatsApp Us',
            icon: 'whatsapp',
            svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>'
        },
        {
            label: 'Direct Call',
            icon: 'phone',
            svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>'
        },
        {
            label: 'Email Inquiries',
            icon: 'email',
            svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>'
        },
        {
            label: 'Location',
            icon: 'location',
            svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>'
        }
    ];

    function getChannelSvg(text, iconVal) {
        if (iconVal) {
            const byIcon = CHANNEL_PRESETS.find(p => p.icon === iconVal);
            if (byIcon) return byIcon.svg;
        }
        const clean = (text || '').toLowerCase().trim();
        if (!clean) return CHANNEL_PRESETS[1].svg;
        if (clean.includes('whatsapp') || clean.includes('wa') || clean.includes('chat')) return CHANNEL_PRESETS[0].svg;
        if (clean.includes('call') || clean.includes('phone') || clean.includes('tel')) return CHANNEL_PRESETS[1].svg;
        if (clean.includes('email') || clean.includes('mail')) return CHANNEL_PRESETS[2].svg;
        if (clean.includes('location') || clean.includes('address') || clean.includes('map') || clean.includes('office')) return CHANNEL_PRESETS[3].svg;
        return CHANNEL_PRESETS[1].svg;
    }

    function toggleChannelDropdown(btn) {
        const wrap = btn.closest('.adm-channel-input-wrap');
        if (!wrap) return;
        const menu = wrap.querySelector('.adm-channel-menu');
        if (!menu) return;
        const wasOpen = menu.classList.contains('show');
        document.querySelectorAll('.adm-metric-menu.show').forEach(m => m.classList.remove('show'));
        if (!wasOpen) {
            menu.classList.add('show');
        }
    }

    function selectChannelOption(itemEl, label, iconType) {
        const wrap = itemEl.closest('.adm-channel-input-wrap') || itemEl.closest('.adm-metric-input-wrap');
        if (!wrap) return;
        const card = wrap.closest('.adm-repeater-item');
        const input = wrap.querySelector('.adm-ch-title-input') || wrap.querySelector('.adm-metric-input');
        const prefixIcon = wrap.querySelector('.adm-metric-prefix-icon');
        const menu = wrap.querySelector('.adm-channel-menu') || wrap.querySelector('.adm-metric-menu');

        if (input) {
            input.value = label;
            updateCardHeading(input);
        }

        const itemIconBox = itemEl.querySelector('.adm-metric-menu-item-icon');
        if (prefixIcon && itemIconBox) {
            prefixIcon.innerHTML = itemIconBox.innerHTML;
        }

        if (card) {
            const iconInput = card.querySelector('.adm-ch-icon-input') || card.querySelector('.adm-hl-icon-input');
            if (iconInput) {
                iconInput.value = iconType;
            }
        }

        if (menu) {
            menu.classList.remove('show');
        }
    }

    function onChannelInputChange(input) {
        updateCardHeading(input);
        const wrap = input.closest('.adm-channel-input-wrap') || input.closest('.adm-metric-input-wrap');
        if (!wrap) return;
        const card = wrap.closest('.adm-repeater-item');
        const prefixIcon = wrap.querySelector('.adm-metric-prefix-icon');
        const val = (input.value || '').toLowerCase().trim();

        const matchedAm = (window.ALL_AMENITIES || []).find(am => (am.name || '').toLowerCase().trim() === val);
        if (matchedAm && matchedAm.icon) {
            const iconSrc = matchedAm.icon.startsWith('http') ? matchedAm.icon : '/' + matchedAm.icon.replace(/^\/+/, '');
            if (prefixIcon) {
                prefixIcon.innerHTML = `<img src="${iconSrc}" alt="" style="width:18px;height:18px;object-fit:contain;">`;
            }
            if (card) {
                const iconInput = card.querySelector('.adm-ch-icon-input');
                if (iconInput) iconInput.value = matchedAm.icon;
            }
            return;
        }

        let detectedIcon = 'phone';
        if (val.includes('whatsapp') || val.includes('wa') || val.includes('chat')) {
            detectedIcon = 'whatsapp';
        } else if (val.includes('call') || val.includes('phone') || val.includes('tel')) {
            detectedIcon = 'phone';
        } else if (val.includes('email') || val.includes('mail')) {
            detectedIcon = 'email';
        } else if (val.includes('location') || val.includes('address') || val.includes('map') || val.includes('office')) {
            detectedIcon = 'location';
        }
        if (prefixIcon) {
            prefixIcon.innerHTML = getChannelSvg(val, detectedIcon);
        }
        if (card) {
            const iconInput = card.querySelector('.adm-ch-icon-input');
            if (iconInput) iconInput.value = detectedIcon;
        }
    }

    window.ALL_AMENITIES = @json($allAmenities ?? []);

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function syncAmenitiesFromApi() {
        fetch('/admin/api/amenities')
            .then(res => res.json())
            .then(data => {
                if (Array.isArray(data) && data.length) {
                    window.ALL_AMENITIES = data;
                }
            })
            .catch(() => {});
    }
    syncAmenitiesFromApi();

    function applyHighlightPreset(selectEl) {
        const card = selectEl.closest('.adm-repeater-item');
        if (!card) return;
        const opt = selectEl.options[selectEl.selectedIndex];
        const labelInput = card.querySelector('.adm-hl-label-input') || card.querySelector('input[name*="[label]"]');
        const headingText = card.querySelector('.adm-repeater-heading-text');
        const iconInput = card.querySelector('.adm-hl-icon-input') || card.querySelector('input[name*="[icon]"]');
        const preview = card.querySelector('.adm-hl-icon-preview');

        if (!opt || !opt.value) {
            if (labelInput) labelInput.value = '';
            if (headingText) headingText.textContent = 'Highlight';
            if (iconInput) iconInput.value = '';
            if (preview) {
                preview.style.display = 'none';
                preview.innerHTML = '';
            }
            return;
        }

        if (labelInput) labelInput.value = opt.value;
        if (headingText) headingText.textContent = opt.value;

        const iconVal = opt.getAttribute('data-icon') || '';
        if (iconInput) iconInput.value = iconVal;

        if (preview) {
            if (iconVal && (iconVal.startsWith('/') || iconVal.startsWith('http'))) {
                preview.style.display = 'flex';
                preview.innerHTML = `<img src="${iconVal}" style="width:22px;height:22px;object-fit:contain;" alt="">`;
            } else if (iconVal) {
                const preset = (window.METRIC_PRESETS || []).find(p => p.icon === iconVal || p.label === opt.value);
                if (preset && preset.svg) {
                    preview.style.display = 'flex';
                    preview.innerHTML = preset.svg;
                } else {
                    preview.style.display = 'none';
                    preview.innerHTML = '';
                }
            } else {
                preview.style.display = 'none';
                preview.innerHTML = '';
            }
        }
    }

    function updateHighlightHeading(input) {
        const card = input.closest('.adm-repeater-item');
        if (!card) return;
        const heading = card.querySelector('.adm-repeater-heading-text');
        if (heading) heading.textContent = input.value.trim() || 'Highlight';
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.adm-metric-input-wrap')) {
            document.querySelectorAll('.adm-metric-menu.show').forEach(m => {
                m.classList.remove('show');
                m.classList.remove('dropup');
                const pWrap = m.closest('.adm-metric-input-wrap');
                if (pWrap) pWrap.style.zIndex = '';
            });
        }
    });

    function buildAmenitiesMenuItemsHtml(handlerFn = 'selectAmenityMetricOption') {
        const list = (window.ALL_AMENITIES && window.ALL_AMENITIES.length) ? window.ALL_AMENITIES : [];
        if (!list.length) {
            return '';
        }
        return list.map(am => {
            const safeName = escapeHtml(am.name || '');
            const jsName = String(am.name || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            const rawIcon = am.icon || '';
            const jsIcon = String(rawIcon).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            const iconSrc = rawIcon ? (rawIcon.startsWith('http') ? rawIcon : '/' + rawIcon.replace(/^\/+/, '')) : '';
            const iconHtml = iconSrc
                ? `<img src="${escapeHtml(iconSrc)}" alt="${safeName}" style="width:18px;height:18px;object-fit:contain;">`
                : `<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="11" fill="#FAF5EB" stroke="#DFCFB2" stroke-width="1.2"/><path d="M7.5 12.5L10.5 15.5L16.5 9.5" stroke="#BFA16A" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
            return `
                <div class="adm-metric-menu-item" onclick="${handlerFn}(this, '${jsName}', '${jsIcon}')">
                    <span class="adm-metric-menu-item-icon">${iconHtml}</span>
                    <span class="adm-metric-menu-item-label">${safeName}</span>
                </div>
            `;
        }).join('');
    }

    function syncHighlightPriceInput(card, labelText) {
        if (!card) return;
        const valInput = card.querySelector('.adm-hl-value-input');
        if (!valInput) return;
        const isPrice = (labelText || '').toLowerCase().includes('price');
        if (isPrice) {
            valInput.removeAttribute('inputmode');
            valInput.removeAttribute('data-price-only');
            valInput.removeAttribute('oninput');
            valInput.setAttribute('placeholder', 'e.g. 5 Lakh / 5 Crore / 2500000 (0 = Ask for Price)');
        } else {
            valInput.removeAttribute('inputmode');
            valInput.removeAttribute('data-price-only');
            valInput.setAttribute('placeholder', 'e.g. Included / 500 sqm / 2500000');
            valInput.removeAttribute('oninput');
        }
    }

    function onAmenityMetricInputChange(input) {
        updateCardHeading(input);
        const wrap = input.closest('.adm-metric-input-wrap');
        if (!wrap) return;
        const card = wrap.closest('.adm-repeater-item') || wrap.closest('.adm-card');
        syncHighlightPriceInput(card, input.value);
        const prefixIcon = wrap.querySelector('.adm-metric-prefix-icon');
        const val = (input.value || '').toLowerCase().trim();
        const matchedAm = (window.ALL_AMENITIES || []).find(am => (am.name || '').toLowerCase().trim() === val);
        if (matchedAm && matchedAm.icon) {
            const iconSrc = matchedAm.icon.startsWith('http') ? matchedAm.icon : '/' + matchedAm.icon.replace(/^\/+/, '');
            if (prefixIcon) {
                prefixIcon.innerHTML = `<img src="${escapeHtml(iconSrc)}" alt="" style="width:18px;height:18px;object-fit:contain;">`;
            }
            if (card) {
                const iconInput = card.querySelector('.adm-hl-icon-input') || card.querySelector('input[name*="[icon]"]');
                if (iconInput) iconInput.value = matchedAm.icon;
            }
        }
    }

    function onListingHighlightLabelChange(selectEl) {
        updateCardHeading(selectEl);
        const card = selectEl.closest('.adm-repeater-item');
        syncHighlightPriceInput(card, selectEl.value);
    }

    function addHighlightItem() {
        const list = document.getElementById('repeater_highlights_items');
        if (!list) return;

        const isListingHl = {{ $isListingEdit ? 'true' : 'false' }};
        const isProjectHl = {{ ($isProjectEdit || $isProjPage) ? 'true' : 'false' }};
        const isFixedHl = isListingHl || isProjectHl;
        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;
        const menuItemsHtml = isFixedHl ? '' : buildAmenitiesMenuItemsHtml('selectAmenityMetricOption');
        const fixedOptsHtml = isListingHl
            ? `
                <option value="">-- Select Highlight --</option>
                <option value="Price">Price</option>
                <option value="Size">Size</option>
                <option value="Bedrooms">Bedrooms</option>
                <option value="Bathrooms">Bathrooms</option>
                <option value="Type">Type</option>
                <option value="Area">Area</option>
                <option value="City">City</option>
                <option value="Status">Status</option>
            `
            : `
                <option value="">-- Select Highlight --</option>
                <option value="Developer">Developer</option>
                <option value="Launch Price">Launch Price</option>
                <option value="Handover Date">Handover Date</option>
                <option value="Property Type">Property Type</option>
                <option value="Bedrooms">Bedrooms</option>
            `;
        const labelFieldHtml = isFixedHl
            ? `
                <label class="adm-label" style="font-size: 11px; margin-bottom: 4px; color: #BFA16A; font-weight: 700;">Select Highlight</label>
                <select name="sections[highlights][items][${newId}][label]" class="adm-select adm-hl-label-input" style="width: 100%; border-radius: 8px; background: #ffffff; cursor: pointer;" onchange="onListingHighlightLabelChange(this)">
                    ${fixedOptsHtml}
                </select>
            `
            : `
                <label class="adm-label" style="font-size: 11px; margin-bottom: 4px; color: #BFA16A; font-weight: 700;">Choose Amenity</label>
                <div class="adm-metric-input-wrap">
                    <div class="adm-metric-input-group">
                        <span class="adm-metric-prefix-icon" title="Amenity Icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </span>
                        <input type="text"
                               name="sections[highlights][items][${newId}][label]"
                               value=""
                               class="adm-input adm-metric-input adm-hl-label-input"
                               placeholder="-- Choose Amenity --"
                               onclick="toggleMetricDropdown(this)"
                               oninput="onAmenityMetricInputChange(this)">
                        <button type="button" class="adm-metric-dropdown-btn" onclick="toggleMetricDropdown(this)" title="Choose Amenity">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                    </div>
                    <div class="adm-metric-menu">
                        <div class="adm-metric-menu-header">Select Amenity</div>
                        ${menuItemsHtml}
                    </div>
                </div>
            `;

        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `hl_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';

        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                            <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                        </svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Highlight</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'highlights')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <input type="hidden" name="sections[highlights][items][${newId}][key]" value="highlight_${newId}">
                <input type="hidden" class="adm-hl-icon-input" name="sections[highlights][items][${newId}][icon]" value="">
                
                <div class="adm-grid-2-col" style="align-items: flex-end;">
                    <div class="adm-field">
                        ${labelFieldHtml}
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Highlight Value / Content</label>
                        <input type="text" name="sections[highlights][items][${newId}][value]" value="" class="adm-input adm-hl-value-input" placeholder="e.g. Included / 500 sqm / 2500000">
                    </div>
                </div>
            </div>
        `;

        list.appendChild(card);
        setupDraggableItem(card);

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const inp = card.querySelector('.adm-hl-label-input');
            if (inp) inp.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);

        renumberRepeaterCards('highlights');
    }

    function addLocationCard() {
        const list = document.getElementById('repeater_locations_items');
        if (!list) return;

        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;

        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `loc_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';

        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                            <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                        </svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Location</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'locations')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-grid-2-col">
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label">Landmark / Destination Name</label>
                        <input type="text" name="sections[overview_location][locations][${newId}][name]" value="New Landmark" class="adm-input"  oninput="updateCardHeading(this)">
                    </div>
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label">Travel Time / Distance</label>
                        <input type="text" name="sections[overview_location][locations][${newId}][distance]" value="10 minutes by car" class="adm-input" placeholder="e.g. 5 minutes by car" >
                    </div>
                </div>
            </div>
        `;

        list.appendChild(card);
        setupDraggableItem(card);

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);

        renumberRepeaterCards('locations');
    }

    function addWatchStoryCard() {
        const list = document.getElementById('repeater_watch_stories_items');
        if (!list) return;
        const newId = Date.now() + '_' + Math.floor(Math.random() * 1000);
        const count = list.querySelectorAll('.adm-repeater-item').length + 1;

        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.draggable = true;
        card.style.opacity = '0';
        card.style.transform = 'translateY(10px)';
        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <span class="adm-drag-handle" title="Drag to reorder">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    </span>
                    <span class="adm-repeater-badge">#${count}</span>
                    <span class="adm-repeater-label">New Story / Reel</span>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'watch_stories')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-grid-2-col" style="margin-bottom: 12px;">
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label">Title / Short Para</label>
                        <input type="text" name="sections[watch_stories][items][${newId}][title]" value="" class="adm-input" placeholder="e.g. Buying property in Karachi..." oninput="updateCardHeading(this)">
                    </div>
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label">Instagram / Video Link</label>
                        <input type="url" name="sections[watch_stories][items][${newId}][url]" value="" class="adm-input" placeholder="https://www.instagram.com/reel/...">
                    </div>
                </div>
                <div class="adm-grid-2-col" style="margin-bottom:12px;">
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label">Upload Video (.mp4 / .webm — Auto-plays in popup)</label>
                        <input type="file" name="section_files[watch_stories][items][${newId}][video]" accept="video/mp4,video/webm,video/*" class="adm-input" style="padding:7px;">
                    </div>
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label">Or Video URL (.mp4 / YouTube Shorts)</label>
                        <input type="text" name="sections[watch_stories][items][${newId}][video_url]" value="" class="adm-input" placeholder="/uploads/pages/video.mp4 or https://youtube.com/shorts/...">
                    </div>
                </div>
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Thumbnail Image</label>
                    <input type="hidden" name="sections[watch_stories][items][${newId}][image]" value="">
                    <input type="file" name="section_files[watch_stories][items][${newId}][image]" accept="image/*" class="adm-input" style="max-width:340px; padding:7px;">
                </div>
            </div>
        `;

        list.appendChild(card);
        setupDraggableItem(card);

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);

        renumberRepeaterCards('watch_stories');
    }

    function addPaymentMethod() {
        const list = document.getElementById('repeater_payments_items');
        if (!list) return;

        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;

        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `pay_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';

        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                            <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                        </svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Payment Method</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'payments')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-field">
                    <label class="adm-label">Payment Method Name</label>
                    <input type="text" name="sections[payment_methods][items][${newId}][name]" value="Payment Method" class="adm-input"  oninput="updateCardHeading(this)">
                </div>

                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Icon / Image (Change Icon / Upload)</label>
                    <div class="adm-img-box">
                        <img src="/images/payments/card.webp" class="adm-img-thumb-icon" alt="Icon">
                        <div class="adm-img-controls">
                            <div class="adm-file-row">
                                <input type="file" name="section_files[payment_methods][items][${newId}][icon]" accept="image/*" class="adm-file-input" onchange="previewItemImage(this)">
                            </div>
                            <input type="text" name="sections[payment_methods][items][${newId}][icon]" value="/images/payments/card.webp" class="adm-input" placeholder="Or enter icon path / URL">
                        </div>
                    </div>
                </div>
            </div>
        `;

        list.appendChild(card);
        setupDraggableItem(card);

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);

        renumberRepeaterCards('payments');
    }

    function addFaqQuestion() {
        const list = document.getElementById('repeater_faq_items');
        if (!list) return;

        const newId = 'new_' + Date.now();
        const row = document.createElement('div');
        row.className = 'adm-repeater-item adm-faq-row';
        row.id = `faq_item_${newId}`;
        row.innerHTML = `
            <div class="adm-repeater-head adm-faq-handle">
                <div class="adm-drag-handle" title="Drag to reorder">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                        <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                    </svg>
                </div>
            </div>
            <input type="text" name="sections[faq][items][${newId}][q]" class="adm-input" placeholder="Question">
            <textarea name="sections[faq][items][${newId}][a]" class="adm-textarea" rows="1" placeholder="Answer"></textarea>
            <button type="button" class="adm-faq-del" onclick="removeFaqRow(this)" title="Delete row" aria-label="Delete row">&#10005;</button>
        `;

        list.appendChild(row);
        setupDraggableItem(row);
        renumberRepeaterCards('faq');

        const input = row.querySelector('input');
        if (input) input.focus();
        row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function removeFaqRow(button) {
        const row = button.closest('.adm-faq-row');
        if (!row) return;
        row.remove();
        renumberRepeaterCards('faq');
    }

    function addRepeaterItem(sectionKey) {
        const list = document.getElementById('repeater_' + sectionKey + '_items');
        if (!list) return;

        const newIndex = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;

        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `repeater_item_${sectionKey}_${newIndex}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';

        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 20V4m0 0L3 8m4-4l4 4"/>
                            <path d="M17 4v16m0 0l4-4m-4 4l-4-4"/>
                        </svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Community</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterItem(this, '${sectionKey}')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-field">
                    <label class="adm-label">Community / Project Title</label>
                    <input type="text"
                           name="sections[${sectionKey}][items][${newIndex}][title]"
                           value=""
                           class="adm-input adm-repeater-title-input"
                           placeholder="e.g. New Waterfront Villas"
                           
                           oninput="updateRepeaterTitle(this)">
                </div>
                <div class="adm-field" style="margin-top:12px; margin-bottom:0;">
                    <label class="adm-label">Community Description &amp; Details</label>
                    <textarea name="sections[${sectionKey}][items][${newIndex}][description]"
                              class="adm-textarea adm-summernote"
                              rows="4"
                              placeholder="Detailed rundown of this community..."
                              ></textarea>
                    <div class="adm-help">Double enter (blank line) creates a new paragraph on the website.</div>
                </div>
            </div>
        `;

        list.appendChild(card);
        setupDraggableItem(card);

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);

        renumberRepeaterCards(sectionKey);
    }

    function addServiceCard() {
        const list = document.getElementById('repeater_services_items');
        if (!list) return;
        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;
        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `srv_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';
        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20V4m0 0L3 8m4-4l4 4"/><path d="M17 4v16m0 0l4-4m-4 4l-4-4"/></svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Service</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'services')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-grid-2-col">
                    <div class="adm-field">
                        <label class="adm-label">Service Title</label>
                        <input type="text" name="sections[services][items][${newId}][title]" value="New Service" class="adm-input"  oninput="updateCardHeading(this)">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Icon (compass / building / trending-up)</label>
                        <input type="text" name="sections[services][items][${newId}][icon]" value="compass" class="adm-input">
                    </div>
                </div>
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Service Description</label>
                    <textarea name="sections[services][items][${newId}][description]" class="adm-textarea adm-summernote" rows="3"  placeholder="Service description details..."></textarea>
                </div>
            </div>
        `;
        list.appendChild(card);
        setupDraggableItem(card);
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);
        renumberRepeaterCards('services');
    }

    function addPillarCard() {
        const list = document.getElementById('repeater_pillars_items');
        if (!list) return;
        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;
        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `pillar_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';
        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20V4m0 0L3 8m4-4l4 4"/><path d="M17 4v16m0 0l4-4m-4 4l-4-4"/></svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Pillar</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'pillars')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-grid-2-col">
                    <div class="adm-field">
                        <label class="adm-label">Pillar Title (e.g. Our Mission)</label>
                        <input type="text" name="sections[pillars][items][${newId}][title]" value="Our Pillar" class="adm-input"  oninput="updateCardHeading(this)">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Icon (target / eye / shield)</label>
                        <input type="text" name="sections[pillars][items][${newId}][icon]" value="target" class="adm-input">
                    </div>
                </div>
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Pillar Description</label>
                    <textarea name="sections[pillars][items][${newId}][description]" class="adm-textarea adm-summernote" rows="3"  placeholder="Pillar statement..."></textarea>
                </div>
            </div>
        `;
        list.appendChild(card);
        setupDraggableItem(card);
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);
        renumberRepeaterCards('pillars');
    }

    function addWhyUsCard() {
        const list = document.getElementById('repeater_why_us_items');
        if (!list) return;
        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;
        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `why_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';
        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20V4m0 0L3 8m4-4l4 4"/><path d="M17 4v16m0 0l4-4m-4 4l-4-4"/></svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Advantage</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'why_us')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-grid-2-col">
                    <div class="adm-field">
                        <label class="adm-label">Advantage Title</label>
                        <input type="text" name="sections[why_us][items][${newId}][title]" value="New Advantage" class="adm-input"  oninput="updateCardHeading(this)">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Icon (map-pin / heart / search)</label>
                        <input type="text" name="sections[why_us][items][${newId}][icon]" value="map-pin" class="adm-input">
                    </div>
                </div>
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Advantage Description</label>
                    <textarea name="sections[why_us][items][${newId}][description]" class="adm-textarea adm-summernote" rows="3"  placeholder="Why clients choose us..."></textarea>
                </div>
            </div>
        `;
        list.appendChild(card);
        setupDraggableItem(card);
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);
        renumberRepeaterCards('why_us');
    }

    function addCtaBenefit() {
        const list = document.getElementById('repeater_cta_ben_items');
        if (!list) return;
        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;
        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `cta_ben_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';
        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20V4m0 0L3 8m4-4l4 4"/><path d="M17 4v16m0 0l4-4m-4 4l-4-4"/></svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Benefit Point</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'cta_ben')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Benefit Bullet Text</label>
                    <input type="text" name="sections[cta][benefits][${newId}][text]" value="New Benefit Point" class="adm-input"  oninput="updateCardHeading(this)">
                </div>
            </div>
        `;
        list.appendChild(card);
        setupDraggableItem(card);
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);
        renumberRepeaterCards('cta_ben');
    }

    function addChannelCard() {
        const list = document.getElementById('repeater_channels_items');
        if (!list) return;
        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;
        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `channel_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';

        const menuItemsHtml = buildAmenitiesMenuItemsHtml('selectChannelOption') || CHANNEL_PRESETS.map(p => `
            <div class="adm-metric-menu-item" onclick="selectChannelOption(this, '${p.label}', '${p.icon}')">
                <span class="adm-metric-menu-item-icon">${p.svg}</span>
                <span class="adm-metric-menu-item-label">${p.label}</span>
            </div>
        `).join('');

        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20V4m0 0L3 8m4-4l4 4"/><path d="M17 4v16m0 0l4-4m-4 4l-4-4"/></svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">WhatsApp Us</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'channels')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <input type="hidden" class="adm-ch-icon-input" name="sections[channels][items][${newId}][icon]" value="whatsapp">
                <div class="adm-field">
                    <label class="adm-label">Channel Title</label>
                    <div class="adm-metric-input-wrap adm-channel-input-wrap">
                        <div class="adm-metric-input-group">
                            <span class="adm-metric-prefix-icon" title="Channel Icon">
                                ${CHANNEL_PRESETS[0].svg}
                            </span>
                            <input type="text" name="sections[channels][items][${newId}][title]" value="WhatsApp Us" class="adm-input adm-metric-input adm-ch-title-input" oninput="onChannelInputChange(this)" placeholder="e.g. WhatsApp Us, Direct Call...">
                            <button type="button" class="adm-metric-dropdown-btn" onclick="toggleChannelDropdown(this)" title="Choose Contact Channel">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </button>
                        </div>
                        <div class="adm-metric-menu adm-channel-menu">
                            <div class="adm-metric-menu-header">Select Contact Channel</div>
                            ${menuItemsHtml}
                        </div>
                    </div>
                </div>
                <div class="adm-grid-2-col">
                    <div class="adm-field">
                        <label class="adm-label">Info / Phone / Address</label>
                        <input type="text" name="sections[channels][items][${newId}][info]" value="+971 50 000 0000" class="adm-input" placeholder="+971 50 000 0000">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Action Text</label>
                        <input type="text" name="sections[channels][items][${newId}][action]" value="Connect on WhatsApp →" class="adm-input" placeholder="Connect on WhatsApp →">
                    </div>
                </div>
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">URL / Link (wa.me / tel: / mailto: / blank)</label>
                    <input type="text" name="sections[channels][items][${newId}][url]" value="https://wa.me/971500000000" class="adm-input" placeholder="https://wa.me/971500000000">
                </div>
            </div>
        `;
        list.appendChild(card);
        setupDraggableItem(card);
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input.adm-ch-title-input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);
        renumberRepeaterCards('channels');
    }

    function addFeatureCard() {
        const list = document.getElementById('repeater_info_feat_items');
        if (!list) return;
        const newId = 'new_' + Date.now();
        const currentCount = list.querySelectorAll('.adm-repeater-item').length + 1;
        const card = document.createElement('div');
        card.className = 'adm-repeater-item';
        card.id = `feat_item_${newId}`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(-10px)';
        card.innerHTML = `
            <div class="adm-repeater-head">
                <div class="adm-repeater-title-wrap">
                    <div class="adm-drag-handle" title="Drag to reorder">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20V4m0 0L3 8m4-4l4 4"/><path d="M17 4v16m0 0l4-4m-4 4l-4-4"/></svg>
                    </div>
                    <span class="adm-repeater-badge">#${currentCount}</span>
                    <strong class="adm-repeater-heading-text">New Feature</strong>
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-collapse" onclick="toggleCardCollapse(this)" title="Toggle Collapse"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></button>
                    <button type="button" class="adm-btn-item-delete" onclick="removeRepeaterCard(this, 'info_feat')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Delete
                    </button>
                </div>
            </div>
            <div class="adm-repeater-body">
                <div class="adm-grid-2-col">
                    <div class="adm-field">
                        <label class="adm-label">Feature Title</label>
                        <input type="text" name="sections[info][features][${newId}][title]" value="New Feature Title" class="adm-input"  oninput="updateCardHeading(this)">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Icon (building / sparkles / clock)</label>
                        <input type="text" name="sections[info][features][${newId}][icon]" value="building" class="adm-input">
                    </div>
                </div>
                <div class="adm-field" style="margin-bottom:0;">
                    <label class="adm-label">Description</label>
                    <input type="text" name="sections[info][features][${newId}][desc]" value="Description of feature..." class="adm-input" >
                </div>
            </div>
        `;
        list.appendChild(card);
        setupDraggableItem(card);
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'none';
            const input = card.querySelector('input');
            if (input) input.focus();
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);
        renumberRepeaterCards('info_feat');
    }
    function previewUploadedImage(input, previewId, urlInputId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById(previewId);
                if (preview) preview.src = e.target.result;
                const urlInput = document.getElementById(urlInputId);
                if (urlInput) urlInput.placeholder = "File selected: " + input.files[0].name;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function addLocationCategory() {
        const container = document.getElementById('location_categories_container');
        if (!container) return;
        const newIdx = container.children.length;
        const catCard = document.createElement('div');
        catCard.className = 'adm-card';
        catCard.id = `loc_cat_${newIdx}`;
        catCard.style.cssText = 'border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0;';
        catCard.innerHTML = `
            <div class="adm-card-head" style="padding: 12px 16px; background: #fdfcfb;">
                <div style="display: flex; align-items: center; gap: 10px; flex: 1;">
                    <span class="adm-chip" style="font-weight: 700;">#${newIdx + 1}</span>
                    <input type="text" name="sections[location][categories][${newIdx}][name]" value="New Category" class="adm-input" placeholder="Category Name" style="font-weight: 700; max-width: 320px;">
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('loc_cat_${newIdx}').remove()">
                        Delete Category
                    </button>
                </div>
            </div>
            <div class="adm-card-body" style="padding: 16px;">
                <div style="margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <label class="adm-label" style="margin-bottom: 0;">Places &amp; Estimated Travel Times:</label>
                    <button type="button" class="adm-btn adm-btn-ghost adm-btn-sm" onclick="addLocationItem(${newIdx})" style="font-size: 11px; padding: 4px 10px;">
                        + Add Destination
                    </button>
                </div>
                <div id="loc_cat_${newIdx}_items" style="display: flex; flex-direction: column; gap: 8px;">
                    <div class="adm-form-row" id="loc_cat_${newIdx}_item_0" style="gap: 12px; align-items: center; margin-bottom: 4px;">
                        <div style="flex: 2;">
                            <input type="text" name="sections[location][categories][${newIdx}][items][0][name]" value="" class="adm-input" placeholder="Destination Name (e.g. Nearby Attraction)">
                        </div>
                        <div style="flex: 1.2;">
                            <input type="text" name="sections[location][categories][${newIdx}][items][0][time]" value="" class="adm-input" placeholder="e.g. 5 mins">
                        </div>
                        <button type="button" class="adm-btn-item-delete" style="padding: 8px;" onclick="document.getElementById('loc_cat_${newIdx}_item_0').remove()">
                            ✕
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(catCard);
    }

    function addLocationItem(catIdx) {
        const list = document.getElementById(`loc_cat_${catIdx}_items`);
        if (!list) return;
        const newItmIdx = list.children.length;
        const row = document.createElement('div');
        row.className = 'adm-form-row';
        row.id = `loc_cat_${catIdx}_item_${newItmIdx}`;
        row.style.cssText = 'gap: 12px; align-items: center; margin-bottom: 4px;';
        row.innerHTML = `
            <div style="flex: 2;">
                <input type="text" name="sections[location][categories][${catIdx}][items][${newItmIdx}][name]" value="" class="adm-input" placeholder="Destination Name">
            </div>
            <div style="flex: 1.2;">
                <input type="text" name="sections[location][categories][${catIdx}][items][${newItmIdx}][time]" value="" class="adm-input" placeholder="e.g. 10 mins">
            </div>
            <button type="button" class="adm-btn-item-delete" style="padding: 8px;" onclick="document.getElementById('loc_cat_${catIdx}_item_${newItmIdx}').remove()">
                ✕
            </button>
        `;
        list.appendChild(row);
    }

    function addPaymentRow() {
        const tbody = document.getElementById('payment_rows_container');
        if (!tbody) return;
        const newIdx = tbody.children.length;
        const tr = document.createElement('tr');
        tr.id = `pay_row_${newIdx}`;
        tr.style.cssText = 'border-bottom: 1px solid #e8e1d7;';
        tr.innerHTML = `
            <td style="padding: 8px 14px; font-weight: 700; color: #BFA16A;">${newIdx + 1}</td>
            <td style="padding: 8px 14px;">
                <input type="text" name="sections[payment_plan][rows][${newIdx}][installment]" value="New Installment" class="adm-input" placeholder="e.g. Next Installment" style="font-weight: 600;">
            </td>
            <td style="padding: 8px 14px;">
                <input type="text" name="sections[payment_plan][rows][${newIdx}][percentage]" value="10%" class="adm-input" placeholder="e.g. 10%" style="font-weight: 700; color: #BFA16A;">
            </td>
            <td style="padding: 8px 14px;">
                <input type="text" name="sections[payment_plan][rows][${newIdx}][milestone]" value="Construction Milestone" class="adm-input" placeholder="Milestone description">
            </td>
            <td style="padding: 8px 14px; text-align: center;">
                <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('pay_row_${newIdx}').remove()" style="padding: 6px 8px;">
                    ✕
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        const countSpan = document.getElementById('payRowCount');
        if (countSpan) countSpan.textContent = tbody.children.length;
    }

    function updatePayBreakdownCount() {
        const container = document.getElementById('payment_breakdown_container');
        const countSpan = document.getElementById('payBreakdownCount');
        if (container && countSpan) countSpan.textContent = container.children.length;
    }

    function addPaymentBreakdownCard() {
        const container = document.getElementById('payment_breakdown_container');
        if (!container) return;
        const newIdx = 'pb_' + Date.now();
        const num = container.children.length + 1;
        const defaultColors = ['#0B2545', '#BFA16A', '#4B6B94', '#64748B'];
        const autoColor = defaultColors[(num - 1) % defaultColors.length];

        const card = document.createElement('div');
        card.className = 'adm-card adm-repeater-item';
        card.id = `pay_bcard_${newIdx}`;
        card.style.cssText = 'border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0; padding: 14px; border-radius: 8px;';
        card.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <strong style="font-size: 13px; color: #1e293b;">Stage #${num}</strong>
                <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('pay_bcard_${newIdx}').remove(); updatePayBreakdownCount();" style="padding: 4px 8px; font-size: 11px;">✕</button>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <div>
                    <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Stage Title</label>
                    <input type="text" name="sections[payment_plan][breakdown][${newIdx}][title]" value="" class="adm-input" placeholder="e.g. Down payment" style="font-size: 13px; padding: 7px 10px;">
                </div>
                <div style="display: flex; gap: 8px;">
                    <div style="flex: 1;">
                        <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Percentage</label>
                        <input type="text" name="sections[payment_plan][breakdown][${newIdx}][percentage]" value="" class="adm-input" placeholder="e.g. 10%" style="font-weight: 700; color: #BFA16A; font-size: 13px; padding: 7px 10px;">
                    </div>
                    <div style="width: 85px;">
                        <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Color</label>
                        <input type="color" name="sections[payment_plan][breakdown][${newIdx}][color]" value="${autoColor}" style="width: 100%; height: 34px; padding: 2px; border: 1px solid #cbd5e1; border-radius: 6px; cursor: pointer;">
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
        updatePayBreakdownCount();
    }

    function updatePayImgCount() {
        const container = document.getElementById('payment_images_container');
        const countSpan = document.getElementById('payImgCount');
        if (container && countSpan) countSpan.textContent = container.children.length;
    }

    window.convertFileInputToWebp = function(inputEl, previewContainerId, previewImgId) {
        const file = inputEl && inputEl.files && inputEl.files[0];
        if (!file) return;

        const showPreview = function(srcUrl) {
            const prev = previewContainerId ? document.getElementById(previewContainerId) : null;
            const thumb = previewImgId ? document.getElementById(previewImgId) : null;
            if (thumb) thumb.src = srcUrl;
            if (prev) prev.style.display = 'block';
        };

        const reader = new FileReader();
        reader.onload = function(ev) {
            showPreview(ev.target.result);
        };
        reader.readAsDataURL(file);

        // Auto-convert JPG/PNG/raster images to .webp before upload
        const lowerName = (file.name || '').toLowerCase();
        const isAlreadyWebp = file.type === 'image/webp' || lowerName.endsWith('.webp');
        const isSvg = file.type === 'image/svg+xml' || lowerName.endsWith('.svg');
        if (isAlreadyWebp || isSvg || !file.type.startsWith('image/')) {
            return;
        }

        inputEl.dataset.converting = '1';
        const objUrl = URL.createObjectURL(file);
        const img = new Image();
        img.onload = function() {
            try {
                const canvas = document.createElement('canvas');
                canvas.width = img.naturalWidth || img.width;
                canvas.height = img.naturalHeight || img.height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);
                canvas.toBlob(function(blob) {
                    URL.revokeObjectURL(objUrl);
                    if (blob && typeof DataTransfer !== 'undefined') {
                        const baseName = (file.name || 'image').replace(/\.[^.]+$/, '');
                        const webpFile = new File([blob], baseName + '.webp', {
                            type: 'image/webp',
                            lastModified: Date.now()
                        });
                        const dt = new DataTransfer();
                        dt.items.add(webpFile);
                        inputEl.files = dt.files;
                        showPreview(URL.createObjectURL(webpFile));
                    }
                    inputEl.dataset.converting = '0';
                }, 'image/webp', 0.88);
            } catch (err) {
                URL.revokeObjectURL(objUrl);
                inputEl.dataset.converting = '0';
            }
        };
        img.onerror = function() {
            URL.revokeObjectURL(objUrl);
            inputEl.dataset.converting = '0';
        };
        img.src = objUrl;
    };

    function addPaymentPlanImage() {
        const container = document.getElementById('payment_images_container');
        if (!container) return;
        const newIdx = 'pimg_' + Date.now();
        const num = container.children.length + 1;

        const card = document.createElement('div');
        card.className = 'adm-card adm-repeater-item';
        card.id = `pay_img_card_${newIdx}`;
        card.style.cssText = 'border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0; padding: 12px; border-radius: 8px;';
        card.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <strong style="font-size: 12.5px; color: #1e293b;">Sheet #${num}</strong>
                <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('pay_img_card_${newIdx}').remove(); updatePayImgCount();" style="padding: 4px 8px; font-size: 11px;">✕</button>
            </div>
            <div id="pay_img_preview_${newIdx}" style="display:none; width:100%; height:120px; border-radius:6px; overflow:hidden; margin-bottom:8px; border:1px solid #e2e8f0; background:#f8fafc;">
                <img id="pay_img_thumb_${newIdx}" src="" style="width:100%;height:100%;object-fit:cover;object-position:top;" alt="Preview">
            </div>
            <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Upload Image File</label>
            <input type="file" name="section_files[payment_plan][plan_images][${newIdx}][file]" accept="image/*" class="adm-input" style="font-size: 12px; padding: 6px 10px; margin-bottom: 6px;" onchange="window.convertFileInputToWebp(this, 'pay_img_preview_${newIdx}', 'pay_img_thumb_${newIdx}')">
            <input type="hidden" name="sections[payment_plan][plan_images][${newIdx}][image]" value="">
        `;
        container.appendChild(card);
        updatePayImgCount();
    }

    function updateFpImgCount() {
        const c = document.getElementById('floor_plan_images_container');
        const el = document.getElementById('fpImgCount');
        if (c && el) el.textContent = c.children.length;
    }

    function addFloorPlanImage() {
        const container = document.getElementById('floor_plan_images_container');
        if (!container) return;
        const newIdx = 'fpimg_' + Date.now();
        const num = container.children.length + 1;

        const card = document.createElement('div');
        card.className = 'adm-card adm-repeater-item';
        card.id = `fp_img_card_${newIdx}`;
        card.style.cssText = 'border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0; padding: 12px; border-radius: 8px;';
        card.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <strong style="font-size: 12.5px; color: #1e293b;">Image #${num}</strong>
                <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('fp_img_card_${newIdx}').remove(); updateFpImgCount();" style="padding: 4px 8px; font-size: 11px;">✕</button>
            </div>
            <div id="fp_img_preview_${newIdx}" style="display:none; width:100%; height:120px; border-radius:6px; overflow:hidden; margin-bottom:8px; border:1px solid #e2e8f0; background:#f8fafc;">
                <img id="fp_img_thumb_${newIdx}" src="" style="width:100%;height:100%;object-fit:cover;object-position:top;" alt="Preview">
            </div>
            <label style="font-size: 11px; font-weight: 600; color: #64748b; display: block; margin-bottom: 2px;">Upload Image File</label>
            <input type="file" name="section_files[floor_plan][plan_images][${newIdx}][file]" accept="image/*" class="adm-input" style="font-size: 12px; padding: 6px 10px; margin-bottom: 6px;" onchange="window.convertFileInputToWebp(this, 'fp_img_preview_${newIdx}', 'fp_img_thumb_${newIdx}')">
            <input type="hidden" name="sections[floor_plan][plan_images][${newIdx}][image]" value="">
        `;
        container.appendChild(card);
        updateFpImgCount();
    }

    // --- Project Gallery Drag-and-Drop & Row Management ---
    let draggedGalRow = null;

    function initGalleryDragAndDrop() {
        const container = document.getElementById('gallery_images_container');
        if (!container) return;

        container.querySelectorAll('.adm-gal-row').forEach(row => {
            row.setAttribute('draggable', 'true');

            row.ondragstart = (e) => {
                draggedGalRow = row;
                row.style.opacity = '0.35';
                e.dataTransfer.effectAllowed = 'move';
            };

            row.ondragend = () => {
                if (draggedGalRow) draggedGalRow.style.opacity = '1';
                draggedGalRow = null;
                renumberGalleryRows();
            };

            row.ondragover = (e) => {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                if (draggedGalRow && draggedGalRow !== row) {
                    const rect = row.getBoundingClientRect();
                    const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > 0.5;
                    container.insertBefore(draggedGalRow, next ? row.nextSibling : row);
                }
            };
        });
    }

    function renumberGalleryRows() {
        const container = document.getElementById('gallery_images_container');
        if (!container) return;
        const rows = container.querySelectorAll('.adm-gal-row');
        rows.forEach((row, idx) => {
            row.dataset.index = idx;
            row.id = `gal_row_${idx}`;

            const numEl = row.querySelector('.adm-gal-num');
            if (numEl) numEl.textContent = '#' + (idx + 1);

            const srcInput = row.querySelector('.adm-gal-src');
            if (srcInput) srcInput.name = `sections[gallery][images][${idx}][src]`;

            const altInput = row.querySelector('.adm-gal-alt');
            if (altInput) altInput.name = `sections[gallery][images][${idx}][alt]`;

            const catInput = row.querySelector('.adm-gal-cat');
            if (catInput) catInput.name = `sections[gallery][images][${idx}][category]`;

            const fileInput = row.querySelector('.adm-gal-file');
            if (fileInput) fileInput.name = `section_files[gallery][images][${idx}][file]`;
        });

        const count = rows.length;
        const countSpan = document.getElementById('galleryCount');
        if (countSpan) countSpan.textContent = count;

        const addBtn = document.getElementById('addGalleryBtn');
        if (addBtn) {
            if (count >= 10) {
                addBtn.disabled = true;
                addBtn.style.opacity = '0.5';
                addBtn.style.cursor = 'not-allowed';
                addBtn.title = 'Maximum 10 images limit reached';
            } else {
                addBtn.disabled = false;
                addBtn.style.opacity = '1';
                addBtn.style.cursor = 'pointer';
                addBtn.title = '';
            }
        }
    }

    function deleteGalleryRow(btn) {
        const row = btn.closest('.adm-gal-row');
        if (!row) return;
        row.remove();
        renumberGalleryRows();
    }

    function triggerGalleryUpload() {
        const container = document.getElementById('gallery_images_container');
        const currentCount = container ? container.querySelectorAll('.adm-gal-row').length : 0;
        if (currentCount >= 10) {
            alert('Maximum 10 images allowed. Please delete an image first to add a new one.');
            return;
        }
        const fileInput = document.getElementById('galleryFileInput');
        if (fileInput) {
            fileInput.value = '';
            fileInput.click();
        }
    }

    function handleRowGalleryFileChange(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const MAX_SIZE_BYTES = 2 * 1024 * 1024; // 2MB
        if (file.size > MAX_SIZE_BYTES) {
            alert(`"${file.name}" is too large (${(file.size / (1024 * 1024)).toFixed(2)} MB). Maximum allowed size is 2MB.`);
            input.value = '';
            return;
        }
        const row = input.closest('.adm-gal-row');
        if (!row) return;
        const thumb = row.querySelector('.adm-gal-thumb');
        const nameEl = row.querySelector('.adm-gal-name');
        if (nameEl) nameEl.textContent = file.name;
        const reader = new FileReader();
        reader.onload = function(e) {
            if (thumb) thumb.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function handleGalleryFilesSelected(input) {
        if (!input.files || input.files.length === 0) return;
        const container = document.getElementById('gallery_images_container');
        if (!container) return;

        const MAX_IMAGES = 10;
        const MAX_SIZE_BYTES = 2 * 1024 * 1024; // 2MB
        const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        const allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

        Array.from(input.files).forEach(file => {
            let currentCount = container.querySelectorAll('.adm-gal-row').length;
            if (currentCount >= MAX_IMAGES) {
                alert(`Maximum ${MAX_IMAGES} images limit reached. Skipping remaining files.`);
                return;
            }

            // Validate file size (<= 2MB)
            if (file.size > MAX_SIZE_BYTES) {
                alert(`"${file.name}" is too large (${(file.size / (1024 * 1024)).toFixed(2)} MB). Maximum allowed size is 2MB.`);
                return;
            }

            // Validate file format (jpg, png, webp)
            const ext = file.name.split('.').pop().toLowerCase();
            const isValidType = allowedExtensions.includes(ext) || allowedMimeTypes.includes(file.type);
            if (!isValidType) {
                alert(`"${file.name}" has an unsupported format. Only JPG, PNG, and WEBP images are allowed.`);
                return;
            }

            // Read file preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const dataUrl = e.target.result;
                const newIdx = container.querySelectorAll('.adm-gal-row').length;
                if (newIdx >= MAX_IMAGES) return;

                const row = document.createElement('div');
                row.className = 'adm-gal-row';
                row.id = `gal_row_${newIdx}`;
                row.draggable = true;
                row.dataset.index = newIdx;
                row.style.cssText = 'display: flex; align-items: center; gap: 14px; background: #fff; border: 1px solid #e2dad0; border-radius: 8px; padding: 10px 14px; transition: all 0.2s; cursor: default;';

                row.innerHTML = `
                    <div class="adm-gal-handle" title="Drag to reorder" style="cursor: grab; color: #9c9182; font-size: 18px; user-select: none; display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 4px; background: #faf8f5;">
                        ⇅
                    </div>
                    <div class="adm-gal-num" style="font-size: 12px; font-weight: 700; color: #847565; min-width: 28px;">
                        #${newIdx + 1}
                    </div>
                    <div style="width: 120px; height: 75px; border-radius: 6px; overflow: hidden; background: #1a1a1a; flex-shrink: 0; border: 1px solid #dcd3c6; display: flex; align-items: center; justify-content: center;">
                        <img class="adm-gal-thumb" src="${dataUrl}" alt="New Photo" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div class="adm-gal-name" style="font-size: 13px; font-weight: 600; color: #2d261e; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 6px;">
                            ${file.name} (${(file.size / 1024).toFixed(0)} KB)
                        </div>
                        <input type="file" class="adm-input adm-gal-file" name="section_files[gallery][images][${newIdx}][file]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" onchange="handleRowGalleryFileChange(this)" style="font-size: 11px; padding: 5px 8px; max-width: 260px;">
                    </div>
                    <input type="hidden" class="adm-gal-src" name="sections[gallery][images][${newIdx}][src]" value="">
                    <input type="hidden" class="adm-gal-alt" name="sections[gallery][images][${newIdx}][alt]" value="Project Photo">
                    <input type="hidden" class="adm-gal-cat" name="sections[gallery][images][${newIdx}][category]" value="">
                    <button type="button" class="adm-gal-del" onclick="deleteGalleryRow(this)" title="Delete Image" style="background: #fbf7f4; border: 1px solid #eddcd0; color: #b43b3b; width: 34px; height: 34px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 15px; font-weight: bold; transition: all 0.2s;">
                        ✕
                    </button>
                `;

                // Attach file to row's file input using DataTransfer
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    const hiddenFileInput = row.querySelector('.adm-gal-file');
                    if (hiddenFileInput) hiddenFileInput.files = dt.files;
                } catch (err) {
                    console.warn('DataTransfer attachment:', err);
                }

                container.appendChild(row);
                renumberGalleryRows();
                initGalleryDragAndDrop();
            };
            reader.readAsDataURL(file);
        });
    }

    // Initialize gallery on load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            initGalleryDragAndDrop();
            renumberGalleryRows();
        });
    } else {
        initGalleryDragAndDrop();
        renumberGalleryRows();
    }

    function applyPredefinedAmenity(selectEl, idx) {
        const card = selectEl.closest('.adm-card');
        const opt = selectEl.options[selectEl.selectedIndex];

        let nameInput = idx !== undefined ? document.getElementById('name_amenity_' + idx) : null;
        if (!nameInput && card) nameInput = card.querySelector('input[name*="[name]"]');

        let iconInput = idx !== undefined ? document.getElementById('input_amenity_' + idx) : null;
        if (!iconInput && card) iconInput = card.querySelector('input[name*="[icon]"]');

        let previewImg = idx !== undefined ? document.getElementById('preview_amenity_' + idx) : null;
        if (!previewImg && card) previewImg = card.querySelector('img');
        const iconWrap = previewImg ? (previewImg.closest('.adm-am-icon-wrap') || previewImg.parentElement) : null;

        if (!opt || !opt.value) {
            if (nameInput) nameInput.value = '';
            if (iconInput) iconInput.value = '';
            if (previewImg) previewImg.src = '';
            if (iconWrap) iconWrap.style.display = 'none';
            return;
        }

        const name = opt.value;
        const icon = opt.getAttribute('data-icon') || '';

        if (nameInput) nameInput.value = name;
        if (iconInput) iconInput.value = icon;

        if (icon) {
            if (previewImg) previewImg.src = icon;
            if (iconWrap) iconWrap.style.display = 'flex';
        } else {
            if (previewImg) previewImg.src = '';
            if (iconWrap) iconWrap.style.display = 'none';
        }
    }

    function selectAmenityMetricOption(itemEl, name, iconUrl) {
        const wrap = itemEl.closest('.adm-metric-input-wrap');
        if (!wrap) return;
        const card = wrap.closest('.adm-repeater-item') || wrap.closest('.adm-card');
        const input = wrap.querySelector('.adm-metric-input');
        const prefixIcon = wrap.querySelector('.adm-metric-prefix-icon');
        const menu = wrap.querySelector('.adm-metric-menu');

        if (input) {
            input.value = name;
            if (typeof updateCardHeading === 'function') updateCardHeading(input);
            if (typeof syncHighlightPriceInput === 'function') syncHighlightPriceInput(card, name);
        }

        const itemIconBox = itemEl.querySelector('.adm-metric-menu-item-icon');
        if (prefixIcon) {
            if (itemIconBox && itemIconBox.innerHTML.trim()) {
                prefixIcon.innerHTML = itemIconBox.innerHTML;
            } else if (iconUrl) {
                const iconSrc = iconUrl.startsWith('http') ? iconUrl : '/' + iconUrl.replace(/^\/+/, '');
                prefixIcon.innerHTML = `<img src="${iconSrc}" style="width:18px;height:18px;object-fit:contain;" alt="">`;
            }
        }

        if (card) {
            const iconInput = card.querySelector('.adm-hl-icon-input') || card.querySelector('input[name*="[icon]"]');
            if (iconInput) {
                iconInput.value = iconUrl;
            }
        }

        if (menu) {
            menu.classList.remove('show');
            menu.classList.remove('dropup');
        }
        wrap.style.zIndex = '';
    }

    function removeAmenityCard(btn) {
        const card = btn.closest('.adm-card');
        if (card) {
            card.remove();
            const grid = document.getElementById('amenities_cards_container');
            const countSpan = document.getElementById('amenitiesCount');
            if (grid && countSpan) {
                countSpan.textContent = grid.children.length;
            }
        }
    }

    function addAmenityCard() {
        const grid = document.getElementById('amenities_cards_container');
        if (!grid) return;
        const newIdx = 'am_' + Date.now();
        const card = document.createElement('div');
        card.className = 'adm-card adm-repeater-item';
        card.id = `amenity_card_${newIdx}`;
        card.style.cssText = 'border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0; padding: 10px 14px; border-radius: 8px; overflow: visible;';

        const menuItemsHtml = buildAmenitiesMenuItemsHtml('selectAmenityMetricOption');

        card.innerHTML = `
            <div style="display: flex; gap: 10px; align-items: center;">
                <div class="adm-metric-input-wrap" style="flex: 1; min-width: 150px;">
                    <div class="adm-metric-input-group">
                        <span class="adm-metric-prefix-icon" title="Amenity Icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="11" fill="#FAF5EB" stroke="#DFCFB2" stroke-width="1.2"/><path d="M7.5 12.5L10.5 15.5L16.5 9.5" stroke="#BFA16A" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <input type="text"
                               name="sections[amenities][items][${newIdx}][name]"
                               value=""
                               class="adm-input adm-metric-input"
                               placeholder="-- Choose Amenity --"
                               onclick="toggleMetricDropdown(this)"
                               oninput="onAmenityMetricInputChange(this)">
                        <button type="button" class="adm-metric-dropdown-btn" onclick="toggleMetricDropdown(this)" title="Choose Amenity">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                    </div>
                    <div class="adm-metric-menu">
                        <div class="adm-metric-menu-header">Select Amenity</div>
                        ${menuItemsHtml}
                    </div>
                </div>
                <input type="hidden" class="adm-hl-icon-input" name="sections[amenities][items][${newIdx}][icon]" id="input_amenity_${newIdx}" value="">
                <button type="button" class="adm-btn-item-delete" onclick="removeAmenityCard(this)" style="padding: 4px 8px; font-size: 11px; flex-shrink: 0;" title="Delete Amenity">
                    ✕
                </button>
            </div>
        `;
        grid.appendChild(card);
        const countSpan = document.getElementById('amenitiesCount');
        if (countSpan) countSpan.textContent = grid.children.length;
    }

    function submitEditForm(event) {
        if (event) event.preventDefault();
        const form = document.getElementById('pageEditForm');
        if (!form) return;

        // Ensure all Summernote instances sync their current HTML to the underlying textarea
        if (window.jQuery) {
            window.jQuery('.adm-summernote, .summernote').each(function() {
                if (window.jQuery(this).data('summernote')) {
                    window.jQuery(this).val(window.jQuery(this).summernote('code'));
                }
            });
        }

        // Strip HTML5 required constraints that block submission from hidden tabs
        form.querySelectorAll('[required]').forEach(el => el.removeAttribute('required'));
        form.setAttribute('novalidate', 'novalidate');

        const btn = document.getElementById('savePageBtn');
        const txt = document.getElementById('saveBtnText');
        if (btn) btn.disabled = true;
        if (txt) txt.textContent = 'Saving Changes...';

        form.submit();
    }

    function addFloorPlanItem() {
        const container = document.getElementById('floor_plans_container');
        if (!container) return;
        const newIdx = container.children.length;
        const card = document.createElement('div');
        card.className = 'adm-card';
        card.id = `floor_plan_card_${newIdx}`;
        card.style.cssText = 'border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0;';
        card.innerHTML = `
            <div class="adm-card-head" style="padding: 10px 16px; background: #fdfcfb;">
                <div style="display: flex; align-items: center; gap: 10px; flex: 1;">
                    <span class="adm-chip" style="font-weight: 700;">#${newIdx + 1}</span>
                    <input type="text" name="sections[floor_plans][items][${newIdx}][title]" value="New Floor Plan Layout" class="adm-input" placeholder="Layout Title" style="font-weight: 700; max-width: 360px;">
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('floor_plan_card_${newIdx}').remove()">
                        ✕ Delete Layout
                    </button>
                </div>
            </div>
            <div class="adm-card-body" style="padding: 16px;">
                <div style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 14px;">
                    <div style="width: 140px; height: 100px; border-radius: 6px; overflow: hidden; background: #f5f2ed; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #d4c7b5;">
                        <img id="preview_floor_${newIdx}" src="/images/placeholder.svg" alt="Floor Plan Preview" style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <div style="flex: 1;">
                        <label class="adm-label" style="font-size: 11px; margin-bottom: 2px;">Blueprint Image URL / Path</label>
                        <input type="text" name="sections[floor_plans][items][${newIdx}][image]" id="input_floor_${newIdx}" value="" class="adm-input" placeholder="/images/nawayef-park-views/asset_48.webp" oninput="document.getElementById('preview_floor_${newIdx}').src = this.value">
                        <label class="adm-label" style="font-size: 11px; margin-top: 8px; margin-bottom: 2px;">Or Upload New Blueprint Image</label>
                        <input type="file" name="section_files[floor_plans][items][${newIdx}][image]" class="adm-input" accept="image/*" onchange="previewUploadedImage(this, 'preview_floor_${newIdx}', 'input_floor_${newIdx}')">
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Layout Description</label>
                    <textarea name="sections[floor_plans][items][${newIdx}][description]" class="adm-textarea adm-summernote" rows="2" placeholder="Description of this apartment/villa floor plan..."></textarea>
                </div>
                <div class="adm-grid-4-col" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;">
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label" style="font-size:11px;">Bedrooms</label>
                        <input type="text" name="sections[floor_plans][items][${newIdx}][bedrooms]" value="1" class="adm-input">
                    </div>
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label" style="font-size:11px;">Bathrooms</label>
                        <input type="text" name="sections[floor_plans][items][${newIdx}][bathrooms]" value="1" class="adm-input">
                    </div>
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label" style="font-size:11px;">Parking Spaces</label>
                        <input type="text" name="sections[floor_plans][items][${newIdx}][parking]" value="1" class="adm-input">
                    </div>
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label" style="font-size:11px;">Total Area (sqft)</label>
                        <input type="text" name="sections[floor_plans][items][${newIdx}][area]" value="1000" class="adm-input">
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
        const count = document.getElementById('floorPlansCount');
        if (count) count.textContent = container.children.length;
    }

    function addOverviewItem() {
        const container = document.getElementById('overview_items_container');
        if (!container) return;
        const newIdx = container.children.length;
        const card = document.createElement('div');
        card.className = 'adm-card';
        card.id = `overview_card_${newIdx}`;
        card.style.cssText = 'border: 1px solid #dcd3c6; background: #fff; margin-bottom: 0;';
        card.innerHTML = `
            <div class="adm-card-head" style="padding: 10px 16px; background: #fdfcfb;">
                <div style="display: flex; align-items: center; gap: 10px; flex: 1;">
                    <span class="adm-chip" style="font-weight: 700;">#${newIdx + 1}</span>
                    <input type="text" name="sections[overview][items][${newIdx}][title]" value="Community Name" class="adm-input" placeholder="Community Name" style="font-weight: 700; max-width: 340px;">
                </div>
                <div class="adm-repeater-actions-head">
                    <button type="button" class="adm-btn-item-delete" onclick="document.getElementById('overview_card_${newIdx}').remove()">
                        ✕ Delete
                    </button>
                </div>
            </div>
            <div class="adm-card-body" style="padding: 14px 16px;">
                <label class="adm-label" style="font-size: 11px; margin-bottom: 4px;">Editorial Narrative / Paragraphs</label>
                <textarea name="sections[overview][items][${newIdx}][description]" class="adm-textarea adm-summernote" rows="4" placeholder="Enter multi-paragraph narrative..."></textarea>
            </div>
        `;
        container.appendChild(card);
        const count = document.getElementById('overviewCount');
    }

    // Status Dropdown Functions
    function toggleStatusDropdown(menuId) {
        const menu = document.getElementById(menuId);
        if (!menu) return;
        const isShown = menu.style.display === 'block';
        document.querySelectorAll('.adm-status-menu').forEach(m => m.style.display = 'none');
        menu.style.display = isShown ? 'none' : 'block';
    }

    function selectFormStatus(statusVal, label, bg, border, color, dotColor, inputId, btnId, labelId, menuId) {
        const hiddenInput = document.getElementById(inputId);
        if (hiddenInput) hiddenInput.value = statusVal;

        const btn = document.getElementById(btnId);
        if (btn) {
            btn.style.background = bg;
            btn.style.borderColor = border;
            btn.style.color = color;
            const dot = btn.querySelector('.status-dot');
            if (dot) dot.style.background = dotColor;
        }

        const lbl = document.getElementById(labelId);
        if (lbl) lbl.textContent = label;

        const menu = document.getElementById(menuId);
        if (menu) menu.style.display = 'none';
    }

    // Close status menus on outside click
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.adm-status-dropdown-wrap')) {
            document.querySelectorAll('.adm-status-menu').forEach(m => m.style.display = 'none');
        }
    });

    /* ==========================================================================
       DRAG & DROP CARD BADGES / ATTRIBUTES MANAGER FOR GENERAL SETTINGS
       ========================================================================== */
    function previewCardImg(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('card_preview_img');
                if (img) img.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    const ALL_CARD_ATTRIBUTES = {!! json_encode($isPlotEdit ? ['FOR SALE', 'Plot'] : ['New', 'Offer', 'Off plan', 'Ready']) !!};
    const ATTR_STYLES = {
        'FOR SALE': { bg: '#faf6f0', border: 'rgba(191,161,106,0.3)', text: '#BFA16A', activeBg: '#BFA16A' },
        'Plot':     { bg: '#f1f5f9', border: '#cbd5e1', text: '#334155', activeBg: '#BFA16A' },
        'New':      { bg: '#faf6f0', border: 'rgba(191,161,106,0.3)', text: '#BFA16A', activeBg: '#BFA16A' },
        'Offer':    { bg: '#fffbeb', border: '#fde68a', text: '#92400e', activeBg: '#d97706' },
        'Off plan': { bg: '#f1f5f9', border: '#cbd5e1', text: '#334155', activeBg: '#BFA16A' },
        'Ready':    { bg: '#faf6f0', border: 'rgba(191,161,106,0.3)', text: '#BFA16A', activeBg: '#BFA16A' }
    };

    function addCustomPlotBadge() {
        const inp = document.getElementById('customPlotBadgeInput');
        if (!inp || !window.pageBadgeManager) return;
        const val = (inp.value || '').trim();
        if (!val) return;
        if (!ALL_CARD_ATTRIBUTES.includes(val)) {
            ALL_CARD_ATTRIBUTES.push(val);
        }
        window.pageBadgeManager.add(val);
        inp.value = '';
    }

    class BadgeManager {
        constructor(prefix, initialSelected = []) {
            this.prefix = prefix;
            this.selectedBox = document.getElementById(prefix + '_selected_badges');
            this.availableBox = document.getElementById(prefix + '_available_badges');
            this.hiddenInput = document.getElementById(prefix + '_badges_input');
            this.selected = Array.isArray(initialSelected) ? [...initialSelected] : [];
            this.render();
        }

        setSelected(items) {
            this.selected = Array.isArray(items) ? [...items] : [];
            this.render();
        }

        add(attr) {
            if (!this.selected.includes(attr)) {
                this.selected.push(attr);
                this.render();
            }
        }

        remove(attr) {
            this.selected = this.selected.filter(x => x !== attr);
            this.render();
        }

        render() {
            if (this.hiddenInput) {
                this.hiddenInput.value = JSON.stringify(this.selected);
            }

            if (this.selectedBox) {
                this.selectedBox.innerHTML = '';
                if (this.selected.length === 0) {
                    this.selectedBox.innerHTML = `
                        <span class="badge-empty-hint" style="color: #94a3b8; font-size: 12.5px; font-style: italic; pointer-events: none; user-select: none;">
                            Drag attributes here from Box 2 below (or click them) to display on this card
                        </span>
                    `;
                } else {
                    this.selected.forEach(attr => {
                        const style = ATTR_STYLES[attr] || { bg: '#f1f5f9', border: '#cbd5e1', text: '#334155', activeBg: '#BFA16A' };
                        const pill = document.createElement('div');
                        pill.className = 'badge-drag-pill badge-pill-selected';
                        pill.draggable = true;
                        pill.dataset.attr = attr;
                        pill.style.cssText = `
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            background: ${style.activeBg};
                            color: #ffffff;
                            font-size: 12px;
                            font-weight: 700;
                            padding: 6px 12px;
                            border-radius: 999px;
                            cursor: grab;
                            user-select: none;
                            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
                            transition: transform 0.15s ease;
                        `;
                        pill.innerHTML = `
                            <span style="display:inline-flex; align-items:center; opacity:0.8;">::</span>
                            <span>${attr}</span>
                            <span style="display:inline-flex; align-items:center; justify-content:center; width:16px; height:16px; border-radius:50%; background:rgba(255,255,255,0.25); cursor:pointer; font-size:11px; margin-left:2px;" title="Remove attribute" onclick="event.stopPropagation(); window.pageBadgeManager?.remove('${attr}')">&times;</span>
                        `;
                        pill.addEventListener('dragstart', (e) => handleBadgeDragStart(e, attr, 'selected'));
                        pill.addEventListener('dragend', handleBadgeDragEnd);
                        this.selectedBox.appendChild(pill);
                    });
                }
            }

            if (this.availableBox) {
                this.availableBox.innerHTML = '';
                const available = ALL_CARD_ATTRIBUTES.filter(x => !this.selected.includes(x));
                if (available.length === 0) {
                    this.availableBox.innerHTML = `
                        <span style="color: #94a3b8; font-size: 12px; font-style: italic;">
                            All attributes assigned to this card! Drag any back from Box 1 to remove.
                        </span>
                    `;
                } else {
                    available.forEach(attr => {
                        const style = ATTR_STYLES[attr] || { bg: '#f1f5f9', border: '#cbd5e1', text: '#334155' };
                        const pill = document.createElement('div');
                        pill.className = 'badge-drag-pill badge-pill-available';
                        pill.draggable = true;
                        pill.dataset.attr = attr;
                        pill.style.cssText = `
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            background: ${style.bg};
                            border: 1px dashed ${style.border};
                            color: ${style.text};
                            font-size: 12px;
                            font-weight: 700;
                            padding: 6px 14px;
                            border-radius: 999px;
                            cursor: grab;
                            user-select: none;
                            transition: all 0.15s ease;
                        `;
                        pill.innerHTML = `
                            <span style="display:inline-flex; align-items:center; opacity:0.6;">::</span>
                            <span>${attr}</span>
                            <span style="font-size:13px; font-weight:800; opacity:0.75; margin-left:2px;">+</span>
                        `;
                        pill.title = 'Click or drag into Box 1';
                        pill.addEventListener('click', () => this.add(attr));
                        pill.addEventListener('dragstart', (e) => handleBadgeDragStart(e, attr, 'available'));
                        pill.addEventListener('dragend', handleBadgeDragEnd);
                        this.availableBox.appendChild(pill);
                    });
                }
            }
        }
    }

    let draggedBadgeAttr = null;
    let draggedBadgeSource = null;

    function handleBadgeDragStart(e, attr, source) {
        draggedBadgeAttr = attr;
        draggedBadgeSource = source;
        e.dataTransfer.setData('text/plain', attr);
        e.dataTransfer.effectAllowed = 'move';
        e.target.style.opacity = '0.4';
    }

    function handleBadgeDragEnd(e) {
        e.target.style.opacity = '1';
        document.querySelectorAll('.badge-drag-box').forEach(b => {
            b.style.borderColor = '';
            b.style.background = '';
        });
    }

    function handleBadgeDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        const box = e.currentTarget;
        box.style.borderColor = '#10b981';
        box.style.background = '#f0fdf4';
    }

    function handleBadgeDragLeave(e) {
        const box = e.currentTarget;
        box.style.borderColor = '';
        box.style.background = '';
    }

    function handleBadgeDrop(e, prefix, targetBox) {
        e.preventDefault();
        const box = e.currentTarget;
        box.style.borderColor = '';
        box.style.background = '';

        const attr = draggedBadgeAttr || e.dataTransfer.getData('text/plain');
        if (!attr) return;

        const manager = window.pageBadgeManager;
        if (!manager) return;

        if (targetBox === 'selected') {
            manager.add(attr);
        } else if (targetBox === 'available') {
            manager.remove(attr);
        }

        draggedBadgeAttr = null;
        draggedBadgeSource = null;
    }

    // Dual Box Property Cards Drag & Drop Logic for Pages
    let draggedDualCard = null;

    function dragCardStart(e) {
        draggedDualCard = e.currentTarget;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', e.currentTarget.getAttribute('data-id'));
        setTimeout(() => { if (draggedDualCard) draggedDualCard.style.opacity = '0.4'; }, 0);
    }

    function dragCardEnd(e) {
        if (e.currentTarget) {
            e.currentTarget.style.opacity = '1';
        }
        draggedDualCard = null;
    }

    function allowDropCard(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
    }

    function dropCardToSelected(e) {
        e.preventDefault();
        const card = draggedDualCard;
        if (!card) return;

        const box2 = document.getElementById('box2_selectedCards');
        if (!box2) return;

        const targetCard = e.target.closest('.dual-project-card');
        if (targetCard && targetCard.parentNode === box2 && targetCard !== card) {
            box2.insertBefore(card, targetCard);
        } else {
            box2.appendChild(card);
        }

        const id = card.getAttribute('data-id');
        setCardToSelectedStyle(card, id);
        updateDualBoxState();
    }

    function dropCardToAvailable(e) {
        e.preventDefault();
        const card = draggedDualCard;
        if (!card) return;

        const box1 = document.getElementById('box1_availableCards');
        if (!box1) return;

        box1.appendChild(card);
        const id = card.getAttribute('data-id');
        setCardToAvailableStyle(card, id);
        updateDualBoxState();
    }

    function moveCardToSelected(id) {
        const card = document.getElementById('proj_card_' + id);
        const box2 = document.getElementById('box2_selectedCards');
        if (!card || !box2) return;

        box2.appendChild(card);
        setCardToSelectedStyle(card, id);
        updateDualBoxState();
    }

    function moveCardToAvailable(id) {
        const card = document.getElementById('proj_card_' + id);
        const box1 = document.getElementById('box1_availableCards');
        if (!card || !box1) return;

        box1.appendChild(card);
        setCardToAvailableStyle(card, id);
        updateDualBoxState();
    }

    function clearAllSelectedCards() {
        const box1 = document.getElementById('box1_availableCards');
        const box2 = document.getElementById('box2_selectedCards');
        if (!box1 || !box2) return;

        const cards = Array.from(box2.querySelectorAll('.dual-project-card'));
        cards.forEach(card => {
            box1.appendChild(card);
            const id = card.getAttribute('data-id');
            setCardToAvailableStyle(card, id);
        });
        updateDualBoxState();
    }

    function selectAllProjects() {
        const box1 = document.getElementById('box1_availableCards');
        const box2 = document.getElementById('box2_selectedCards');
        if (!box1 || !box2) return;

        const cards = Array.from(box1.querySelectorAll('.dual-project-card'));
        cards.forEach(card => {
            box2.appendChild(card);
            const id = card.getAttribute('data-id');
            setCardToSelectedStyle(card, id);
        });
        updateDualBoxState();
    }

    function setCardToSelectedStyle(card, id) {
        card.style.background = '#f0fdf4';
        card.style.borderColor = '#86efac';
        const actionBtn = card.querySelector('button');
        if (actionBtn) {
            actionBtn.setAttribute('onclick', `moveCardToAvailable(${id})`);
            actionBtn.setAttribute('title', 'Remove from page');
            actionBtn.style.background = '#fef2f2';
            actionBtn.style.borderColor = '#fecaca';
            actionBtn.style.color = '#dc2626';
            actionBtn.innerHTML = '✕ Remove';
        }
    }

    function setCardToAvailableStyle(card, id) {
        card.style.background = '#ffffff';
        card.style.borderColor = '#e2e8f0';
        const actionBtn = card.querySelector('button');
        if (actionBtn) {
            actionBtn.setAttribute('onclick', `moveCardToSelected(${id})`);
            actionBtn.setAttribute('title', 'Add to page');
            actionBtn.style.background = '#f0fdf4';
            actionBtn.style.borderColor = '#bbf7d0';
            actionBtn.style.color = '#15803d';
            actionBtn.innerHTML = '+ Add';
        }
    }

    function updateDualBoxState() {
        const box1 = document.getElementById('box1_availableCards');
        const box2 = document.getElementById('box2_selectedCards');
        const availCountSpan = document.getElementById('availableCount');
        const selCountSpan = document.getElementById('selectedCount');
        const emptyState = document.getElementById('selectedCardsEmptyState');
        const selInputsContainer = document.getElementById('selectedCardsInputsContainer');
        const unselInputsContainer = document.getElementById('unselectedCardsInputsContainer');

        if (!box1 || !box2) return;

        const availCards = box1.querySelectorAll('.dual-project-card');
        const selCards = box2.querySelectorAll('.dual-project-card');

        if (availCountSpan) availCountSpan.textContent = availCards.length;
        if (selCountSpan) selCountSpan.textContent = selCards.length;

        if (emptyState) {
            emptyState.style.display = selCards.length === 0 ? 'block' : 'none';
        }

        if (selInputsContainer) {
            selInputsContainer.innerHTML = '<input type="hidden" name="dual_boxes_submitted" value="1">';
            selCards.forEach(card => {
                const id = card.getAttribute('data-id');
                if (id) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'selected_project_ids[]';
                    input.value = id;
                    selInputsContainer.appendChild(input);

                    const secInput = document.createElement('input');
                    secInput.type = 'hidden';
                    secInput.name = 'sections[communities][selected_ids][]';
                    secInput.value = id;
                    selInputsContainer.appendChild(secInput);
                }
            });
        }

        if (unselInputsContainer) {
            unselInputsContainer.innerHTML = '';
            availCards.forEach(card => {
                const id = card.getAttribute('data-id');
                if (id) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'unselected_project_ids[]';
                    input.value = id;
                    unselInputsContainer.appendChild(input);

                    const secInput = document.createElement('input');
                    secInput.type = 'hidden';
                    secInput.name = 'sections[communities][unselected_ids][]';
                    secInput.value = id;
                    unselInputsContainer.appendChild(secInput);
                }
            });
        }
    }

    /* ========================================================================= */
    /* SECTION LAYOUT & COMPONENT MANAGER (IMAGE 1 & 2 IMPLEMENTATION)           */
    /* ========================================================================= */
    const SECTION_CATALOG = {
        'hero': {
            key: 'hero',
            name: 'Hero Banner & Form',
            badge: 'TOP BANNER',
            image: '{{ asset("hero.png") }}',
            desc: 'Header banner with headline, subtitle, badge, photo & lead capture form.'
        },
        'highlights': {
            key: 'highlights',
            name: '{{ $isListingEdit ? "Listing Highlights" : "Project Highlights" }}',
            badge: 'KEY FACTS GRID',
            image: '{{ asset("project_hightlights.png") }}',
            desc: '6 key highlight cards (Developer, Price, Handover, Type, Ownership, Payment Plan).'
        },
        'about': {
            key: 'about',
            name: '{{ $isProjectEdit ? "Short Content" : "About Community" }}',
            badge: 'EDITORIAL & VIDEO',
            image: '{{ asset("about_community.png") }}',
            desc: 'Editorial story narrative, community overview paragraphs & video player showcase.'
        },
        'amenities': {
            key: 'amenities',
            name: 'Amenities & Facilities',
            badge: 'AMENITIES CHECKLIST',
            image: '{{ asset("amenities.png") }}',
            desc: 'Features and amenities checklist with green checkmark or custom icons, title, and lifestyle subtitle.'
        },
        'payment_plan': {
            key: 'payment_plan',
            name: 'Payment Plan',
            badge: 'PAYMENT SCHEDULE',
            image: '{{ asset("payment_plan.png") }}',
            desc: 'Payment breakdown bar, milestone cards, and high-resolution payment plan sheets gallery with lightbox.'
        },
        'floor_plan': {
            key: 'floor_plan',
            name: 'Floor Plan',
            badge: 'FLOOR PLANS',
            image: '{{ asset("card.png") }}',
            desc: 'Interactive floor plan layouts, unit breakdown & lightbox viewer.'
        },
        'floor_plans': {
            key: 'floor_plans',
            name: 'Floor Plans',
            badge: 'FLOOR PLANS',
            image: '{{ asset("card.png") }}',
            desc: 'Interactive floor plan layouts, unit breakdown & lightbox viewer.'
        },
        'content': {
            key: 'content',
            name: 'Content',
            badge: 'ARTICLE & BOOKING',
            image: '{{ asset("article_booking.png") }}',
            desc: 'Intro text area, "Read More" button, Summernote editor & side appointment form.'
        },
        'gallery': {
            key: 'gallery',
            name: 'Project Gallery',
            badge: 'PHOTO SHOWCASE',
            image: '{{ asset("card.png") }}',
            desc: 'Interactive photo grid showcasing exterior, interior & master development photos.'
        },
        'master_plan': {
            key: 'master_plan',
            name: 'Master Plan',
            badge: 'MASTER LAYOUT',
            image: '{{ asset("card.png") }}',
            desc: 'Master community layout plan diagram with title and high-resolution photo.'
        },
        'location': {
            key: 'location',
            name: 'Location & Connectivity',
            badge: 'CONNECTIVITY',
            image: '{{ asset("card.png") }}',
            desc: 'Nearby landmarks, driving times accordion and interactive location map.'
        },
        'communities': {
            key: 'communities',
            name: 'Community / Project Cards',
            badge: 'PROJECT CARDS',
            image: '{{ asset("card.png") }}',
            desc: 'Dynamic project cards grid with page attachment dropdown, price, delivery & "Add to Card" button.'
        },
        'faq': {
            key: 'faq',
            name: 'FAQ Accordion',
            badge: 'FAQ ACCORDION',
            image: '{{ asset("FAQ.png") }}',
            desc: 'Interactive questions & answers accordion with section title, description & add/delete FAQ items.'
        },
        'contact': {
            key: 'contact',
            name: 'Contact & Booking CTA',
            badge: 'CONTACT & CALLBACK',
            image: '{{ asset("contact_section.png") }}',
            desc: 'Lead capture and call back inquiry form with customizable titles, full phone country selector & instant submission.'
        }
    };

    let currentSelectedSectionKeys = {!! $selectedSectionKeysJson !!} || [];
    let draggedCompKey = null;

    function handleCompDragStart(e, key) {
        draggedCompKey = key;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', key);
        e.currentTarget.style.opacity = '0.35';
    }

    function handleCompDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
    }

    function handleCompDrop(e, targetKey) {
        e.preventDefault();
        if (!draggedCompKey || draggedCompKey === targetKey) return;

        const fromIdx = currentSelectedSectionKeys.indexOf(draggedCompKey);
        const toIdx = currentSelectedSectionKeys.indexOf(targetKey);

        if (fromIdx !== -1 && toIdx !== -1) {
            currentSelectedSectionKeys.splice(fromIdx, 1);
            currentSelectedSectionKeys.splice(toIdx, 0, draggedCompKey);
            syncPageSectionLayout(true);
        }
    }

    function handleCompDragEnd(e) {
        if (e.currentTarget) e.currentTarget.style.opacity = '1';
        draggedCompKey = null;
    }

    function toggleComponentDropdown(e) {
        if (e) e.stopPropagation();
        const dropdown = document.getElementById('componentsDropdownMenu');
        const chevron = document.getElementById('compDropdownChevron');
        if (!dropdown) return;

        const isOpen = dropdown.style.display === 'block';
        dropdown.style.display = isOpen ? 'none' : 'block';
        if (chevron) {
            chevron.style.transform = isOpen ? 'none' : 'rotate(180deg)';
        }
        if (!isOpen) {
            setTimeout(() => {
                dropdown.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 60);
        }
    }

    function addSectionComponent(key) {
        if (!currentSelectedSectionKeys.includes(key)) {
            currentSelectedSectionKeys.push(key);
            syncPageSectionLayout(true);
        }
    }

    function removeSectionComponent(key) {
        const idx = currentSelectedSectionKeys.indexOf(key);
        if (idx !== -1) {
            currentSelectedSectionKeys.splice(idx, 1);
            syncPageSectionLayout(true);
        }
    }

    function clearAllSelectedSections() {
        if (confirm('Are you sure you want to remove all components from this page layout?')) {
            currentSelectedSectionKeys = [];
            syncPageSectionLayout(true);
        }
    }

    function renderComponentDropdownItems() {
        const dropdown = document.getElementById('componentsDropdownMenu');
        if (!dropdown) return;
        dropdown.innerHTML = '';

        Object.keys(SECTION_CATALOG).forEach(key => {
            @if($isGuideEdit)
            if (key === 'about') return;
            @endif
            const info = SECTION_CATALOG[key];
            const isSelected = currentSelectedSectionKeys.includes(key);

            const row = document.createElement('div');
            row.style.cssText = 'display:flex; align-items:center; gap:12px; padding:10px 14px; border-radius:6px; cursor:pointer; transition:background 0.15s ease; border-bottom:1px solid #f8fafc;' + (isSelected ? ' background:#f0fdf4;' : '');
            row.innerHTML = `
                <img src="${info.image}" alt="" style="width:65px; height:42px; object-fit:cover; border-radius:5px; border:1px solid #cbd5e1; flex-shrink:0;">
                <div style="flex:1; min-width:0;">
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2px;">
                        <strong style="font-size:13.5px; color:#1e293b;">${info.name}</strong>
                        <span style="font-size:10px; font-weight:700; color:#475569; background:#f1f5f9; padding:2px 6px; border-radius:4px; text-transform:uppercase;">${info.badge}</span>
                    </div>
                    <div style="font-size:11.5px; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${info.desc}</div>
                </div>
                <div style="flex-shrink:0; margin-left:8px;">
                    ${isSelected 
                        ? '<span style="color:#BFA16A; font-weight:700; font-size:12px; display:inline-flex; align-items:center; gap:3px;">✓ Selected</span>' 
                        : '<span style="border:1px solid #bbf7d0; background:#f0fdf4; color:#15803d; font-size:11.5px; font-weight:700; padding:4px 10px; border-radius:6px; display:inline-block;">+ Add</span>'
                    }
                </div>
            `;

            row.addEventListener('mouseenter', () => {
                row.style.background = '#e0edff';
            });
            row.addEventListener('mouseleave', () => {
                row.style.background = isSelected ? '#f0fdf4' : '';
            });

            row.addEventListener('click', (e) => {
                e.stopPropagation();
                if (isSelected) {
                    removeSectionComponent(key);
                } else {
                    addSectionComponent(key);
                }
            });

            dropdown.appendChild(row);
        });
    }

    function syncPageSectionLayout(shouldPersist = false) {
        // 1. Render Upper Cards Row
        const cardsRow = document.getElementById('compSelectedCardsRow');
        const emptyNotice = document.getElementById('compSelectedCardsEmptyNotice');
        const countBadge = document.getElementById('activeSectionsCountBadge');

        if (cardsRow) {
            cardsRow.innerHTML = '';
            if (currentSelectedSectionKeys.length === 0) {
                if (emptyNotice) emptyNotice.style.display = 'block';
            } else {
                if (emptyNotice) emptyNotice.style.display = 'none';
                currentSelectedSectionKeys.forEach((key, idx) => {
                    const info = SECTION_CATALOG[key] || {
                        name: key.replace(/_/g, ' ').toUpperCase(),
                        badge: 'SECTION',
                        image: '{{ asset("hero.png") }}'
                    };

                    const card = document.createElement('div');
                    card.setAttribute('draggable', 'true');
                    card.setAttribute('data-key', key);
                    card.style.cssText = 'display:flex; align-items:center; gap:10px; background:#ffffff; border:1.5px solid #cbd5e1; border-radius:8px; padding:6px 12px; cursor:grab; user-select:none; box-shadow:0 1px 3px rgba(0,0,0,0.04); transition:all 0.18s ease;';
                    card.innerHTML = `
                        <span style="font-size:11px; font-weight:700; color:#BFA16A; background:#faf6f0; border:1px solid rgba(191,161,106,0.3); padding:2px 6px; border-radius:4px;">#${idx + 1}</span>
                        <img src="${info.image}" alt="" style="width:48px; height:34px; object-fit:cover; border-radius:5px; border:1px solid #cbd5e1; flex-shrink:0;">
                        <div style="cursor:pointer;" onclick="switchTab('${key}')" title="Click to open editor for this section">
                            <strong style="font-size:13px; color:#1e293b; display:block;">${info.name}</strong>
                            <span style="font-size:10.5px; color:#64748b; font-weight:600;">${info.badge} &bull; Click to edit &rarr;</span>
                        </div>
                        <span style="color:#94a3b8; font-size:14px; margin-left:6px; cursor:grab;" title="Drag with mouse to reorder">⠿</span>
                        <button type="button" onclick="event.stopPropagation(); removeSectionComponent('${key}')" title="Remove section"
                                style="border:none; background:#fee2e2; color:#b91c1c; border-radius:50%; width:20px; height:20px; font-size:11px; font-weight:700; display:flex; align-items:center; justify-content:center; cursor:pointer; margin-left:4px; padding:0; line-height:1;">
                            ✕
                        </button>
                    `;

                    card.addEventListener('dragstart', (e) => handleCompDragStart(e, key));
                    card.addEventListener('dragover', (e) => handleCompDragOver(e));
                    card.addEventListener('drop', (e) => handleCompDrop(e, key));
                    card.addEventListener('dragend', (e) => handleCompDragEnd(e));

                    cardsRow.appendChild(card);
                });
            }
        }

        if (countBadge) {
            countBadge.textContent = `${currentSelectedSectionKeys.length} Active`;
        }

        // 2. Render Select Components Chips
        const chipsContainer = document.getElementById('componentChipsContainer');
        if (chipsContainer) {
            chipsContainer.innerHTML = '';
            if (currentSelectedSectionKeys.length === 0) {
                chipsContainer.innerHTML = '<span style="font-size:13px; color:#94a3b8;">Select components from dropdown...</span>';
            } else {
                currentSelectedSectionKeys.forEach(key => {
                    const info = SECTION_CATALOG[key] || {
                        name: key.replace(/_/g, ' ').toUpperCase(),
                        image: '{{ asset("hero.png") }}'
                    };
                    const chip = document.createElement('div');
                    chip.style.cssText = 'display:inline-flex; align-items:center; gap:6px; background:#f1f5f9; border:1px solid #e2e8f0; border-radius:5px; padding:4px 8px; font-size:12.5px; font-weight:600; color:#1e293b; user-select:none;';
                    chip.innerHTML = `
                        <img src="${info.image}" alt="" style="width:24px; height:18px; object-fit:cover; border-radius:3px; border:1px solid #cbd5e1;">
                        <span>${info.name}</span>
                        <span onclick="event.stopPropagation(); removeSectionComponent('${key}')" style="cursor:pointer; color:#94a3b8; font-weight:700; margin-left:2px; font-size:12px;" title="Remove">&times;</span>
                    `;
                    chipsContainer.appendChild(chip);
                });
            }
        }

        // 3. Refresh Dropdown Items
        renderComponentDropdownItems();

        // 4. Synchronize Left Sidebar Navigation Tabs
        const sidebarTabsContainer = document.getElementById('draggableTabsContainer');
        if (sidebarTabsContainer) {
            // First: for all selected keys, show them and append them in the exact selected sequence
            currentSelectedSectionKeys.forEach(key => {
                const btn = sidebarTabsContainer.querySelector(`[data-section-key="${key}"]`);
                if (btn) {
                    btn.classList.remove('is-hidden');
                    btn.style.setProperty('display', 'flex', 'important');
                    sidebarTabsContainer.appendChild(btn);
                }
            });

            // Second: for any keys NOT selected, hide them and move them to the end
            sidebarTabsContainer.querySelectorAll('.adm-tab-draggable').forEach(btn => {
                const key = btn.getAttribute('data-section-key');
                if (!currentSelectedSectionKeys.includes(key)) {
                    btn.classList.add('is-hidden');
                    btn.style.setProperty('display', 'none', 'important');
                    sidebarTabsContainer.appendChild(btn);
                }
            });
        }

        // If active tab was an unselected section, switch back to general
        const activeTabInput = document.getElementById('activeTabInput');
        if (activeTabInput && !['general', 'seo'].includes(activeTabInput.value)) {
            if (!currentSelectedSectionKeys.includes(activeTabInput.value)) {
                switchTab('general');
            }
        }

        // 5. Update Hidden Inputs in Form
        const inputsContainer = document.getElementById('sectionOrderInputs');
        if (inputsContainer) {
            inputsContainer.innerHTML = '';
            currentSelectedSectionKeys.forEach(key => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'section_order[]';
                inp.value = key;
                inputsContainer.appendChild(inp);
            });
        }

        // 6. Save via AJAX if requested
        if (shouldPersist) {
            persistSectionOrderAjax(currentSelectedSectionKeys);
        }
    }

    function persistSectionOrderAjax(orderedKeys) {
        @if(!$isProjectEdit)
        const csrfToken = document.querySelector('input[name="_token"]')?.value;
        const reorderUrl = "{{ $page->exists ? route('admin.pages.reorder-sections', $page) : '' }}";
        if (!reorderUrl || !csrfToken) return;

        fetch(reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ order: orderedKeys })
        })
        .then(res => res.json())
        .then(data => {
            const toast = document.getElementById('tabReorderToast');
            if (toast) {
                toast.style.display = 'inline-flex';
                setTimeout(() => { toast.style.display = 'none'; }, 1800);
            }
        })
        .catch(err => console.error('Error syncing section order:', err));
        @endif
    }

    /* ========================================================================= */
    /* PLOT CARDS DUAL-BOX DRAG & DROP PICKER                                    */
    /* ========================================================================= */
    let draggedPlotCardId = null;

    function plotDragCardStart(e) {
        draggedPlotCardId = e.currentTarget.id;
        e.dataTransfer.setData('text/plain', draggedPlotCardId);
        e.currentTarget.style.opacity = '0.5';
    }

    function plotDragCardEnd(e) {
        e.currentTarget.style.opacity = '1';
        draggedPlotCardId = null;
    }

    function plotAllowDropCard(e) {
        e.preventDefault();
    }

    function plotDropCardToSelected(e) {
        e.preventDefault();
        const cardId = e.dataTransfer.getData('text/plain') || draggedPlotCardId;
        const card = cardId ? document.getElementById(cardId) : null;
        const box2 = document.getElementById('box2_plotSelectedCards');
        if (!card || !box2 || !card.classList.contains('dual-plot-card')) return;
        box2.appendChild(card);
        plotSetCardToSelectedStyle(card, card.getAttribute('data-id'));
        plotUpdateDualBoxState();
    }

    function plotDropCardToAvailable(e) {
        e.preventDefault();
        const cardId = e.dataTransfer.getData('text/plain') || draggedPlotCardId;
        const card = cardId ? document.getElementById(cardId) : null;
        const box1 = document.getElementById('box1_plotAvailableCards');
        if (!card || !box1 || !card.classList.contains('dual-plot-card')) return;
        box1.appendChild(card);
        plotSetCardToAvailableStyle(card, card.getAttribute('data-id'));
        plotUpdateDualBoxState();
    }

    function plotMoveCardToSelected(id) {
        const card = document.getElementById('plot_dual_card_' + id);
        const box2 = document.getElementById('box2_plotSelectedCards');
        if (!card || !box2) return;
        box2.appendChild(card);
        plotSetCardToSelectedStyle(card, id);
        plotUpdateDualBoxState();
    }

    function plotMoveCardToAvailable(id) {
        const card = document.getElementById('plot_dual_card_' + id);
        const box1 = document.getElementById('box1_plotAvailableCards');
        if (!card || !box1) return;
        box1.appendChild(card);
        plotSetCardToAvailableStyle(card, id);
        plotUpdateDualBoxState();
    }

    function plotClearAllSelectedCards() {
        const box1 = document.getElementById('box1_plotAvailableCards');
        const box2 = document.getElementById('box2_plotSelectedCards');
        if (!box1 || !box2) return;
        Array.from(box2.querySelectorAll('.dual-plot-card')).forEach(card => {
            box1.appendChild(card);
            plotSetCardToAvailableStyle(card, card.getAttribute('data-id'));
        });
        plotUpdateDualBoxState();
    }

    function plotSelectAllCards() {
        const box1 = document.getElementById('box1_plotAvailableCards');
        const box2 = document.getElementById('box2_plotSelectedCards');
        if (!box1 || !box2) return;
        Array.from(box1.querySelectorAll('.dual-plot-card')).forEach(card => {
            box2.appendChild(card);
            plotSetCardToSelectedStyle(card, card.getAttribute('data-id'));
        });
        plotUpdateDualBoxState();
    }

    function plotSetCardToSelectedStyle(card, id) {
        card.style.background = '#f0fdf4';
        card.style.borderColor = '#86efac';
        const btn = card.querySelector('button');
        if (btn) {
            btn.setAttribute('onclick', `plotMoveCardToAvailable(${id})`);
            btn.setAttribute('title', 'Remove from page');
            btn.style.background = '#fef2f2';
            btn.style.borderColor = '#fecaca';
            btn.style.color = '#dc2626';
            btn.innerHTML = '✕ Remove';
        }
    }

    function plotSetCardToAvailableStyle(card, id) {
        card.style.background = '#ffffff';
        card.style.borderColor = '#e2e8f0';
        const btn = card.querySelector('button');
        if (btn) {
            btn.setAttribute('onclick', `plotMoveCardToSelected(${id})`);
            btn.setAttribute('title', 'Add to page');
            btn.style.background = '#f0fdf4';
            btn.style.borderColor = '#bbf7d0';
            btn.style.color = '#15803d';
            btn.innerHTML = '+ Add';
        }
    }

    function plotUpdateDualBoxState() {
        const box1 = document.getElementById('box1_plotAvailableCards');
        const box2 = document.getElementById('box2_plotSelectedCards');
        if (!box1 || !box2) return;

        const availCards = box1.querySelectorAll('.dual-plot-card');
        const selCards   = box2.querySelectorAll('.dual-plot-card');

        const availSpan = document.getElementById('plotAvailableCount');
        const selSpan   = document.getElementById('plotSelectedCount');
        const emptyState = document.getElementById('plotSelectedCardsEmptyState');
        const selInputs  = document.getElementById('plotSelectedCardsInputsContainer');
        const unselInputs = document.getElementById('plotUnselectedCardsInputsContainer');

        if (availSpan) availSpan.textContent = availCards.length;
        if (selSpan) selSpan.textContent = selCards.length;
        if (emptyState) emptyState.style.display = selCards.length === 0 ? 'block' : 'none';

        if (selInputs) {
            selInputs.innerHTML = '<input type="hidden" name="plot_dual_boxes_submitted" value="1"><input type="hidden" name="sections[plot_cards][dual_boxes_submitted]" value="1">';
            selCards.forEach(card => {
                const id = card.getAttribute('data-id');
                if (id) {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = 'sections[plot_cards][selected_ids][]';
                    inp.value = id;
                    selInputs.appendChild(inp);
                }
            });
        }

        if (unselInputs) {
            unselInputs.innerHTML = '';
            availCards.forEach(card => {
                const id = card.getAttribute('data-id');
                if (id) {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = 'sections[plot_cards][unselected_ids][]';
                    inp.value = id;
                    unselInputs.appendChild(inp);
                }
            });
        }
    }

    /* ========================================================================= */
    /* LISTING CARDS DUAL-BOX DRAG & DROP PICKER                                 */
    /* ========================================================================= */
    let draggedListingCardId = null;

    function listingDragCardStart(e) {
        draggedListingCardId = e.currentTarget.id;
        e.dataTransfer.setData('text/plain', draggedListingCardId);
        e.currentTarget.style.opacity = '0.5';
    }

    function listingDragCardEnd(e) {
        e.currentTarget.style.opacity = '1';
        draggedListingCardId = null;
    }

    function listingAllowDropCard(e) {
        e.preventDefault();
    }

    function listingDropCardToSelected(e) {
        e.preventDefault();
        const cardId = e.dataTransfer.getData('text/plain') || draggedListingCardId;
        const card = cardId ? document.getElementById(cardId) : null;
        const box2 = document.getElementById('box2_listingSelectedCards');
        if (!card || !box2 || !card.classList.contains('dual-listing-card')) return;
        box2.appendChild(card);
        listingSetCardToSelectedStyle(card, card.getAttribute('data-id'));
        listingUpdateDualBoxState();
    }

    function listingDropCardToAvailable(e) {
        e.preventDefault();
        const cardId = e.dataTransfer.getData('text/plain') || draggedListingCardId;
        const card = cardId ? document.getElementById(cardId) : null;
        const box1 = document.getElementById('box1_listingAvailableCards');
        if (!card || !box1 || !card.classList.contains('dual-listing-card')) return;
        box1.appendChild(card);
        listingSetCardToAvailableStyle(card, card.getAttribute('data-id'));
        listingUpdateDualBoxState();
    }

    function listingMoveCardToSelected(id) {
        const card = document.getElementById('listing_dual_card_' + id);
        const box2 = document.getElementById('box2_listingSelectedCards');
        if (!card || !box2) return;
        box2.appendChild(card);
        listingSetCardToSelectedStyle(card, id);
        listingUpdateDualBoxState();
    }

    function listingMoveCardToAvailable(id) {
        const card = document.getElementById('listing_dual_card_' + id);
        const box1 = document.getElementById('box1_listingAvailableCards');
        if (!card || !box1) return;
        box1.appendChild(card);
        listingSetCardToAvailableStyle(card, id);
        listingUpdateDualBoxState();
    }

    function listingClearAllSelectedCards() {
        const box1 = document.getElementById('box1_listingAvailableCards');
        const box2 = document.getElementById('box2_listingSelectedCards');
        if (!box1 || !box2) return;
        Array.from(box2.querySelectorAll('.dual-listing-card')).forEach(card => {
            box1.appendChild(card);
            listingSetCardToAvailableStyle(card, card.getAttribute('data-id'));
        });
        listingUpdateDualBoxState();
    }

    function listingSelectAllCards() {
        const box1 = document.getElementById('box1_listingAvailableCards');
        const box2 = document.getElementById('box2_listingSelectedCards');
        if (!box1 || !box2) return;
        Array.from(box1.querySelectorAll('.dual-listing-card')).forEach(card => {
            box2.appendChild(card);
            listingSetCardToSelectedStyle(card, card.getAttribute('data-id'));
        });
        listingUpdateDualBoxState();
    }

    function listingSetCardToSelectedStyle(card, id) {
        card.style.background = '#f0fdf4';
        card.style.borderColor = '#86efac';
        const btn = card.querySelector('button');
        if (btn) {
            btn.setAttribute('onclick', `listingMoveCardToAvailable(${id})`);
            btn.setAttribute('title', 'Remove from page');
            btn.style.background = '#fef2f2';
            btn.style.borderColor = '#fecaca';
            btn.style.color = '#dc2626';
            btn.innerHTML = '✕ Remove';
        }
    }

    function listingSetCardToAvailableStyle(card, id) {
        card.style.background = '#ffffff';
        card.style.borderColor = '#e2e8f0';
        const btn = card.querySelector('button');
        if (btn) {
            btn.setAttribute('onclick', `listingMoveCardToSelected(${id})`);
            btn.setAttribute('title', 'Add to page');
            btn.style.background = '#f0fdf4';
            btn.style.borderColor = '#bbf7d0';
            btn.style.color = '#15803d';
            btn.innerHTML = '+ Add';
        }
    }

    function listingUpdateDualBoxState() {
        const box1 = document.getElementById('box1_listingAvailableCards');
        const box2 = document.getElementById('box2_listingSelectedCards');
        if (!box1 || !box2) return;

        const availCards = box1.querySelectorAll('.dual-listing-card');
        const selCards   = box2.querySelectorAll('.dual-listing-card');

        const availSpan = document.getElementById('listingAvailableCount');
        const selSpan   = document.getElementById('listingSelectedCount');
        const emptyState = document.getElementById('listingSelectedCardsEmptyState');
        const selInputs  = document.getElementById('listingSelectedCardsInputsContainer');
        const unselInputs = document.getElementById('listingUnselectedCardsInputsContainer');

        if (availSpan) availSpan.textContent = availCards.length;
        if (selSpan) selSpan.textContent = selCards.length;
        if (emptyState) emptyState.style.display = selCards.length === 0 ? 'block' : 'none';

        if (selInputs) {
            selInputs.innerHTML = '<input type="hidden" name="listing_dual_boxes_submitted" value="1"><input type="hidden" name="sections[listing_cards][dual_boxes_submitted]" value="1">';
            selCards.forEach(card => {
                const id = card.getAttribute('data-id');
                if (id) {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = 'sections[listing_cards][selected_ids][]';
                    inp.value = id;
                    selInputs.appendChild(inp);
                }
            });
        }

        if (unselInputs) {
            unselInputs.innerHTML = '';
            availCards.forEach(card => {
                const id = card.getAttribute('data-id');
                if (id) {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = 'sections[listing_cards][unselected_ids][]';
                    inp.value = id;
                    unselInputs.appendChild(inp);
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateDualBoxState();
        plotUpdateDualBoxState();
        listingUpdateDualBoxState();

        if (document.getElementById('page_selected_badges')) {
            let initialBadges = [];
            try {
                const raw = document.getElementById('page_badges_input')?.value || '[]';
                initialBadges = JSON.parse(raw);
            } catch(e) {
                initialBadges = [];
            }
            if (Array.isArray(initialBadges)) {
                initialBadges.forEach(b => {
                    if (b && !ALL_CARD_ATTRIBUTES.includes(b)) ALL_CARD_ATTRIBUTES.push(b);
                });
            }
            window.pageBadgeManager = new BadgeManager('page', initialBadges);
        }

        // Initialize Section Components Manager
        syncPageSectionLayout();

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('componentsDropdownMenu');
            const box = document.getElementById('componentSelectBox');
            const chevron = document.getElementById('compDropdownChevron');
            if (dropdown && dropdown.style.display === 'block') {
                if (box && !box.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.style.display = 'none';
                    if (chevron) chevron.style.transform = 'none';
                }
            }
        });
    });
</script>
@endpush
@endsection
