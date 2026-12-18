<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $pageMeta = $city->page;
        $customMetaTitle = $city->meta_title ?: ($pageMeta?->meta_title ?? null);
        $pageTitle = $customMetaTitle ?: (($city->h1 ?: $city->name) . ' | FS Real Estate Advisory');
        $pageDesc = $pageMeta?->meta_description ?: (\Illuminate\Support\Str::limit(strip_tags($city->short_content ?: $city->tagline ?: ''), 160));
        $pageKeywords = $pageMeta?->meta_keywords ?: ($city->name . ', real estate, properties');
        $ogImg = $city->image ? (str_starts_with($city->image, 'http') ? $city->image : asset(ltrim($city->image, '/'))) : asset('images/hero/slide-1.webp');
    @endphp
    <title>{!! clean_meta_text($pageTitle) !!}</title>
    <link rel="canonical" href="{{ canonical_url() }}" />

    @if($pageDesc)
        <meta name="description" content="{!! clean_meta_text($pageDesc) !!}">
    @endif
    @if($pageKeywords)
        <meta name="keywords" content="{{ $pageKeywords }}">
    @endif

    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="geo.region" content="PK">
    <meta name="geo.placename" content="Pakistan">

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="FS Real Estate Advisory">
    <meta name="author" content="FS Real Estate Advisory">
    <meta property="og:title" content="{{ $city->h1 ?: $city->name }}">
    <meta property="og:description" content="{{ $city->short_content ? strip_tags($city->short_content) : ($city->tagline ?: '') }}">
    <meta property="og:image" content="{{ $ogImg }}">
    <meta property="og:url" content="{{ $city->url }}">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $city->h1 ?: $city->name }}">
    <meta name="twitter:description" content="{{ $city->short_content ? strip_tags($city->short_content) : '' }}">
    <meta name="twitter:image" content="{{ $ogImg }}">

    <!-- Header Schemas: Organization, Dynamic FAQPage & RealEstateAgent (JSON-LD) -->
    {!! render_header_schemas($city->page ?? ($page ?? null), null, is_array($city->faqs ?? null) ? $city->faqs : null) !!}

    @include('partials.seo-head-scripts')
    @include('partials.favicon')

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800;900&family=Libre+Franklin:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,600;1,700&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,700&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('css/communities/global.css') }}?v={{ file_exists(public_path('css/communities/global.css')) ? filemtime(public_path('css/communities/global.css')) : '1' }}">
    <link rel="stylesheet" href="{{ asset('css/communities/Saima-golf-estates.css') }}?v={{ file_exists(public_path('css/communities/Saima-golf-estates.css')) ? filemtime(public_path('css/communities/Saima-golf-estates.css')) : '1' }}">
    <link rel="stylesheet" href="{{ asset('css/saima.css') }}?v={{ file_exists(public_path('css/saima.css')) ? filemtime(public_path('css/saima.css')) : '1' }}">

    <style>
      html {
        scroll-behavior: smooth;
      }
      body {
        margin: 0;
        padding: 0;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #222222;
        background-color: #ffffff;
      }

      /* Global Headings Gold/Green Color (#BFA16A) */
      article h1, article h2, article h3, article h4, article h5, article h6,
      article h1 *, article h2 *, article h3 *, article h4 *, article h5 *, article h6 *,
      .saimaContentCol h1, .saimaContentCol h2, .saimaContentCol h3, .saimaContentCol h4, .saimaContentCol h5, .saimaContentCol h6,
      .saimaContentCol h1 *, .saimaContentCol h2 *, .saimaContentCol h3 *, .saimaContentCol h4 *, .saimaContentCol h5 *, .saimaContentCol h6 *,
      .saimaDynamicContent h1, .saimaDynamicContent h2, .saimaDynamicContent h3, .saimaDynamicContent h4, .saimaDynamicContent h5, .saimaDynamicContent h6,
      .saimaDynamicContent h1 *, .saimaDynamicContent h2 *, .saimaDynamicContent h3 *, .saimaDynamicContent h4 *, .saimaDynamicContent h5 *, .saimaDynamicContent h6 *,
      .saimaLongContentBody h1, .saimaLongContentBody h2, .saimaLongContentBody h3, .saimaLongContentBody h4, .saimaLongContentBody h5, .saimaLongContentBody h6,
      .saimaLongContentBody h1 *, .saimaLongContentBody h2 *, .saimaLongContentBody h3 *, .saimaLongContentBody h4 *, .saimaLongContentBody h5 *, .saimaLongContentBody h6 *,
      .devContentArea h1, .devContentArea h2, .devContentArea h3, .devContentArea h4, .devContentArea h5, .devContentArea h6,
      .devContentArea h1 *, .devContentArea h2 *, .devContentArea h3 *, .devContentArea h4 *, .devContentArea h5 *, .devContentArea h6 * {
        color: #BFA16A !important;
      }

      /* Compact Paragraph and Content Spacing */
      .devContentArea p,
      .saimaLongContentBody p,
      .saimaDynamicContent p {
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
        font-size: 14.5px !important;
        font-weight: 400 !important;
        line-height: 1.6 !important;
        margin: 0 0 8px 0 !important;
        color: #2B2B2B !important;
      }
      .devContentArea h2,
      .saimaLongContentBody h2,
      .saimaDynamicContent h2 {
        font-size: 24px !important;
        font-weight: 700 !important;
        margin: 22px 0 6px 0 !important;
      }
      .devContentArea h3,
      .saimaLongContentBody h3,
      .saimaDynamicContent h3 {
        font-size: 18px !important;
        font-weight: 700 !important;
        margin: 14px 0 4px 0 !important;
      }
      .devContentArea h4,
      .saimaLongContentBody h4,
      .saimaDynamicContent h4 {
        font-size: 16px !important;
        font-weight: 700 !important;
        margin: 10px 0 2px 0 !important;
      }

      /* Centered Hero Section */
      .devHeroSection {
        position: relative;
        min-height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        text-align: center;
      }
      .devHeroOverlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.40) 0%, rgba(0, 0, 0, 0.60) 100%);
        z-index: 1;
      }
      .devHeroContent {
        position: relative;
        z-index: 2;
        max-width: 920px;
        margin: 0 auto;
        padding: 120px 20px 90px;
      }
      .devHeroH1 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(32px, 4.2vw, 52px) !important;
        font-weight: 700 !important;
        color: #ffffff !important;
        line-height: 1.22 !important;
        margin: 0 0 16px 0 !important;
        letter-spacing: -0.015em !important;
        text-shadow: 0 2px 14px rgba(0, 0, 0, 0.65) !important;
      }
      .devHeroTagline {
        font-size: clamp(16px, 1.4vw, 21px) !important;
        font-weight: 400 !important;
        color: rgba(255, 255, 255, 0.95) !important;
        line-height: 1.5 !important;
        margin: 0 !important;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6) !important;
      }

      /* Cards Styling — identical to area/community page */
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
      .mainImage {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
          transition: transform 0.6s ease;
      }
      .cardCustom:hover .mainImage {
          transform: scale(1.06);
      }
      .topTags {
          position: absolute;
          top: 14px;
          left: 14px;
          display: flex;
          flex-direction: column;
          gap: 6px;
          z-index: 3;
      }
      .badgeTag {
          background: rgba(0, 0, 0, 0.55);
          backdrop-filter: blur(8px);
          -webkit-backdrop-filter: blur(8px);
          color: #ffffff;
          font-size: 11.5px;
          font-weight: 600;
          padding: 5px 12px;
          border-radius: 999px;
          width: fit-content;
          letter-spacing: 0.2px;
          border: 1px solid rgba(255, 255, 255, 0.18);
          box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
      }
      .bottomContent {
          position: absolute;
          bottom: 0;
          left: 0;
          right: 0;
          padding: 35px 20px 22px;
          background: linear-gradient(
              to top,
              rgba(0, 0, 0, 0.94) 0%,
              rgba(0, 0, 0, 0.75) 50%,
              rgba(0, 0, 0, 0.3) 80%,
              transparent 100%
          );
          z-index: 2;
          display: flex;
          flex-direction: column;
          gap: 7px;
      }
      .cardTitle {
          font-size: 21px;
          font-weight: 700;
          color: #ffffff;
          line-height: 1.22;
          margin: 0;
          text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
      }
      .cardLocation {
          font-size: 13px;
          color: rgba(255, 255, 255, 0.88);
          margin: 0;
          line-height: 1.4;
          text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
      }
      .cardBtnRow {
          display: flex;
          flex-direction: row;
          align-items: center;
          gap: 10px;
          margin-top: 10px;
          width: 100%;
          position: relative;
          z-index: 10;
      }
      .cardBtnRow .cardBookBtn {
          flex: 1;
          background: #BFA16A;
          color: #ffffff;
          font-size: 12.5px;
          font-weight: 800;
          letter-spacing: 0.8px;
          padding: 11px 10px;
          border-radius: 999px;
          text-transform: uppercase;
          text-align: center;
          box-sizing: border-box;
          margin-top: 0;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          box-shadow: 0 4px 14px rgba(191, 161, 106, 0.35);
          border: 1.5px solid #BFA16A;
          transition: all 0.25s ease;
          text-decoration: none;
          cursor: pointer;
          position: relative;
          z-index: 10;
          pointer-events: auto;
      }
      .cardBtnRow .cardBookBtn:hover {
          background: #aa8d58;
          border-color: #aa8d58;
          transform: translateY(-2px);
          box-shadow: 0 6px 18px rgba(191, 161, 106, 0.5);
      }
      .cardBtnRow .cardWaBtn {
          background: transparent !important;
          color: #ffffff !important;
          border: 1.5px solid #BFA16A !important;
          box-shadow: none !important;
      }
      .cardBtnRow .cardWaBtn:hover {
          background: #BFA16A !important;
          color: #ffffff !important;
      }
      .devProjectsGrid {
          display: grid;
          grid-template-columns: repeat(3, 1fr);
          gap: 24px;
      }
      .city-card-hidden-desktop {
          display: none !important;
      }
      .showMoreProjectsContainer {
          display: flex;
          justify-content: center;
          align-items: center;
          margin-top: 34px;
          padding-bottom: 10px;
      }
      .showMoreCityMobileOnly {
          display: none !important;
      }
      .showMoreProjectsBtn {
          background: #BFA16A;
          color: #ffffff;
          font-family: inherit;
          font-size: 14px;
          font-weight: 700;
          letter-spacing: 0.8px;
          text-transform: uppercase;
          padding: 13px 40px;
          border-radius: 999px;
          border: 1.5px solid #BFA16A;
          cursor: pointer;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          gap: 10px;
          box-shadow: 0 4px 14px rgba(191, 161, 106, 0.3);
          transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
      }
      .showMoreProjectsBtn:hover {
          background: #aa8d58;
          border-color: #aa8d58;
          transform: translateY(-2px);
          box-shadow: 0 8px 22px rgba(191, 161, 106, 0.45);
      }
      .showMoreProjectsBtn:active {
          transform: translateY(0);
          box-shadow: 0 2px 8px rgba(191, 161, 106, 0.3);
      }
      .showMoreProjectsBtn .showMoreIcon {
          transition: transform 0.3s ease;
      }
      .showMoreProjectsBtn:hover .showMoreIcon {
          transform: translateY(2px);
      }
      @media (max-width: 1024px) {
          .devProjectsGrid {
              grid-template-columns: repeat(2, 1fr);
          }
      }
      @media (max-width: 768px) {
          .city-card-hidden-mobile {
              display: none !important;
          }
          .showMoreCityMobileOnly {
              display: flex !important;
          }
      }
      @media (max-width: 640px) {
          .devProjectsGrid {
              grid-template-columns: 1fr !important;
          }
          .cardCustom {
              height: 420px;
          }
      }

      html, body {
        max-width: 100%;
        overflow-x: clip !important;
      }

      /* Dynamic Page Sticky Sidebar */
      .devMainLayout {
          display: flex;
          align-items: flex-start;
          gap: 36px;
          position: relative;
      }
      .devLeftCol {
          flex: 1;
          min-width: 0;
          max-width: 100%;
      }
      .devContentArea, .saimaDynamicContent, .saimaLongContentBody {
          max-width: 100%;
          min-width: 0;
          overflow-wrap: break-word;
      }
      .devTableWrap {
          width: 100%;
          max-width: 100%;
          overflow-x: auto;
          -webkit-overflow-scrolling: touch;
          margin: 20px 0;
      }
      .devTableWrap table {
          margin-top: 0 !important;
          margin-bottom: 0 !important;
      }
      .devSidebarCol {
          width: 360px;
          flex-shrink: 0;
          position: -webkit-sticky;
          position: sticky;
          top: 85px;
          display: flex;
          flex-direction: column;
          gap: 18px;
          z-index: 20;
      }

      /* Responsive */
      @media (max-width: 991px) {
          .devMainLayout {
              display: flex !important;
              flex-direction: column !important;
              align-items: stretch !important;
          }
          .devLeftCol {
              width: 100% !important;
              max-width: 100% !important;
              min-width: 0 !important;
          }
          .devSidebarCol {
              width: 100% !important;
              margin-top: 35px !important;
              position: static !important;
              max-height: none !important;
              overflow-y: visible !important;
          }
          .devProjectsGrid {
              grid-template-columns: 1fr !important;
          }
      }
      @media (max-width: 768px) {
          .devMainSection > .container {
              padding-left: 16px !important;
              padding-right: 16px !important;
          }
      }
    </style>
</head>
<body>
@php
    $navProjects = get_navbar_projects();
    $navCommercial = get_navbar_commercial();

    // Featured Communities for this City (Strictly selected in CMS only)
    $featuredCommIds = is_array($city->featured_communities) ? array_values(array_filter($city->featured_communities)) : [];
    $cityComms = collect();
    if (!empty($featuredCommIds)) {
        $cityComms = \App\Models\Community::whereIn('id', $featuredCommIds)
            ->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'draft');
            })
            ->get()
            ->sortBy(function($model) use ($featuredCommIds) {
                return array_search($model->id, $featuredCommIds);
            });
    }

    $cityFaqs = is_array($city->faqs) ? array_values(array_filter($city->faqs, fn($f) => is_array($f) && !empty(trim($f['q'] ?? ($f['question'] ?? ''))))) : [];
    
    $heroCoverUrl = $city->image 
        ? ((str_starts_with($city->image, 'http') || str_starts_with($city->image, '/')) ? $city->image : asset($city->image))
        : asset('images/hero/slide-1.webp');

    // Prepare short content with "Read More ↓" appended inline at the end of the text
    $rawShort = trim($city->short_content ?? '');
    $readMoreHtml = ' <a href="#longContent" class="devReadMoreLink" style="display: inline-flex; align-items: center; gap: 4px; font-weight: 700; color: #BFA16A; font-size: 15px; text-decoration: none; border-bottom: 1.5px solid #BFA16A; padding-bottom: 1px; white-space: nowrap; margin-left: 6px; cursor: pointer;">Read More <span style="font-size: 13px;">&darr;</span></a>';
    if (!empty($rawShort)) {
        if (preg_match('/<\/p>\s*$/i', $rawShort)) {
            $shortWithReadMore = preg_replace('/<\/p>\s*$/i', $readMoreHtml . '</p>', $rawShort);
        } else {
            $shortWithReadMore = $rawShort . $readMoreHtml;
        }
    } else {
        $shortWithReadMore = '';
    }
@endphp

    <main style="min-height:100vh;background-color:#ffffff">
        @include('partials.header')

        <!-- 1. Hero Section: ONLY H1 & Tagline, Centered -->
        <section id="hero" class="devHeroSection" style="background-image: url('{{ $heroCoverUrl }}');">
            <div class="devHeroOverlay"></div>
            <div class="container devHeroContent">
                <h1 class="devHeroH1">{{ $city->h1 ?: $city->name }}</h1>
                @if(!empty($city->tagline))
                    <p class="devHeroTagline">{{ $city->tagline }}</p>
                @endif
            </div>
        </section>

        <!-- 2. Main Top Layout: Left (Short Content + Communities + Long Content) | Right Dynamic Sticky Sidebar -->
        <section class="devMainSection" style="padding: 55px 0 50px 0; background: #ffffff;">
            <div class="container" style="max-width: 1440px; margin: 0 auto; padding: 0 36px;">
                <div class="devMainLayout">
                    
                    <!-- Left Column: Short Content & Featured Communities & Full Content -->
                    <div class="devLeftCol" style="flex: 1; min-width: 0;">
                        
                        <!-- Short Content with "Read More ↓" appended inline at the end of the text -->
                        @if(!empty($shortWithReadMore))
                            <div style="margin-bottom: 35px; min-width: 0; max-width: 100%;">
                                <div class="saimaDynamicContent devContentArea" style="font-size: 15.5px; line-height: 1.62; color: #374151;">
                                    {!! $shortWithReadMore !!}
                                </div>
                                @if($cityComms->count() > 3)
                                    <div class="showMoreProjectsContainer {{ $cityComms->count() <= 9 ? 'showMoreCityMobileOnly' : '' }}" id="showMoreCityCommsContainer">
                                        <button type="button" id="showMoreCityCommsBtn" class="showMoreProjectsBtn" aria-label="Show More Communities">
                                            <span>Show More</span>
                                            <svg class="showMoreIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="6 9 12 15 18 9"></polyline>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Featured Communities -->
                        @if($cityComms->isNotEmpty())
                            <div id="communities" style="margin-top: 15px;">
                                <h2 style="font-size: 26px; font-weight: 700; color: #BFA16A; margin: 0 0 22px 0;">Featured Communities</h2>
                                <div class="devProjectsGrid">
                                    @foreach($cityComms as $comm)
                                        @php
                                            $commImg = $comm->image 
                                                ? ((str_starts_with($comm->image, 'http') || str_starts_with($comm->image, '/')) ? $comm->image : asset($comm->image))
                                                : asset('images/hero/slide-1.webp');
                                            $commUrl = $comm->url;
                                            $rawCommSlug = ltrim(preg_replace('#^area/#', '', ltrim((string) ($comm->slug ?? ''), '/')), '/');
                                            $commFullUrl = $rawCommSlug ? ('https://fsadvisory.pk/area/' . $rawCommSlug) : 'https://fsadvisory.pk';
                                            $waMsg = "Hello FS Advisory, I am interested in {$comm->name}, {$city->name}. Please share details.\n{$commFullUrl}";
                                            $waUrl = 'https://wa.me/923322495575?text=' . rawurlencode($waMsg);
                                        @endphp
                                        <div class="cardCustom {{ $loop->index >= 9 ? 'city-card-hidden-desktop' : '' }} {{ $loop->index >= 3 ? 'city-card-hidden-mobile' : '' }}" style="cursor: pointer;" onclick="window.location='{{ $commUrl }}'" role="link" tabindex="0" aria-label="{{ $comm->name }}">
                                            {{-- Top badge tags (community status) --}}
                                            @php
                                                $commStatus = $comm->status ?? '';
                                                $isSoldOut = ($commStatus === 'sold_out');
                                            @endphp
                                            @if($isSoldOut)
                                                <span style="position:absolute;top:14px;right:14px;background:#ffffff;color:#dc2626;font-size:11.5px;font-weight:800;padding:5px 14px;border-radius:999px;z-index:3;border:1px solid rgba(220,38,38,0.25);box-shadow:0 2px 8px rgba(0,0,0,0.2);">Sold out</span>
                                            @endif
                                            <img src="{{ $commImg }}" alt="{{ $comm->name }}" class="mainImage" loading="lazy">
                                            <div class="bottomContent">
                                                <h3 class="cardTitle">{{ $comm->name }}</h3>
                                                <p class="cardLocation">{{ $city->name }}, Pakistan</p>
                                                <div class="cardBtnRow">
                                                    <a href="{{ $commUrl }}" class="cardBookBtn" onclick="event.stopPropagation()">Details</a>
                                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="cardBookBtn cardWaBtn" onclick="event.stopPropagation()">WhatsApp</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if($cityComms->count() > 3)
                                    <div class="showMoreProjectsContainer {{ $cityComms->count() <= 9 ? 'showMoreCityMobileOnly' : '' }}" id="showMoreCityCommsContainer">
                                        <button type="button" id="showMoreCityCommsBtn" class="showMoreProjectsBtn" aria-label="Show More Communities">
                                            <span>Show More</span>
                                            <svg class="showMoreIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="6 9 12 15 18 9"></polyline>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Long Content -->
                        @if(!empty(trim($city->full_content ?? '')))
                            <div id="longContent" style="margin-top: 40px; min-width: 0; overflow-x: auto;">
                                <div class="saimaContentCol saimaDynamicContent saimaLongContentBody devContentArea" style="font-size: 15px; line-height: 1.55; color: #374151;">
                                    {!! $city->full_content !!}
                                </div>
                                @if($cityComms->count() > 3)
                                    <div class="showMoreProjectsContainer {{ $cityComms->count() <= 9 ? 'showMoreCityMobileOnly' : '' }}" id="showMoreCityCommsContainer">
                                        <button type="button" id="showMoreCityCommsBtn" class="showMoreProjectsBtn" aria-label="Show More Communities">
                                            <span>Show More</span>
                                            <svg class="showMoreIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="6 9 12 15 18 9"></polyline>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif

                    </div>

                    <!-- Right Column: Sticky Sidebar -->
                    <aside class="devSidebarCol">
                        <!-- Sidebar Form Widget (WhatsApp, Call, Appointment Form & Custom Searches) -->
                        @include('partials.sidebar-form-widget', ['sbPageTitle' => $city->name])
                    </aside>

                </div>
            </div>
        </section>

        <!-- 4. FAQs Section -->
        @if(!empty($cityFaqs))
            @include('partials.faq', [
                'customFaqs' => $cityFaqs,
                'customHeading' => $city->faq_heading ?: 'Frequently Asked Questions',
                'customSubtitle' => $city->faq_subtitle !== null ? $city->faq_subtitle : ('Got questions about ' . $city->name . '? Find helpful answers below.')
            ])
        @endif

        <!-- 5. Footer -->
        @include('partials.footer')

        <button type="button" class="ScrollToTop-module__bPaVnG__scrollTopBtn" aria-label="Scroll to top of page">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up"><path d="m5 12 7-7 7 7"></path><path d="M12 19V5"></path></svg>
        </button>
    </main>

    <!-- Client JavaScripts -->
    <script src="{{ asset('js/communities/community-interactions.js') }}?v={{ file_exists(public_path('js/communities/community-interactions.js')) ? filemtime(public_path('js/communities/community-interactions.js')) : '1' }}"></script>
    <script src="{{ asset('js/universal-phone-selector.js') }}"></script>
    <script>
        document.getElementById('saimaAppointmentForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const btn = form.querySelector('button[type="submit"]');
            const origText = btn.innerText;
            btn.innerText = 'SENDING...';
            btn.disabled = true;

            const data = {
                name: form.querySelector('[name="name"]')?.value || '',
                phone: form.querySelector('[name="phone"]')?.value || '',
                email: form.querySelector('[name="email"]')?.value || '',
                notes: form.querySelector('[name="comment"]')?.value || '',
                source: 'City Page: {{ $city->name }}',
                _token: '{{ csrf_token() }}'
            };

            fetch('/api/leads', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            })
            .then(r => r.json())
            .then(res => {
                window.location.href = '/thank-you';
            })
            .catch(() => {
                btn.innerText = origText;
                btn.disabled = false;
                alert('Thank you! Your request has been received.');
            });
        });
    </script>
    <script>
        document.querySelectorAll('.devContentArea table').forEach(function (tbl) {
            if (tbl.parentElement && tbl.parentElement.classList.contains('devTableWrap')) return;
            var wrap = document.createElement('div');
            wrap.className = 'devTableWrap';
            wrap.setAttribute('tabindex', '0');
            wrap.setAttribute('role', 'region');
            wrap.setAttribute('aria-label', 'Data table');
            tbl.parentNode.insertBefore(wrap, tbl);
            wrap.appendChild(tbl);
        });

        (function () {
            var showMoreBtn = document.getElementById('showMoreCityCommsBtn');
            var container = document.getElementById('showMoreCityCommsContainer');
            if (!showMoreBtn) return;

            showMoreBtn.addEventListener('click', function () {
                var isMobile = window.innerWidth <= 768;
                var selector = isMobile
                    ? '#communities .cardCustom.city-card-hidden-mobile'
                    : '#communities .cardCustom.city-card-hidden-desktop';
                var hiddenCards = Array.from(document.querySelectorAll(selector));

                if (hiddenCards.length === 0) {
                    if (container) container.style.setProperty('display', 'none', 'important');
                    return;
                }

                var batchSize = isMobile ? 3 : 9;
                hiddenCards.slice(0, batchSize).forEach(function (card) {
                    card.classList.remove('city-card-hidden-mobile', 'city-card-hidden-desktop');
                });

                if (hiddenCards.length <= batchSize && container) {
                    container.style.transition = 'opacity 0.3s ease';
                    container.style.opacity = '0';
                    setTimeout(function () {
                        container.style.setProperty('display', 'none', 'important');
                    }, 300);
                }
            });
        })();
    </script>
    @include('partials.list-property-modal')
    @include('partials.mobile-sticky-bar')
</body>
</html>
