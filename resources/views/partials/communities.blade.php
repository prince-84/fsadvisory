@php
$dbHeading = page_section('communities', 'heading', 'Projects');

// Retrieve Home page or current page communities section data
$curPage = page_data('/') ?? (page_data('home') ?? page_data());
$commSec = $curPage ? $curPage->sections()->whereIn('section_key', ['communities', 'projects'])->first() : null;
$commSecData = $commSec ? ($commSec->content ?? []) : [];
$unselectedProjectIds = (array) ($commSecData['unselected_ids'] ?? []);
$selectedProjectIds = (array) ($commSecData['selected_ids'] ?? ($commSecData['project_ids'] ?? []));

$allDbProjects = \App\Models\Project::where('is_active', true)
    ->where(function($q) {
        $q->whereNull('status')->orWhere('status', '!=', 'draft');
    })
    ->whereDoesntHave('page', function($q) {
        $q->where('status', 'draft')->orWhere('is_published', false);
    })
    ->with(['page.sections', 'community.city', 'developerRel'])
    ->orderBy('order', 'asc')
    ->get();

if (!empty($unselectedProjectIds) || !empty($selectedProjectIds)) {
    // Exclude projects explicitly unselected by mouse in CMS
    $unselectedInts = array_map('intval', $unselectedProjectIds);
    $filteredProjects = $allDbProjects->reject(function($p) use ($unselectedInts) {
        return in_array((int)$p->id, $unselectedInts, true);
    });

    // If custom order of selected cards was saved, preserve it; append new projects at the end
    if (!empty($selectedProjectIds)) {
        $idOrderMap = array_flip(array_map('intval', $selectedProjectIds));
        $dbProjects = $filteredProjects->sortBy(function($p) use ($idOrderMap) {
            return $idOrderMap[(int)$p->id] ?? -1;
        })->values();
    } else {
        $dbProjects = $filteredProjects->values();
    }
} else {
    // By default, show all active projects (any newly added project is included by default)
    $dbProjects = $allDbProjects;
}

$hasDbProjects = $dbProjects->isNotEmpty();

@endphp

<section id="communities" aria-label="Featured Residential Projects and Communities" class="communitiesSection">
    <div class="container">
        <!-- Section Header (Centered) -->
        <div class="section-header" style="padding-bottom: 40px;">
            <h2 style="color: #111827 !important;">{!! preg_replace('/\bKarachi\.?/i', '<em style="font-style: italic; color: #BFA16A !important;">$0</em>', e($dbHeading)) !!}</h2>
        </div>

        <!-- Communities Grid (3 Columns x 2 Rows = 6 Cards Initially) -->
        <div class="communitiesGrid" id="communitiesGrid">
            @if($hasDbProjects)
                @foreach($dbProjects as $index => $item)
                    @php
                        $targetUrl = $item->url;
                        $imgSrc = $item->image_url;
                        $isSoldOut = ($item->status === 'sold_out') || ($item->page?->status === 'sold_out');
                        $isHidden = $index >= 6;
                        $itemCategory = strtolower(trim((string) ($item->category ?? '')));

                        $rawSlug = $item->slug ?: ($item->page?->slug ?? '');
                        $cleanSlug = ltrim(preg_replace('#^project/#', '', ltrim($rawSlug, '/')), '/');
                        $publicDomain = 'https://fsadvisory.pk';
                        $projectFullUrl = $cleanSlug ? ($publicDomain . '/project/' . $cleanSlug) : $publicDomain;
                        $waMessage = "Hello FS Advisory, I am interested in {$item->title}. Please share details.\n{$projectFullUrl}";
                        $waUrl = 'https://wa.me/923322495575?text=' . rawurlencode($waMessage);

                        // Extract real CMS data for FS AI Quick Summary
                        $aiDev = trim((string) ($item->developer ?? ($item->developerRel?->name ?? '')));
                        $aiPriceRaw = trim((string) ($item->price ?? ''));
                        $aiPrice = ($aiPriceRaw !== '' && stripos($aiPriceRaw, 'ask') === false && $aiPriceRaw !== '0')
                            ? (function_exists('format_price_display') ? format_price_display($aiPriceRaw) : $aiPriceRaw)
                            : 'Price on request';
                        $aiHandover = trim((string) ($item->delivery_date ?? ''));
                        $aiBeds = trim((string) ($item->getHighlightValue(['bedroom', 'bedrooms', 'bed', 'beds', 'unit']) ?? ''));
                        $aiType = trim((string) ($item->getHighlightValue(['property type', 'type']) ?? ($item->category ?? '')));
                        $aiPayPlan = trim((string) ($item->payment_plan ?? ''));
                        if ($aiPayPlan === '' && $item->page) {
                            $paySec = $item->page->sections->firstWhere('section_key', 'payment_plan');
                            $payBreakdown = (array) ($paySec?->content['breakdown'] ?? []);
                            if (!empty($payBreakdown)) {
                                $parts = [];
                                foreach (array_slice($payBreakdown, 0, 3) as $pb) {
                                    $t = trim((string) ($pb['title'] ?? ''));
                                    $p = trim((string) ($pb['percentage'] ?? ''));
                                    if ($t !== '' && $p !== '') $parts[] = "{$t}: {$p}";
                                }
                                $aiPayPlan = implode(' · ', $parts);
                            }
                        }
                        $aiAbout = '';
                        if ($item->page) {
                            $aboutSec = $item->page->sections->firstWhere('section_key', 'about');
                            $aiAbout = trim(strip_tags((string) ($aboutSec?->content['description'] ?? ($aboutSec?->content['text'] ?? ''))));
                        }
                        if ($aiAbout === '') {
                            $aiAbout = trim((string) ($item->headline ?? ''));
                        }
                        $aiAboutShort = $aiAbout !== '' ? \Illuminate\Support\Str::limit($aiAbout, 125) : '';
                        $aiLoc = $item->location ?? 'Karachi, Pakistan';
                    @endphp
                    <div class="cardCustom {{ $isHidden ? 'community-card-hidden' : '' }}" data-category="{{ $itemCategory }}" style="{{ $isHidden ? 'display: none;' : '' }}" onclick="window.location='{{ $targetUrl }}'" role="link" tabindex="0">
                        <!-- Invisible stretch link (pointer-events off — card click handled via JS above) -->
                        <a href="{{ $targetUrl }}" class="cardStretchLink" aria-label="{{ $item->title }}" tabindex="-1"></a>
                        <!-- Top-Left Badges (New, Offer, Off plan, Ready) -->
                        <div class="topTags">
                            @if(!empty($item->badges) && is_array($item->badges))
                                @foreach($item->badges as $badge)
                                    <span class="badgeTag">{{ $badge }}</span>
                                @endforeach
                            @endif
                        </div>

                        <!-- Top-Right Sold out Badge -->
                        @if($isSoldOut)
                            <span class="soldOutBadge">Sold out</span>
                        @endif

                        <!-- Main Community Photo -->
                        <img src="{{ $imgSrc }}" alt="{{ $item->title }} luxury property" class="mainImage" loading="lazy" decoding="async">

                        <!-- AI Quick Summary Button (Right side above WhatsApp button) -->
                        <button type="button" class="fsCardAiBtn" onclick="event.stopPropagation(); openFsCardAiSummary(this)" aria-label="AI Quick Summary for {{ $item->title }}">
                            <span aria-hidden="true">&#10022;</span>
                            <span>AI</span>
                        </button>

                        <!-- Bottom Content Area -->
                        <div class="bottomContent">
                            <!-- Community Title -->
                            <h3 class="cardTitle">{{ $item->title }}</h3>

                            <!-- Location -->
                            <p class="cardLocation">{{ $aiLoc }}</p>

                            <!-- Two Buttons: Details + WhatsApp -->
                            <div class="cardBtnRow">
                                <a href="{{ $targetUrl }}" class="cardBookBtn" onclick="event.stopPropagation()">Details</a>
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="cardBookBtn cardWaBtn" onclick="event.stopPropagation()">WhatsApp</a>
                            </div>
                        </div>

                        <!-- AI Quick Summary Overlay (Fetched from CMS) -->
                        <div class="fsCardAiPanel" onclick="event.stopPropagation()" aria-hidden="true">
                            <div class="fsCardAiHead">
                                <div class="fsCardAiBrand">
                                    <span class="fsCardAiSpark">&#10022;</span>
                                    <strong>FS AI</strong>
                                    <span>quick summary</span>
                                </div>
                                <button type="button" class="fsCardAiClose" onclick="event.stopPropagation(); closeFsCardAiSummary(this)" aria-label="Close summary">&times;</button>
                            </div>
                            <div class="fsCardAiBody">
                                <h4 class="fsCardAiTitle">{{ $item->title }}</h4>
                                <p class="fsCardAiLead">
                                    {{ $aiType !== '' ? $aiType : 'Project' }}@if($aiDev !== '') by <strong>{{ $aiDev }}</strong>@endif in {{ $aiLoc }}.
                                </p>
                                <ul class="fsCardAiList">
                                    <li><span class="fsCardAiIco">&#9679;</span><span><strong>Price:</strong> {{ $aiPrice }}</span></li>
                                    @if($aiBeds !== '')
                                        <li><span class="fsCardAiIco">&#9679;</span><span><strong>Units / Beds:</strong> {{ $aiBeds }}</span></li>
                                    @endif
                                    @if($aiHandover !== '')
                                        <li><span class="fsCardAiIco">&#9679;</span><span><strong>Handover:</strong> {{ $aiHandover }}</span></li>
                                    @endif
                                    @if($aiPayPlan !== '')
                                        <li><span class="fsCardAiIco">&#9679;</span><span><strong>Payment Plan:</strong> {{ $aiPayPlan }}</span></li>
                                    @endif
                                    @if($aiAboutShort !== '')
                                        <li><span class="fsCardAiIco">&#9679;</span><span>{{ $aiAboutShort }}</span></li>
                                    @endif
                                </ul>
                                <p class="fsCardAiNote">From published CMS facts on FS Advisory. Not financial advice.</p>
                            </div>
                            <div class="fsCardAiActions">
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="fsCardAiActionWa" onclick="event.stopPropagation()">Get prices</a>
                                <a href="{{ $targetUrl }}" class="fsCardAiActionOpen" onclick="event.stopPropagation()">Open project &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Show More Button (Visible when more than 6 projects exist) -->
        @if($hasDbProjects && $dbProjects->count() > 6)
            <div class="showMoreProjectsContainer" id="showMoreProjectsContainer">
                <button type="button" id="showMoreProjectsBtn" class="showMoreProjectsBtn" aria-label="Show More Projects">
                    <span>Show More</span>
                    <svg class="showMoreIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
            </div>
        @endif
    </div>
</section>

<style>
.communitiesGrid .cardCustom { position: relative; cursor: pointer; }
.communitiesGrid .cardStretchLink {
    position: absolute; inset: 0; z-index: 1; border-radius: inherit;
    pointer-events: none;
}
.communitiesGrid .cardBtnRow {
    display: flex; gap: 10px; width: 100%; margin-top: 10px; position: relative; z-index: 10;
}
.communitiesGrid .cardBtnRow .cardBookBtn {
    flex: 1 1 0; width: auto; margin-top: 0; padding: 11px 10px;
    text-decoration: none; cursor: pointer; font-size: 12.5px;
    position: relative; z-index: 10; pointer-events: auto;
}
.communitiesGrid .cardBtnRow .cardWaBtn {
    background: transparent !important; color: #ffffff !important;
    border: 1.5px solid #BFA16A !important; box-shadow: none !important;
}
.communitiesGrid .cardBtnRow .cardWaBtn:hover {
    background: #BFA16A !important; color: #ffffff !important;
}
.communitiesGrid .cardBtnRow .cardBookBtn:not(.cardWaBtn):hover { background: #aa8d58 !important; }
@media (max-width: 400px) {
    .communitiesGrid .cardBtnRow .cardBookBtn { font-size: 11.5px; letter-spacing: 0.4px; }
}
</style>

<style>
.communitiesGrid {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 28px !important;
    width: 100%;
}

.communitiesGrid .cardCustom {
    height: 480px;
}

@media (max-width: 991px) {
    .communitiesGrid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
    }
    .communitiesGrid .cardCustom {
        height: 460px;
    }
}

@media (max-width: 640px) {
    .communitiesGrid {
        grid-template-columns: 1fr !important;
        max-width: 400px !important;
        margin: 0 auto !important;
        gap: 20px !important;
    }
    .communitiesGrid .cardCustom {
        height: 440px;
    }
}

.showMoreProjectsContainer {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 45px;
    padding-bottom: 10px;
}

.showMoreProjectsBtn {
    background: #BFA16A;
    color: #ffffff;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 13px 38px;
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

.community-card-hidden {
    display: none !important;
}

@keyframes fadeInProjectCard {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cardCustom.card-just-revealed {
    animation: fadeInProjectCard 0.45s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
}

/* AI Quick Summary Button & Panel on Project Cards */
button.fsCardAiBtn {
    position: absolute;
    right: 22px;
    bottom: 84px;
    z-index: 6;
    display: inline-flex !important;
    align-items: center;
    gap: 5px;
    background: linear-gradient(135deg, #d4b57c 0%, #BFA16A 100%) !important;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.45) !important;
    border-radius: 999px !important;
    padding: 6px 13px !important;
    font-size: 12px !important;
    font-weight: 800 !important;
    letter-spacing: 0.3px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.28) !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease !important;
}
button.fsCardAiBtn:hover {
    transform: translateY(-2px) scale(1.04) !important;
    box-shadow: 0 8px 20px rgba(191, 161, 106, 0.45) !important;
}

.fsCardAiPanel {
    position: absolute;
    inset: 0;
    z-index: 15;
    background: #ffffff;
    border-radius: inherit;
    padding: 16px 18px;
    display: none;
    flex-direction: column;
    justify-content: space-between;
    text-align: left;
    color: #111827;
    box-shadow: inset 0 0 0 1px #e2e8f0;
    overflow-y: auto;
    cursor: default;
}
.fsCardAiPanel.is-open {
    display: flex;
}
.fsCardAiHead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
}
.fsCardAiBrand {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #64748b;
}
.fsCardAiBrand strong {
    color: #111827;
    font-weight: 800;
}
.fsCardAiSpark {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #BFA16A;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}
button.fsCardAiClose {
    width: 28px !important;
    height: 28px !important;
    border-radius: 50% !important;
    background: #f1f5f9 !important;
    background-color: #f1f5f9 !important;
    color: #334155 !important;
    border: none !important;
    font-size: 17px !important;
    line-height: 1 !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer;
    box-shadow: none !important;
}
button.fsCardAiClose:hover {
    background: #BFA16A !important;
    color: #ffffff !important;
}
.fsCardAiBody {
    flex: 1;
    padding: 10px 0;
    overflow-y: auto;
}
.fsCardAiTitle {
    font-size: 15.5px;
    font-weight: 800;
    color: #111827;
    margin: 0 0 4px 0;
    line-height: 1.3;
}
.fsCardAiLead {
    font-size: 12.5px;
    color: #475569;
    margin: 0 0 10px 0;
    line-height: 1.45;
}
.fsCardAiList {
    list-style: none;
    padding: 0;
    margin: 0 0 10px 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.fsCardAiList li {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    font-size: 12px;
    color: #1f2937;
    line-height: 1.4;
}
.fsCardAiIco {
    color: #BFA16A;
    font-size: 9px;
    margin-top: 4px;
    flex-shrink: 0;
}
.fsCardAiNote {
    font-size: 11px;
    color: #64748b;
    margin: 0;
}
.fsCardAiActions {
    display: flex;
    gap: 8px;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
}
.fsCardAiActionWa,
.fsCardAiActionOpen {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all 0.2s ease;
}
.fsCardAiActionWa {
    background: #22c55e;
    color: #ffffff !important;
}
.fsCardAiActionWa:hover {
    background: #BFA16A !important;
    color: #ffffff !important;
}
.fsCardAiActionOpen {
    background: #ffffff;
    color: #111827 !important;
    border: 1px solid #cbd5e1;
}
.fsCardAiActionOpen:hover {
    background: #BFA16A !important;
    border-color: #BFA16A !important;
    color: #ffffff !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const showMoreBtn = document.getElementById('showMoreProjectsBtn');
    const container = document.getElementById('showMoreProjectsContainer');
    if (!showMoreBtn) return;

    showMoreBtn.addEventListener('click', function () {
        const hiddenCards = Array.from(document.querySelectorAll('.cardCustom.community-card-hidden'));
        if (hiddenCards.length === 0) {
            if (container) container.style.display = 'none';
            return;
        }

        const batchSize = 6;
        const nextBatch = hiddenCards.slice(0, batchSize);

        nextBatch.forEach(function (card) {
            card.classList.remove('community-card-hidden');
            card.style.display = 'block';
            card.classList.add('card-just-revealed');
        });

        if (hiddenCards.length <= batchSize) {
            if (container) {
                container.style.transition = 'opacity 0.3s ease';
                container.style.opacity = '0';
                setTimeout(function () {
                    container.style.display = 'none';
                }, 300);
            }
        }
    });
});

function openFsCardAiSummary(btn) {
    var card = btn.closest('.cardCustom');
    if (!card) return;
    document.querySelectorAll('.fsCardAiPanel.is-open').forEach(function (p) {
        if (!card.contains(p)) {
            p.classList.remove('is-open');
            p.setAttribute('aria-hidden', 'true');
        }
    });
    var panel = card.querySelector('.fsCardAiPanel');
    if (panel) {
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
    }
}

function closeFsCardAiSummary(btn) {
    var panel = btn.closest('.fsCardAiPanel');
    if (panel) {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
    }
}
</script>
