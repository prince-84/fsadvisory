@php
    $p = $proj;
    $targetUrl = $href ?? $p->url;
    $imgSrc = $p->image_url ?: asset('images/hero/slide-1.webp');
    $isSoldOut = ($p->status === 'sold_out') || ($p->page?->status === 'sold_out');

    $rawSlug = $p->slug ?: ($p->page?->slug ?? '');
    $cleanSlug = ltrim(preg_replace('#^project/#', '', ltrim($rawSlug, '/')), '/');
    $publicDomain = 'https://fsadvisory.pk';
    $projectFullUrl = $cleanSlug ? ($publicDomain . '/project/' . $cleanSlug) : $publicDomain;
    $waMessage = "Hello FS Advisory, I am interested in {$p->title}. Please share details.\n{$projectFullUrl}";
    $waUrl = 'https://wa.me/923322495575?text=' . rawurlencode($waMessage);

    $rawPrice = trim((string) ($p->price ?? ''));
    $displayPrice = ($rawPrice !== '' && $rawPrice !== '0' && stripos($rawPrice, 'ask') === false && stripos($rawPrice, 'request') === false)
        ? (function_exists('format_price_display') ? format_price_display($rawPrice) : $rawPrice)
        : 'Price on request';

    $locText = trim((string) ($p->location ?? '')) ?: 'Karachi, Pakistan';
    $devName = trim((string) ($p->developer ?? ($p->developerRel?->name ?? '')));

    $rawHandover = trim((string) ($p->delivery_date ?? ''));
    if ($rawHandover !== '') {
        if (preg_match('/\b(202[4-9]|203[0-5])\b/', $rawHandover, $hm)) {
            $handoverBadge = 'Handover ' . $hm[1];
        } elseif (stripos($rawHandover, 'handover') === 0) {
            $handoverBadge = \Illuminate\Support\Str::limit($rawHandover, 26);
        } else {
            $handoverBadge = 'Handover: ' . \Illuminate\Support\Str::limit($rawHandover, 22);
        }
    } else {
        $handoverBadge = 'Handover: Not announced';
    }

    $propType = trim((string) ($p->getHighlightValue(['property type', 'type']) ?? ($p->category ?? '')));

    $rawBeds = trim((string) ($p->getHighlightValue(['bedroom', 'bedrooms', 'bed', 'beds', 'unit']) ?? ''));
    $bedChips = [];
    if ($rawBeds !== '') {
        if (stripos($rawBeds, 'studio') !== false) {
            $bedChips[] = 'Studio';
        }
        if (preg_match_all('/\b(\d+)\b/', $rawBeds, $bm)) {
            foreach (array_unique($bm[1]) as $bNum) {
                $n = (int) $bNum;
                if ($n >= 1 && $n <= 10) {
                    $bedChips[] = $n . ' BR';
                }
            }
        }
        if (empty($bedChips)) {
            $bedChips[] = \Illuminate\Support\Str::limit($rawBeds, 18);
        }
    }
    $bedChips = array_slice($bedChips, 0, 5);
@endphp

<div class="cardCustom fsProjCard {{ $extraClass ?? '' }}"
     @if(!empty($dataCategory)) data-category="{{ $dataCategory }}" @endif
     @if(!empty($extraStyle)) style="{{ $extraStyle }}" @endif>
    <a href="{{ $targetUrl }}" class="fsProjCardLink" aria-label="{{ $p->title }}"></a>

    <!-- Top Photo Area -->
    <div class="fsProjCardMedia">
        <img src="{{ $imgSrc }}" alt="{{ $p->title }} luxury property" class="fsProjCardImg" loading="lazy" decoding="async">

        <!-- Top-Left Badges -->
        <div class="fsProjBadges">
            @if(!empty($p->badges) && is_array($p->badges))
                @foreach(array_slice($p->badges, 0, 2) as $badge)
                    <span class="fsProjBadge" style="color: #ffffff !important;">{{ $badge }}</span>
                @endforeach
            @endif
        </div>

        <!-- Top-Right Sold out -->
        @if($isSoldOut)
            <span class="fsProjSoldOut">Sold out</span>
        @endif

        @include('partials.project-card-ai', ['aiProj' => $p, 'aiHref' => $targetUrl, 'aiWa' => $waUrl])
    </div>

    <!-- Bottom White Content Area -->
    <div class="fsProjCardBody">
        <div>
            <h3 class="fsProjTitle">{{ $p->title }}</h3>
            <div class="fsProjStartLbl">Starting from</div>
            <div class="fsProjPrice">{{ $displayPrice }}</div>

            <div class="fsProjMetaRow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>{{ $locText }}</span>
            </div>

            @if($devName !== '')
            <div class="fsProjMetaRow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg>
                <span>Developer: <strong style="color:#111827;">{{ $devName }}</strong></span>
            </div>
            @endif

            @if($handoverBadge !== '' || $propType !== '')
            <div class="fsProjPills">
                @if($handoverBadge !== '')
                    <span class="fsProjPill" title="{{ $handoverBadge }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <span>{{ $handoverBadge }}</span>
                    </span>
                @endif
                @if($propType !== '')
                    <span class="fsProjPill" title="{{ $propType }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <span>{{ $propType }}</span>
                    </span>
                @endif
            </div>
            @endif

            @if(!empty($bedChips))
            <div class="fsProjUnitsWrap">
                <div class="fsProjUnitsLbl">Available Units</div>
                <div class="fsProjUnitsChips">
                    @foreach($bedChips as $chip)
                        <span class="fsProjUnitChip">{{ $chip }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Bottom 2 Buttons: Enquire Now + WhatsApp -->
        <div class="fsProjBtnRow">
            <button type="button"
                    class="fsProjEnquireBtn"
                    style="color: #ffffff !important;"
                    onclick="event.stopPropagation(); openFsEnquireModal(@js($p->title), @js($projectFullUrl))">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span style="color: #ffffff !important;">Enquire Now</span>
            </button>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="fsProjWaBtn" style="color: #ffffff !important; text-decoration: none !important;" onclick="event.stopPropagation()">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.03 2a9.97 9.97 0 0 0-8.44 15.27L2 22l4.86-1.56A9.97 9.97 0 1 0 12.03 2zm5.82 14.11c-.24.68-1.42 1.3-1.95 1.38-.5.07-1.13.1-1.82-.12-.42-.13-.96-.31-1.65-.61-2.9-1.26-4.79-4.18-4.94-4.38-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1-2.41.26-.29.57-.36.76-.36h.55c.18 0 .42-.07.66.5.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.19-.15.32-.29.48-.15.17-.31.38-.44.51-.14.14-.3.3-.13.59.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.64-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.69-.17 1.37z"/></svg>
                <span style="color: #ffffff !important; text-decoration: none !important;">WhatsApp</span>
            </a>
        </div>
    </div>
</div>

@once
<style>
.cardCustom.fsProjCard,
.projGridSection .communitiesGrid .cardCustom.fsProjCard,
.communitiesGrid .cardCustom.fsProjCard {
    position: relative !important;
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    height: 100% !important;
    width: 100% !important;
    min-height: 532px !important;
    display: flex !important;
    flex-direction: column !important;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06) !important;
    cursor: pointer !important;
    padding: 0 !important;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease !important;
}
a.fsProjCardLink {
    position: absolute;
    inset: 0;
    z-index: 3;
    display: block;
    text-decoration: none;
}
.cardCustom.fsProjCard.community-card-hidden {
    display: none !important;
}
.cardCustom.fsProjCard:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.11) !important;
    border-color: rgba(191, 161, 106, 0.55) !important;
}
.cardCustom.fsProjCard::after,
.cardCustom.fsProjCard::before {
    display: none !important;
}
.fsProjCardMedia {
    position: relative;
    width: 100%;
    height: 210px;
    overflow: hidden;
    background: #e2e8f0;
    flex-shrink: 0;
}
.fsProjCardImg {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}
.cardCustom.fsProjCard:hover .fsProjCardImg {
    transform: scale(1.04);
}
.fsProjBadges {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 4;
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}
.fsProjBadge {
    background: #BFA16A;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}
.fsProjSoldOut {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 4;
    background: #ffffff;
    color: #dc2626;
    font-size: 11px;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 999px;
    border: 1px solid rgba(220, 38, 38, 0.25);
}
.fsProjCardMedia button.fsCardAiBtn {
    right: 12px !important;
    bottom: 12px !important;
}
.fsProjCardBody {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 18px 20px 20px;
    text-align: left;
    background: #ffffff;
}
.fsProjTitle {
    font-size: 17.5px !important;
    font-weight: 800 !important;
    color: #111827 !important;
    margin: 0 0 8px 0 !important;
    line-height: 1.3 !important;
    text-shadow: none !important;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.fsProjStartLbl {
    font-size: 11.5px;
    color: #64748b;
    font-weight: 500;
    line-height: 1.2;
}
.fsProjPrice {
    font-size: 18px;
    font-weight: 800;
    color: #BFA16A;
    margin: 3px 0 12px 0;
    line-height: 1.25;
}
.fsProjMetaRow {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 13px;
    color: #475569;
    margin-bottom: 7px;
    line-height: 1.4;
}
.fsProjMetaRow svg {
    width: 14px;
    height: 14px;
    color: #64748b;
    flex-shrink: 0;
}
.fsProjMetaRow span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.fsProjPills {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: nowrap;
    margin-top: 12px;
    overflow: hidden;
}
.fsProjPill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
    border-radius: 7px;
    padding: 5px 10px;
    font-size: 12px;
    font-weight: 600;
    min-width: 0;
    max-width: 100%;
    flex: 0 1 auto;
}
.fsProjPill svg {
    width: 12px;
    height: 12px;
    color: #BFA16A;
    flex-shrink: 0;
}
.fsProjPill span {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.fsProjUnitsWrap {
    margin-top: 14px;
}
.fsProjUnitsLbl {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: #94a3b8;
    margin-bottom: 6px;
}
.fsProjUnitsChips {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}
.fsProjUnitChip {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #334155;
    border-radius: 6px;
    padding: 3px 9px;
    font-size: 11px;
    font-weight: 700;
}
.fsProjBtnRow {
    position: relative;
    z-index: 6;
    display: flex;
    gap: 10px;
    margin-top: 16px;
}
button.fsProjEnquireBtn,
a.fsProjWaBtn {
    flex: 1 1 0;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px;
    padding: 10px 10px !important;
    border-radius: 9px !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
    line-height: 1.2 !important;
}
button.fsProjEnquireBtn {
    background: #BFA16A !important;
    background-color: #BFA16A !important;
    color: #ffffff !important;
    border: 1px solid #BFA16A !important;
    box-shadow: none !important;
}
button.fsProjEnquireBtn:hover {
    background: #a58652 !important;
    background-color: #a58652 !important;
}
a.fsProjWaBtn {
    background: #15803d !important;
    color: #ffffff !important;
    border: 1px solid #15803d !important;
}
a.fsProjWaBtn:hover {
    background: #166534 !important;
    border-color: #166534 !important;
    color: #ffffff !important;
}
button.fsProjEnquireBtn svg,
a.fsProjWaBtn svg {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
}
.saimaContentCol .fsProjCard .fsProjBadge,
.saimaContentCol .fsProjCard button.fsCardAiBtn,
.saimaContentCol .fsProjCard button.fsCardAiBtn span,
.saimaContentCol .fsProjCard button.fsProjEnquireBtn,
.saimaContentCol .fsProjCard button.fsProjEnquireBtn span,
.saimaContentCol .fsProjCard a.fsProjWaBtn,
.saimaContentCol .fsProjCard a.fsProjWaBtn span,
#saimaInlineProjectsArea .fsProjCard .fsProjBadge,
#saimaInlineProjectsArea .fsProjCard button.fsCardAiBtn,
#saimaInlineProjectsArea .fsProjCard button.fsCardAiBtn span,
#saimaInlineProjectsArea .fsProjCard button.fsProjEnquireBtn,
#saimaInlineProjectsArea .fsProjCard button.fsProjEnquireBtn span,
#saimaInlineProjectsArea .fsProjCard a.fsProjWaBtn,
#saimaInlineProjectsArea .fsProjCard a.fsProjWaBtn span,
article .fsProjCard .fsProjBadge,
article .fsProjCard button.fsCardAiBtn,
article .fsProjCard button.fsCardAiBtn span,
article .fsProjCard button.fsProjEnquireBtn,
article .fsProjCard button.fsProjEnquireBtn span,
article .fsProjCard a.fsProjWaBtn,
article .fsProjCard a.fsProjWaBtn span {
    color: #ffffff !important;
    text-decoration: none !important;
}
#saimaInlineProjectsArea .fsProjCard .fsProjPrice,
article .fsProjCard .fsProjPrice {
    color: #BFA16A !important;
}
#saimaInlineProjectsArea .fsProjCard .fsProjTitle,
article .fsProjCard .fsProjTitle {
    color: #111827 !important;
}
.fsSidebarProjectsGrid {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 433px)) !important;
    gap: 24px !important;
    align-items: stretch !important;
    width: 100%;
}
.fsFullProjectsGrid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 24px !important;
    align-items: stretch !important;
    width: 100%;
}
@media (max-width: 1100px) {
    .fsFullProjectsGrid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 20px !important;
    }
}
@media (max-width: 640px) {
    .cardCustom.fsProjCard,
    .projGridSection .communitiesGrid .cardCustom.fsProjCard,
    .communitiesGrid .cardCustom.fsProjCard {
        min-height: 0 !important;
    }
    .fsSidebarProjectsGrid,
    .fsFullProjectsGrid {
        grid-template-columns: minmax(0, 1fr) !important;
        max-width: 400px !important;
        margin: 0 auto !important;
        gap: 20px !important;
    }
    .fsProjCardMedia {
        height: 175px;
    }
    .fsProjCardBody {
        padding: 12px 14px 14px;
    }
    .fsProjTitle {
        font-size: 15.5px !important;
    }
    .fsProjPrice {
        font-size: 16px;
    }
    button.fsProjEnquireBtn,
    a.fsProjWaBtn {
        padding: 9px 8px !important;
        font-size: 12px !important;
    }
}
</style>

<!-- Shared Enquire Now / Request a Callback Modal (No Dropdown) -->
<div id="fsEnquireModal" class="fsEnqOverlay" onclick="if(event.target===this) closeFsEnquireModal()" aria-hidden="true">
    <div class="fsEnqBox" role="dialog" aria-modal="true" aria-labelledby="fsEnqHeading">
        <button type="button" class="fsEnqCloseBtn" onclick="closeFsEnquireModal()" aria-label="Close">&times;</button>
        <div class="fsEnqIcon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </div>
        <h3 id="fsEnqHeading" class="fsEnqTitle">Request a Callback</h3>
        <p class="fsEnqSub">We'll reach out at your preferred time.</p>
        <div id="fsEnqProjectTag" class="fsEnqProjectTag"></div>

        <form id="fsEnquireForm" class="fsEnqForm">
            <input type="hidden" id="fsEnqProjectInput" name="project" value="">
            <input type="hidden" id="fsEnqUrlInput" name="page_url" value="">

            <div class="fsEnqField">
                <label for="fsEnqName">Full Name <span style="color:#dc2626;">*</span></label>
                <input type="text" id="fsEnqName" name="name" placeholder="Your full name" required>
            </div>

            <div class="fsEnqField">
                <label for="fsEnqEmail">Email Address <span style="color:#dc2626;">*</span></label>
                <input type="email" id="fsEnqEmail" name="email" placeholder="your@email.com" required>
            </div>

            <div class="fsEnqField">
                <label for="fsEnqPhone">Phone Number <span style="color:#dc2626;">*</span></label>
                <div class="phoneUnifiedContainer" style="height: 42px !important;">
                    <div class="countryTriggerWrapper">
                        <button type="button" class="countryTriggerBtn" id="fsEnqCountryBtn" aria-label="Country selector">
                            <span class="flagSlot" id="fsEnqFlagSlot">
                                <img src="https://flagcdn.com/w40/pk.png" srcset="https://flagcdn.com/w80/pk.png 2x" width="22" height="15" alt="Pakistan" class="flagImgUniversal" style="border-radius:2px;object-fit:cover;display:inline-block;vertical-align:middle;box-shadow:0 1px 2px rgba(0,0,0,0.18);flex-shrink:0;">
                            </span>
                            <span class="caretDown"></span>
                        </button>
                        <ul class="countryDropdownMenu" id="fsEnqCountryDropdown" style="display: none;"></ul>
                    </div>
                    <input type="tel" id="fsEnqPhone" name="phone" class="phoneInputField" value="+92 " placeholder="+92 300 0000000" required>
                </div>
                <small class="fsEnqHelp">We'll use your number only to contact you about your request.</small>
            </div>

            <div class="fsEnqField">
                <label for="fsEnqComment">Message</label>
                <textarea id="fsEnqComment" name="comment" rows="2" placeholder="Your message (optional)"></textarea>
            </div>

            <button type="submit" id="fsEnqSubmitBtn" class="fsEnqSubmitBtn">REQUEST A CALLBACK</button>
        </form>
    </div>
</div>

<style>
.fsEnqOverlay {
    position: fixed;
    inset: 0;
    z-index: 100005;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.fsEnqOverlay.is-open {
    display: flex;
}
.fsEnqBox {
    position: relative;
    width: min(440px, 100%);
    max-height: calc(100vh - 32px);
    overflow-y: auto;
    background: #ffffff;
    border-radius: 18px;
    padding: 20px 22px 18px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
    text-align: center;
}
button.fsEnqCloseBtn {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 32px !important;
    height: 32px !important;
    border-radius: 50% !important;
    background: #f1f5f9 !important;
    background-color: #f1f5f9 !important;
    color: #334155 !important;
    border: none !important;
    font-size: 20px !important;
    line-height: 1 !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer;
    box-shadow: none !important;
}
button.fsEnqCloseBtn:hover {
    background: #BFA16A !important;
    color: #ffffff !important;
}
.fsEnqIcon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #0f172a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
}
.fsEnqIcon svg {
    width: 20px;
    height: 20px;
}
.fsEnqTitle {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 4px 0;
}
.fsEnqSub {
    font-size: 13px;
    color: #64748b;
    margin: 0 0 10px 0;
}
.fsEnqProjectTag {
    display: inline-block;
    background: #faf6f0;
    border: 1px solid rgba(191, 161, 106, 0.45);
    color: #8c6e3b;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
    margin-bottom: 14px;
}
.fsEnqForm {
    text-align: left;
}
.fsEnqField {
    margin-bottom: 10px;
}
.fsEnqField label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 5px;
}
.fsEnqField input,
.fsEnqField textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 13.5px;
    color: #0f172a;
    background: #ffffff;
    outline: none;
    transition: border-color 0.2s ease;
}
.fsEnqField input:focus,
.fsEnqField textarea:focus {
    border-color: #BFA16A;
}
.fsEnqBox .phoneUnifiedContainer {
    width: 100%;
    height: 42px !important;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #ffffff;
}
.fsEnqBox .phoneUnifiedContainer:focus-within {
    border-color: #BFA16A;
}
.fsEnqBox .phoneUnifiedContainer .phoneInputField {
    border: none !important;
    height: 100% !important;
    padding: 8px 10px !important;
    font-size: 13.5px !important;
    box-shadow: none !important;
}
.fsEnqBox .countryDropdownMenu {
    z-index: 100020 !important;
}
.fsEnqHelp {
    display: block;
    font-size: 11px;
    color: #64748b;
    margin-top: 4px;
}
.fsEnqSubmitBtn {
    width: 100%;
    background: #BFA16A !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 10px !important;
    padding: 12px 16px !important;
    font-size: 13.5px !important;
    font-weight: 800 !important;
    letter-spacing: 0.4px;
    cursor: pointer;
    margin-top: 4px;
}
.fsEnqSubmitBtn:hover {
    background: #a58652 !important;
}
@media (max-width: 640px) {
    .fsEnqBox {
        padding: 18px 16px 18px;
        border-radius: 14px;
    }
    .fsEnqTitle {
        font-size: 18px;
    }
}
</style>

<script>
window.openFsEnquireModal = function (title, url) {
    var modal = document.getElementById('fsEnquireModal');
    if (!modal) return;
    if (modal.parentNode !== document.body) {
        document.body.appendChild(modal);
    }
    document.getElementById('fsEnqProjectInput').value = title || '';
    document.getElementById('fsEnqUrlInput').value = url || window.location.href;
    document.getElementById('fsEnqProjectTag').textContent = title || 'FS Advisory Project';
    if (typeof window.setupPhoneSelector === 'function') {
        window.setupPhoneSelector('fsEnqCountryBtn', 'fsEnqCountryDropdown', 'fsEnqFlagSlot', 'fsEnqPhone');
    }
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
};

document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('fsEnquireModal');
    if (modal && modal.parentNode !== document.body) {
        document.body.appendChild(modal);
    }
    if (typeof window.setupPhoneSelector === 'function') {
        window.setupPhoneSelector('fsEnqCountryBtn', 'fsEnqCountryDropdown', 'fsEnqFlagSlot', 'fsEnqPhone');
    }
});

window.closeFsEnquireModal = function () {
    var modal = document.getElementById('fsEnquireModal');
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
};

document.getElementById('fsEnquireForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    var phoneEl = document.getElementById('fsEnqPhone');
    if (phoneEl && typeof phoneEl.reportValidity === 'function' && !phoneEl.reportValidity()) {
        return;
    }
    if (!this.checkValidity()) {
        this.reportValidity();
        return;
    }

    var btn = document.getElementById('fsEnqSubmitBtn');
    var orig = btn.textContent;
    btn.textContent = 'SENDING...';
    btn.disabled = true;

    var projectTitle = document.getElementById('fsEnqProjectInput').value || 'Project Card Enquiry';
    var pageUrl = document.getElementById('fsEnqUrlInput').value || window.location.href;
    var payload = {
        name: document.getElementById('fsEnqName').value.trim(),
        email: document.getElementById('fsEnqEmail').value.trim(),
        phone: phoneEl ? phoneEl.value.trim() : '',
        comment: document.getElementById('fsEnqComment').value.trim(),
        project: projectTitle,
        page_url: pageUrl,
        campaign_url: window.location.href,
        utm_campaign: new URLSearchParams(window.location.search).get('utm_campaign') || '',
        source: 'Website',
        sub_source: 'fsadvisory.pk',
        activity_description: 'Project Card Enquire: ' + projectTitle,
        _token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
    };

    fetch('/api/leads', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': payload._token
        },
        body: JSON.stringify(payload)
    })
    .then(async function (r) {
        var data = {};
        try { data = await r.json(); } catch (_) {}
        if (!r.ok) {
            var errMsg = data.message || 'Please check your details and try again.';
            if (data.errors) {
                var firstErr = Object.values(data.errors)[0];
                if (Array.isArray(firstErr) && firstErr[0]) errMsg = firstErr[0];
            }
            throw new Error(errMsg);
        }
        window.location.href = '/thank-you';
    })
    .catch(function (err) {
        btn.textContent = orig;
        btn.disabled = false;
        alert(err.message || 'Error submitting request. Please try again.');
    });
});
</script>
@endonce

