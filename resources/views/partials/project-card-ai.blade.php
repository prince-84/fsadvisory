@php
    $__aiP = $aiProj ?? null;
    $__aiHref = $aiHref ?? ($__aiP?->url ?? '#');
    $__aiWa = $aiWa ?? ('https://wa.me/923322495575?text=' . rawurlencode('Hello FS Advisory, I am interested in ' . ($__aiP?->title ?? 'this project') . '.'));

    $__aiTitle = trim((string) ($__aiP?->title ?? ''));
    $__aiLoc = trim((string) ($__aiP?->location ?? '')) ?: 'Karachi, Pakistan';
    $__aiDev = trim((string) ($__aiP?->developer ?? ($__aiP?->developerRel?->name ?? '')));
    $__aiPriceRaw = trim((string) ($__aiP?->price ?? ''));
    $__aiPrice = ($__aiPriceRaw !== '' && stripos($__aiPriceRaw, 'ask') === false && $__aiPriceRaw !== '0')
        ? (function_exists('format_price_display') ? format_price_display($__aiPriceRaw) : $__aiPriceRaw)
        : 'Price on request';
    $__aiHandover = method_exists($__aiP, 'getHighlightValue')
        ? trim((string) ($__aiP->delivery_date ?? ''))
        : trim((string) ($__aiP?->delivery_date ?? ''));
    $__aiBeds = method_exists($__aiP, 'getHighlightValue')
        ? trim((string) ($__aiP->getHighlightValue(['bedroom', 'bedrooms', 'bed', 'beds', 'unit']) ?? ''))
        : '';
    $__aiType = method_exists($__aiP, 'getHighlightValue')
        ? trim((string) ($__aiP->getHighlightValue(['property type', 'type']) ?? ($__aiP->category ?? '')))
        : trim((string) ($__aiP?->category ?? ''));

    $__aiPayPlan = trim((string) ($__aiP?->payment_plan ?? ''));
    if ($__aiPayPlan === '' && $__aiP?->page) {
        $__paySec = $__aiP->page->sections->firstWhere('section_key', 'payment_plan');
        $__payBreakdown = (array) ($__paySec?->content['breakdown'] ?? []);
        if (!empty($__payBreakdown)) {
            $__parts = [];
            foreach (array_slice($__payBreakdown, 0, 3) as $__pb) {
                $__t = trim((string) ($__pb['title'] ?? ''));
                $__pct = trim((string) ($__pb['percentage'] ?? ''));
                if ($__t !== '' && $__pct !== '') $__parts[] = "{$__t}: {$__pct}";
            }
            $__aiPayPlan = implode(' · ', $__parts);
        }
    }

    $__aiAbout = '';
    if ($__aiP?->page) {
        $__aboutSec = $__aiP->page->sections->firstWhere('section_key', 'about');
        $__aiAbout = trim(strip_tags((string) ($__aboutSec?->content['description'] ?? ($__aboutSec?->content['text'] ?? ''))));
    }
    if ($__aiAbout === '' && $__aiP) {
        $__aiAbout = trim((string) ($__aiP->headline ?? ''));
    }
    $__aiAboutShort = $__aiAbout !== '' ? \Illuminate\Support\Str::limit($__aiAbout, 185) : '';
@endphp

@if($__aiP)
<button type="button" class="fsCardAiBtn" style="color: #ffffff !important;" onclick="event.stopPropagation(); openFsCardAiSummary(this)" aria-label="AI Quick Summary for {{ $__aiTitle }}">
    <span aria-hidden="true" style="color: #ffffff !important;">&#10022;</span>
    <span style="color: #ffffff !important;">AI</span>
</button>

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
        <h4 class="fsCardAiTitle">{{ $__aiTitle }}</h4>
        <p class="fsCardAiLead">
            {{ $__aiType !== '' ? $__aiType : 'Project' }}@if($__aiDev !== '') by <strong>{{ $__aiDev }}</strong>@endif in {{ $__aiLoc }}.
        </p>
        <ul class="fsCardAiList">
            <li><span class="fsCardAiIco">&#9679;</span><span><strong>Price:</strong> {{ $__aiPrice }}</span></li>
            @if($__aiBeds !== '')
                <li><span class="fsCardAiIco">&#9679;</span><span><strong>Units / Beds:</strong> {{ $__aiBeds }}</span></li>
            @endif
            @if($__aiHandover !== '')
                <li><span class="fsCardAiIco">&#9679;</span><span><strong>Handover:</strong> {{ $__aiHandover }}</span></li>
            @endif
            @if($__aiPayPlan !== '')
                <li><span class="fsCardAiIco">&#9679;</span><span><strong>Payment Plan:</strong> {{ $__aiPayPlan }}</span></li>
            @endif
            @if($__aiAboutShort !== '')
                <li><span class="fsCardAiIco">&#9679;</span><span>{{ $__aiAboutShort }}</span></li>
            @endif
        </ul>
        <p class="fsCardAiNote">From published CMS facts on FS Advisory. Not financial advice.</p>
    </div>
    <div class="fsCardAiActions">
        <a href="{{ $__aiWa }}" target="_blank" rel="noopener" class="fsCardAiActionWa" onclick="event.stopPropagation()">Get prices</a>
        <a href="{{ $__aiHref }}" class="fsCardAiActionOpen" onclick="event.stopPropagation()">Open project &rarr;</a>
    </div>
</div>
@endif

@once
<style>
.cardCustom { position: relative; }
button.fsCardAiBtn {
    position: absolute;
    right: 22px;
    bottom: 84px;
    z-index: 12;
    display: inline-flex !important;
    align-items: center;
    gap: 5px;
    background: linear-gradient(135deg, #d4b57c 0%, #BFA16A 100%) !important;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.48) !important;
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
    z-index: 25;
    background: #ffffff;
    border-radius: inherit;
    padding: 18px 20px;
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
    padding-bottom: 11px;
    border-bottom: 1px solid #f1f5f9;
}
.fsCardAiBrand {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14.5px;
    color: #64748b;
}
.fsCardAiBrand strong {
    color: #111827;
    font-weight: 800;
}
.fsCardAiSpark {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #BFA16A;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}
button.fsCardAiClose {
    width: 32px !important;
    height: 32px !important;
    border-radius: 50% !important;
    background: #f1f5f9 !important;
    background-color: #f1f5f9 !important;
    color: #334155 !important;
    border: none !important;
    font-size: 19px !important;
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
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 14px 0 12px;
    overflow-y: auto;
}
.fsCardAiTitle {
    font-size: 20px;
    font-weight: 800;
    color: #111827;
    margin: 0 0 6px 0;
    line-height: 1.28;
}
.fsCardAiLead {
    font-size: 14.5px;
    color: #475569;
    margin: 0 0 14px 0;
    line-height: 1.48;
}
.fsCardAiList {
    list-style: none;
    padding: 0;
    margin: 0 0 14px 0;
    display: flex;
    flex-direction: column;
    gap: 11px;
    flex: 1;
}
.fsCardAiList li {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 14px;
    color: #1f2937;
    line-height: 1.48;
}
.fsCardAiIco {
    color: #BFA16A;
    font-size: 10px;
    margin-top: 6px;
    flex-shrink: 0;
}
.fsCardAiNote {
    font-size: 12.5px;
    color: #64748b;
    margin: auto 0 0 0;
    padding-top: 6px;
}
.fsCardAiActions {
    display: flex;
    gap: 10px;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
}
.fsCardAiActionWa,
.fsCardAiActionOpen {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 14px;
    border-radius: 999px;
    font-size: 13.5px;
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
@media (max-width: 640px) {
    button.fsCardAiBtn {
        right: 16px;
        bottom: 76px;
        padding: 5px 11px !important;
        font-size: 11.5px !important;
    }
    .fsCardAiPanel {
        padding: 14px 15px;
    }
    .fsCardAiTitle {
        font-size: 17.5px;
    }
    .fsCardAiLead {
        font-size: 13.5px;
        margin-bottom: 10px;
    }
    .fsCardAiList {
        gap: 8px;
        margin-bottom: 10px;
    }
    .fsCardAiList li {
        font-size: 13px;
    }
    .fsCardAiActionWa,
    .fsCardAiActionOpen {
        padding: 9px 10px;
        font-size: 12.5px;
    }
}
</style>
<script>
if (typeof window.openFsCardAiSummary !== 'function') {
    window.openFsCardAiSummary = function (btn) {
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
            if (panel.parentNode !== card) {
                card.appendChild(panel);
            }
            panel.classList.add('is-open');
            panel.setAttribute('aria-hidden', 'false');
        }
    };
}
if (typeof window.closeFsCardAiSummary !== 'function') {
    window.closeFsCardAiSummary = function (btn) {
        var panel = btn.closest('.fsCardAiPanel');
        if (panel) {
            panel.classList.remove('is-open');
            panel.setAttribute('aria-hidden', 'true');
        }
    };
}
</script>
@endonce

