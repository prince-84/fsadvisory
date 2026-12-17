@extends('layouts.app')

@php
    $page = $page ?? null;
    $heroSec = $page?->sections?->firstWhere('section_key', 'hero');
    $heroData = $heroSec ? ($heroSec->content ?? []) : [];
    $heroVisible = !$heroSec || ($heroSec->is_visible ?? true);

    $listHeroBadge = trim((string) ($heroData['badge'] ?? ''));
    $listHeroTitle = trim((string) ($heroData['title'] ?? ($heroData['heading'] ?? ''))) ?: 'Ready Properties & Verified Listings';
    $listHeroSubtitle = trim((string) ($heroData['subtitle'] ?? ($heroData['tagline'] ?? ''))) ?: 'Discover handpicked residential bungalows, modern apartments, and commercial properties across Karachi with verified documentation.';
    $rawHeroBg = trim((string) ($heroData['bg_image'] ?? '')) ?: '/images/al-naseem-villas/gallery-1.webp';
    $listHeroBg = (str_starts_with($rawHeroBg, 'http') || str_starts_with($rawHeroBg, '/')) ? $rawHeroBg : asset($rawHeroBg);

    $lcSec = $page?->sections?->firstWhere('section_key', 'listing_cards');
    $lcData = $lcSec ? ($lcSec->content ?? []) : [];
    $cardsVisible = !$lcSec || ($lcSec->is_visible ?? true);
    $cardsHeading = array_key_exists('heading', $lcData) ? trim((string) ($lcData['heading'] ?? '')) : 'Featured Property Listings';
    $cardsSubtitle = trim((string) ($lcData['subtitle'] ?? 'READY PROPERTIES'));

    $selectedListingIds = array_values(array_unique(array_filter(array_map('intval', (array) ($lcData['selected_ids'] ?? [])))));
    $unselectedListingIds = array_values(array_unique(array_filter(array_map('intval', (array) ($lcData['unselected_ids'] ?? [])))));
    $visibleListings = $listings->reject(fn($l) => in_array((int) $l->id, $unselectedListingIds, true))->values();
    if (!empty($selectedListingIds)) {
        $listingOrderMap = array_flip($selectedListingIds);
        $displayListings = $visibleListings->sortBy(function ($l) use ($listingOrderMap) {
            $id = (int) $l->id;
            return isset($listingOrderMap[$id]) ? $listingOrderMap[$id] : (100000 + $id);
        })->values();
    } elseif (!empty($lcData['dual_boxes_submitted'])) {
        $displayListings = collect();
    } else {
        $displayListings = $visibleListings;
    }

    $contentSec = $page?->sections?->firstWhere('section_key', 'content');
    $contentData = $contentSec ? ($contentSec->content ?? []) : [];
    $contentVisible = !$contentSec || ($contentSec->is_visible ?? true);
    $shortContentHtml = trim((string) ($contentData['intro'] ?? ''));
    $longContentHtml = trim((string) ($contentData['html'] ?? ($contentData['body'] ?? ($page?->body ?? ''))));

    $faqSec = $page?->sections?->firstWhere('section_key', 'faq');
    $faqVisible = !$faqSec || ($faqSec->is_visible ?? true);

    $contactSec = $page?->sections?->firstWhere('section_key', 'contact');
    $contactVisible = !$contactSec || ($contactSec->is_visible ?? true);

    $currentUrl = url()->current();
    $waUrl = 'https://wa.me/923322495575?text=' . rawurlencode("Hello FS Advisory, I am interested in your Property Listings.\n{$currentUrl}");
@endphp

@section('title', trim((string) ($page?->meta_title ?? '')))
@section('meta_description', trim((string) ($page?->meta_description ?? '')))

@section('content')
<style>
    html, body { overflow-x: clip !important; max-width: 100%; }

    /* 1. Hero Section (FS Advisory Theme) */
    .fsListingsHero {
        position: relative;
        width: 100%;
        min-height: 430px;
        display: flex;
        align-items: center;
        background: #f7f5f2;
        overflow: hidden;
        padding: 96px 0 64px 0;
    }
    .fsListingsHeroBg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center right;
        background-repeat: no-repeat;
        z-index: 1;
    }
    .fsListingsHeroOverlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(255,255,255,0.97) 0%, rgba(255,255,255,0.92) 45%, rgba(255,255,255,0.45) 75%, rgba(255,255,255,0.12) 100%);
        z-index: 2;
    }
    .fsListingsContainer {
        position: relative;
        z-index: 3;
        max-width: 1440px;
        padding: 0 36px;
        width: 100%;
        margin: 0 auto;
    }
    .fsListingsHeroContent {
        max-width: 680px;
    }
    .fsListingsHeroBadge {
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
    .fsListingsHeroTitle {
        font-size: clamp(2rem, 3.6vw, 3.1rem);
        font-weight: 800;
        line-height: 1.15;
        color: #BFA16A;
        margin: 0 0 16px 0;
    }
    .fsListingsHeroSub {
        font-size: 16px;
        line-height: 1.65;
        color: #4b5563;
        margin: 0 0 28px 0;
    }
    .fsListingsHeroBtns {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
    }
    .fsListingsBtnPrimary {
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
    .fsListingsBtnPrimary:hover {
        background: #a98b55;
        border-color: #a98b55;
        transform: translateY(-1px);
    }
    .fsListingsBtnWa {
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
    .fsListingsBtnWa:hover {
        background: #BFA16A;
        color: #ffffff;
        border-color: #BFA16A;
    }

    /* 2. Short Content Section */
    .fsListingsShortSection {
        padding: 48px 0 24px 0;
        background: #ffffff;
    }
    .fsListingsRichContent {
        font-size: 15.5px;
        line-height: 1.75;
        color: #374151;
    }
    .fsListingsRichContent h1, .fsListingsRichContent h2, .fsListingsRichContent h3 {
        color: #1a1a1a;
        font-weight: 700;
        margin: 0 0 12px 0;
    }
    .fsListingsRichContent p {
        margin: 0 0 14px 0;
    }
    .fsListingsRichContent ul {
        padding-left: 20px;
        margin: 12px 0;
    }
    .fsListingsRichContent li {
        margin-bottom: 8px;
    }

    /* 3. Listing Cards Grid (3 Columns x 3 Rows + Show More) */
    .fsListingsGridSection {
        padding: 40px 0 64px 0;
        background: #f7f5f2;
        border-top: 1px solid #ebe6dd;
        border-bottom: 1px solid #ebe6dd;
    }
    .fsListingsKicker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: #8c7b65;
        margin-bottom: 8px;
    }
    .fsListingsKicker::before {
        content: "";
        display: inline-block;
        width: 24px;
        height: 2px;
        background: #BFA16A;
    }
    .fsListingsHeading {
        font-size: clamp(1.75rem, 2.8vw, 2.35rem);
        font-weight: 800;
        color: #1a1a1a;
        margin: 0 0 32px 0;
    }
    .fsListingsGrid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }
    .fsListingCatalogCard {
        background: #ffffff;
        border: 1px solid #ebe5da;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .fsListingCatalogCard:hover {
        transform: translateY(-4px);
        border-color: #BFA16A;
        box-shadow: 0 12px 28px rgba(191, 161, 106, 0.16);
    }
    .fsListingCatalogCard.is-hidden-card {
        display: none;
    }
    .fsListingCardImgBox {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        overflow: hidden;
        background: #efeae2;
    }
    .fsListingCardImgBox img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .fsListingCatalogCard:hover .fsListingCardImgBox img {
        transform: scale(1.04);
    }
    .fsListingCardBadges {
        position: absolute;
        top: 14px;
        left: 14px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        z-index: 2;
    }
    .fsListingCardBadge {
        background: #BFA16A;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 999px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
    }
    .fsListingCardBody {
        padding: 20px 22px 22px 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .fsListingCardTitle {
        font-size: 18px;
        font-weight: 700;
        line-height: 1.4;
        color: #1a1a1a;
        margin: 0 0 6px 0;
    }
    .fsListingCardTitle a {
        color: inherit;
        text-decoration: none;
    }
    .fsListingCardTitle a:hover {
        color: #BFA16A;
    }
    .fsListingCardMeta {
        font-size: 13px;
        color: #8c7b65;
        font-weight: 500;
        margin: 0 0 16px 0;
    }
    .fsListingCardSpecs {
        display: flex;
        flex-direction: column;
        margin-bottom: 18px;
    }
    .fsListingCardSpecRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 0;
        border-bottom: 1px dashed #e5dfd5;
        font-size: 13.5px;
    }
    .fsListingCardSpecRow:last-child {
        border-bottom: none;
    }
    .fsListingCardSpecKey {
        color: #6b7280;
        font-weight: 500;
    }
    .fsListingCardSpecVal {
        color: #1a1a1a;
        font-weight: 700;
        text-align: right;
    }
    .fsListingCardActions {
        margin-top: auto;
        padding-top: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    #fsListingsCardsGrid .fsListingViewBtn,
    #fsListingsCardsGrid .fsListingViewBtn span,
    #fsListingsCardsGrid .fsListingViewBtn:hover,
    #fsListingsCardsGrid .fsListingViewBtn:hover span {
        color: #ffffff !important;
        text-decoration: none !important;
    }
    .fsListingViewBtn {
        flex: 1 1 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: #BFA16A !important;
        color: #ffffff !important;
        border: 1.5px solid #BFA16A !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.7px !important;
        padding: 10px 14px !important;
        border-radius: 999px !important;
        text-decoration: none !important;
        box-shadow: 0 4px 14px rgba(191, 161, 106, 0.35) !important;
        transition: all 0.25s ease !important;
        white-space: nowrap !important;
    }
    .fsListingViewBtn:hover {
        background: #aa8d58 !important;
        border-color: #aa8d58 !important;
        color: #ffffff !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 18px rgba(191, 161, 106, 0.5) !important;
    }
    #fsListingsCardsGrid .fsListingWaBtn,
    #fsListingsCardsGrid .fsListingWaBtn span {
        color: #1f2937 !important;
        text-decoration: none !important;
    }
    .fsListingWaBtn {
        flex: 1 1 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        background: #ffffff !important;
        color: #1f2937 !important;
        border: 1.5px solid #d1d5db !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.7px !important;
        padding: 10px 14px !important;
        border-radius: 999px !important;
        text-decoration: none !important;
        transition: all 0.25s ease !important;
        white-space: nowrap !important;
    }
    .fsListingWaBtn:hover {
        background: #BFA16A !important;
        border-color: #BFA16A !important;
        color: #ffffff !important;
        transform: translateY(-2px) !important;
    }
    #fsListingsCardsGrid .fsListingWaBtn:hover,
    #fsListingsCardsGrid .fsListingWaBtn:hover span,
    #fsListingsCardsGrid .fsListingWaBtn:hover svg {
        color: #ffffff !important;
        fill: #ffffff !important;
    }

    .fsListingsShowMoreWrap {
        text-align: center;
        margin-top: 36px;
    }
    .fsListingsShowMoreBtn {
        background: #BFA16A !important;
        color: #ffffff !important;
        border: 1.5px solid #BFA16A !important;
        padding: 13px 34px !important;
        border-radius: 999px !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        letter-spacing: 0.5px !important;
        cursor: pointer !important;
        box-shadow: 0 4px 14px rgba(191, 161, 106, 0.35) !important;
        transition: all 0.25s ease !important;
    }
    .fsListingsShowMoreBtn:hover {
        background: #aa8d58 !important;
        border-color: #aa8d58 !important;
        color: #ffffff !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 18px rgba(191, 161, 106, 0.5) !important;
    }

    /* 4. Long Content Section */
    .fsListingsLongSection {
        padding: 56px 0;
        background: #ffffff;
    }

    @media (max-width: 991px) {
        .fsListingsGrid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 768px) {
        .fsListingsContainer { padding: 0 16px; }
        .fsListingsHeroOverlay { background: rgba(255, 255, 255, 0.90); }
        .fsListingsGrid {
            grid-template-columns: 1fr;
        }
    }
</style>

{{-- 1. Hero Section --}}
@if($heroVisible)
<section id="hero" class="fsListingsHero">
    <div class="fsListingsHeroBg" style="background-image: url('{{ $listHeroBg }}');"></div>
    <div class="fsListingsHeroOverlay"></div>
    <div class="fsListingsContainer">
        <div class="fsListingsHeroContent">
            @if($listHeroBadge !== '')
                <div class="fsListingsHeroBadge"><span>{{ $listHeroBadge }}</span></div>
            @endif
            <h1 class="fsListingsHeroTitle">{{ $listHeroTitle }}</h1>
            @if($listHeroSubtitle !== '')
                <p class="fsListingsHeroSub">{{ $listHeroSubtitle }}</p>
            @endif
            <div class="fsListingsHeroBtns">
                <button type="button" class="fsListingsBtnPrimary" onclick="document.getElementById('listings-grid')?.scrollIntoView({behavior: 'smooth'})">
                    EXPLORE LISTINGS
                </button>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="fsListingsBtnWa">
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

{{-- 2. Short Content (with inline See More -> Long Content) --}}
@if($contentVisible && strip_tags($shortContentHtml) !== '')
<section class="fsListingsShortSection">
    <div class="fsListingsContainer">
        <div class="fsListingsRichContent saimaDynamicContent">
            @php
                $finalShortContent = trim($shortContentHtml);
                if (strip_tags($longContentHtml) !== '') {
                    $inlineSeeMoreHtml = '<a href="#listingsLongContentSection" onclick="event.preventDefault(); document.getElementById(\'listingsLongContentSection\')?.scrollIntoView({behavior:\'smooth\'});" style="display: inline; color: #BFA16A; font-weight: 700; text-decoration: none; margin-left: 6px; cursor: pointer; white-space: nowrap; font-size: 15.5px;">See More &darr;</a>';
                    if (str_contains($finalShortContent, '</p>')) {
                        $lastPos = strrpos($finalShortContent, '</p>');
                        $finalShortContent = substr_replace($finalShortContent, ' ' . $inlineSeeMoreHtml . '</p>', $lastPos, 4);
                    } else {
                        $finalShortContent .= ' ' . $inlineSeeMoreHtml;
                    }
                }
            @endphp
            {!! $finalShortContent !!}
        </div>
    </div>
</section>
@endif

{{-- 3. Listing Cards (3x3 Grid + Show More Button) --}}
@if($cardsVisible && $displayListings->isNotEmpty())
<section id="listings-grid" class="fsListingsGridSection">
    <div class="fsListingsContainer">
        @if($cardsSubtitle !== '')
            <div class="fsListingsKicker">{{ $cardsSubtitle }}</div>
        @endif
        @if($cardsHeading !== '')
            <h2 class="fsListingsHeading">{{ $cardsHeading }}</h2>
        @endif

        <style>
            .fsListingsCatBar {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 24px;
            }
            .fsListingsCatBar .hlCatBtn {
                background: #ffffff !important;
                color: #374151 !important;
                border: 1.5px solid #e2e8f0 !important;
                border-radius: 999px !important;
                padding: 8px 18px !important;
                font-size: 13.5px !important;
                font-weight: 600 !important;
                cursor: pointer;
                box-shadow: none !important;
                transition: all 0.2s ease;
            }
            .fsListingsCatBar .hlCatBtn:hover,
            .fsListingsCatBar .hlCatBtn.is-active {
                background: #BFA16A !important;
                border-color: #BFA16A !important;
                color: #ffffff !important;
                box-shadow: 0 4px 12px rgba(191, 161, 106, 0.28) !important;
            }
        </style>
        <div class="fsListingsCatBar" id="fsListingsCatBar">
            <button type="button" class="hlCatBtn is-active" data-cat="all">All</button>
            <button type="button" class="hlCatBtn" data-cat="residential">Residential</button>
            <button type="button" class="hlCatBtn" data-cat="villas">Villas</button>
            <button type="button" class="hlCatBtn" data-cat="bungalows">Bungalows</button>
            <button type="button" class="hlCatBtn" data-cat="plots">Plots</button>
        </div>

        <div class="fsListingsGrid" id="fsListingsCardsGrid">
            @foreach($displayListings as $lIdx => $item)
                @php
                    $specs = $item->card_specs;
                    $metaParts = array_values(array_filter([
                        $specs['type'] ?? '',
                        $specs['area'] ?? '',
                        $specs['city'] ?? '',
                    ]));
                    $cardBadges = is_array($item->badges) && !empty($item->badges)
                        ? array_values(array_filter(array_map('trim', $item->badges)))
                        : ['FOR SALE'];
                    $itemCat = strtolower(trim((string) ($item->category ?? '')));
                @endphp
                <article class="fsListingCatalogCard {{ $lIdx >= 9 ? 'is-hidden-card' : '' }}" data-category="{{ $itemCat }}">
                    <a href="{{ $item->url }}" class="fsListingCardImgBox">
                        <div class="fsListingCardBadges">
                            @foreach(array_slice($cardBadges, 0, 2) as $cBadge)
                                <span class="fsListingCardBadge">{{ $cBadge }}</span>
                            @endforeach
                        </div>
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                    </a>
                    <div class="fsListingCardBody">
                        <h3 class="fsListingCardTitle">
                            <a href="{{ $item->url }}">{{ $item->title }}</a>
                        </h3>
                        @if(!empty($metaParts))
                            <p class="fsListingCardMeta">{{ implode(' · ', $metaParts) }}</p>
                        @endif

                        <div class="fsListingCardSpecs">
                            @if(($specs['price'] ?? '') !== '')
                                <div class="fsListingCardSpecRow">
                                    <span class="fsListingCardSpecKey">Price</span>
                                    <span class="fsListingCardSpecVal">{{ $specs['price'] }}</span>
                                </div>
                            @endif
                            @if(($specs['size'] ?? '') !== '')
                                <div class="fsListingCardSpecRow">
                                    <span class="fsListingCardSpecKey">Size</span>
                                    <span class="fsListingCardSpecVal">{{ $specs['size'] }}</span>
                                </div>
                            @endif
                            @if(($specs['bedrooms'] ?? '') !== '')
                                <div class="fsListingCardSpecRow">
                                    <span class="fsListingCardSpecKey">Bedrooms</span>
                                    <span class="fsListingCardSpecVal">{{ $specs['bedrooms'] }}</span>
                                </div>
                            @endif
                        </div>

                        @php
                            $cardPublicUrl = $item->url;
                            $cardWaMsg = "Hello FS Advisory, I am interested in {$item->title}. Please share details.\n{$cardPublicUrl}";
                            $cardWaUrl = 'https://wa.me/923322495575?text=' . rawurlencode($cardWaMsg);
                        @endphp
                        <div class="fsListingCardActions">
                            <a href="{{ $item->url }}" class="fsListingViewBtn" style="color: #ffffff !important; text-decoration: none !important;"><span style="color: #ffffff !important;">View property</span></a>
                            <a href="{{ $cardWaUrl }}" target="_blank" rel="noopener noreferrer" class="fsListingWaBtn" style="text-decoration: none !important;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.316 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.818-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div id="fsListingsCatEmptyMsg" style="display: none; text-align: center; padding: 36px 20px; color: #64748b; font-size: 15px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; margin-top: 12px;">
            No properties found in this category yet.
        </div>

        @if($displayListings->count() > 9)
            <div class="fsListingsShowMoreWrap" id="fsListingsShowMoreWrap">
                <button type="button" class="fsListingsShowMoreBtn" onclick="showMoreListingsCards()">
                    Show More
                </button>
            </div>
        @endif
    </div>
</section>
@endif

{{-- 4. Long Content --}}
@if($contentVisible && strip_tags($longContentHtml) !== '')
<section id="listingsLongContentSection" class="fsListingsLongSection">
    <div class="fsListingsContainer">
        <div class="fsListingsRichContent saimaDynamicContent">
            {!! $longContentHtml !!}
        </div>
    </div>
</section>
@endif

{{-- 5. FAQs --}}
@if($faqVisible)
    @include('partials.faq', ['page' => $page, 'slug' => ltrim((string) ($page?->slug ?? \App\Models\Page::listingsMainSlug()), '/')])
@endif

{{-- 6. Contact Form --}}
@if($contactVisible)
    @include('partials.contact')
@endif

<script>
    (function () {
        var grid = document.getElementById('fsListingsCardsGrid');
        var btns = document.querySelectorAll('#fsListingsCatBar .hlCatBtn');
        var wrap = document.getElementById('fsListingsShowMoreWrap');
        var emptyMsg = document.getElementById('fsListingsCatEmptyMsg');
        var cards = grid ? Array.from(grid.querySelectorAll('.fsListingCatalogCard')) : [];
        var activeCat = 'all';
        var limit = 9;

        function applyListingsFilter() {
            var shown = 0;
            var totalMatch = 0;

            cards.forEach(function (card) {
                var cCat = (card.getAttribute('data-category') || '').toLowerCase();
                var ok = activeCat === 'all' || cCat === activeCat;
                if (!ok) {
                    card.classList.add('is-hidden-card');
                    return;
                }
                totalMatch++;
                if (activeCat === 'all' && shown >= limit) {
                    card.classList.add('is-hidden-card');
                } else {
                    card.classList.remove('is-hidden-card');
                    shown++;
                }
            });

            if (emptyMsg) {
                emptyMsg.style.display = totalMatch === 0 ? 'block' : 'none';
            }
            if (wrap) {
                wrap.style.display = (activeCat === 'all' && totalMatch > limit) ? 'block' : 'none';
            }
        }

        btns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                btns.forEach(function (b) { b.classList.remove('is-active'); });
                btn.classList.add('is-active');
                activeCat = (btn.getAttribute('data-cat') || 'all').toLowerCase();
                applyListingsFilter();
            });
        });

        window.showMoreListingsCards = function () {
            limit += 9;
            applyListingsFilter();
        };
    })();
</script>
@endsection

