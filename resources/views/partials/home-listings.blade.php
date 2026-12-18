@php
    $homeListings = \App\Models\Listing::with(['page.sections', 'community'])
        ->where('is_active', true)
        ->where(fn($q) => $q->whereNull('status')->orWhere('status', '!=', 'draft'))
        ->orderBy('order', 'asc')
        ->orderBy('id', 'desc')
        ->get();
@endphp

@if($homeListings->isNotEmpty())
<section class="homeListingsSection" id="homeListingsSection" aria-label="Featured Properties">
    <style>
        .homeListingsSection {
            background: #ffffff;
            padding: 64px 0 60px;
            border-top: 1px solid #f1f5f9;
        }
        .homeListingsSection .hlHeaderCentered {
            text-align: center;
            margin-bottom: 18px;
        }
        .homeListingsSection h2.hlHeading {
            font-size: clamp(26px, 3.2vw, 34px);
            font-weight: 800;
            color: #111827 !important;
            margin: 0;
            line-height: 1.2;
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }
        .homeListingsSection h2.hlHeading::before,
        .homeListingsSection h2.hlHeading::after {
            content: "";
            width: 38px;
            height: 2px;
            background: #BFA16A;
        }
        .homeListingsSection .hlTopRow {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 24px;
        }
        .homeListingsSection .hlCatWrap {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }
        .homeListingsSection .hlCatBar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }
        .homeListingsSection .hlCatBtn {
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
        .homeListingsSection .hlCatBtn:hover,
        .homeListingsSection .hlCatBtn.is-active {
            background: #BFA16A !important;
            border-color: #BFA16A !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(191, 161, 106, 0.28) !important;
        }
        .homeListingsSection .hlAllLink {
            font-size: 13.5px;
            font-weight: 700;
            color: #374151 !important;
            text-decoration: none !important;
            transition: color 0.2s ease;
        }
        .homeListingsSection .hlAllLink:hover,
        .homeListingsSection .hlAllLink:active,
        .homeListingsSection .hlAllLink:focus {
            color: #BFA16A !important;
            text-decoration: underline !important;
        }
        .homeListingsSection .hlGrid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }
        .homeListingsSection .hlCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .homeListingsSection .hlCard:hover {
            transform: translateY(-4px);
            border-color: rgba(191, 161, 106, 0.55);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
        }
        .homeListingsSection .hlCard.is-hidden-card {
            display: none !important;
        }
        .homeListingsSection .hlImgBox {
            position: relative;
            height: 225px;
            overflow: hidden;
            background: #f1f5f9;
            display: block;
        }
        .homeListingsSection .hlImgBox img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.45s ease;
        }
        .homeListingsSection .hlCard:hover .hlImgBox img {
            transform: scale(1.04);
        }
        .homeListingsSection .hlBadges {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .homeListingsSection .hlBadge {
            background: #BFA16A;
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .homeListingsSection .hlBody {
            padding: 20px 22px 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .homeListingsSection .hlTitle {
            font-size: 18px;
            font-weight: 700;
            color: #BFA16A !important;
            margin: 0 0 6px;
            line-height: 1.35;
        }
        .homeListingsSection .hlTitle a {
            color: #BFA16A !important;
            text-decoration: none;
        }
        .homeListingsSection .hlMeta {
            font-size: 13px;
            color: #64748b;
            margin: 0 0 14px;
        }
        .homeListingsSection .hlSpecs {
            border-top: 1px solid #f1f5f9;
            padding-top: 12px;
            margin-bottom: 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13.5px;
        }
        .homeListingsSection .hlSpecRow {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .homeListingsSection .hlSpecKey {
            color: #64748b;
        }
        .homeListingsSection .hlSpecVal {
            color: #111827;
            font-weight: 700;
        }
        .homeListingsSection .hlActions {
            margin-top: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            align-items: stretch;
        }
        .homeListingsSection .hlViewBtn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #BFA16A;
            color: #ffffff !important;
            border: 1.5px solid #BFA16A;
            border-radius: 999px;
            padding: 10px 12px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
            text-decoration: none !important;
            transition: background 0.2s ease;
        }
        .homeListingsSection .hlViewBtn:hover {
            background: #a88952;
            border-color: #a88952;
        }
        .homeListingsSection .hlWaBtn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #ffffff;
            color: #111827 !important;
            border: 1.5px solid #111827;
            border-radius: 999px;
            padding: 10px 12px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
            text-decoration: none !important;
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .homeListingsSection .hlWaBtn:hover {
            background: #BFA16A !important;
            border-color: #BFA16A !important;
            color: #ffffff !important;
        }
        .homeListingsSection .hlWaBtn:hover span,
        .homeListingsSection .hlWaBtn:hover svg {
            color: #ffffff !important;
            fill: #ffffff !important;
        }
        .homeListingsSection .hlShowMoreWrap {
            text-align: center;
            margin-top: 34px;
        }
        .homeListingsSection .hlShowMoreBtn {
            background: #BFA16A;
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 12px 30px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .homeListingsSection .hlShowMoreBtn:hover {
            background: #a88952;
        }

        @media (max-width: 991px) {
            .homeListingsSection .hlGrid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 640px) {
            .homeListingsSection {
                padding: 46px 0 42px;
            }
            .homeListingsSection h2.hlHeading {
                font-size: clamp(16px, 4.4vw, 20px);
                gap: 8px;
                white-space: nowrap;
            }
            .homeListingsSection h2.hlHeading::before,
            .homeListingsSection h2.hlHeading::after {
                width: 18px;
                flex-shrink: 0;
            }
            .homeListingsSection .hlTopRow {
                justify-content: center;
            }
            .homeListingsSection .hlCatWrap {
                width: 100%;
                align-items: center;
            }
            .homeListingsSection .hlAllLink {
                align-self: flex-end;
                font-size: 12px;
            }
            .homeListingsSection .hlCatBar {
                justify-content: center;
                gap: 8px;
            }
            .homeListingsSection .hlCatBtn {
                padding: 7px 14px !important;
                font-size: 12.5px !important;
            }
            .homeListingsSection .hlGrid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="container">
        <div class="hlHeaderCentered">
            <h2 class="hlHeading" style="color: #111827 !important;">Featured Properties in <em style="font-style: italic; color: #BFA16A !important;">Karachi</em></h2>
        </div>
        <div class="hlTopRow">
            <div class="hlCatWrap">
                <div class="hlCatBar" id="hlCatBar">
                    <button type="button" class="hlCatBtn is-active" data-cat="all">All</button>
                    <button type="button" class="hlCatBtn" data-cat="residential">Residential</button>
                    <button type="button" class="hlCatBtn" data-cat="villas">Villas</button>
                    <button type="button" class="hlCatBtn" data-cat="bungalows">Bungalows</button>
                    <button type="button" class="hlCatBtn" data-cat="plots">Plots</button>
                </div>
                <a href="{{ url('/' . ltrim(\App\Models\Page::listingsMainSlug(), '/')) }}" class="hlAllLink">All Properties &rarr;</a>
            </div>
        </div>

        <div class="hlGrid" id="hlGrid">
            @foreach($homeListings as $lIdx => $item)
                @php
                    $specs = $item->card_specs;
                    $metaParts = array_filter([
                        $specs['type'] ?? '',
                        $specs['area'] ?? '',
                        $specs['city'] ?? '',
                    ]);
                    $cBadges = is_array($item->badges) ? $item->badges : [];
                    $itemCat = strtolower(trim((string) ($item->category ?? '')));
                    $cardPublicUrl = $item->url;
                    $cardWaMsg = "Hello FS Advisory, I am interested in {$item->title}. Please share details.\n{$cardPublicUrl}";
                    $cardWaUrl = 'https://wa.me/923322495575?text=' . rawurlencode($cardWaMsg);
                @endphp
                <article class="hlCard {{ $lIdx >= 6 ? 'is-hidden-card' : '' }}" data-category="{{ $itemCat }}">
                    <a href="{{ $item->url }}" class="hlImgBox">
                        <div class="hlBadges">
                            @foreach($cBadges as $cBadge)
                                <span class="hlBadge">{{ $cBadge }}</span>
                            @endforeach
                        </div>
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                    </a>
                    <div class="hlBody">
                        <h3 class="hlTitle">
                            <a href="{{ $item->url }}">{{ $item->title }}</a>
                        </h3>
                        @if(!empty($metaParts))
                            <p class="hlMeta">{{ implode(' · ', $metaParts) }}</p>
                        @endif
                        <div class="hlSpecs">
                            @if(!empty($specs['price']))
                                <div class="hlSpecRow">
                                    <span class="hlSpecKey">Price</span>
                                    <span class="hlSpecVal">{{ $specs['price'] }}</span>
                                </div>
                            @endif
                            @if(!empty($specs['size']))
                                <div class="hlSpecRow">
                                    <span class="hlSpecKey">Size</span>
                                    <span class="hlSpecVal">{{ $specs['size'] }}</span>
                                </div>
                            @endif
                            @if(!empty($specs['bedrooms']))
                                <div class="hlSpecRow">
                                    <span class="hlSpecKey">Bedrooms</span>
                                    <span class="hlSpecVal">{{ $specs['bedrooms'] }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="hlActions">
                            <a href="{{ $item->url }}" class="hlViewBtn"><span style="color:#ffffff !important;">View property</span></a>
                            <a href="{{ $cardWaUrl }}" target="_blank" rel="noopener noreferrer" class="hlWaBtn">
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

        <div id="hlEmptyMsg" style="display: none; text-align: center; padding: 36px 20px; color: #64748b; font-size: 15px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; margin-top: 12px;">
            No properties found in this category yet.
        </div>

        @if($homeListings->count() > 6)
            <div class="hlShowMoreWrap" id="hlShowMoreWrap">
                <button type="button" class="hlShowMoreBtn" id="hlShowMoreBtn">Show More</button>
            </div>
        @endif
    </div>

    <script>
        (function () {
            var grid = document.getElementById('hlGrid');
            var btns = document.querySelectorAll('#hlCatBar .hlCatBtn');
            var showMoreWrap = document.getElementById('hlShowMoreWrap');
            var showMoreBtn = document.getElementById('hlShowMoreBtn');
            var emptyMsg = document.getElementById('hlEmptyMsg');
            if (!grid) return;

            var cards = Array.from(grid.querySelectorAll('.hlCard'));
            var activeCat = 'all';
            var limit = 6;

            function applyFilter() {
                var shown = 0;
                var totalMatch = 0;

                cards.forEach(function (c) {
                    var cCat = (c.getAttribute('data-category') || '').toLowerCase();
                    var ok = activeCat === 'all' || cCat === activeCat;
                    if (!ok) {
                        c.classList.add('is-hidden-card');
                        return;
                    }
                    totalMatch++;
                    if (activeCat === 'all' && shown >= limit) {
                        c.classList.add('is-hidden-card');
                    } else {
                        c.classList.remove('is-hidden-card');
                        shown++;
                    }
                });

                if (emptyMsg) {
                    emptyMsg.style.display = totalMatch === 0 ? 'block' : 'none';
                }
                if (showMoreWrap) {
                    showMoreWrap.style.display = (activeCat === 'all' && totalMatch > limit) ? 'block' : 'none';
                }
            }

            btns.forEach(function (b) {
                b.addEventListener('click', function () {
                    btns.forEach(function (x) { x.classList.remove('is-active'); });
                    b.classList.add('is-active');
                    activeCat = (b.getAttribute('data-cat') || 'all').toLowerCase();
                    applyFilter();
                });
            });

            if (showMoreBtn) {
                showMoreBtn.addEventListener('click', function () {
                    limit += 6;
                    applyFilter();
                });
            }
        })();
    </script>
</section>
@endif

