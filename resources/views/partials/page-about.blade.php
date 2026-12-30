@php
    $aboutTitle  = page_section('about', 'heading', page_section('about', 'title', $page->title ?? 'About', $page->slug ?? ''), $page->slug ?? '');
    $aboutDesc   = page_section('about', 'description', '', $page->slug ?? '');
    $aboutPoster = page_section('about', 'poster_image', page_section('about', 'video_poster', '', $page->slug ?? ''), $page->slug ?? '');
    $aboutVideo  = page_section('about', 'video_url', page_section('about', 'video_src', '', $page->slug ?? ''), $page->slug ?? '');
    $isEmbedded  = $embedded ?? false;

    // Detect if this is a project detail page
    $isProjectPage = !empty($isProjectContext)
        || request()->is('project/*')
        || request()->routeIs('project.*')
        || request()->routeIs('admin.projects.*')
        || !empty($isProjectDetailPage)
        || (isset($page) && \App\Models\Project::where('page_id', $page->id)->orWhere('slug', $page->slug)->exists())
        || (isset($project) && !empty($project));

    // Resolve project data for project detail page
    $projectObj = $project ?? null;
    if ($isProjectPage && !$projectObj && isset($page) && $page) {
        $projectObj = \App\Models\Project::where('page_id', $page->id)->orWhere('slug', $page->slug)->first();
    }

    $projectTitle = $projectObj?->title ?: ($page?->title ?: 'Project');

    // Developer resolution from CMS
    $projectDev = null;
    if ($projectObj?->developer_id) {
        $projectDev = \App\Models\Developer::find($projectObj->developer_id);
    } elseif (!empty($projectObj?->developer) && trim($projectObj->developer) !== 'Modon Properties') {
        $projectDev = \App\Models\Developer::where('name', $projectObj->developer)->first();
    }
    $projectDevName = $projectDev?->name ?: (!empty($projectObj?->developer) && trim($projectObj->developer) !== 'Modon Properties' ? $projectObj->developer : '');
    $projectDevUrl = $projectDev ? url('/developer/' . $projectDev->slug) : null;

    // Community / Neighbourhood resolution from CMS
    $projectComm = null;
    if ($projectObj?->community_id) {
        $projectComm = \App\Models\Community::with('city')->find($projectObj->community_id);
    }
    $projectCommName = $projectComm ? ($projectComm->name . ($projectComm->city ? ', ' . $projectComm->city->name : '')) : '';
    $projectCommUrl = $projectComm?->url ?: null;

    $hasContent = !empty(trim(strip_tags((string)$aboutDesc)));
    $hasPoster  = !empty(trim((string)$aboutPoster)) && !$isProjectPage;

    // Auto append "Read more" right at the end of the short content text
    $shortContentOutput = $aboutDesc;
    if ($isProjectPage && $hasContent) {
        $readMoreHtml = ' <a href="#mainContentArticle" onclick="fsScrollToContentArticle(event)" class="fsShortContentReadMore" style="color: #BFA16A; font-weight: 700; text-decoration: underline; margin-left: 4px; cursor: pointer; white-space: nowrap; font-size: inherit; display: inline;">Read more</a>';

        if (preg_match('/(\s*(?:<\/(?:p|div|h[1-6]|span|li|b|strong|em|i)>\s*)+)$/i', trim($shortContentOutput))) {
            $shortContentOutput = preg_replace('/(\s*(?:<\/(?:p|div|h[1-6]|span|li|b|strong|em|i)>\s*)+)$/i', $readMoreHtml . '$1', trim($shortContentOutput), 1);
        } else {
            $shortContentOutput = trim($shortContentOutput) . $readMoreHtml;
        }
    }
@endphp

@if($isProjectPage)
    {{-- ========================================================================= --}}
    {{-- PROJECT DETAIL PAGE: Summary Header (Image 2) + Overview (Image 3) + Short Content --}}
    {{-- ========================================================================= --}}
    <style>
    .fsProjectSummaryWrapper {
        width: 100% !important;
        margin-bottom: 24px !important;
    }
    .fsProjectSummaryTitle {
        font-size: 26px !important;
        font-weight: 800 !important;
        color: #111827 !important;
        margin: 0 0 10px 0 !important;
        line-height: 1.25 !important;
        font-family: inherit !important;
        letter-spacing: -0.01em !important;
    }
    .fsProjectSummaryMeta {
        font-size: 14.5px !important;
        color: #64748b !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        flex-wrap: wrap !important;
        line-height: 1.4 !important;
    }
    .fsProjectSummaryMeta a {
        color: #0f172a !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        transition: color 0.15s ease !important;
    }
    .fsProjectSummaryMeta a:hover {
        color: #BFA16A !important;
        text-decoration: underline !important;
    }
    .fsProjectOverviewWrap {
        border-bottom: 1.5px solid #e5e7eb !important;
        margin: 28px 0 18px 0 !important;
        width: 100% !important;
        display: block !important;
    }
    .fsProjectOverviewTitle {
        display: inline-block !important;
        font-size: 24px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        padding-bottom: 8px !important;
        border-bottom: 3px solid #BFA16A !important;
        margin-bottom: -1.5px !important;
        line-height: 1.2 !important;
    }
    .fsAboutDesc {
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
        font-size: 15px !important;
        color: #2b2b2b !important;
        line-height: 1.8 !important;
    }
    .fsAboutDesc p {
        margin-top: 0 !important;
        margin-bottom: 16px !important;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
        line-height: 1.6 !important;
        color: #2B2B2B !important;
        font-size: 14.5px !important;
        font-weight: 400 !important;
    }
    .fsAboutDesc p:last-child {
        margin-bottom: 0 !important;
    }
    .fsAboutDesc a,
    .fsAboutDesc p a {
        color: #BFA16A !important;
        text-decoration: underline !important;
        font-weight: 600 !important;
        transition: color 0.15s ease !important;
    }
    .fsAboutDesc a:hover,
    .fsAboutDesc p a:hover {
        color: #aa8d58 !important;
    }
    .fsAboutDesc h1, .fsAboutDesc h2, .fsAboutDesc h3, .fsAboutDesc h4, .fsAboutDesc h5, .fsAboutDesc h6 {
        color: #BFA16A !important;
        font-weight: 700 !important;
        margin-top: 24px !important;
        margin-bottom: 14px !important;
        line-height: 1.3 !important;
    }
    .fsAboutDesc table {
        width: 100% !important;
        max-width: 100% !important;
        border-collapse: collapse !important;
        margin: 18px 0 24px 0 !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 6px !important;
        overflow: hidden !important;
    }
    .fsAboutDesc table th, .fsAboutDesc table td {
        border: 1px solid #e2e8f0 !important;
        padding: 11px 16px !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        text-align: left !important;
    }
    .fsAboutDesc table th {
        background: #f8fafc !important;
        font-weight: 700 !important;
        color: #0c2340 !important;
    }
    .fsAboutDesc table td {
        color: #334155 !important;
    }
    .fsAboutDesc table tr:hover td {
        background: #fafaf9 !important;
    }
    .fsShortContentReadMore:hover {
        color: #9a7837 !important;
    }
    .fsProjectTrustCard {
        margin-top: 24px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #BFA16A;
        border-radius: 14px;
        padding: 20px 24px 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        color: #0f172a;
    }
    .fsProjectTrustGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0;
    }
    .fsProjectTrustCol {
        padding: 2px 18px 14px;
        border-right: 1px solid #e2e8f0;
    }
    .fsProjectTrustCol:first-child {
        padding-left: 0;
    }
    .fsProjectTrustCol:last-child {
        padding-right: 0;
        border-right: none;
    }
    .fsProjectTrustLabel {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        color: #BFA16A;
        margin-bottom: 6px;
    }
    .fsProjectTrustLabel svg {
        width: 14px;
        height: 14px;
        color: #BFA16A;
        flex-shrink: 0;
    }
    .fsProjectTrustValue {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
        margin: 0 0 5px 0;
    }
    .fsProjectTrustValue a {
        color: #0f172a !important;
        text-decoration: none !important;
    }
    .fsProjectTrustValue a:hover {
        color: #BFA16A !important;
    }
    .fsProjectTrustSub {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.4;
        margin: 0;
    }
    .fsProjectTrustFooter {
        border-top: 1px solid #edf2f7;
        padding-top: 12px;
        margin-top: 4px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .fsProjectTrustWaLink {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0f172a !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: color 0.2s ease;
    }
    .fsProjectTrustWaLink:hover {
        color: #BFA16A !important;
    }
    .fsProjectTrustWaDot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
        display: inline-block;
        flex-shrink: 0;
    }
    @media (max-width: 768px) {
        .fsProjectTrustCard {
            margin-top: 18px;
            padding: 16px 16px 14px;
            border-radius: 12px;
        }
        .fsProjectTrustGrid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .fsProjectTrustCol {
            padding: 0 0 12px 0;
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
        }
        .fsProjectTrustCol:last-child {
            padding-bottom: 8px;
            border-bottom: none;
        }
        .fsProjectTrustValue {
            font-size: 18px;
        }
        .fsProjectTrustSub {
            font-size: 12px;
        }
        .fsProjectTrustWaLink {
            font-size: 12.5px;
        }
    }
    </style>

    @if(($part ?? 'all') !== 'body')
    <div id="alt-services" class="fsProjectSummaryWrapper" style="margin-bottom: 0 !important;">
        <!-- 1. Project Title Summary (Image 2 Style) -->
        <h2 class="fsProjectSummaryTitle">
            {{ $projectTitle }} Summary
        </h2>

        @if(!empty($projectDevName) || !empty($projectCommName))
        <!-- 2. Developer & Community Subtitle Line (Image 2 Style) -->
        <div class="fsProjectSummaryMeta">
            @if(!empty($projectDevName))
                <span title="Developer" style="display: inline-flex; align-items: center; color: #111827;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                        <path d="M4 21V5a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v16"/>
                        <path d="M14 10h5a1 1 0 0 1 1 1v10"/>
                        <path d="M2 21h20"/>
                        <path d="M8 8h2M8 12h2M8 16h2M17 14h1M17 17h1"/>
                    </svg>
                </span>
                @if($projectDevUrl)
                    <a href="{{ $projectDevUrl }}" title="View Developer: {{ $projectDevName }}">
                        {{ $projectDevName }}
                    </a>
                @else
                    <strong style="color: #0f172a; font-weight: 700;">{{ $projectDevName }}</strong>
                @endif
            @endif

            @if(!empty($projectDevName) && !empty($projectCommName))
                <span style="color: #cbd5e1; margin: 0 4px; font-weight: 400;">|</span>
            @endif

            @if(!empty($projectCommName))
                <span style="display: inline-flex; align-items: center; gap: 4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="color: #111827; flex-shrink: 0; display: inline-block; vertical-align: -1px;">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                    @if($projectCommUrl)
                        <a href="{{ $projectCommUrl }}" title="View Community: {{ $projectCommName }}">
                            {{ $projectCommName }}
                        </a>
                    @else
                        <strong style="color: #0f172a; font-weight: 700;">{{ $projectCommName }}</strong>
                    @endif
                </span>
            @endif
        </div>
        @endif

        </div>
    @endif
    @if(($part ?? 'all') !== 'header')
    <div class="fsProjectSummaryWrapper">
        <!-- 3. Overview -->
        @if($hasContent)
        <div class="fsProjectOverviewWrap">
            <span class="fsProjectOverviewTitle">
                Overview
            </span>
        </div>

        <!-- 4. Short Content Text with auto 'Read more' appended at end -->
        <div class="fsAboutDesc">
            {!! $shortContentOutput !!}
        </div>
        @endif

        @php
            $createdAtSource = $projectObj?->created_at ?? $page?->created_at;
            $updatedCandidates = array_filter([$projectObj?->updated_at, $page?->updated_at]);
            $updatedAtSource = !empty($updatedCandidates)
                ? collect($updatedCandidates)->map(fn ($d) => \Carbon\Carbon::parse($d))->max()
                : null;
            $createdDateLabel = $createdAtSource ? \Carbon\Carbon::parse($createdAtSource)->format('d M Y') : now()->format('d M Y');
            $updatedDateLabel = $updatedAtSource ? $updatedAtSource->format('d M Y') : now()->format('d M Y');
            $lastUpdatedFull = $updatedAtSource ? $updatedAtSource->format('j F Y') : now()->format('j F Y');
            $trustWaMsg = "Hello FS Advisory, I need advice regarding {$projectTitle}. " . url()->current();
            $trustWaHref = 'https://wa.me/923322495575?text=' . rawurlencode($trustWaMsg);
        @endphp
        <div class="fsProjectTrustCard">
            <div class="fsProjectTrustGrid">
                <div class="fsProjectTrustCol">
                    <div class="fsProjectTrustLabel">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <span>Page Created</span>
                    </div>
                    <div class="fsProjectTrustValue">{{ $createdDateLabel }}</div>
                    <p class="fsProjectTrustSub">First published on FS Advisory</p>
                </div>
                <div class="fsProjectTrustCol">
                    <div class="fsProjectTrustLabel">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span>Last Checked</span>
                    </div>
                    <div class="fsProjectTrustValue">{{ $updatedDateLabel }}</div>
                    <p class="fsProjectTrustSub">Price, plan and papers checked.</p>
                </div>
                <div class="fsProjectTrustCol">
                    <div class="fsProjectTrustLabel">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>Maintenance Charges</span>
                    </div>
                    <div class="fsProjectTrustValue"><a href="tel:+923322495575">Call Us</a></div>
                    <p class="fsProjectTrustSub">Not confirmed yet, ask before booking</p>
                </div>
            </div>
            <div class="fsProjectTrustFooter">
                <a href="{{ $trustWaHref }}" target="_blank" rel="noopener" class="fsProjectTrustWaLink">
                    <span class="fsProjectTrustWaDot" aria-hidden="true"></span>
                    <span>Free advice on WhatsApp &nbsp;+92 332 2495575</span>
                </a>
            </div>
        </div>
        @if($projectObj || request()->is('project/*'))
            <p class="fsProjectLastUpdatedLine" style="font-size: 13.5px; color: #475569; margin: 12px 0 0 0; font-weight: 400;">Last updated: {{ $lastUpdatedFull }}</p>
        @endif
    </div>

    <script>
    function fsScrollToContentArticle(e) {
        if (e) e.preventDefault();
        const target = document.getElementById('mainContentArticle') 
            || document.getElementById('pageLongContent') 
            || document.querySelector('.saimaContentCol') 
            || document.querySelector('article')
            || document.getElementById('content');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
    </script>
    @endif

@elseif($hasContent || $hasPoster || !empty($aboutVideo))
    {{-- ========================================================================= --}}
    {{-- NON-PROJECT PAGE (Standard About Community Layout)                        --}}
    {{-- ========================================================================= --}}
    <style>
    .fsAboutDesc {
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
        font-size: 15px !important;
        color: #2b2b2b !important;
        line-height: 1.8 !important;
    }
    .fsAboutDesc p {
        margin-top: 0 !important;
        margin-bottom: 16px !important;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
        line-height: 1.6 !important;
        color: #2B2B2B !important;
        font-size: 14.5px !important;
        font-weight: 400 !important;
    }
    .fsAboutDesc p:last-child {
        margin-bottom: 0 !important;
    }
    .fsAboutDesc a,
    .fsAboutDesc p a {
        color: #BFA16A !important;
        text-decoration: underline !important;
        font-weight: 600 !important;
        transition: color 0.15s ease !important;
    }
    .fsAboutDesc a:hover,
    .fsAboutDesc p a:hover {
        color: #aa8d58 !important;
    }
    </style>

    @if($isEmbedded)
    <div id="alt-services" class="fsAboutCard" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04); padding: 28px 28px; box-sizing: border-box;">
        <div class="GolfAboutVideo-module__mC9tiq__aboutGrid" style="display: grid; grid-template-columns: {{ $hasPoster ? 'repeat(auto-fit, minmax(300px, 1fr))' : '1fr' }}; gap: 32px; align-items: center;">
            <div class="GolfAboutVideo-module__mC9tiq__leftCol">
                <h2 class="GolfAboutVideo-module__mC9tiq__title" style="font-size: 24px; font-weight: 700; color: #BFA16A; margin: 0 0 16px 0; line-height: 1.3;">{!! $aboutTitle !!}</h2>
                <div class="fsAboutDesc GolfAboutVideo-module__mC9tiq__description">
                    {!! $aboutDesc !!}
                </div>
            </div>
            @if($hasPoster)
            <div class="GolfAboutVideo-module__mC9tiq__rightCol">
                <div class="GolfAboutVideo-module__mC9tiq__videoWrapper" style="position: relative; border-radius: 10px; overflow: hidden; aspect-ratio: 4 / 3; width: 100%; background: #f1f5f9;">
                    <div class="GolfAboutVideo-module__mC9tiq__videoContainer" style="width: 100%; height: 100%;">
                        <img src="{{ $aboutPoster }}" alt="{{ $page->title ?? 'About' }}" class="GolfAboutVideo-module__mC9tiq__videoPlayer" style="width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 10px;">
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @else
    <section id="alt-services" class="GolfAboutVideo-module__mC9tiq__aboutSection">
        <div class="container">
            <div class="GolfAboutVideo-module__mC9tiq__aboutGrid">
                <div class="GolfAboutVideo-module__mC9tiq__leftCol">
                    <h2 class="GolfAboutVideo-module__mC9tiq__title" style="color: #BFA16A;">{!! $aboutTitle !!}</h2>
                    <div class="fsAboutDesc GolfAboutVideo-module__mC9tiq__description">
                        {!! $aboutDesc !!}
                    </div>
                </div>
                @if($hasPoster)
                <div class="GolfAboutVideo-module__mC9tiq__rightCol">
                    <div class="GolfAboutVideo-module__mC9tiq__videoWrapper">
                        <div class="GolfAboutVideo-module__mC9tiq__brownBackdrop"></div>
                        <div class="GolfAboutVideo-module__mC9tiq__videoContainer">
                            <img src="{{ $aboutPoster }}" alt="{{ $page->title ?? 'About' }}" class="GolfAboutVideo-module__mC9tiq__videoPlayer" style="width: 100%; height: 100%; object-fit: cover; display: block; border-radius: inherit;">
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif
@endif

