@extends('layouts.app')

@php
    $page = $page ?? null;
    $heroSec = $page?->sections?->firstWhere('section_key', 'hero');
    $heroData = $heroSec ? ($heroSec->content ?? []) : [];
    $heroVisible = !$heroSec || ($heroSec->is_visible ?? true);

    $guideHeroEyebrow = !empty(trim((string) ($heroData['badge'] ?? '')))
        ? trim((string) $heroData['badge'])
        : 'FS ADVISORY GUIDES';
    $guideHeroTitle = !empty(trim((string) ($heroData['title'] ?? ($heroData['heading'] ?? ''))))
        ? trim((string) ($heroData['title'] ?? $heroData['heading']))
        : 'Property Guides Karachi';
    $guideHeroSubtitle = !empty(trim((string) ($heroData['subtitle'] ?? ($heroData['tagline'] ?? ''))))
        ? trim((string) ($heroData['subtitle'] ?? $heroData['tagline']))
        : 'Step by step guides to buying, investing and checking property in Karachi, written from verified project prices, payment plans and document checks.';
    $rawHeroBg = trim((string) ($heroData['bg_image'] ?? ''));
    $guideHeroBg = $rawHeroBg !== ''
        ? ((str_starts_with($rawHeroBg, 'http') || str_starts_with($rawHeroBg, '/')) ? $rawHeroBg : asset($rawHeroBg))
        : asset('images/Hudayriyat-Island---Marsana-East-Beach---Sign---Sunset-2.webp');

    $commSec = $page?->sections?->firstWhere('section_key', 'communities');
    $commData = $commSec ? ($commSec->content ?? []) : [];
    $topicsVisible = !$commSec || ($commSec->is_visible ?? true);
    $topicsHeading = !empty(trim((string) ($commData['heading'] ?? '')))
        ? trim((string) $commData['heading'])
        : 'Browse Guides by Topic';

    // Guide cards shown above the content: hide explicitly unselected guides, keep saved order, and auto-include newly published guides
    $selectedGuideIds = array_values(array_unique(array_filter(array_map('intval', (array) ($commData['selected_ids'] ?? ($commData['project_ids'] ?? []))))));
    $unselectedGuideIds = array_values(array_unique(array_filter(array_map('intval', (array) ($commData['unselected_ids'] ?? [])))));
    $visibleGuides = $guides->reject(fn($g) => in_array((int) $g->id, $unselectedGuideIds, true))->values();
    if (!empty($selectedGuideIds)) {
        $guideOrderMap = array_flip($selectedGuideIds);
        $catalogGuides = $visibleGuides->sortBy(function ($g) use ($guideOrderMap) {
            $id = (int) $g->id;
            return isset($guideOrderMap[$id]) ? $guideOrderMap[$id] : (100000 + $id);
        })->values();
    } else {
        $catalogGuides = $visibleGuides;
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
    $faqSub = (string) ($faqData['subtitle'] ?? ($faqData['description'] ?? ''));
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

    $pageMetaTitle = $page?->meta_title ?: 'Property Guides Karachi | FS Real Estate Advisory';
    $pageMetaDesc  = $page?->meta_description ?: 'Step by step guides to buying, investing and checking property in Karachi, written from verified project prices, payment plans and document checks.';
@endphp

@section('title', $pageMetaTitle)
@section('meta_description', $pageMetaDesc)

@section('content')
@php
    $totalGuides = $guides->count();
    $featuredGuide = $guides->first();
    $featuredTitle = $featuredGuide ? $featuredGuide->title : 'Karachi Property Complete Guide';
    $featuredImg = asset('images/hudayriyat-overview.webp');
    $featuredExcerpt = '';

    if ($featuredGuide && $featuredGuide->page) {
        $fgHero = $featuredGuide->page->sections->firstWhere('section_key', 'hero');
        $fgContent = $featuredGuide->page->sections->firstWhere('section_key', 'content');
        $heroTitle = trim((string) ($fgHero->content['title'] ?? ''));
        if ($heroTitle !== '') {
            $featuredTitle = $heroTitle;
        }
        $heroBg = trim((string) ($fgHero->content['bg_image'] ?? ''));
        if ($heroBg !== '' && (str_starts_with($heroBg, 'http') || file_exists(public_path(ltrim($heroBg, '/'))))) {
            $featuredImg = str_starts_with($heroBg, 'http') ? $heroBg : asset(ltrim($heroBg, '/'));
        }
        $heroSub = trim((string) ($fgHero->content['subtitle'] ?? ''));
        if ($heroSub !== '') {
            $featuredExcerpt = $heroSub;
        } elseif ($fgContent) {
            $rawHtml = (string) ($fgContent->content['short_content'] ?? $fgContent->content['html'] ?? $fgContent->content['body'] ?? '');
            $plain = trim(preg_replace('/\s+/', ' ', strip_tags($rawHtml)));
            if ($plain !== '') {
                $featuredExcerpt = \Illuminate\Support\Str::limit($plain, 170);
            }
        }
    }
@endphp

<style>
    .guideHeroSection {
        position: relative;
        width: 100%;
        min-height: 360px;
        display: flex;
        align-items: center;
        background-image: url('{{ asset('images/Hudayriyat-Island---Marsana-East-Beach---Sign---Sunset-2.webp') }}');
        background-size: cover;
        background-position: center;
        padding: 120px 0 64px 0;
        overflow: hidden;
    }
    .guideHeroOverlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(15, 23, 42, 0.88) 0%, rgba(15, 23, 42, 0.72) 55%, rgba(15, 23, 42, 0.45) 100%);
        z-index: 1;
    }
    .guideHeroInner {
        position: relative;
        z-index: 2;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
        width: 100%;
    }
    .guideHeroEyebrow {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #d4b882;
        margin-bottom: 12px;
    }
    .guideHeroTitle {
        font-size: 46px;
        font-weight: 700;
        color: #ffffff !important;
        margin: 0 0 14px 0;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }
    .guideHeroSub {
        font-size: 16.5px;
        color: rgba(255, 255, 255, 0.88);
        max-width: 620px;
        line-height: 1.65;
        margin: 0 0 22px 0;
    }
    .guideHeroMeta {
        font-size: 13.5px;
        font-weight: 600;
        color: #d4b882;
    }

    /* Section 2: Featured Guide Card */
    .guideFeaturedSection {
        background: #f8fafc;
        padding: 48px 0 64px 0;
    }
    .guideFeaturedContainer {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
    }
    .guideFeaturedCard {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        align-items: stretch;
    }
    .guideFeaturedImgWrap {
        position: relative;
        min-height: 380px;
        background: #0f172a;
        overflow: hidden;
    }
    .guideFeaturedImgWrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .guideFeaturedBody {
        padding: 36px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
    }
    .guideFeaturedBadge {
        display: inline-block;
        background: #c5a874;
        color: #1f2937;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 6px 12px;
        border-radius: 6px;
        margin-bottom: 18px;
    }
    .guideFeaturedTitle {
        font-size: 30px;
        font-weight: 700;
        color: #BFA16A !important;
        line-height: 1.25;
        margin: 0 0 14px 0;
    }
    .guideFeaturedExcerpt {
        font-size: 15px;
        color: #4b5563;
        line-height: 1.65;
        margin: 0 0 20px 0;
    }
    .guideFeaturedMeta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 16px;
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 14px;
    }
    .guideFeaturedMeta strong {
        color: #111827;
        font-weight: 600;
    }
    .guideFeaturedLiveBadge {
        display: inline-block;
        background: #ecfdf5;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 5px 10px;
        border-radius: 5px;
        margin-bottom: 24px;
    }
    .guideFeaturedBtn {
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
    .guideFeaturedBtn:hover {
        background: #BFA16A;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    /* Section 3: Filter Pills & Guide Cards Grid */
    .guideCatalogSection {
        background: #ffffff;
        padding: 48px 0 76px 0;
        border-top: 1px solid #f1f5f9;
    }
    .guideCatalogContainer {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
    }
    .guideFilterBar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 32px;
        align-items: center;
    }
    #guideFilterBar button.guideFilterPill {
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
    #guideFilterBar button.guideFilterPill:hover,
    #guideFilterBar button.guideFilterPill.is-active {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        color: #ffffff !important;
        border-color: #BFA16A !important;
        box-shadow: 0 4px 12px rgba(191, 161, 106, 0.3) !important;
    }
    .guideCardsGrid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 26px;
    }
    .guideCardTopLeftBadge {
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
    .guideCardEmpty {
        display: none;
        padding: 44px 20px;
        text-align: center;
        color: #64748b;
        font-size: 15px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
    }
    .showMoreGuidesContainer {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 46px;
        padding-bottom: 10px;
    }
    .showMoreGuidesBtn {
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
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .showMoreGuidesBtn:hover {
        background: #aa8d58 !important;
        border-color: #aa8d58 !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(191, 161, 106, 0.45);
    }
    .showMoreGuidesBtn:active {
        transform: translateY(0);
        box-shadow: 0 2px 8px rgba(191, 161, 106, 0.3);
    }
    .showMoreGuidesBtn .showMoreIcon {
        transition: transform 0.3s ease;
    }
    .showMoreGuidesBtn:hover .showMoreIcon {
        transform: translateY(2px);
    }
    @keyframes fadeInGuideCard {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .guideCatalogCard.card-just-revealed {
        animation: fadeInGuideCard 0.45s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
    }

    @media (max-width: 991px) {
        .guideHeroInner, .guideFeaturedContainer, .guideCatalogContainer {
            padding: 0 20px;
        }
        .guideHeroTitle {
            font-size: 34px;
        }
        .guideFeaturedCard {
            grid-template-columns: 1fr;
        }
        .guideCardsGrid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 640px) {
        .guideCardsGrid {
            grid-template-columns: 1fr;
        }
        .guideFeaturedImgWrap {
            min-height: 240px;
        }
        .guideFeaturedBody {
            padding: 26px 22px;
        }
        .guideFeaturedTitle {
            font-size: 24px;
        }
    }

    /* Section 4: Browse Guides by Topic (Dynamic Category & Latest Guide Summary) */
    .guideTopicsSection {
        background: #f8fafc;
        padding: 64px 0 84px 0;
        border-top: 1px solid #e5e7eb;
    }
    .guideTopicsContainer {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
    }
    .guideTopicsHeader {
        margin-bottom: 32px;
    }
    .guideTopicsTitle {
        font-size: 32px;
        font-weight: 700;
        color: #BFA16A !important;
        margin: 0 0 10px 0;
        line-height: 1.25;
        letter-spacing: -0.015em;
    }
    .guideTopicsSub {
        font-size: 15px;
        color: #4b5563;
        max-width: 560px;
        line-height: 1.6;
        margin: 0;
    }
    .guideTopicsGrid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
    }
    .guideTopicCard {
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
    .guideTopicCard:hover {
        border-color: #BFA16A;
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }
    .guideTopicName {
        font-size: 17.5px;
        font-weight: 700;
        color: #BFA16A !important;
        margin: 0 0 6px 0;
        line-height: 1.3;
    }
    .guideTopicCount {
        font-size: 13.5px;
        font-weight: 700;
        color: #BFA16A;
        margin: 0 0 14px 0;
    }
    .guideTopicLatestTitle {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #1f2937 !important;
        line-height: 1.4;
        margin: 0 0 6px 0;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .guideTopicLatestTitle:hover {
        color: #BFA16A !important;
    }
    .guideTopicLatestExcerpt {
        font-size: 13px;
        color: #64748b;
        line-height: 1.55;
        margin: 0 0 18px 0;
    }
    .guideTopicEmptyText {
        font-size: 13px;
        color: #94a3b8;
        line-height: 1.55;
        margin: 0 0 18px 0;
    }
    .guideTopicAction {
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
    .guideTopicAction:hover {
        color: #BFA16A !important;
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
        gap: 9px;
    }
    .guideTopicActionMuted {
        margin-top: auto;
        font-size: 13px;
        font-weight: 600;
        color: #94a3b8;
    }
    @media (max-width: 1140px) {
        .guideTopicsGrid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    @media (max-width: 991px) {
        .guideTopicsContainer {
            padding: 0 20px;
        }
    }
    @media (max-width: 768px) {
        .guideTopicsGrid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .guideTopicsTitle {
            font-size: 26px;
        }
    }
    @media (max-width: 520px) {
        .guideTopicsGrid {
            grid-template-columns: 1fr;
        }
    }

    /* Section 5: Static Long Content / Editorial Info Grid */
    .guideInfoSection {
        background: #ffffff;
        padding: 68px 0 84px 0;
        border-top: 1px solid #e5e7eb;
    }
    .guideInfoContainer {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 36px;
    }
    .guideInfoGrid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 44px 56px;
        align-items: start;
    }
    .guideInfoHeading {
        font-size: 22px;
        font-weight: 700;
        color: #BFA16A !important;
        margin: 0 0 14px 0;
        line-height: 1.3;
    }
    .guideInfoText {
        font-size: 14.5px;
        color: #4b5563;
        line-height: 1.75;
        margin: 0;
    }
    .guideChecksGrid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    .guideCheckCard {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 14px 16px;
    }
    .guideCheckTitle {
        font-size: 14px;
        font-weight: 700;
        color: #BFA16A !important;
        margin: 0 0 4px 0;
    }
    .guideCheckDesc {
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
        margin: 0;
    }
    .guideSituationList {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .guideSituationItem {
        padding: 11px 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        line-height: 1.6;
        color: #374151;
    }
    .guideSituationItem:first-child {
        padding-top: 2px;
    }
    .guideSituationItem:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .guideSituationLabel {
        font-weight: 700;
        color: #111827;
    }
    .guideSituationLink {
        color: #BFA16A !important;
        font-weight: 500;
        text-decoration: underline;
        text-underline-offset: 3px;
        transition: color 0.2s ease;
    }
    .guideSituationLink:hover {
        color: #aa8d58 !important;
    }
    @media (max-width: 991px) {
        .guideInfoContainer {
            padding: 0 20px;
        }
        .guideInfoGrid {
            grid-template-columns: 1fr;
            gap: 36px;
        }
    }
    @media (max-width: 520px) {
        .guideChecksGrid {
            grid-template-columns: 1fr;
        }
    }

    /* Rich Summernote HTML support for CMS Content on Guides Main Page */
    .guideCmsRichContent {
        font-size: 15px;
        color: #374151;
        line-height: 1.75;
        max-width: 100%;
    }
    .guideCmsRichContent h1 { font-size: 32px; font-weight: 700; color: #BFA16A !important; margin: 28px 0 14px 0; line-height: 1.25; }
    .guideCmsRichContent h2 { font-size: 26px; font-weight: 700; color: #BFA16A !important; margin: 26px 0 12px 0; line-height: 1.3; }
    .guideCmsRichContent h3 { font-size: 21px; font-weight: 700; color: #BFA16A !important; margin: 22px 0 10px 0; line-height: 1.35; }
    .guideCmsRichContent h4 { font-size: 17px; font-weight: 700; color: #BFA16A !important; margin: 18px 0 8px 0; line-height: 1.4; }
    .guideCmsRichContent h1:first-child,
    .guideCmsRichContent h2:first-child,
    .guideCmsRichContent h3:first-child { margin-top: 0; }
    .guideCmsRichContent p { margin: 0 0 16px 0; }
    .guideCmsRichContent p:last-child { margin-bottom: 0; }
    .guideCmsRichContent ul { list-style-type: disc !important; padding-left: 26px !important; margin: 14px 0 18px 0 !important; }
    .guideCmsRichContent ol { list-style-type: decimal !important; padding-left: 26px !important; margin: 14px 0 18px 0 !important; }
    .guideCmsRichContent li { display: list-item !important; margin-bottom: 6px !important; line-height: 1.7 !important; }
    .guideCmsRichContent a { color: #BFA16A !important; text-decoration: underline !important; font-weight: 600 !important; }
    .guideCmsRichContent a:hover { color: #aa8d58 !important; }
    .guideCmsRichContent blockquote { border-left: 3px solid #BFA16A; padding: 10px 16px; margin: 18px 0; background: #f8fafc; color: #475569; font-style: italic; }
    .guideCmsRichContent img { max-width: 100%; height: auto; border-radius: 10px; margin: 18px 0; display: block; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08); }
    html, body { max-width: 100%; overflow-x: clip; }
    .guideCmsRichContent { max-width: 100%; min-width: 0; overflow-wrap: break-word; }
    .guideTableWrap { width: 100%; max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; margin: 22px 0; }
    .guideTableWrap table { margin-top: 0 !important; margin-bottom: 0 !important; }
    .guideCmsRichContent table { width: 100%; border-collapse: collapse; margin: 22px 0; font-size: 14px; background: #ffffff; border: 1px solid #e5e7eb; }
    .guideCmsRichContent th,
    .guideCmsRichContent td { border: 1px solid #e5e7eb; padding: 11px 14px; text-align: left; vertical-align: top; }
    .guideCmsRichContent th { background: #f8fafc; font-weight: 700; color: #111827; }
</style>

<!-- 1. Guide Hero Section -->
@if($heroVisible)
<section class="guideHeroSection" style="background-image: url('{{ $guideHeroBg }}');">
    <div class="guideHeroOverlay"></div>
    <div class="guideHeroInner">
        <div class="guideHeroEyebrow">{{ $guideHeroEyebrow }}</div>
        <h1 class="guideHeroTitle">{{ $guideHeroTitle }}</h1>
        <p class="guideHeroSub">
            {{ $guideHeroSubtitle }}
        </p>
        <div class="guideHeroMeta">
            {{ $totalGuides }} {{ \Illuminate\Support\Str::plural('guide', $totalGuides) }} &middot; Checked {{ now()->format('F Y') }} &middot; New guides added monthly
        </div>
    </div>
</section>
@endif

<!-- 2. Featured Guide Section -->
<section class="guideFeaturedSection">
    <div class="guideFeaturedContainer">
        <div class="guideFeaturedCard">
            <div class="guideFeaturedImgWrap">
                <img src="{{ $featuredImg }}" alt="{{ $featuredGuide ? $featuredGuide->title : 'Featured Property Guide' }}">
            </div>
            <div class="guideFeaturedBody">
                <span class="guideFeaturedBadge">
                    {{ strtoupper($featuredGuide?->category ?: 'AREAS') }} &middot; FEATURED GUIDE
                </span>
                <h2 class="guideFeaturedTitle">
                    {{ $featuredTitle }}
                </h2>
                @if(!empty($featuredExcerpt))
                <p class="guideFeaturedExcerpt">
                    {{ $featuredExcerpt }}
                </p>
                @endif
                <a href="{{ $featuredGuide ? url('/guide/' . ltrim($featuredGuide->slug, '/')) : url('/guides') }}" class="guideFeaturedBtn">
                    Read the Guide
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 3. Filter Pills & All Guide Cards -->
@php
    $guideCategories = ['Buying', 'Investing', 'Areas', 'Legal and Documents', 'Payment Plans'];
    $catCounts = [];
    foreach ($guideCategories as $gc) {
        $catCounts[$gc] = $catalogGuides->filter(fn($g) => strcasecmp(trim((string) $g->category), $gc) === 0)->count();
    }
@endphp
<section class="guideCatalogSection">
    <div class="guideCatalogContainer">
        <div class="guideFilterBar" id="guideFilterBar" role="tablist" aria-label="Filter guides by category">
            <button type="button" class="guideFilterPill is-active" data-filter="all" onclick="filterGuideCards('all', this)">
                All
            </button>
            @foreach($guideCategories as $gCat)
                <button type="button" class="guideFilterPill" data-filter="{{ strtolower($gCat) }}" onclick="filterGuideCards('{{ strtolower($gCat) }}', this)">
                    {{ $gCat }}
                </button>
            @endforeach
        </div>

        <div class="guideCardsGrid" id="guideCardsGrid">
            @foreach($catalogGuides as $g)
                @php
                    $gHref = url('/guide/' . ltrim($g->slug, '/'));
                    $gImg = asset('images/hudayriyat-overview.webp');
                    $gTitle = $g->title;
                    $gSub = 'FS Advisory Guide';
                    if ($g->page) {
                        $gHero = $g->page->sections->firstWhere('section_key', 'hero');
                        $rawBg = trim((string) ($gHero->content['bg_image'] ?? ''));
                        if ($rawBg !== '' && (str_starts_with($rawBg, 'http') || file_exists(public_path(ltrim($rawBg, '/'))))) {
                            $gImg = str_starts_with($rawBg, 'http') ? $rawBg : asset(ltrim($rawBg, '/'));
                        }
                        $rawHTitle = trim((string) ($gHero->content['title'] ?? ''));
                        if ($rawHTitle !== '') {
                            $gTitle = $rawHTitle;
                        }
                        $rawHSub = trim((string) ($gHero->content['subtitle'] ?? ''));
                        if ($rawHSub !== '') {
                            $gSub = \Illuminate\Support\Str::limit($rawHSub, 72);
                        }
                    }
                    $gCatKey = strtolower(trim((string) $g->category));
                    $gWaUrl = 'https://wa.me/923322495575?text=' . rawurlencode("Hello FS Advisory, I am interested in {$gTitle}. Please share details.\n{$gHref}");
                @endphp
                <div class="cardCustom guideCatalogCard" data-category="{{ $gCatKey }}" style="cursor: pointer;" onclick="window.location='{{ $gHref }}'" role="link" tabindex="0" aria-label="{{ $gTitle }}">
                    @if(!empty($g->category))
                        <span class="guideCardTopLeftBadge">{{ $g->category }}</span>
                    @endif
                    <img src="{{ $gImg }}" alt="{{ $gTitle }}" class="mainImage" loading="lazy">
                    <div class="bottomContent">
                        <h3 class="cardTitle">{{ $gTitle }}</h3>
                        <p class="cardLocation">{{ $gSub }}</p>
                        <div class="cardBtnRow">
                            <a href="{{ $gHref }}" class="cardBookBtn" onclick="event.stopPropagation()">Details</a>
                            <a href="{{ $gWaUrl }}" target="_blank" rel="noopener" class="cardBookBtn cardWaBtn" onclick="event.stopPropagation()">WhatsApp</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="guideCardEmpty" id="guideCardEmptyState">
            No guides available in this category yet.
        </div>

        <div class="showMoreGuidesContainer" id="showMoreGuidesContainer" style="display: none;">
            <button type="button" id="showMoreGuidesBtn" class="showMoreGuidesBtn" onclick="showMoreGuideCards()" aria-label="Show More Guides">
                <span>Show More</span>
                <svg class="showMoreIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
        </div>
    </div>
</section>

<!-- 4. Browse Guides by Topic (100% Dynamic: Category Count & Latest Guide Detail) -->
@php
    $topicCategories = collect($guideCategories);
    $extraCategories = $guides->pluck('category')
        ->filter(fn($c) => trim((string) $c) !== '')
        ->unique(fn($c) => strtolower(trim((string) $c)))
        ->reject(fn($c) => $topicCategories->contains(fn($base) => strcasecmp(trim((string) $base), trim((string) $c)) === 0));
    $allTopicCategories = $topicCategories->merge($extraCategories)->values();
@endphp
@if($topicsVisible)
<section class="guideTopicsSection" id="guideTopicsSection">
    <div class="guideTopicsContainer">
        <div class="guideTopicsHeader">
            <h2 class="guideTopicsTitle">{{ $topicsHeading }}</h2>
            <p class="guideTopicsSub">
                {{ $allTopicCategories->count() }} {{ \Illuminate\Support\Str::plural('category', $allTopicCategories->count()) }} &middot; {{ $totalGuides }} published {{ \Illuminate\Support\Str::plural('guide', $totalGuides) }} showing the latest guide in each topic.
            </p>
        </div>

        <div class="guideTopicsGrid">
            @foreach($allTopicCategories as $topicCat)
                @php
                    $catKey = strtolower(trim((string) $topicCat));
                    $catGuides = $guides->filter(fn($g) => strcasecmp(trim((string) $g->category), trim((string) $topicCat)) === 0)->values();
                    $catCount = $catGuides->count();
                    $latestGuide = $catGuides->first();

                    $latestHref = '';
                    $latestTitle = '';
                    $latestExcerpt = '';

                    if ($latestGuide) {
                        $latestHref = url('/guide/' . ltrim($latestGuide->slug, '/'));
                        $latestTitle = $latestGuide->title;

                        if ($latestGuide->page) {
                            $lgHero = $latestGuide->page->sections->firstWhere('section_key', 'hero');
                            $lgContent = $latestGuide->page->sections->firstWhere('section_key', 'content');

                            $lgHeroTitle = trim((string) ($lgHero->content['title'] ?? ''));
                            if ($lgHeroTitle !== '') {
                                $latestTitle = $lgHeroTitle;
                            }

                            $lgHeroSub = trim((string) ($lgHero->content['subtitle'] ?? ''));
                            if ($lgHeroSub !== '') {
                                $latestExcerpt = \Illuminate\Support\Str::limit($lgHeroSub, 115);
                            } elseif ($lgContent) {
                                $lgRawHtml = (string) ($lgContent->content['short_content'] ?? $lgContent->content['html'] ?? $lgContent->content['body'] ?? '');
                                $lgPlain = trim(preg_replace('/\s+/', ' ', strip_tags($lgRawHtml)));
                                if ($lgPlain !== '') {
                                    $latestExcerpt = \Illuminate\Support\Str::limit($lgPlain, 115);
                                }
                            }
                        }
                    }
                @endphp
                <div class="guideTopicCard">
                    <h3 class="guideTopicName">{{ $topicCat }}</h3>
                    <div class="guideTopicCount">
                        {{ $catCount }} {{ \Illuminate\Support\Str::plural('guide', $catCount) }}
                    </div>

                    @if($latestGuide)
                        <a href="{{ $latestHref }}" class="guideTopicLatestTitle">
                            {{ \Illuminate\Support\Str::limit($latestTitle, 64) }}
                        </a>
                        @if($latestExcerpt !== '')
                            <p class="guideTopicLatestExcerpt">{{ $latestExcerpt }}</p>
                        @endif
                        <button type="button" class="guideTopicAction" onclick="selectGuideTopic('{{ $catKey }}')">
                            <span>View guides</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    @else
                        <p class="guideTopicEmptyText">No guides published in this category yet.</p>
                        <span class="guideTopicActionMuted">No guides yet</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 5. Static / CMS Long Content Section -->
@php
    $situationLinks = [
        [
            'label' => 'Buying your first home:',
            'text'  => 'Buying a Flat in Karachi: The Complete Guide',
            'match' => 'buying-a-flat-in-karachi',
        ],
        [
            'label' => 'Investing for rent:',
            'text'  => 'Property Investment in Karachi: Yields, Rents and What to Check',
            'match' => 'property-investment-in-karachi',
        ],
        [
            'label' => 'Living overseas:',
            'text'  => 'Buying Property in Karachi from Overseas',
            'match' => 'overseas',
        ],
        [
            'label' => 'Choosing an area:',
            'text'  => 'DHA Phase 8 Karachi: Complete Area Guide',
            'match' => 'dha-phase-8',
        ],
    ];
@endphp
@if($contentVisible)
<section class="guideInfoSection">
    <div class="guideInfoContainer">
        @if(!empty($cmsLongContent))
            <div class="guideCmsRichContent">
                {!! $cmsLongContent !!}
            </div>
        @else
        <div class="guideInfoGrid">
            <!-- Top Left: How to Use These Guides -->
            <div>
                <h2 class="guideInfoHeading">How to Use These Guides</h2>
                <p class="guideInfoText">
                    Start with the category that matches your situation, not with the newest guide. Each guide answers one question in full: the steps, the costs, the documents and the checks. Where a guide names a project or an area, it links to that project or area page once, so you can go from reading to checking real prices in one click.
                </p>
            </div>

            <!-- Top Right: How FS Advisory Checks a Guide -->
            <div>
                <h2 class="guideInfoHeading">How FS Advisory Checks a Guide</h2>
                <div class="guideChecksGrid">
                    <div class="guideCheckCard">
                        <h3 class="guideCheckTitle">Ownership</h3>
                        <p class="guideCheckDesc">Whose name the property stands in</p>
                    </div>
                    <div class="guideCheckCard">
                        <h3 class="guideCheckTitle">Seller</h3>
                        <p class="guideCheckDesc">Whether the seller can sell it</p>
                    </div>
                    <div class="guideCheckCard">
                        <h3 class="guideCheckTitle">Approval</h3>
                        <p class="guideCheckDesc">NOC and approval status, checked</p>
                    </div>
                    <div class="guideCheckCard">
                        <h3 class="guideCheckTitle">Site</h3>
                        <p class="guideCheckDesc">The property and the plot, verified</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Left: Start Here, by Your Situation -->
            <div>
                <h2 class="guideInfoHeading">Start Here, by Your Situation</h2>
                <ul class="guideSituationList">
                    @foreach($situationLinks as $sit)
                        @php
                            $matchedGuide = $guides->first(fn($g) => str_contains(strtolower((string) $g->slug), $sit['match']) || str_contains(strtolower((string) $g->title), strtolower($sit['text'])));
                            $sitUrl = $matchedGuide ? url('/guide/' . ltrim($matchedGuide->slug, '/')) : '#guideCatalogSection';
                        @endphp
                        <li class="guideSituationItem">
                            <span class="guideSituationLabel">{{ $sit['label'] }}</span>
                            <a href="{{ $sitUrl }}" class="guideSituationLink">{{ $sit['text'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Bottom Right: What a Guide Will Not Do -->
            <div>
                <h2 class="guideInfoHeading">What a Guide Will Not Do</h2>
                <p class="guideInfoText">
                    A guide is general information, not financial, legal or tax advice, and it does not replace checking the actual property. Prices in guides are market asking prices with a checked date, and the final price is always confirmed in writing before booking.
                </p>
            </div>
        </div>
        @endif
    </div>
</section>
@endif

<!-- 6. Ready to Make Your Next Real Estate Move? + Contact Options -->
@if($contactVisible)
@include('partials.home-cta-banner')
@include('partials.home-contact-options')
@endif

<!-- 7. Frequently Asked Questions (CMS or Default 7 Guide FAQs) -->
@php
    $guideDummyFaqs = [
        [
            'q' => 'How do I choose the right property guide to start with?',
            'a' => 'Start with the category that matches your current goal—Buying, Investing, Areas, Legal and Documents, or Payment Plans. Each guide covers a specific topic end-to-end so you do not have to piece together information from multiple pages.',
        ],
        [
            'q' => 'Are the property prices and payment plans in these guides verified?',
            'a' => 'Yes, every guide is prepared using market asking prices, developer payment schedules, and on-ground checks with a clearly noted review date. Final unit prices and terms are always confirmed in writing prior to booking.',
        ],
        [
            'q' => 'What legal documents should I check before buying property in Karachi?',
            'a' => 'You should verify the seller’s ownership title, chain of transfer, society or authority NOC and building approvals, utility clearances, and whether any dues or encumbrances exist on the plot or apartment.',
        ],
        [
            'q' => 'Can overseas Pakistanis follow these guides to buy property remotely?',
            'a' => 'Yes, our Buying and Legal guides include dedicated steps for overseas buyers, covering power of attorney requirements, NICOP documentation, banking channels for remittances, and remote verification.',
        ],
        [
            'q' => 'What is the difference between off-plan and ready-to-move properties?',
            'a' => 'Off-plan properties are purchased during construction with staggered 3 to 5-year installment plans and lower entry prices, while ready properties allow immediate possession or rental income upon full payment.',
        ],
        [
            'q' => 'How often are FS Advisory property guides updated?',
            'a' => 'All guides are reviewed monthly to reflect changes in market asking prices, construction milestones, new NOC approvals, and revised developer installment schedules.',
        ],
        [
            'q' => 'Do these guides replace professional legal or financial advice?',
            'a' => 'No. Our guides provide structured educational and market information, but they do not replace independent legal, tax, or property-specific verification before signing a sale agreement.',
        ],
    ];
    $finalGuideFaqs = !empty($cmsFaqs) ? $cmsFaqs : $guideDummyFaqs;
@endphp
@if($faqVisible && !empty($finalGuideFaqs))
@include('partials.faq', [
    'customFaqs' => $finalGuideFaqs,
    'customHeading' => $faqHeading,
    'customSubtitle' => $faqSub,
])
@endif

<!-- 8. Request a Call Back lead form (above footer, CMS-editable via Contact & Booking CTA tab) -->
@if($contactVisible)
@include('partials.contact', ['page' => $page])
@endif

<style>
.cardCustom {
    position: relative;
    height: 460px;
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
    font-size: 21px;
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
</style>

<script>
var currentGuideFilter = 'all';
var visibleGuideLimit = 9;

function renderGuideCardsState() {
    var cards = Array.from(document.querySelectorAll('.guideCatalogCard'));
    var matched = [];
    cards.forEach(function (card) {
        var cardCat = (card.getAttribute('data-category') || '').toLowerCase();
        var isMatch = (currentGuideFilter === 'all' || cardCat === currentGuideFilter);
        if (isMatch) {
            matched.push(card);
        } else {
            card.style.display = 'none';
        }
    });

    matched.forEach(function (card, idx) {
        card.style.display = (idx < visibleGuideLimit) ? 'block' : 'none';
    });

    var emptyEl = document.getElementById('guideCardEmptyState');
    if (emptyEl) {
        emptyEl.style.display = (matched.length === 0) ? 'block' : 'none';
    }

    var showMoreWrap = document.getElementById('showMoreGuidesContainer');
    if (showMoreWrap) {
        showMoreWrap.style.display = (matched.length > visibleGuideLimit) ? 'flex' : 'none';
    }
}

function filterGuideCards(category, btnEl) {
    document.querySelectorAll('.guideFilterPill').forEach(function (p) {
        p.classList.remove('is-active');
    });
    if (btnEl) btnEl.classList.add('is-active');
    currentGuideFilter = category || 'all';
    visibleGuideLimit = 9;
    renderGuideCardsState();
}

function showMoreGuideCards() {
    var prevLimit = visibleGuideLimit;
    visibleGuideLimit += 9;
    renderGuideCardsState();

    var cards = Array.from(document.querySelectorAll('.guideCatalogCard')).filter(function (card) {
        var cardCat = (card.getAttribute('data-category') || '').toLowerCase();
        return (currentGuideFilter === 'all' || cardCat === currentGuideFilter);
    });
    cards.slice(prevLimit, visibleGuideLimit).forEach(function (card) {
        card.classList.add('card-just-revealed');
    });
}

function selectGuideTopic(catKey) {
    var pill = document.querySelector('.guideFilterPill[data-filter="' + catKey + '"]');
    if (pill) {
        filterGuideCards(catKey, pill);
    } else {
        filterGuideCards(catKey, null);
    }
    var catalogEl = document.getElementById('guideFilterBar');
    if (catalogEl) {
        catalogEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    renderGuideCardsState();
    document.querySelectorAll('.guideCmsRichContent table').forEach(function (tbl) {
        if (tbl.parentElement && tbl.parentElement.classList.contains('guideTableWrap')) return;
        var wrap = document.createElement('div');
        wrap.className = 'guideTableWrap';
        wrap.setAttribute('tabindex', '0');
        wrap.setAttribute('role', 'region');
        wrap.setAttribute('aria-label', 'Data table');
        tbl.parentNode.insertBefore(wrap, tbl);
        wrap.appendChild(tbl);
    });
});
</script>
@endsection

