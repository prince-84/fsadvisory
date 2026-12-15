@extends('layouts.app')

@php
    $page = $page ?? null;
    $heroSec = $page?->sections?->firstWhere('section_key', 'hero');
    $heroData = $heroSec ? ($heroSec->content ?? []) : [];
    $heroVisible = !$heroSec || ($heroSec->is_visible ?? true);

    $plotHeroEyebrow = !empty(trim((string) ($heroData['badge'] ?? '')))
        ? trim((string) $heroData['badge'])
        : 'FS ADVISORY PLOTS';
    $plotHeroTitle = !empty(trim((string) ($heroData['title'] ?? ($heroData['heading'] ?? ''))))
        ? trim((string) ($heroData['title'] ?? $heroData['heading']))
        : 'Verified Plots in Karachi';
    $plotHeroSubtitle = !empty(trim((string) ($heroData['subtitle'] ?? ($heroData['tagline'] ?? ''))))
        ? trim((string) ($heroData['subtitle'] ?? $heroData['tagline']))
        : 'Explore verified residential, commercial, corner, and main boulevard plots across top communities in Karachi with transparent pricing and clear documentation.';
    $rawHeroBg = trim((string) ($heroData['bg_image'] ?? ''));
    $plotHeroBg = $rawHeroBg !== ''
        ? ((str_starts_with($rawHeroBg, 'http') || str_starts_with($rawHeroBg, '/')) ? $rawHeroBg : asset($rawHeroBg))
        : asset('images/Hudayriyat-Island---Marsana-East-Beach---Sign---Sunset-2.webp');

    $commSec = $page?->sections?->firstWhere('section_key', 'communities');
    $commData = $commSec ? ($commSec->content ?? []) : [];
    $topicsVisible = !$commSec || ($commSec->is_visible ?? true);
    $topicsHeading = trim((string) ($commData['heading'] ?? ''));

    $selectedPlotIds = array_values(array_unique(array_filter(array_map('intval', (array) ($commData['selected_ids'] ?? ($commData['project_ids'] ?? []))))));
    $unselectedPlotIds = array_values(array_unique(array_filter(array_map('intval', (array) ($commData['unselected_ids'] ?? [])))));
    $visiblePlots = $plots->reject(fn($p) => in_array((int) $p->id, $unselectedPlotIds, true))->values();
    if (!empty($selectedPlotIds)) {
        $plotOrderMap = array_flip($selectedPlotIds);
        $catalogPlots = $visiblePlots->sortBy(function ($p) use ($plotOrderMap) {
            $id = (int) $p->id;
            return isset($plotOrderMap[$id]) ? $plotOrderMap[$id] : (100000 + $id);
        })->values();
    } else {
        $catalogPlots = $visiblePlots;
    }

    $contentSec = $page?->sections?->firstWhere('section_key', 'content');
    $contentData = $contentSec ? ($contentSec->content ?? []) : [];
    $contentVisible = !$contentSec || ($contentSec->is_visible ?? true);
    $cmsLongContent = '';
    if (!empty(trim(strip_tags((string) ($contentData['html'] ?? ''))))) {
        $cmsLongContent = (string) $contentData['html'];
    } elseif (!empty(trim(strip_tags((string) ($contentData['body'] ?? ''))))) {
        $cmsLongContent = (string) $contentData['body'];
    } elseif (!empty(trim(strip_tags((string) ($page?->body ?? ''))))) {
        $cmsLongContent = (string) $page->body;
    }

    $contactSec = $page?->sections?->firstWhere('section_key', 'contact');
    $contactVisible = !$contactSec || ($contactSec->is_visible ?? true);

    $faqSec = $page?->sections?->firstWhere('section_key', 'faq');
    $faqData = $faqSec ? ($faqSec->content ?? []) : [];
    $faqVisible = !$faqSec || ($faqSec->is_visible ?? true);
    $faqHeading = !empty(trim((string) ($faqData['heading'] ?? ($faqData['title'] ?? ''))))
        ? trim((string) ($faqData['heading'] ?? $faqData['title']))
        : 'Frequently Asked Questions';
    $faqSubtitle = (string) ($faqData['subtitle'] ?? ($faqData['description'] ?? ''));
    $rawPageFaqs = $faqData['items'] ?? [];
    $cmsFaqs = [];
    if (is_array($rawPageFaqs)) {
        foreach ($rawPageFaqs as $f) {
            $q = trim((string) ($f['question'] ?? ($f['q'] ?? '')));
            $a = trim((string) ($f['answer'] ?? ($f['a'] ?? '')));
            if ($q !== '' || $a !== '') {
                $cmsFaqs[] = ['q' => $q, 'a' => $a];
            }
        }
    }
    if (empty($cmsFaqs)) {
        $cmsFaqs = [
            ['q' => 'Are all plots listed on FS Advisory verified?', 'a' => 'Yes, every plot listing is checked for allotment status, transfer documentation, and society NOC records before publication.'],
            ['q' => 'Can I filter plots by Residential or Commercial category?', 'a' => 'Yes, use the category filter buttons above to view Residential, Commercial, Corner, Park Facing, Main Boulevard, or Industrial plots.'],
            ['q' => 'How can I book a site visit or request a payment schedule?', 'a' => 'Click WhatsApp on any plot card or submit the Request a Call Back form below and our advisor will share verified schedules.'],
        ];
    }

    $pageMetaTitle = $page?->meta_title ?: 'Plots for Sale in Karachi | FS Real Estate Advisory';
    $pageMetaDesc  = $page?->meta_description ?: 'Explore verified residential, commercial, corner, and main boulevard plots in Karachi with updated prices, sizes, and transparent documentation.';

    $totalPlots = $plots->count();
    $featuredPlot = $plots->first();
    $featuredTitle = $featuredPlot ? $featuredPlot->title : 'Prime Residential & Commercial Plots';
    $featuredImg = $featuredPlot ? $featuredPlot->image_url : asset('images/hudayriyat-overview.webp');
    $featuredExcerpt = $featuredPlot ? $featuredPlot->excerpt : 'Verified plot inventory in developed gated communities with wide carpeted roads and clean transfer documentation.';

    $plotCategories = ['Residential Plot', 'Commercial Plot', 'Corner Plot', 'Park Facing Plot', 'Main Boulevard Plot'];
    $extraCategories = $plots->pluck('category')
        ->filter(fn($c) => trim((string) $c) !== '')
        ->unique(fn($c) => strtolower(trim((string) $c)))
        ->reject(fn($c) => collect($plotCategories)->contains(fn($base) => strcasecmp(trim((string) $base), trim((string) $c)) === 0));
    $allPlotCategories = collect($plotCategories)->merge($extraCategories)->values();
@endphp

@section('title', $pageMetaTitle)
@section('meta_description', $pageMetaDesc)

@section('content')
<style>
    html, body {
        max-width: 100%;
        overflow-x: clip !important;
    }
    .plotIndexHeroSection {
        position: relative;
        width: 100%;
        min-height: 360px;
        display: flex;
        align-items: center;
        background-size: cover;
        background-position: center;
        padding: 120px 0 64px 0;
        overflow: hidden;
    }
    .plotIndexHeroOverlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(0, 0, 0, 0.45) 0%, rgba(0, 0, 0, 0.25) 55%, rgba(0, 0, 0, 0.08) 100%);
        z-index: 1;
    }
    .plotIndexHeroInner {
        position: relative;
        z-index: 2;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
        width: 100%;
    }
    .plotIndexHeroEyebrow {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #d4b882;
        margin-bottom: 12px;
    }
    .plotIndexHeroTitle {
        font-size: 46px;
        font-weight: 700;
        color: #ffffff !important;
        margin: 0 0 14px 0;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }
    .plotIndexHeroSub {
        font-size: 16.5px;
        color: rgba(255, 255, 255, 0.88);
        max-width: 640px;
        line-height: 1.65;
        margin: 0 0 22px 0;
    }
    .plotIndexHeroMeta {
        font-size: 13.5px;
        font-weight: 600;
        color: #d4b882;
    }

    /* Featured Plot Card */
    .plotFeaturedSection {
        background: #f8fafc;
        padding: 48px 0 64px 0;
    }
    .plotFeaturedContainer {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
    }
    .plotFeaturedCard {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        align-items: stretch;
    }
    .plotFeaturedImgWrap {
        position: relative;
        min-height: 360px;
        background: #0f172a;
        overflow: hidden;
    }
    .plotFeaturedImgWrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .plotFeaturedBody {
        padding: 36px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
    }
    .plotFeaturedBadge {
        display: inline-block;
        background: #c5a874;
        color: #1f2937;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 6px 12px;
        border-radius: 6px;
        margin-bottom: 16px;
    }
    .plotFeaturedTitle {
        font-size: 30px;
        font-weight: 700;
        color: #BFA16A !important;
        line-height: 1.25;
        margin: 0 0 12px 0;
    }
    .plotFeaturedExcerpt {
        font-size: 15px;
        color: #4b5563;
        line-height: 1.65;
        margin: 0 0 18px 0;
    }
    .plotFeaturedMetaRow {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 18px;
        font-size: 13.5px;
        color: #374151;
        font-weight: 600;
        margin-bottom: 22px;
    }
    .plotFeaturedBtn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #1f2937;
        color: #ffffff !important;
        font-size: 14px;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        transition: background 0.2s ease, transform 0.2s ease;
    }
    .plotFeaturedBtn:hover {
        background: #BFA16A;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    /* Filter Pills & Cards Grid */
    .plotCatalogSection {
        background: #ffffff;
        padding: 48px 0 76px 0;
        border-top: 1px solid #f1f5f9;
    }
    .plotCatalogContainer {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
    }
    .plotFilterBar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 32px;
        align-items: center;
    }
    #plotFilterBar button.plotFilterPill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 12px 24px !important;
        border-radius: 999px !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #1f2937 !important;
        border: 1.5px solid #d1d5db !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
    }
    #plotFilterBar button.plotFilterPill:hover,
    #plotFilterBar button.plotFilterPill.is-active {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        color: #ffffff !important;
        border-color: #BFA16A !important;
        box-shadow: 0 4px 12px rgba(191, 161, 106, 0.3) !important;
    }
    .plotCardsGrid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 26px;
    }
    .plotCardTopLeftBadge {
        position: absolute;
        top: 16px;
        left: 16px;
        z-index: 4;
        background: #BFA16A;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 6px 13px;
        border-radius: 999px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.22);
    }
    .plotCardEmpty {
        display: none;
        padding: 44px 20px;
        text-align: center;
        color: #64748b;
        font-size: 15px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
    }
    .showMorePlotsContainer {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 46px;
        padding-bottom: 10px;
    }
    .showMorePlotsBtn {
        background: #BFA16A !important;
        color: #ffffff !important;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        border: 1.5px solid #BFA16A !important;
        border-radius: 999px;
        padding: 13px 40px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 14px rgba(191, 161, 106, 0.3);
        transition: all 0.25s ease;
    }
    .showMorePlotsBtn:hover {
        background: #aa8d58 !important;
        border-color: #aa8d58 !important;
        transform: translateY(-2px);
    }

    /* Browse Plots by Category */
    .plotTopicsSection {
        background: #f8fafc;
        padding: 64px 0 84px 0;
        border-top: 1px solid #e5e7eb;
    }
    .plotTopicsContainer {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
    }
    .plotTopicsHeader {
        margin-bottom: 32px;
    }
    .plotTopicsTitle {
        font-size: 32px;
        font-weight: 700;
        color: #BFA16A !important;
        margin: 0 0 10px 0;
        line-height: 1.25;
        letter-spacing: -0.015em;
    }
    .plotTopicsSub {
        font-size: 15px;
        color: #4b5563;
        max-width: 560px;
        line-height: 1.6;
        margin: 0;
    }
    .plotTopicsGrid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
    }
    .plotTopicCard {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 24px 20px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }
    .plotTopicCard:hover {
        border-color: #BFA16A;
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }
    .plotTopicName {
        font-size: 17.5px;
        font-weight: 700;
        color: #BFA16A !important;
        margin: 0 0 6px 0;
        line-height: 1.3;
    }
    .plotTopicCount {
        font-size: 13.5px;
        font-weight: 700;
        color: #BFA16A;
        margin: 0 0 14px 0;
    }
    .plotTopicLatestTitle {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #1f2937 !important;
        line-height: 1.4;
        margin: 0 0 6px 0;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .plotTopicLatestTitle:hover {
        color: #BFA16A !important;
    }
    .plotTopicLatestExcerpt {
        font-size: 13px;
        color: #64748b;
        line-height: 1.55;
        margin: 0 0 18px 0;
    }
    .plotTopicEmptyText {
        font-size: 13px;
        color: #94a3b8;
        line-height: 1.55;
        margin: 0 0 18px 0;
    }
    .plotTopicAction {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13.5px;
        font-weight: 700;
        color: #1f2937 !important;
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        cursor: pointer;
        text-decoration: none;
        transition: color 0.2s ease, gap 0.2s ease;
    }
    .plotTopicAction:hover {
        color: #BFA16A !important;
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
        gap: 9px;
    }
    .plotTopicActionMuted {
        margin-top: auto;
        font-size: 13px;
        font-weight: 600;
        color: #94a3b8;
    }

    /* Info / CMS Content Section */
    .plotInfoSection {
        background: #ffffff;
        padding: 60px 0 64px;
        border-top: 1px solid #f1f5f9;
    }
    .plotInfoContainer {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
    }
    .plotInfoGrid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 36px;
    }
    .plotInfoHeading {
        font-size: 24px;
        font-weight: 700;
        color: #111827 !important;
        margin: 0 0 12px 0;
    }
    .plotInfoText {
        font-size: 15px;
        color: #4b5563;
        line-height: 1.75;
        margin: 0;
    }
    .plotCmsRichContent {
        font-size: 15px;
        color: #374151;
        line-height: 1.75;
        max-width: 100%;
        min-width: 0;
        overflow-wrap: break-word;
    }
    .plotCmsRichContent h1 { font-size: 32px; font-weight: 700; color: #BFA16A !important; margin: 28px 0 14px 0; line-height: 1.25; }
    .plotCmsRichContent h2 { font-size: 26px; font-weight: 700; color: #BFA16A !important; margin: 26px 0 12px 0; line-height: 1.3; }
    .plotCmsRichContent h3 { font-size: 21px; font-weight: 700; color: #BFA16A !important; margin: 22px 0 10px 0; line-height: 1.35; }
    .plotCmsRichContent h4 { font-size: 17px; font-weight: 700; color: #BFA16A !important; margin: 18px 0 8px 0; line-height: 1.4; }
    .plotCmsRichContent h1:first-child,
    .plotCmsRichContent h2:first-child,
    .plotCmsRichContent h3:first-child { margin-top: 0; }
    .plotCmsRichContent p { margin: 0 0 16px 0; }
    .plotCmsRichContent p:last-child { margin-bottom: 0; }
    .plotCmsRichContent ul { list-style-type: disc !important; padding-left: 26px !important; margin: 14px 0 18px 0 !important; }
    .plotCmsRichContent ol { list-style-type: decimal !important; padding-left: 26px !important; margin: 14px 0 18px 0 !important; }
    .plotCmsRichContent li { display: list-item !important; margin-bottom: 6px !important; line-height: 1.7 !important; }
    .plotCmsRichContent a { color: #BFA16A !important; text-decoration: underline !important; font-weight: 600 !important; }
    .plotCmsRichContent a:hover { color: #aa8d58 !important; }
    .plotCmsRichContent blockquote { border-left: 3px solid #BFA16A; padding: 10px 16px; margin: 18px 0; background: #f8fafc; color: #475569; font-style: italic; }
    .plotCmsRichContent img { max-width: 100%; height: auto; border-radius: 10px; margin: 18px 0; display: block; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08); }
    .plotTableWrap { width: 100%; max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; margin: 22px 0; }
    .plotTableWrap table { margin-top: 0 !important; margin-bottom: 0 !important; }
    .plotCmsRichContent table { width: 100%; border-collapse: collapse; margin: 22px 0; font-size: 14px; background: #ffffff; border: 1px solid #e5e7eb; }
    .plotCmsRichContent th,
    .plotCmsRichContent td { border: 1px solid #e5e7eb; padding: 11px 14px; text-align: left; vertical-align: top; }
    .plotCmsRichContent th { background: #f8fafc; font-weight: 700; color: #111827; }

    /* Card styling parity with Guides */
    .cardCustom {
        position: relative;
        height: 440px;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        cursor: pointer;
        transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.35s ease;
        background: #111111;
        display: block;
    }
    .cardCustom:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 42px rgba(0, 0, 0, 0.22);
    }
    .cardCustom .mainImage {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .cardCustom .bottomContent {
        position: absolute;
        inset: auto 0 0 0;
        padding: 24px 22px 22px;
        background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.68) 38%, rgba(0,0,0,0.92) 100%);
        z-index: 3;
    }
    .cardCustom .cardTitle {
        font-size: 20px;
        font-weight: 700;
        color: #ffffff !important;
        margin: 0 0 6px 0;
        line-height: 1.25;
    }
    .cardCustom .cardLocation {
        font-size: 13.5px;
        color: rgba(255,255,255,0.84) !important;
        margin: 0 0 10px 0;
        line-height: 1.45;
    }
    .cardCustom .cardBtnRow { display: flex; gap: 10px; width: 100%; margin-top: 10px; position: relative; z-index: 10; }
    .cardCustom .cardBtnRow .cardBookBtn {
        flex: 1 1 0; width: auto; margin-top: 0; padding: 11px 10px; text-decoration: none;
        cursor: pointer; font-size: 12.5px; position: relative; z-index: 10; pointer-events: auto;
        background: #BFA16A; color: #ffffff !important; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.5px; border-radius: 999px; text-align: center; transition: all 0.2s ease;
    }
    .cardCustom .cardBtnRow .cardWaBtn { background: transparent !important; color: #ffffff !important; border: 1.5px solid #BFA16A !important; box-shadow: none !important; }
    .cardCustom .cardBtnRow .cardWaBtn:hover { background: #BFA16A !important; color: #ffffff !important; }
    .cardCustom .cardBtnRow .cardBookBtn:not(.cardWaBtn):hover { background: #aa8d58 !important; }

    @media (max-width: 1140px) {
        .plotTopicsGrid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 991px) {
        .plotIndexHeroInner, .plotFeaturedContainer, .plotCatalogContainer, .plotTopicsContainer, .plotInfoContainer {
            padding: 0 20px;
        }
        .plotIndexHeroTitle { font-size: 34px; }
        .plotFeaturedCard { grid-template-columns: 1fr; }
        .plotCardsGrid, .plotTopicsGrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .plotInfoGrid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .plotCardsGrid, .plotTopicsGrid { grid-template-columns: 1fr; }
        .plotFeaturedBody { padding: 24px 20px; }
        .plotFeaturedTitle { font-size: 24px; }
    }
</style>

<!-- 1. Hero Section -->
@if($heroVisible)
<section class="plotIndexHeroSection" style="background-image: url('{{ $plotHeroBg }}');">
    <div class="plotIndexHeroOverlay"></div>
    <div class="plotIndexHeroInner">
        <div class="plotIndexHeroEyebrow">{{ $plotHeroEyebrow }}</div>
        <h1 class="plotIndexHeroTitle">{{ $plotHeroTitle }}</h1>
        <p class="plotIndexHeroSub">{{ $plotHeroSubtitle }}</p>
        <div class="plotIndexHeroMeta">
            {{ $totalPlots }} {{ \Illuminate\Support\Str::plural('plot', $totalPlots) }} &middot; {{ $allPlotCategories->count() }} {{ \Illuminate\Support\Str::plural('category', $allPlotCategories->count()) }} &middot; Verified Inventory
        </div>
    </div>
</section>
@endif

<!-- 2. Featured Plot Section -->
@if($featuredPlot)
<section class="plotFeaturedSection">
    <div class="plotFeaturedContainer">
        <div class="plotFeaturedCard">
            <div class="plotFeaturedImgWrap">
                <img src="{{ $featuredImg }}" alt="{{ $featuredTitle }}">
            </div>
            <div class="plotFeaturedBody">
                <span class="plotFeaturedBadge">
                    {{ strtoupper($featuredPlot->category ?: 'FEATURED PLOT') }} &middot; FEATURED
                </span>
                <h2 class="plotFeaturedTitle">{{ $featuredTitle }}</h2>
                @if(!empty($featuredExcerpt))
                <p class="plotFeaturedExcerpt">{{ $featuredExcerpt }}</p>
                @endif
                <div class="plotFeaturedMetaRow">
                    @if(!empty($featuredPlot->price))<span>{{ $featuredPlot->price }}</span>@endif
                    @if(!empty($featuredPlot->sq))<span>{{ $featuredPlot->sq }}</span>@endif
                    @if(!empty($featuredPlot->location_label))<span>{{ $featuredPlot->location_label }}</span>@endif
                </div>
                <a href="{{ url('/plot/' . ltrim($featuredPlot->slug, '/')) }}" class="plotFeaturedBtn">
                    View Plot Details
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- 3. Filter Pills & All Plot Cards -->
<section class="plotCatalogSection">
    <div class="plotCatalogContainer">
        <div class="plotFilterBar" id="plotFilterBar" role="tablist" aria-label="Filter plots by category">
            <button type="button" class="plotFilterPill is-active" data-filter="all" onclick="filterPlotCards('all', this)">
                All
            </button>
            @foreach($allPlotCategories as $pCat)
                <button type="button" class="plotFilterPill" data-filter="{{ strtolower(trim((string) $pCat)) }}" onclick="filterPlotCards('{{ strtolower(trim((string) $pCat)) }}', this)">
                    {{ $pCat }}
                </button>
            @endforeach
        </div>

        <div class="plotCardsGrid" id="plotCardsGrid">
            @foreach($catalogPlots as $pl)
                @php
                    $plHref = url('/plot/' . ltrim($pl->slug, '/'));
                    $plImg = $pl->image_url;
                    $plTitle = $pl->title;
                    $plCatKey = strtolower(trim((string) $pl->category));
                    $plMetaParts = array_filter([$pl->price, $pl->sq, $pl->location_label]);
                    $plSub = !empty($plMetaParts) ? implode(' • ', $plMetaParts) : 'Verified Plot Listing';
                    $plWaUrl = 'https://wa.me/923322495575?text=' . rawurlencode("Hello FS Advisory, I am interested in {$plTitle}. Please share details.\nhttps://fsadvisory.pk/plot/" . ltrim($pl->slug, '/'));
                @endphp
                <div class="cardCustom plotCatalogCard" data-category="{{ $plCatKey }}" onclick="window.location='{{ $plHref }}'" role="link" tabindex="0" aria-label="{{ $plTitle }}">
                    @if(!empty($pl->category))
                        <span class="plotCardTopLeftBadge">{{ $pl->category }}</span>
                    @endif
                    <img src="{{ $plImg }}" alt="{{ $plTitle }}" class="mainImage" loading="lazy">
                    <div class="bottomContent">
                        <h3 class="cardTitle">{{ $plTitle }}</h3>
                        <p class="cardLocation">{{ $plSub }}</p>
                        <div class="cardBtnRow">
                            <a href="{{ $plHref }}" class="cardBookBtn" onclick="event.stopPropagation()">Details</a>
                            <a href="{{ $plWaUrl }}" target="_blank" rel="noopener" class="cardBookBtn cardWaBtn" onclick="event.stopPropagation()">WhatsApp</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="plotCardEmpty" id="plotCardEmptyState">
            No plots available in this category yet.
        </div>

        <div class="showMorePlotsContainer" id="showMorePlotsContainer" style="display: none;">
            <button type="button" id="showMorePlotsBtn" class="showMorePlotsBtn" onclick="showMorePlotCards()" aria-label="Show More Plots">
                <span>Show More</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
        </div>
    </div>
</section>

<!-- 4. Browse Plots by Category -->
@if($topicsVisible)
<section class="plotTopicsSection" id="plotTopicsSection">
    <div class="plotTopicsContainer">
        @if($topicsHeading !== '')
        <div class="plotTopicsHeader">
            <h2 class="plotTopicsTitle">{{ $topicsHeading }}</h2>
        </div>
        @endif

        <div class="plotTopicsGrid">
            @foreach($allPlotCategories as $topicCat)
                @php
                    $catKey = strtolower(trim((string) $topicCat));
                    $catPlots = $plots->filter(fn($p) => strcasecmp(trim((string) $p->category), trim((string) $topicCat)) === 0)->values();
                    $catCount = $catPlots->count();
                    $latestCatPlot = $catPlots->first();
                @endphp
                <div class="plotTopicCard">
                    <h3 class="plotTopicName">{{ $topicCat }}</h3>
                    <div class="plotTopicCount">
                        {{ $catCount }} {{ \Illuminate\Support\Str::plural('plot', $catCount) }}
                    </div>

                    @if($latestCatPlot)
                        <a href="{{ url('/plot/' . ltrim($latestCatPlot->slug, '/')) }}" class="plotTopicLatestTitle">
                            {{ \Illuminate\Support\Str::limit($latestCatPlot->title, 64) }}
                        </a>
                        @if(!empty($latestCatPlot->excerpt))
                            <p class="plotTopicLatestExcerpt">{{ \Illuminate\Support\Str::limit($latestCatPlot->excerpt, 115) }}</p>
                        @endif
                        <button type="button" class="plotTopicAction" onclick="selectPlotCategory('{{ $catKey }}')">
                            <span>View plots</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    @else
                        <p class="plotTopicEmptyText">No plots published in this category yet.</p>
                        <span class="plotTopicActionMuted">No plots yet</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 5. Overview / CMS Content Section -->
@if($contentVisible)
<section class="plotInfoSection">
    <div class="plotInfoContainer">
        @if(!empty($cmsLongContent))
            <div class="plotCmsRichContent">
                {!! $cmsLongContent !!}
            </div>
        @else
            <div class="plotInfoGrid">
                <div>
                    <h2 class="plotInfoHeading">How to Choose the Right Plot in Karachi</h2>
                    <p class="plotInfoText">
                        Start by choosing the plot category that matches your goal — Residential for building your home, Commercial or Main Boulevard for rental and business visibility, or Corner and Park Facing plots for long-term resale premium. Every listing includes verified size, asking price, and community details.
                    </p>
                </div>
                <div>
                    <h2 class="plotInfoHeading">Verified Documentation &amp; Site Visits</h2>
                    <p class="plotInfoText">
                        Our advisory team verifies allotment letters, NOC status, and society transfer procedures before sharing payment schedules. Connect on WhatsApp or request a callback to arrange an on-site visit and compare available plot options.
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>
@endif

<!-- 6. FAQs Section -->
@if($faqVisible && !empty($cmsFaqs))
@include('partials.faq', [
    'customFaqs' => $cmsFaqs,
    'customHeading' => $faqHeading,
    'customSubtitle' => $faqSubtitle,
])
@endif

<!-- 7. Request a Call Back Lead Form -->
@if($contactVisible)
@include('partials.contact', ['page' => $page])
@endif

<script>
var currentPlotFilter = 'all';
var visiblePlotLimit = 9;

function renderPlotCardsState() {
    var cards = Array.from(document.querySelectorAll('.plotCatalogCard'));
    var matched = [];
    cards.forEach(function (card) {
        var cardCat = (card.getAttribute('data-category') || '').toLowerCase();
        var isMatch = (currentPlotFilter === 'all' || cardCat === currentPlotFilter);
        if (isMatch) {
            matched.push(card);
        } else {
            card.style.display = 'none';
        }
    });

    matched.forEach(function (card, idx) {
        card.style.display = (idx < visiblePlotLimit) ? 'block' : 'none';
    });

    var emptyEl = document.getElementById('plotCardEmptyState');
    if (emptyEl) {
        emptyEl.style.display = (matched.length === 0) ? 'block' : 'none';
    }

    var showMoreWrap = document.getElementById('showMorePlotsContainer');
    if (showMoreWrap) {
        showMoreWrap.style.display = (matched.length > visiblePlotLimit) ? 'flex' : 'none';
    }
}

function filterPlotCards(category, btnEl) {
    document.querySelectorAll('.plotFilterPill').forEach(function (p) {
        p.classList.remove('is-active');
    });
    if (btnEl) btnEl.classList.add('is-active');
    currentPlotFilter = category || 'all';
    visiblePlotLimit = 9;
    renderPlotCardsState();
}

function showMorePlotCards() {
    visiblePlotLimit += 9;
    renderPlotCardsState();
}

function selectPlotCategory(catKey) {
    var pill = document.querySelector('.plotFilterPill[data-filter="' + catKey + '"]');
    filterPlotCards(catKey, pill || null);
    var bar = document.getElementById('plotFilterBar');
    if (bar) {
        bar.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    renderPlotCardsState();
    document.querySelectorAll('.plotCmsRichContent table').forEach(function (tbl) {
        if (tbl.parentElement && tbl.parentElement.classList.contains('plotTableWrap')) return;
        var wrap = document.createElement('div');
        wrap.className = 'plotTableWrap';
        wrap.setAttribute('tabindex', '0');
        wrap.setAttribute('role', 'region');
        wrap.setAttribute('aria-label', 'Data table');
        tbl.parentNode.insertBefore(wrap, tbl);
        wrap.appendChild(tbl);
    });
});
</script>
@endsection

