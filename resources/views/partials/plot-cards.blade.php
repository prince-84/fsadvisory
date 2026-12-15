@php
    $plotCardsSec = isset($page) && $page->relationLoaded('sections')
        ? $page->sections->firstWhere('section_key', 'plot_cards')
        : null;

    $showPlotCards = $plotCardsSec && ($plotCardsSec->is_active ?? true) && ($plotCardsSec->is_visible ?? true);
    $plotCardsList = collect();
    $pcHeading = 'Available Plots';
    $pcSubtitle = '';

    if ($showPlotCards) {
        $pcContent = $plotCardsSec->content ?? [];
        $pcHeading = array_key_exists('heading', $pcContent)
            ? trim((string) ($pcContent['heading'] ?? ''))
            : 'Available Plots';
        $pcSubtitle = trim((string) ($pcContent['subtitle'] ?? ''));
        $hasSubmitted = !empty($pcContent['dual_boxes_submitted']) || isset($pcContent['unselected_ids']);
        $selectedIds = array_values(array_filter(array_map('intval', (array) ($pcContent['selected_ids'] ?? []))));

        if ($hasSubmitted && empty($selectedIds)) {
            $plotCardsList = collect();
        } else {
            $q = \App\Models\Plot::with(['page.sections', 'community'])
                ->where('is_active', true)
                ->where(function ($sub) {
                    $sub->whereNull('status')->orWhere('status', '!=', 'draft');
                })
                ->when(isset($plot) && !empty($plot->id), fn($qq) => $qq->where('id', '!=', (int) $plot->id));

            if (!empty($selectedIds)) {
                $q->whereIn('id', $selectedIds);
            }

            $plotCardsList = $q->orderBy('order', 'asc')->orderBy('id', 'desc')->get();
            if (!empty($selectedIds)) {
                $plotCardsList = $plotCardsList->sortBy(fn($item) => array_search($item->id, $selectedIds))->values();
            }
        }
    }
@endphp

@if($showPlotCards && $plotCardsList->isNotEmpty())
<section id="plot-cards" class="fsPlotCardsSection">
  <style>
    .fsPlotCardsSection {
      padding: 44px 0 52px;
      background: #faf8f5;
      border-top: 1px solid #efe9df;
    }
    .fsPlotCardsContainer {
      max-width: 1440px;
      margin: 0 auto;
      padding: 0 36px;
      box-sizing: border-box;
    }
    .fsPlotCardsHeader {
      margin-bottom: 24px;
    }
    .fsPlotCardsTitle {
      font-size: 26px !important;
      font-weight: 700 !important;
      color: #BFA16A !important;
      margin: 0 0 6px 0 !important;
      line-height: 1.25;
    }
    .fsPlotCardsSub {
      font-size: 14.5px;
      color: #6b7280;
      margin: 0;
    }
    .fsPlotCardsGrid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 24px;
    }
    .fsPlotCard {
      background: #ffffff;
      border: 1px solid #ebe4d8;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 4px 18px rgba(17, 24, 39, 0.05);
      display: flex;
      flex-direction: column;
      cursor: pointer;
      transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .fsPlotCard:hover {
      transform: translateY(-3px);
      border-color: #BFA16A;
      box-shadow: 0 12px 28px rgba(191, 161, 106, 0.16);
    }
    .fsPlotCardMedia {
      position: relative;
      width: 100%;
      aspect-ratio: 16 / 10;
      overflow: hidden;
      background: #f3efe8;
    }
    .fsPlotCardMedia img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.35s ease;
    }
    .fsPlotCard:hover .fsPlotCardMedia img {
      transform: scale(1.03);
    }
    .fsPlotCardBadges {
      position: absolute;
      top: 12px;
      left: 12px;
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      z-index: 2;
    }
    .fsPlotCardBadge {
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.4px;
      color: #ffffff;
      background: #1e293b;
      box-shadow: 0 2px 6px rgba(0,0,0,0.18);
    }
    .fsPlotCardBadge--gold {
      background: #BFA16A;
    }
    .fsPlotCardBody {
      padding: 18px 20px 16px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .fsPlotCardPriceRow {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 10px;
    }
    .fsPlotCardPrice {
      font-size: 20px;
      font-weight: 800;
      color: #BFA16A;
      line-height: 1.2;
    }
    .fsPlotCardSq {
      font-size: 12px;
      font-weight: 700;
      color: #8c6d3b;
      background: #faf6f0;
      border: 1px solid #eadec8;
      padding: 4px 10px;
      border-radius: 6px;
      white-space: nowrap;
    }
    .fsPlotCardTitle {
      font-size: 16px;
      font-weight: 700;
      color: #111827;
      margin: 0 0 6px 0;
      line-height: 1.38;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .fsPlotCardDesc {
      font-size: 13.5px;
      line-height: 1.55;
      color: #6b7280;
      margin: 0 0 14px 0;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      flex: 1;
    }
    .fsPlotCardFooter {
      padding-top: 12px;
      border-top: 1px solid #f1ece3;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }
    .fsPlotCardLoc {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 13px;
      color: #6b7280;
      min-width: 0;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .fsPlotCardLoc svg {
      color: #BFA16A;
      flex-shrink: 0;
    }
    .fsPlotCardLink {
      font-size: 13.5px;
      font-weight: 700;
      color: #BFA16A !important;
      text-decoration: none !important;
      white-space: nowrap;
      display: inline-flex;
      align-items: center;
      gap: 3px;
    }
    @media (max-width: 1024px) {
      .fsPlotCardsGrid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }
    @media (max-width: 768px) {
      .fsPlotCardsContainer {
        padding: 0 16px !important;
      }
      .fsPlotCardsGrid {
        grid-template-columns: 1fr;
        gap: 18px;
      }
    }
  </style>

  <div class="fsPlotCardsContainer">
    @if($pcHeading !== '' || $pcSubtitle !== '')
    <div class="fsPlotCardsHeader">
      @if($pcHeading !== '')
        <h2 class="fsPlotCardsTitle">{{ $pcHeading }}</h2>
      @endif
      @if($pcSubtitle !== '')
        <p class="fsPlotCardsSub">{{ $pcSubtitle }}</p>
      @endif
    </div>
    @endif

    <div class="fsPlotCardsGrid" id="fsPlotCardsGrid">
      @foreach($plotCardsList as $pl)
        @php
          $plUrl = $pl->url;
          $plBadges = is_array($pl->badges) ? $pl->badges : [];
          $plLoc = $pl->location_label;
          $plDesc = $pl->excerpt;
          $isHiddenCard = $loop->index >= 9;
        @endphp
        <article class="fsPlotCard {{ $isHiddenCard ? 'fsPlotCard--hidden' : '' }}" @if($isHiddenCard) style="display: none;" @endif onclick="window.location='{{ $plUrl }}'" role="link" tabindex="0">
          <div class="fsPlotCardMedia">
            @if(!empty($plBadges))
              <div class="fsPlotCardBadges">
                @foreach($plBadges as $bIdx => $badgeText)
                  <span class="fsPlotCardBadge {{ $bIdx > 0 ? 'fsPlotCardBadge--gold' : '' }}">{{ $badgeText }}</span>
                @endforeach
              </div>
            @endif
            <img src="{{ $pl->image_url }}" alt="{{ $pl->title }}" loading="lazy" decoding="async">
          </div>

          <div class="fsPlotCardBody">
            @if(!empty($pl->price) || !empty($pl->sq))
              <div class="fsPlotCardPriceRow">
                <span class="fsPlotCardPrice">{{ $pl->price ?: '' }}</span>
                @if(!empty($pl->sq))
                  <span class="fsPlotCardSq">{{ $pl->sq }}</span>
                @endif
              </div>
            @endif

            <h3 class="fsPlotCardTitle">{{ $pl->title }}</h3>

            @if($plDesc !== '')
              <p class="fsPlotCardDesc">{{ $plDesc }}</p>
            @endif

            <div class="fsPlotCardFooter">
              <span class="fsPlotCardLoc">
                @if($plLoc !== '')
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  <span>{{ $plLoc }}</span>
                @endif
              </span>
              <a href="{{ $plUrl }}" class="fsPlotCardLink" onclick="event.stopPropagation();">Details &rsaquo;</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    @if($plotCardsList->count() > 9)
      <div id="fsPlotCardsShowMoreWrap" style="display: flex; justify-content: center; margin-top: 36px;">
        <button type="button" id="fsPlotCardsShowMoreBtn" onclick="fsShowMorePlotCards()" style="background: #BFA16A !important; color: #ffffff !important; border: 1.5px solid #BFA16A !important; border-radius: 999px; padding: 13px 40px; font-size: 14px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 4px 14px rgba(191,161,106,0.3);">
          <span>Show More</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
        </button>
      </div>
      <script>
        function fsShowMorePlotCards() {
          var hidden = Array.from(document.querySelectorAll('#fsPlotCardsGrid .fsPlotCard--hidden'));
          hidden.slice(0, 9).forEach(function (card) {
            card.classList.remove('fsPlotCard--hidden');
            card.style.display = 'flex';
          });
          if (document.querySelectorAll('#fsPlotCardsGrid .fsPlotCard--hidden').length === 0) {
            var wrap = document.getElementById('fsPlotCardsShowMoreWrap');
            if (wrap) wrap.style.display = 'none';
          }
        }
      </script>
    @endif
  </div>
</section>
@endif

