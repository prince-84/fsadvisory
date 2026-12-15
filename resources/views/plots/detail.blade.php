@extends('layouts.app')

@php
    $sectionsByKey = isset($page) && $page->relationLoaded('sections')
        ? $page->sections->keyBy('section_key')
        : collect();

    $heroSec     = $sectionsByKey->get('hero');
    $hlSec       = $sectionsByKey->get('highlights');
    $bodySec     = $sectionsByKey->get('content');
    $amSec       = $sectionsByKey->get('amenities');
    $faqSec      = $sectionsByKey->get('faq');
    $contactSec  = $sectionsByKey->get('contact');

    $showHero    = $heroSec ? (($heroSec->is_active ?? true) && ($heroSec->is_visible ?? true)) : false;
    $showHl      = $hlSec ? (($hlSec->is_active ?? true) && ($hlSec->is_visible ?? true)) : false;
    $showBody    = $bodySec ? (($bodySec->is_active ?? true) && ($bodySec->is_visible ?? true)) : false;
    $showAm      = $amSec ? (($amSec->is_active ?? true) && ($amSec->is_visible ?? true)) : false;
    $showFaq     = $faqSec ? (($faqSec->is_active ?? true) && ($faqSec->is_visible ?? true)) : false;
    $showContact = $contactSec ? (($contactSec->is_active ?? true) && ($contactSec->is_visible ?? true)) : false;

    $heroContent = $heroSec?->content ?? [];
    $hlContent   = $hlSec?->content ?? [];
    $bodyContent = $bodySec?->content ?? [];
    $amContent   = $amSec?->content ?? [];
    $faqContent  = $faqSec?->content ?? [];

    $plotTitle = trim((string) ($heroContent['title'] ?? ($plot->title ?? '')));
    $plotBadge = trim((string) ($heroContent['badge'] ?? ''));
    $plotSub   = trim((string) ($heroContent['subtitle'] ?? ''));
    $rawBg     = trim((string) ($heroContent['bg_image'] ?? ''));
    $plotBgUrl = $rawBg
        ? ((str_starts_with($rawBg, 'http') || str_starts_with($rawBg, '/')) ? $rawBg : asset($rawBg))
        : '';

    $plotFaqs = array_values(array_filter((array) ($faqContent['items'] ?? []), fn($f) => is_array($f) && !empty(trim($f['q'] ?? ($f['question'] ?? '')))));
    $faqHeading  = trim((string) ($faqContent['title'] ?? 'Frequently Asked Questions')) ?: 'Frequently Asked Questions';
    $faqSubtitle = trim((string) ($faqContent['description'] ?? ''));

    $plotHighlights = array_values(array_filter((array) ($hlContent['items'] ?? []), fn($item) => is_array($item) && (!empty(trim($item['label'] ?? '')) || !empty(trim($item['value'] ?? '')))));

    $plotAmenities = array_values(array_filter(array_map(function ($item) {
        if (is_string($item)) return trim($item);
        if (is_array($item)) return trim((string) ($item['name'] ?? ($item['title'] ?? '')));
        return '';
    }, (array) ($amContent['items'] ?? []))));
    $amRawTitle = trim((string) ($amContent['title'] ?? ''));
    $amTitle    = $amRawTitle !== '' ? $amRawTitle : 'Community & Plot Amenities';
    $amSub      = trim((string) ($amContent['subtitle'] ?? ''));
    $hasAmContent = !empty($plotAmenities) || $amRawTitle !== '' || $amSub !== '';

    $plotLongHtml = trim((string) ($bodyContent['html'] ?? ''))
        ?: trim((string) ($bodyContent['long_content'] ?? ''))
        ?: trim((string) ($bodyContent['body'] ?? ''));
@endphp

@php
    $seoMetaTitle = trim((string) ($page?->meta_title ?? ''));
    $seoMetaDesc  = trim((string) ($page?->meta_description ?? ''));
@endphp
@section('title', $seoMetaTitle)
@section('meta_description', $seoMetaDesc)

@section('content')
<style>
  html, body {
    max-width: 100%;
    overflow-x: clip !important;
  }
  .plotHeroSection {
    position: relative;
    min-height: 430px;
    display: flex;
    align-items: flex-end;
    background-color: #0f172a;
    @if($plotBgUrl !== '')
    background-image: url('{{ $plotBgUrl }}');
    @endif
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }
  .plotHeroOverlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(15, 23, 42, 0.35) 0%, rgba(15, 23, 42, 0.78) 100%);
    z-index: 1;
  }
  .plotHeroInner {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 48px 36px;
    box-sizing: border-box;
  }
  .plotHeroPill {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(191, 161, 106, 0.22);
    border: 1px solid rgba(191, 161, 106, 0.65);
    color: #f6e7cb;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    margin-bottom: 14px;
  }
  .plotHeroH1 {
    font-family: 'Ubuntu', var(--font-heading), -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: clamp(28px, 4.4vw, 48px);
    font-weight: 800;
    color: #BFA16A !important;
    margin: 0 0 12px 0;
    line-height: 1.18;
    max-width: 820px;
  }
  .plotHeroSub {
    font-size: 16.5px;
    line-height: 1.6;
    color: rgba(255, 255, 255, 0.88);
    margin: 0 0 22px 0;
    max-width: 680px;
  }
  .plotHeroBtns {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }
  .plotBtnGold {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 24px;
    border-radius: 6px;
    background: #BFA16A;
    color: #ffffff !important;
    font-size: 13.5px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    text-decoration: none;
  }
  .plotBtnGold:hover {
    background: #aa8d58;
  }
  .plotBtnGhost {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 24px;
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff !important;
    font-size: 13.5px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    text-decoration: none;
  }

  /* Project Highlights */
  .plotHighlightsSection {
    background-color: #f7f5f2;
    border-bottom: 1px solid #ebe6dd;
    padding: 24px 0;
  }
  .plotHighlightsWrap {
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 36px;
    box-sizing: border-box;
  }
  .plotHighlightsGrid {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    align-items: stretch;
    justify-content: flex-start;
    width: 100%;
  }
  .plotHighlightCard {
    flex: 1 1 calc(16.666% - 14px);
    min-width: 175px;
    background: #ffffff;
    border: 1px solid #eeebe3;
    border-radius: 12px;
    padding: 14px 16px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    box-sizing: border-box;
  }
  .plotHighlightLabel {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #8c6d3b;
    margin-bottom: 4px;
  }
  .plotHighlightVal {
    font-size: 15px;
    font-weight: 700;
    color: #111827;
    line-height: 1.3;
  }

  /* Main 2-Col Layout */
  .plotMainSection {
    padding: 48px 0 56px;
    background: #ffffff;
  }
  .plotMainContainer {
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 36px;
    box-sizing: border-box;
  }
  .plotMainGrid {
    display: flex;
    align-items: flex-start;
    gap: 36px;
    position: relative;
  }
  .plotLeftCol {
    flex: 1;
    min-width: 0;
    max-width: 100%;
    display: flex;
    flex-direction: column;
    gap: 32px;
  }
  .plotSidebarCol {
    width: 380px;
    flex-shrink: 0;
    position: -webkit-sticky;
    position: sticky;
    top: 85px;
    align-self: flex-start;
    display: flex;
    flex-direction: column;
    gap: 18px;
    z-index: 20;
  }

  /* Content Card */
  .plotContentBox h2 {
    font-size: 24px !important;
    font-weight: 700 !important;
    color: #BFA16A !important;
    margin: 0 0 12px 0 !important;
  }
  .plotContentBox h3 {
    font-size: 18px !important;
    font-weight: 700 !important;
    color: #BFA16A !important;
    margin: 22px 0 8px 0 !important;
  }
  .plotContentBox p,
  .plotContentBox h2 p {
    font-size: 15.5px !important;
    font-weight: 400 !important;
    line-height: 1.7 !important;
    color: #374151 !important;
    margin: 0 0 12px 0;
  }
  .plotContentBox ul {
    list-style: disc !important;
    padding-left: 22px !important;
    margin: 10px 0 18px 0 !important;
  }
  .plotContentBox li {
    font-size: 15px;
    line-height: 1.65;
    color: #374151;
    margin-bottom: 6px;
  }

  /* Amenities Card */
  .plotAmenitiesCard {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    padding: 28px 32px;
    box-sizing: border-box;
  }
  .plotAmenitiesTitle {
    font-size: 24px !important;
    font-weight: 700 !important;
    color: #BFA16A !important;
    margin: 0 0 6px 0 !important;
  }
  .plotAmenitiesSub {
    font-size: 14.5px;
    color: #64748b;
    margin: 0 0 20px 0;
  }
  .plotAmenitiesGrid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }
  .plotAmenityItem {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    background: #fcfaf7;
    border: 1px solid #efe9df;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    color: #1f2937;
  }
  .plotAmenityDot {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(191, 161, 106, 0.16);
    color: #8c6d3b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  @media (max-width: 1100px) {
    .plotHighlightsGrid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }
  @media (max-width: 991px) {
    .plotMainGrid {
      flex-direction: column !important;
      align-items: stretch !important;
    }
    .plotLeftCol {
      width: 100% !important;
      max-width: 100% !important;
    }
    .plotSidebarCol {
      width: 100% !important;
      position: static !important;
      margin-top: 12px !important;
    }
  }
  @media (max-width: 768px) {
    .plotHeroSection {
      min-height: 340px;
    }
    .plotHeroInner,
    .plotHighlightsWrap,
    .plotMainContainer {
      padding-left: 16px !important;
      padding-right: 16px !important;
    }
    .plotHighlightsGrid {
      gap: 10px;
    }
    .plotHighlightCard {
      flex: 1 1 calc(50% - 10px);
      min-width: 140px;
      padding: 11px 12px;
    }
    .plotHighlightLabel {
      font-size: 10px;
      letter-spacing: 0.5px;
    }
    .plotHighlightVal {
      font-size: 13px;
      line-height: 1.3;
      word-break: break-word;
    }
    .plotAmenitiesCard {
      padding: 22px 18px;
    }
    .plotAmenitiesGrid {
      grid-template-columns: 1fr;
    }
  }
</style>

<!-- 1. Hero Section -->
@if($showHero)
<section id="hero" class="plotHeroSection">
  <div class="plotHeroOverlay"></div>
  <div class="plotHeroInner">
    @php
      $heroBadges = (isset($plot) && is_array($plot->badges) && !empty($plot->badges)) ? $plot->badges : [];
    @endphp
    @if(!empty($heroBadges))
      <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px;">
        @foreach($heroBadges as $hb)
          <span class="plotHeroPill" style="margin-bottom:0;">{{ $hb }}</span>
        @endforeach
      </div>
    @endif
    @if($plotTitle !== '')
      <h1 class="plotHeroH1">{{ $plotTitle }}</h1>
    @endif
    @if($plotBadge !== '')
      <div class="plotHeroPretitle" style="font-size: 13.5px; font-weight: 700; letter-spacing: 0.9px; text-transform: uppercase; color: #f6e7cb; margin: 0 0 10px 0;">{{ $plotBadge }}</div>
    @endif
    @if($plotSub)
      <p class="plotHeroSub">{{ $plotSub }}</p>
    @endif
    <div class="plotHeroBtns">
      <a href="#plotSidebarForm" class="plotBtnGold">Request Price &amp; Details</a>
      @php
        $plotWaTitle = trim((string) ($plotTitle ?: ($plot->title ?? 'this plot')));
        $plotCurrentPath = ltrim(request()->path(), '/');
        $plotCurrentUrl = $plotCurrentPath ? ('https://fsadvisory.pk/' . $plotCurrentPath) : 'https://fsadvisory.pk';
        $plotWaMessage = "Hello FS Advisory, I am interested in {$plotWaTitle}. Please share details.\n{$plotCurrentUrl}";
        $plotWaUrl = 'https://wa.me/923322495575?text=' . rawurlencode($plotWaMessage);
      @endphp
      <a href="{{ $plotWaUrl }}" target="_blank" rel="noopener noreferrer" class="plotBtnGhost">WhatsApp Advisor</a>
    </div>
  </div>
</section>
@endif

<!-- 2. Project Highlights -->
@if($showHl && !empty($plotHighlights))
<section id="highlights" class="plotHighlightsSection">
  <div class="plotHighlightsWrap">
    <div class="plotHighlightsGrid">
      @foreach($plotHighlights as $hl)
        <div class="plotHighlightCard">
          <div class="plotHighlightLabel">{{ $hl['label'] ?? '' }}</div>
          <div class="plotHighlightVal">{{ $hl['value'] ?? '' }}</div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- 3. Content + Amenities | Sticky Sidebar -->
@if(($showBody && $plotLongHtml !== '') || ($showAm && $hasAmContent))
<section class="plotMainSection">
  <div class="plotMainContainer">
    <div class="plotMainGrid">
      <div class="plotLeftCol">

        <!-- Content Section -->
        @if($showBody && $plotLongHtml !== '')
        <div id="content" class="plotContentBox saimaDynamicContent">
          {!! $plotLongHtml !!}
        </div>
        @endif

        <!-- Amenities Section -->
        @if($showAm && $hasAmContent)
        <div id="amenities" class="plotAmenitiesCard">
          <h2 class="plotAmenitiesTitle">{{ $amTitle }}</h2>
          @if($amSub)
            <p class="plotAmenitiesSub">{{ $amSub }}</p>
          @endif
          @if(!empty($plotAmenities))
          <div class="plotAmenitiesGrid">
            @foreach($plotAmenities as $amenity)
              <div class="plotAmenityItem">
                <span class="plotAmenityDot" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                  </svg>
                </span>
                <span>{{ $amenity }}</span>
              </div>
            @endforeach
          </div>
          @endif
        </div>
        @endif

      </div>

      <!-- Sticky Sidebar Lead Form -->
      <aside id="plotSidebarForm" class="plotSidebarCol">
        @include('partials.sidebar-form-widget', ['sbPageTitle' => $plot->title ?? 'Plot Detail'])
      </aside>
    </div>
  </div>
</section>
@endif

<!-- 4. FAQs Section -->
@if($showFaq && !empty($plotFaqs))
@include('partials.faq', [
  'customFaqs' => $plotFaqs,
  'customHeading' => $faqHeading,
  'customSubtitle' => $faqSubtitle,
])
@endif

<!-- 5. Plot Cards Section (below FAQs, above Contact - controllable via CMS) -->
@include('partials.plot-cards')

<!-- 6. Contact / Request a Call Back Form (above Footer) -->
@if($showContact)
@include('partials.contact')
@endif

<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('saimaAppointmentForm')?.addEventListener('submit', function (e) {
      e.preventDefault();
      var form = this;
      var btn = form.querySelector('button[type="submit"]');
      var origText = btn ? btn.innerText : 'SUBMIT';
      if (btn) {
        btn.innerText = 'SENDING...';
        btn.disabled = true;
      }
      var data = {
        name: form.querySelector('[name="name"]')?.value || '',
        phone: form.querySelector('[name="phone"]')?.value || '',
        email: form.querySelector('[name="email"]')?.value || '',
        source: 'Website',
        sub_source: 'fsadvisory.pk',
        page_url: window.location.href,
        campaign_url: window.location.href,
        utm_campaign: new URLSearchParams(window.location.search).get('utm_campaign') || '',
        project: @json($plot->title ?? ($page->title ?? 'Plot Detail')),
        community: @json($plot->location_label ?: ($plot->title ?? 'Plot Detail')),
        property_type: 'Plot',
        key_requirement: form.querySelector('[name="comment"]')?.value || '',
        activity_description: 'Plot Detail Sidebar Appointment Request',
        _token: '{{ csrf_token() }}'
      };
      fetch('/api/leads', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
      })
      .then(function (r) {
        if (!r.ok) throw new Error('Lead submit failed');
        return r.json();
      })
      .then(function () {
        window.location.href = '/thank-you';
      })
      .catch(function () {
        if (btn) {
          btn.innerText = origText;
          btn.disabled = false;
        }
        alert('Thank you! Your request has been received.');
      });
    });
  });
</script>
@endsection

