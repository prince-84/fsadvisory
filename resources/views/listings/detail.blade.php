@extends('layouts.app')

@php
    $listing = $listing ?? null;
    $page = $page ?? ($listing?->page ?? null);
    $sectionsByKey = $page ? $page->sections->keyBy('section_key') : collect();

    $heroSec = $sectionsByKey->get('hero');
    $gallerySec = $sectionsByKey->get('gallery');
    $hlSec = $sectionsByKey->get('highlights');
    $contentSec = $sectionsByKey->get('content');
    $amSec = $sectionsByKey->get('amenities');
    $locSec = $sectionsByKey->get('location');
    $lcSec = $sectionsByKey->get('listing_cards');
    $contactSec = $sectionsByKey->get('contact');

    $showHero = $heroSec ? (bool) ($heroSec->is_visible ?? true) : true;
    $showGallery = $gallerySec ? (bool) ($gallerySec->is_visible ?? true) : true;
    $showHl = $hlSec ? (bool) ($hlSec->is_visible ?? true) : true;
    $showContent = $contentSec ? (bool) ($contentSec->is_visible ?? true) : true;
    $showAm = $amSec ? (bool) ($amSec->is_visible ?? true) : false;
    $showLoc = $locSec ? (bool) ($locSec->is_visible ?? true) : true;
    $showCards = $lcSec ? (bool) ($lcSec->is_visible ?? true) : true;
    $showContact = $contactSec ? (bool) ($contactSec->is_visible ?? true) : true;

    $heroContent = $heroSec ? ($heroSec->content ?? []) : [];
    $listingTitle = trim((string) ($heroContent['title'] ?? '')) ?: ($listing?->title ?? 'Property Listing');
    $listingBadge = trim((string) ($heroContent['badge'] ?? ''));
    $listingSubtitle = trim((string) ($heroContent['subtitle'] ?? ''));
    $rawHeroBg = trim((string) ($heroContent['bg_image'] ?? '')) ?: '/images/al-naseem-villas/gallery-1.webp';
    $heroBgUrl = (str_starts_with($rawHeroBg, 'http') || str_starts_with($rawHeroBg, '/')) ? $rawHeroBg : asset($rawHeroBg);

    $currentUrl = url()->current();
    $waMessage = "Hello FS Advisory, I am interested in {$listingTitle}. Please share details.\n{$currentUrl}";
    $waUrl = 'https://wa.me/923322495575?text=' . rawurlencode($waMessage);

    $listingContextObj = (object) [
        'title' => $listingTitle,
        'community' => (object) ['name' => $listing?->community?->name ?: ($listing?->location ?: 'FS Advisory')],
    ];

    // Gallery images from CMS
    $galleryContent = $gallerySec ? ($gallerySec->content ?? []) : [];
    $rawGallery = (array) ($galleryContent['images'] ?? []);
    $galleryImages = [];
    foreach ($rawGallery as $gItem) {
        $gUrl = is_array($gItem) ? trim((string) ($gItem['src'] ?? ($gItem['url'] ?? ($gItem['image'] ?? '')))) : trim((string) $gItem);
        if ($gUrl === '') continue;
        $gAlt = is_array($gItem) ? trim((string) ($gItem['alt'] ?? $listingTitle)) : $listingTitle;
        $galleryImages[] = [
            'src' => (str_starts_with($gUrl, 'http') || str_starts_with($gUrl, '/')) ? $gUrl : asset($gUrl),
            'alt' => $gAlt ?: $listingTitle,
        ];
    }

    // Highlights from CMS
    $hlContent = $hlSec ? ($hlSec->content ?? []) : [];
    $listingHighlights = array_values(array_filter(
        (array) ($hlContent['items'] ?? []),
        fn($item) => is_array($item) && (trim((string) ($item['label'] ?? '')) !== '' || trim((string) ($item['value'] ?? '')) !== '')
    ));

    // Content HTML from CMS
    $contentData = $contentSec ? ($contentSec->content ?? []) : [];
    $listingHtml = trim((string) ($contentData['html'] ?? ($contentData['long_content'] ?? ($contentData['body'] ?? ''))));

    // Amenities from CMS
    $amContent = $amSec ? ($amSec->content ?? []) : [];
    $amTitle = trim((string) ($amContent['title'] ?? 'Key Features & Amenities'));
    $amSub = trim((string) ($amContent['subtitle'] ?? ''));
    $amItems = array_values(array_filter(
        (array) ($amContent['items'] ?? []),
        fn($item) => is_array($item) && trim((string) ($item['name'] ?? ($item['title'] ?? ''))) !== ''
    ));

    // Location from CMS (NO image)
    $locContent = $locSec ? ($locSec->content ?? []) : [];
    $locTitle = trim((string) ($locContent['title'] ?? 'Location & Connectivity'));
    $locSub = trim((string) ($locContent['subtitle'] ?? ''));
    $locCategories = array_values(array_filter(
        (array) ($locContent['categories'] ?? []),
        fn($c) => is_array($c) && trim((string) ($c['name'] ?? '')) !== ''
    ));

    // Dynamic Listing Cards from CMS (default = all active listings selected)
    $lcContent = $lcSec ? ($lcSec->content ?? []) : [];
    $lcHeading = array_key_exists('heading', $lcContent) ? trim((string) ($lcContent['heading'] ?? '')) : 'More Properties';
    $lcSubtitle = trim((string) ($lcContent['subtitle'] ?? 'READY PROPERTIES'));

    $allActiveListings = \App\Models\Listing::with(['page.sections', 'community'])
        ->where('is_active', true)
        ->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))
        ->when(!empty($listing?->id), fn($q) => $q->where('id', '!=', (int) $listing->id))
        ->orderBy('order', 'asc')
        ->orderBy('id', 'desc')
        ->get();

    $hasDualSubmitted = !empty($lcContent['dual_boxes_submitted']) || isset($lcContent['unselected_ids']);
    $rawSelectedIds = $lcContent['selected_ids'] ?? null;

    if ($hasDualSubmitted) {
        $selectedIds = is_array($rawSelectedIds) ? array_values(array_filter(array_map('intval', $rawSelectedIds))) : [];
        $byId = $allActiveListings->keyBy('id');
        $displayListingCards = collect();
        foreach ($selectedIds as $sid) {
            if ($byId->has($sid)) {
                $displayListingCards->push($byId->get($sid));
            }
        }
    } elseif (is_array($rawSelectedIds) && !empty($rawSelectedIds)) {
        $selectedIds = array_values(array_filter(array_map('intval', $rawSelectedIds)));
        $byId = $allActiveListings->keyBy('id');
        $displayListingCards = collect();
        foreach ($selectedIds as $sid) {
            if ($byId->has($sid)) {
                $displayListingCards->push($byId->get($sid));
            }
        }
    } else {
        $displayListingCards = $allActiveListings;
    }
@endphp

@section('title', trim((string) ($page?->meta_title ?? '')))
@section('meta_description', trim((string) ($page?->meta_description ?? '')))

@section('content')
<style>
    html, body { overflow-x: clip !important; max-width: 100%; }

    /* Hero Section matching Project Detail Hero */
    .fsListHeroSection {
        position: relative;
        width: 100%;
        min-height: 440px;
        display: flex;
        align-items: center;
        background: #f7f5f2;
        overflow: hidden;
        padding: 96px 0 64px 0;
    }
    .fsListHeroBg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center right;
        background-repeat: no-repeat;
        z-index: 1;
    }
    .fsListHeroOverlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(255,255,255,0.97) 0%, rgba(255,255,255,0.92) 45%, rgba(255,255,255,0.45) 75%, rgba(255,255,255,0.12) 100%);
        z-index: 2;
    }
    .fsListHeroContainer {
        position: relative;
        z-index: 3;
        max-width: 1440px;
        padding: 0 36px;
        width: 100%;
        margin: 0 auto;
    }
    .fsListHeroContent {
        max-width: 680px;
    }
    .fsListHeroBadge {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(191, 161, 106, 0.14);
        border: 1px solid rgba(191, 161, 106, 0.35);
        color: #9c7d46;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 16px;
    }
    .fsListHeroTitle {
        font-size: clamp(2rem, 3.6vw, 3.1rem);
        font-weight: 800;
        line-height: 1.15;
        color: #BFA16A;
        margin: 0 0 16px 0;
    }
    .fsListHeroSubtitle {
        font-size: 16px;
        line-height: 1.65;
        color: #4b5563;
        margin: 0 0 28px 0;
    }
    .fsListHeroBtnRow {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
    }
    .fsListBookBtn {
        background: #BFA16A;
        color: #ffffff;
        border: 1.5px solid #BFA16A;
        padding: 13px 26px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .fsListBookBtn:hover {
        background: #a98b55;
        border-color: #a98b55;
        transform: translateY(-1px);
    }
    .fsListWaBtn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: #1f2937;
        border: 1.5px solid #d1d5db;
        padding: 12px 24px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        text-decoration: none;
        transition: all 0.25s ease;
    }
    .fsListWaBtn:hover {
        background: #BFA16A;
        color: #ffffff;
        border-color: #BFA16A;
    }

    /* Main 2-Column Layout */
    .fsListingMainSection {
        padding: 42px 0 60px 0;
        background: #ffffff;
    }
    .fsListingContainer {
        max-width: 1440px;
        padding: 0 36px;
        margin: 0 auto;
    }
    .fsProjectGrid {
        display: flex;
        align-items: flex-start;
        gap: 36px;
        position: relative;
    }
    .fsProjectMainCol {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 30px;
        min-width: 0;
        max-width: 100%;
    }
    .fsProjectSidebarCol {
        width: 380px;
        flex-shrink: 0;
        position: -webkit-sticky;
        position: sticky;
        top: 85px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        z-index: 20;
    }

    /* Gallery Box */
    .fsListingGalleryMain {
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 12px;
        overflow: hidden;
        background: #f7f5f2;
        border: 1px solid #eeebe3;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.06);
    }
    .fsListingGalleryMain img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .fsListingGalleryThumbs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-top: 14px;
    }
    .fsListingThumbBtn {
        padding: 0;
        border: 2px solid transparent;
        border-radius: 10px;
        overflow: hidden;
        aspect-ratio: 16 / 10;
        background: #f7f5f2;
        cursor: pointer;
        transition: all 0.2s ease;
        opacity: 0.78;
    }
    .fsListingThumbBtn:hover {
        opacity: 1;
        border-color: rgba(191, 161, 106, 0.55);
    }
    .fsListingThumbBtn.is-active {
        opacity: 1;
        border-color: #BFA16A;
        box-shadow: 0 4px 12px rgba(191, 161, 106, 0.25);
    }
    .fsListingThumbBtn img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* Listing Highlights Grid */
    .fsListingSpecsBox {
        background: #ffffff;
        border: 1px solid #e7e1d6;
        border-radius: 12px;
        overflow: hidden;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    }
    .fsListingSpecCell {
        padding: 20px 22px;
        border-right: 1px solid #eee8dd;
        border-bottom: 1px solid #eee8dd;
        background: #ffffff;
    }
    .fsListingSpecCell:nth-child(4n) {
        border-right: none;
    }
    .fsListingSpecLabel {
        display: block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.9px;
        text-transform: uppercase;
        color: #8c7b65;
        margin-bottom: 6px;
    }
    .fsListingSpecValue {
        display: block;
        font-size: 16px;
        font-weight: 700;
        color: #1a1a1a;
    }

    /* Listing Content Body */
    .fsListingArticle {
        background: #ffffff;
        border-top: 1px solid #eee8dd;
        padding-top: 24px;
        font-size: 15.5px;
        line-height: 1.75;
        color: #374151;
    }
    .fsListingArticle h1, .fsListingArticle h2, .fsListingArticle h3 {
        color: #1a1a1a;
        font-weight: 700;
        margin: 18px 0 10px 0;
    }
    .fsListingArticle ul {
        padding-left: 20px;
        margin: 12px 0;
    }
    .fsListingArticle li {
        margin-bottom: 8px;
    }

    /* Amenities Box inside Main Column */
    .fsListingAmenitiesBox {
        background: #f7f5f2;
        border: 1px solid #ebe5da;
        border-radius: 12px;
        padding: 24px 26px;
    }
    .fsListingAmenitiesTitle {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 6px 0;
    }
    .fsListingAmenitiesSub {
        font-size: 14px;
        color: #6b7280;
        margin: 0 0 18px 0;
    }
    .fsListingFeaturesGrid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 20px;
    }
    .fsListingFeatureItem {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 14.5px;
        color: #1f2937;
        font-weight: 500;
    }
    .fsListingCheckIcon {
        flex-shrink: 0;
        margin-top: 3px;
        color: #BFA16A;
    }

    /* Location Section matching Project Detail Page */
    .fsLocRow {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 40px;
        align-items: start;
    }
    .fsLocText {
        text-align: left;
    }

    /* More Properties / Listing Cards Section */
    .fsMoreListingsSection {
        padding: 64px 0;
        background: #f7f5f2;
        border-top: 1px solid #ebe6dd;
    }
    .fsMoreListingsKicker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: #8c7b65;
        margin-bottom: 10px;
    }
    .fsMoreListingsKicker::before {
        content: "";
        display: inline-block;
        width: 24px;
        height: 2px;
        background: #BFA16A;
    }
    .fsMoreListingsHeading {
        font-size: clamp(1.75rem, 2.8vw, 2.4rem);
        font-weight: 800;
        color: #1a1a1a;
        margin: 0 0 32px 0;
    }
    .fsMoreListingsGrid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }
    .fsMoreListingCard {
        background: #ffffff;
        border: 1px solid #ebe5da;
        border-radius: 12px;
        overflow: hidden;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .fsMoreListingCard:hover {
        transform: translateY(-4px);
        border-color: #BFA16A;
        box-shadow: 0 10px 26px rgba(191, 161, 106, 0.16);
    }
    .fsMoreListingImgWrap {
        width: 100%;
        aspect-ratio: 16 / 10;
        overflow: hidden;
        background: #efeae2;
    }
    .fsMoreListingImgWrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .fsMoreListingCard:hover .fsMoreListingImgWrap img {
        transform: scale(1.04);
    }
    .fsMoreListingBody {
        padding: 18px 20px 20px 20px;
    }
    .fsMoreListingTitle {
        font-size: 16px;
        font-weight: 700;
        line-height: 1.45;
        color: #1a1a1a;
        margin: 0 0 8px 0;
    }
    .fsMoreListingDesc {
        font-size: 13.5px;
        line-height: 1.6;
        color: #6b7280;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 991px) {
        .fsProjectGrid { display: flex !important; flex-direction: column !important; align-items: stretch !important; }
        .fsProjectMainCol { width: 100% !important; max-width: 100% !important; min-width: 0 !important; }
        .fsProjectSidebarCol { width: 100% !important; margin-top: 24px !important; position: static !important; }
        .fsListingSpecsBox { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .fsListingSpecCell:nth-child(2n) { border-right: none; }
        .fsMoreListingsGrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
        .fsListHeroContainer, .fsListingContainer { padding: 0 16px; }
        .fsListHeroOverlay { background: rgba(255, 255, 255, 0.90); }
        .fsListingGalleryThumbs { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
        .fsListingFeaturesGrid { grid-template-columns: 1fr; }
        .fsLocRow { grid-template-columns: 1fr; gap: 24px; }
        .fsMoreListingsGrid { grid-template-columns: 1fr; }
    }
</style>

{{-- 1. Hero Section --}}
@if($showHero)
<section id="hero" class="fsListHeroSection">
    <div class="fsListHeroBg" style="background-image: url('{{ $heroBgUrl }}');"></div>
    <div class="fsListHeroOverlay"></div>
    <div class="fsListHeroContainer">
        <div class="fsListHeroContent">
            @if($listingBadge !== '')
                <div class="fsListHeroBadge">
                    <span>{{ $listingBadge }}</span>
                </div>
            @endif
            <h1 class="fsListHeroTitle">{{ $listingTitle }}</h1>
            @if($listingSubtitle !== '')
                <p class="fsListHeroSubtitle">{{ $listingSubtitle }}</p>
            @endif
            <div class="fsListHeroBtnRow">
                <button type="button" class="fsListBookBtn" onclick="document.querySelector('.fsProjectSidebarCol form, #contact')?.scrollIntoView({behavior: 'smooth'})">
                    BOOK CONSULTATION
                </button>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="fsListWaBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.316 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.818-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>WHATSAPP</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- 2. Main Two-Column Section: Gallery + Highlights + Content + Amenities | Sticky Side Form --}}
<section class="fsListingMainSection">
    <div class="fsListingContainer">
        <div class="fsProjectGrid">
            <div class="fsProjectMainCol">

                {{-- 2a. Project Gallery --}}
                @if($showGallery && !empty($galleryImages))
                <div id="listing-gallery">
                    <div class="fsListingGalleryMain">
                        <img id="fsListingMainImg" src="{{ $galleryImages[0]['src'] }}" alt="{{ $galleryImages[0]['alt'] }}">
                    </div>
                    @if(count($galleryImages) > 1)
                    <div class="fsListingGalleryThumbs">
                        @foreach($galleryImages as $gIdx => $gImg)
                            <button type="button"
                                    class="fsListingThumbBtn {{ $gIdx === 0 ? 'is-active' : '' }}"
                                    onclick="switchListingGalleryImage(this, '{{ $gImg['src'] }}', '{{ addslashes($gImg['alt']) }}')"
                                    aria-label="View {{ $gImg['alt'] }}">
                                <img src="{{ $gImg['src'] }}" alt="{{ $gImg['alt'] }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif

                {{-- 2b. Listing Highlights --}}
                @if($showHl && !empty($listingHighlights))
                <div id="listing-highlights" class="fsListingSpecsBox">
                    @foreach($listingHighlights as $spec)
                        @php
                            $specLabel = trim((string) ($spec['label'] ?? ''));
                            $specRawVal = trim((string) ($spec['value'] ?? ''));
                            if (str_contains(strtolower($specLabel), 'price')) {
                                $specDisplay = format_price_display($specRawVal);
                            } else {
                                $specDisplay = $specRawVal;
                            }
                        @endphp
                        <div class="fsListingSpecCell">
                            <span class="fsListingSpecLabel">{{ $specLabel }}</span>
                            <span class="fsListingSpecValue">{{ $specDisplay }}</span>
                        </div>
                    @endforeach
                </div>
                @endif

                {{-- 2c. Listing Content --}}
                @if($showContent && $listingHtml !== '')
                <article id="listing-content" class="fsListingArticle saimaDynamicContent">
                    {!! $listingHtml !!}
                </article>
                @endif

                {{-- 2d. Amenities --}}
                @if($showAm && !empty($amItems))
                <div id="listing-amenities" class="fsListingAmenitiesBox">
                    <h2 class="fsListingAmenitiesTitle">{{ $amTitle }}</h2>
                    @if($amSub !== '')
                        <p class="fsListingAmenitiesSub">{{ $amSub }}</p>
                    @endif
                    <div class="fsListingFeaturesGrid">
                        @foreach($amItems as $amItem)
                            <div class="fsListingFeatureItem">
                                <svg class="fsListingCheckIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>{{ $amItem['name'] ?? ($amItem['title'] ?? '') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

            {{-- Right Sticky Sidebar (Exact Website Form) --}}
            <aside class="fsProjectSidebarCol">
                @include('partials.sidebar-form-widget', ['project' => $listingContextObj])
            </aside>
        </div>
    </div>
</section>

{{-- 3. Location Section (Same Styling as Project Detail Page — NO Location Image) --}}
@if($showLoc && (!empty($locCategories) || $locSub !== ''))
<section class="GolfLocation-module__HavC9G__locationSection" id="location" style="padding: 56px 0 64px 0;">
    <div class="container">
        <div class="fsLocRow">
            <div class="fsLocText">
                <h2 style="font-size: 32px; font-weight: 700; color: #1a1a1a; margin: 0 0 12px 0;">{!! $locTitle ?: 'Location &amp; Connectivity' !!}</h2>
                @if($locSub !== '')
                    <p style="font-size: 15px; color: #666; margin: 0; line-height: 1.7;">{{ $locSub }}</p>
                @endif
            </div>
            @if(!empty($locCategories))
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @foreach($locCategories as $cIdx => $cat)
                    <div style="border: 1px solid #e0d7cb; border-radius: 8px; overflow: hidden; background: #fff;">
                        <button type="button"
                                onclick="const p = this.nextElementSibling; p.style.display = (p.style.display === 'none' ? 'block' : 'none');"
                                style="width: 100%; padding: 14px 18px; background: {{ $cIdx === 0 ? '#BFA16A' : '#f7f4f0' }}; color: {{ $cIdx === 0 ? '#fff' : '#333' }}; font-weight: 700; font-size: 15px; border: none; text-align: left; cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
                            <span>{{ $cat['name'] ?? '' }}</span>
                            <span style="font-size: 18px;">▾</span>
                        </button>
                        <div style="display: {{ $cIdx === 0 ? 'block' : 'none' }}; padding: 12px 18px;">
                            <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px;">
                                @foreach($cat['items'] ?? [] as $cItm)
                                    <li style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #eee; padding-bottom: 6px; font-size: 14px;">
                                        <span style="font-weight: 600; color: #222;">{{ $cItm['name'] ?? '' }}</span>
                                        <span style="color: #BFA16A; font-weight: 700; font-size: 13px;">{{ $cItm['time'] ?? '' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- 4. Dynamic Listing Cards (Title + Description only, CMS-controlled) --}}
@if($showCards && $displayListingCards->isNotEmpty())
<section class="fsMoreListingsSection" id="more-listings">
    <div class="fsListingContainer">
        @if($lcSubtitle !== '')
            <div class="fsMoreListingsKicker">{{ $lcSubtitle }}</div>
        @endif
        @if($lcHeading !== '')
            <h2 class="fsMoreListingsHeading">{{ $lcHeading }}</h2>
        @endif
        <div class="fsMoreListingsGrid">
            @foreach($displayListingCards as $card)
                <a href="{{ $card->url }}" class="fsMoreListingCard">
                    <div class="fsMoreListingImgWrap">
                        <img src="{{ $card->image_url }}" alt="{{ $card->title }}" loading="lazy">
                    </div>
                    <div class="fsMoreListingBody">
                        <h3 class="fsMoreListingTitle">{{ $card->title }}</h3>
                        @if($card->short_description !== '')
                            <p class="fsMoreListingDesc">{{ $card->short_description }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 5. Bottom Contact Form Section (Exact Website Contact Form) --}}
@if($showContact)
    @include('partials.contact')
@endif

<script>
    function switchListingGalleryImage(btn, src, alt) {
        var mainImg = document.getElementById('fsListingMainImg');
        if (mainImg) {
            mainImg.src = src;
            mainImg.alt = alt || '';
        }
        document.querySelectorAll('.fsListingThumbBtn').forEach(function (el) {
            el.classList.remove('is-active');
        });
        if (btn) {
            btn.classList.add('is-active');
        }
    }
</script>
@endsection
