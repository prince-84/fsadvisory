@extends('layouts.app')

@section('title', 'Interactive Property & Projects Map of Pakistan | FS Real Estate Advisory')
@section('meta_description', 'Explore verified off-plan projects, commercial properties, residential plots, and listings across Karachi and Pakistan on FS Real Estate Advisory interactive 2D/3D map.')
@section('canonical', url('/map'))

@section('content')
<link rel="stylesheet" href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css" />
<style>
    .fsMapPageWrap {
        background: #ffffff;
        padding: 22px 0 42px;
    }

    /* Filter Toolbar inside container (matching homes.me/map) */
    .fsMapFilterBar {
        background: transparent;
        padding: 0 0 14px;
        position: relative;
        z-index: 40;
    }
    .fsMapFilterInner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .fsMapFilterScroll {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
        min-width: 0;
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding: 2px 0;
    }
    .fsMapFilterScroll::-webkit-scrollbar {
        display: none;
    }
    .fsMapModeToggle {
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 999px;
        padding: 2px;
        flex-shrink: 0;
    }
    #fsMapPageWrap button.fsMapModeBtn {
        border: none !important;
        background: transparent !important;
        background-color: transparent !important;
        color: #374151 !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        padding: 5px 12px !important;
        border-radius: 999px !important;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }
    #fsMapPageWrap button.fsMapModeBtn:hover,
    #fsMapPageWrap button.fsMapModeBtn.is-active {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(191, 161, 106, 0.35) !important;
    }
    #fsMapPageWrap button.fsMapCatBtn {
        border: 1px solid #d1d5db !important;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #1f2937 !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        padding: 6px 14px !important;
        border-radius: 999px !important;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }
    #fsMapPageWrap button.fsMapCatBtn:hover,
    #fsMapPageWrap button.fsMapCatBtn.is-active {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        border-color: #BFA16A !important;
        color: #ffffff !important;
    }
    .fsMapSelect {
        height: 33px;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        background: #ffffff;
        color: #1f2937;
        font-size: 12.5px;
        font-weight: 600;
        padding: 0 12px;
        cursor: pointer;
        flex-shrink: 0;
        outline: none;
    }
    .fsMapSelect:focus {
        border-color: #BFA16A;
    }
    .fsMapSearchInput {
        height: 33px;
        min-width: 190px;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        background: #f8fafc;
        color: #111827;
        font-size: 12.5px;
        padding: 0 14px;
        outline: none;
        flex-shrink: 0;
    }
    .fsMapSearchInput:focus {
        border-color: #BFA16A;
        background: #ffffff;
    }
    .fsMapResetBtn {
        border: 1px solid #e2e8f0 !important;
        background: #f8fafc !important;
        color: #475569 !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        padding: 6px 12px !important;
        border-radius: 999px !important;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        display: none;
    }
    .fsMapResetBtn.is-visible {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .fsMapResetBtn:hover {
        background: #111827 !important;
        color: #ffffff !important;
        border-color: #111827 !important;
    }
    .fsMapCountText {
        font-size: 12.5px;
        font-weight: 700;
        color: #111827;
        white-space: nowrap;
        flex-shrink: 0;
        background: #f1f5f9;
        padding: 6px 13px;
        border-radius: 999px;
    }

    /* Map Canvas Stage (Contained rounded frame like homes.me/map) */
    .fsMapStage {
        position: relative;
        width: 100%;
        height: 600px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        background: #e5e7eb;
    }
    #fsInteractiveMap {
        width: 100%;
        height: 100%;
    }

    /* Project Black Pill Marker */
    .fsMapPinWrap {
        cursor: pointer;
        user-select: none;
    }
    .fsMapPinPill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #111827;
        color: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.22);
        border-radius: 999px;
        padding: 5px 11px 5px 8px;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
        transition: transform 0.15s ease, border-color 0.15s ease, background 0.15s ease;
    }
    .fsMapPinPill:hover,
    .fsMapPinWrap.is-selected .fsMapPinPill {
        background: #000000;
        border-color: #BFA16A;
        transform: scale(1.06);
        z-index: 20;
    }
    .fsMapPinDot {
        width: 10px;
        height: 10px;
        min-width: 10px;
        border-radius: 50%;
        border: 1.5px solid rgba(255, 255, 255, 0.9);
        display: inline-block;
    }
    .fsMapPinDot.tier-green { background: #22c55e; }
    .fsMapPinDot.tier-orange { background: #f59e0b; }
    .fsMapPinDot.tier-red { background: #ef4444; }
    .fsMapPinDot.tier-grey { background: #94a3b8; }
    .fsMapPinPrice {
        color: #e5c98b;
        font-weight: 600;
        font-size: 11px;
    }
    .fsMapPinWrap.is-dot-only .fsMapPinPill {
        padding: 4px;
        background: transparent;
        border: none;
        box-shadow: none;
    }
    .fsMapPinWrap.is-dot-only .fsMapPinDot {
        width: 14px;
        height: 14px;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.45);
    }
    .fsMapPinWrap.is-dot-only .fsMapPinTitle,
    .fsMapPinWrap.is-dot-only .fsMapPinPrice {
        display: none;
    }

    /* Non-clickable White Area Labels */
    .fsMapAreaLabel {
        pointer-events: none;
        user-select: none;
        background: rgba(255, 255, 255, 0.92);
        color: #1e293b;
        border: 1px solid rgba(15, 23, 42, 0.12);
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
    }

    /* Empty / No Location Overlay */
    .fsMapEmptyToast {
        position: absolute;
        top: 16px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 15;
        background: rgba(17, 24, 39, 0.92);
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 18px;
        border-radius: 999px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        display: none;
        text-align: center;
        max-width: 92vw;
    }
    .fsMapEmptyToast.is-visible {
        display: block;
    }

    /* Side Project Card */
    .fsMapDetailCard {
        position: absolute;
        top: 18px;
        left: 18px;
        z-index: 30;
        width: 350px;
        max-width: calc(100vw - 36px);
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 18px 44px rgba(15, 23, 42, 0.26);
        border: 1px solid #e5e7eb;
        display: none;
    }
    .fsMapDetailCard.is-open {
        display: block;
    }
    .fsMapCardMedia {
        position: relative;
        height: 175px;
        background: #0f172a;
    }
    .fsMapCardMedia img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .fsMapCardClose {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 32px;
        height: 32px;
        border-radius: 50% !important;
        background: rgba(17, 24, 39, 0.85) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
        font-size: 18px !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer;
        padding: 0 !important;
    }
    .fsMapCardBody {
        padding: 16px 18px 18px;
    }
    .fsMapCardTitle {
        font-size: 17px;
        font-weight: 800;
        color: #111827;
        margin: 0 0 4px 0;
        line-height: 1.3;
    }
    .fsMapCardLoc {
        font-size: 12.5px;
        color: #64748b;
        margin: 0 0 10px 0;
        font-weight: 500;
    }
    .fsMapCardMeta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 12px;
        padding: 10px 12px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #f1f5f9;
        margin-bottom: 14px;
        font-size: 12px;
    }
    .fsMapMetaLbl {
        color: #64748b;
        display: block;
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .fsMapMetaVal {
        color: #111827;
        font-weight: 700;
        display: block;
        margin-top: 1px;
    }
    .fsMapCardActions {
        display: flex;
        gap: 10px;
    }
    .fsMapCardBtn {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        text-align: center;
        transition: all 0.2s ease;
    }
    .fsMapCardBtnWa {
        background: #22c55e;
        color: #ffffff !important;
    }
    .fsMapCardBtnWa:hover {
        background: #BFA16A !important;
        color: #ffffff !important;
    }
    .fsMapCardBtnView {
        background: #BFA16A;
        color: #ffffff !important;
    }
    .fsMapCardBtnView:hover {
        background: #a38652;
        color: #ffffff !important;
    }

    /* Price Legend Bar */
    .fsMapLegendBar {
        background: transparent;
        padding: 14px 0 0;
    }
    .fsMapLegendInner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }
    .fsMapLegendItems {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    #fsMapPageWrap button.fsMapLegendBtn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #ffffff !important;
        background-color: #ffffff !important;
        border: 1px solid #d1d5db !important;
        color: #1f2937 !important;
        border-radius: 999px !important;
        padding: 5px 12px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }
    #fsMapPageWrap button.fsMapLegendBtn.is-active {
        background: #111827 !important;
        background-color: #111827 !important;
        border-color: #111827 !important;
        color: #ffffff !important;
    }
    .fsMapLegendDot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }
    .fsMapLegendHint {
        font-size: 12px;
        color: #64748b;
    }

    @media (max-width: 768px) {
        .fsMapPageWrap {
            padding: 14px 0 28px;
        }
        .fsMapFilterBar {
            padding: 0 0 10px;
        }
        .fsMapFilterInner {
            flex-direction: column;
            align-items: stretch;
            gap: 6px;
        }
        .fsMapCountText {
            align-self: flex-end;
            font-size: 11.5px;
            padding: 4px 10px;
        }
        .fsMapSearchInput {
            min-width: 155px;
        }
        .fsMapStage {
            height: 72vh;
            min-height: 70vh;
        }
        .fsMapDetailCard {
            position: fixed;
            top: auto;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            max-width: 100%;
            border-radius: 18px 18px 0 0;
            z-index: 100002;
            max-height: 82vh;
            overflow-y: auto;
        }
        .fsMapCardMedia {
            height: 150px;
        }
        .fsMapLegendBar {
            padding: 10px 12px 72px;
        }
    }
</style>

<div id="fsMapPageWrap" class="fsMapPageWrap">
  <div class="container">
    <!-- Filter Row -->
    <div class="fsMapFilterBar">
        <div class="fsMapFilterInner">
            <div class="fsMapFilterScroll" id="fsMapFilterScroll">
                <!-- 2D / 3D Toggle -->
                <div class="fsMapModeToggle" role="group" aria-label="Map Dimension">
                    <button type="button" class="fsMapModeBtn" id="btnMap2D" onclick="setMapDimension('2d')">2D</button>
                    <button type="button" class="fsMapModeBtn is-active" id="btnMap3D" onclick="setMapDimension('3d')">3D</button>
                </div>

                <!-- Categories -->
                <button type="button" class="fsMapCatBtn is-active" data-cat="all" onclick="setCategoryFilter('all', this)">All</button>
                <button type="button" class="fsMapCatBtn" data-cat="off_plan" onclick="setCategoryFilter('off_plan', this)">Off Plan Projects</button>
                <button type="button" class="fsMapCatBtn" data-cat="commercial" onclick="setCategoryFilter('commercial', this)">Commercial</button>
                <button type="button" class="fsMapCatBtn" data-cat="plots" onclick="setCategoryFilter('plots', this)">Plots</button>
                <button type="button" class="fsMapCatBtn" data-cat="listings" onclick="setCategoryFilter('listings', this)">Listings</button>

                <!-- Beds -->
                <select id="filterBeds" class="fsMapSelect" aria-label="Filter by Bedrooms" onchange="applyMapFilters()">
                    <option value="">All Beds</option>
                    <option value="studio">Studio</option>
                    <option value="1">1 Bed</option>
                    <option value="2">2 Beds</option>
                    <option value="3">3 Beds</option>
                    <option value="4+">4+ Beds</option>
                </select>

                <!-- Handover -->
                <select id="filterHandover" class="fsMapSelect" aria-label="Filter by Handover Year" onchange="applyMapFilters()">
                    <option value="">Any year</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value="2028">2028</option>
                    <option value="2029">2029</option>
                    <option value="2030">2030</option>
                </select>

                <!-- Price -->
                <select id="filterPrice" class="fsMapSelect" aria-label="Filter by Max Price" onchange="applyMapFilters()">
                    <option value="">Any price</option>
                    <option value="10000000">Up to PKR 1 Crore</option>
                    <option value="20000000">Up to PKR 2 Crore</option>
                    <option value="30000000">Up to PKR 3 Crore</option>
                    <option value="50000000">Up to PKR 5 Crore</option>
                    <option value="100000000">Up to PKR 10 Crore</option>
                </select>

                <!-- Search -->
                <input type="search" id="filterSearch" class="fsMapSearchInput" placeholder="Search project, developer, area..." oninput="applyMapFilters()" aria-label="Search projects">

                <button type="button" id="btnResetFilters" class="fsMapResetBtn" onclick="resetAllMapFilters()">Clear &times;</button>
            </div>

            <div class="fsMapCountText" id="mapProjectCount">
                {{ count($mapItems) }} of {{ $totalDatabaseProjects }} projects
            </div>
        </div>
    </div>

    <!-- Interactive Map Stage -->
    <div class="fsMapStage">
        <div id="fsInteractiveMap"></div>

        <div id="fsMapEmptyToast" class="fsMapEmptyToast">
            @if(count($mapItems) === 0)
                Abhi kisi project ki Latitude/Longitude CMS mein add nahi hui.
            @else
                Selected filters se koi project match nahi karta.
            @endif
        </div>

        <!-- Side / Bottom Project Card -->
        <aside id="fsMapDetailCard" class="fsMapDetailCard" aria-live="polite">
            <div class="fsMapCardMedia">
                <img id="mcImage" src="" alt="">
                <button type="button" class="fsMapCardClose" onclick="closeMapDetailCard()" aria-label="Close card">&times;</button>
            </div>
            <div class="fsMapCardBody">
                <h2 class="fsMapCardTitle" id="mcTitle"></h2>
                <p class="fsMapCardLoc" id="mcLocation"></p>
                <div class="fsMapCardMeta">
                    <div>
                        <span class="fsMapMetaLbl">Starting Price</span>
                        <span class="fsMapMetaVal" id="mcPrice"></span>
                    </div>
                    <div>
                        <span class="fsMapMetaLbl">Developer</span>
                        <span class="fsMapMetaVal" id="mcDeveloper"></span>
                    </div>
                    <div>
                        <span class="fsMapMetaLbl">Beds</span>
                        <span class="fsMapMetaVal" id="mcBeds"></span>
                    </div>
                    <div>
                        <span class="fsMapMetaLbl">Handover</span>
                        <span class="fsMapMetaVal" id="mcHandover"></span>
                    </div>
                </div>
                <div class="fsMapCardActions">
                    <a id="mcWhatsapp" href="#" target="_blank" rel="noopener" class="fsMapCardBtn fsMapCardBtnWa">WhatsApp</a>
                    <a id="mcViewUrl" href="#" class="fsMapCardBtn fsMapCardBtnView">View Project</a>
                </div>
            </div>
        </aside>
    </div>

    <!-- Price Color Legend -->
    <div class="fsMapLegendBar">
        <div class="fsMapLegendInner">
            <div class="fsMapLegendItems">
                <button type="button" class="fsMapLegendBtn" data-tier="green" onclick="toggleLegendTier('green', this)">
                    <span class="fsMapLegendDot" style="background:#22c55e;"></span>
                    <span>Green = PKR 1.5 Crore tak</span>
                </button>
                <button type="button" class="fsMapLegendBtn" data-tier="orange" onclick="toggleLegendTier('orange', this)">
                    <span class="fsMapLegendDot" style="background:#f59e0b;"></span>
                    <span>Orange = 1.5 se 3 Crore</span>
                </button>
                <button type="button" class="fsMapLegendBtn" data-tier="red" onclick="toggleLegendTier('red', this)">
                    <span class="fsMapLegendDot" style="background:#ef4444;"></span>
                    <span>Red = 3 Crore se upar</span>
                </button>
                <button type="button" class="fsMapLegendBtn" data-tier="grey" onclick="toggleLegendTier('grey', this)">
                    <span class="fsMapLegendDot" style="background:#94a3b8;"></span>
                    <span>Grey = Price on request</span>
                </button>
            </div>
            <div class="fsMapLegendHint">Legend par click karke price range filter karein</div>
        </div>
    </div>
  </div>
</div>

<script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
<script>
(function () {
    var ALL_ITEMS = @json($mapItems);
    var AREA_LABELS = @json($areaLabels);
    var TOTAL_DB_PROJECTS = {{ (int) $totalDatabaseProjects }};

    var activeCategory = 'all';
    var activeTier = '';
    var selectedItemId = null;
    var projectMarkers = [];
    var areaMarkers = [];
    var is3D = true;

    var fallbackStyle = {
        version: 8,
        sources: {
            osm: {
                type: 'raster',
                tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                tileSize: 256,
                attribution: '&copy; OpenStreetMap contributors'
            }
        },
        layers: [{ id: 'osm-tiles', type: 'raster', source: 'osm' }]
    };

    var map = new maplibregl.Map({
        container: 'fsInteractiveMap',
        style: 'https://tiles.openfreemap.org/styles/liberty',
        center: [67.0650, 24.8750],
        zoom: 12.6,
        pitch: 56,
        bearing: -18,
        antialias: true
    });

    map.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'top-right');

    map.on('error', function (e) {
        if (e && e.error && String(e.error.message || '').toLowerCase().indexOf('style') !== -1) {
            map.setStyle(fallbackStyle);
        }
    });

    function add3DBuildingsLayer() {
        if (!map.getStyle() || !map.getStyle().sources) return;
        if (map.getLayer('fs-3d-buildings')) return;
        var sourceKey = map.getSource('openmaptiles') ? 'openmaptiles' : null;
        if (!sourceKey) return;

        try {
            map.addLayer({
                id: 'fs-3d-buildings',
                source: sourceKey,
                'source-layer': 'building',
                type: 'fill-extrusion',
                minzoom: 13,
                paint: {
                    'fill-extrusion-color': '#cbd5e1',
                    'fill-extrusion-height': ['coalesce', ['get', 'render_height'], 14],
                    'fill-extrusion-base': ['coalesce', ['get', 'render_min_height'], 0],
                    'fill-extrusion-opacity': 0.78
                }
            });
        } catch (err) {}
    }

    map.on('load', function () {
        add3DBuildingsLayer();
        renderAreaLabels();
        applyMapFilters();
    });

    function renderAreaLabels() {
        areaMarkers.forEach(function (m) { m.remove(); });
        areaMarkers = [];

        AREA_LABELS.forEach(function (area) {
            var el = document.createElement('div');
            el.className = 'fsMapAreaLabel';
            el.textContent = area.name;

            var marker = new maplibregl.Marker({ element: el, anchor: 'center' })
                .setLngLat([area.lng, area.lat])
                .addTo(map);
            areaMarkers.push(marker);
        });
    }

    function updatePinCollisionState() {
        var zoom = map.getZoom();
        var forceDots = zoom < 11.2;
        var placedBoxes = [];

        projectMarkers.forEach(function (entry) {
            var el = entry.el;
            if (forceDots && entry.item.id !== selectedItemId) {
                el.classList.add('is-dot-only');
                return;
            }

            el.classList.remove('is-dot-only');
            var rect = el.getBoundingClientRect();
            var collides = placedBoxes.some(function (b) {
                return !(rect.right < b.left - 4 || rect.left > b.right + 4 || rect.bottom < b.top - 4 || rect.top > b.bottom + 4);
            });

            if (collides && entry.item.id !== selectedItemId) {
                el.classList.add('is-dot-only');
            } else {
                placedBoxes.push(rect);
            }
        });
    }

    var collisionTimer = null;
    map.on('zoomend', function () {
        clearTimeout(collisionTimer);
        collisionTimer = setTimeout(updatePinCollisionState, 60);
    });
    map.on('moveend', function () {
        clearTimeout(collisionTimer);
        collisionTimer = setTimeout(updatePinCollisionState, 60);
    });

    window.setMapDimension = function (mode) {
        is3D = (mode === '3d');
        document.getElementById('btnMap2D').classList.toggle('is-active', !is3D);
        document.getElementById('btnMap3D').classList.toggle('is-active', is3D);

        if (is3D) {
            add3DBuildingsLayer();
            map.easeTo({
                pitch: 58,
                bearing: -18,
                zoom: Math.max(map.getZoom(), 13.2),
                duration: 700
            });
        } else {
            map.easeTo({
                pitch: 0,
                bearing: 0,
                duration: 600
            });
        }
    };

    window.setCategoryFilter = function (cat, btnEl) {
        activeCategory = cat;
        document.querySelectorAll('.fsMapCatBtn').forEach(function (b) {
            b.classList.toggle('is-active', b === btnEl);
        });
        applyMapFilters();
    };

    window.toggleLegendTier = function (tier, btnEl) {
        activeTier = (activeTier === tier) ? '' : tier;
        document.querySelectorAll('.fsMapLegendBtn').forEach(function (b) {
            b.classList.toggle('is-active', b.getAttribute('data-tier') === activeTier);
        });
        applyMapFilters();
    };

    window.resetAllMapFilters = function () {
        activeCategory = 'all';
        activeTier = '';
        document.querySelectorAll('.fsMapCatBtn').forEach(function (b) {
            b.classList.toggle('is-active', b.getAttribute('data-cat') === 'all');
        });
        document.querySelectorAll('.fsMapLegendBtn').forEach(function (b) {
            b.classList.remove('is-active');
        });
        document.getElementById('filterBeds').value = '';
        document.getElementById('filterHandover').value = '';
        document.getElementById('filterPrice').value = '';
        document.getElementById('filterSearch').value = '';
        applyMapFilters();
    };

    window.applyMapFilters = function () {
        var bedsVal = document.getElementById('filterBeds').value;
        var handoverVal = document.getElementById('filterHandover').value;
        var priceMax = document.getElementById('filterPrice').value;
        var searchVal = (document.getElementById('filterSearch').value || '').trim().toLowerCase();

        var hasAnyFilter = (activeCategory !== 'all' || activeTier !== '' || bedsVal !== '' || handoverVal !== '' || priceMax !== '' || searchVal !== '');
        document.getElementById('btnResetFilters').classList.toggle('is-visible', hasAnyFilter);

        var filtered = ALL_ITEMS.filter(function (item) {
            if (activeCategory !== 'all' && (!item.categories || item.categories.indexOf(activeCategory) === -1)) {
                return false;
            }
            if (activeTier !== '' && item.price_tier !== activeTier) {
                return false;
            }
            if (bedsVal !== '' && (!item.beds || item.beds.indexOf(bedsVal) === -1)) {
                return false;
            }
            if (handoverVal !== '' && String(item.handover_year || '') !== handoverVal) {
                return false;
            }
            if (priceMax !== '') {
                var maxNum = Number(priceMax);
                if (item.price_pkr === null || item.price_pkr > maxNum) {
                    return false;
                }
            }
            if (searchVal !== '') {
                var haystack = [item.title, item.developer, item.area, item.city].join(' ').toLowerCase();
                if (haystack.indexOf(searchVal) === -1) {
                    return false;
                }
            }
            return true;
        });

        renderProjectMarkers(filtered);

        var countText = filtered.length + ' of ' + TOTAL_DB_PROJECTS + ' projects';
        document.getElementById('mapProjectCount').textContent = countText;

        var toast = document.getElementById('fsMapEmptyToast');
        if (ALL_ITEMS.length === 0) {
            toast.textContent = 'Abhi kisi project ki Latitude/Longitude CMS mein add nahi hui.';
            toast.classList.add('is-visible');
        } else if (filtered.length === 0) {
            toast.textContent = 'Selected filters se koi project match nahi karta.';
            toast.classList.add('is-visible');
        } else {
            toast.classList.remove('is-visible');
        }

        if (selectedItemId && !filtered.some(function (i) { return i.id === selectedItemId; })) {
            closeMapDetailCard();
        }
    };

    function renderProjectMarkers(items) {
        projectMarkers.forEach(function (m) { m.marker.remove(); });
        projectMarkers = [];

        items.forEach(function (item) {
            var wrap = document.createElement('div');
            wrap.className = 'fsMapPinWrap' + (item.id === selectedItemId ? ' is-selected' : '');
            wrap.innerHTML =
                '<div class="fsMapPinPill">' +
                    '<span class="fsMapPinDot tier-' + item.price_tier + '"></span>' +
                    '<span class="fsMapPinTitle">' + escapeHtml(item.title) + '</span>' +
                    '<span class="fsMapPinPrice">' + escapeHtml(item.price_label) + '</span>' +
                '</div>';

            wrap.addEventListener('click', function (ev) {
                ev.stopPropagation();
                openMapDetailCard(item);
            });

            var marker = new maplibregl.Marker({ element: wrap, anchor: 'center' })
                .setLngLat([item.lng, item.lat])
                .addTo(map);

            projectMarkers.push({ item: item, el: wrap, marker: marker });
        });

        setTimeout(updatePinCollisionState, 50);
    }

    window.openMapDetailCard = function (item) {
        selectedItemId = item.id;
        projectMarkers.forEach(function (entry) {
            entry.el.classList.toggle('is-selected', entry.item.id === item.id);
        });

        document.getElementById('mcImage').src = item.image || '';
        document.getElementById('mcImage').alt = item.title || '';
        document.getElementById('mcTitle').textContent = item.title || '';
        document.getElementById('mcLocation').textContent = [item.area, item.city].filter(Boolean).join(', ') || 'Pakistan';
        document.getElementById('mcPrice').textContent = item.price_label || 'Price on request';
        document.getElementById('mcDeveloper').textContent = item.developer || 'N/A';
        document.getElementById('mcBeds').textContent = item.beds_label || 'N/A';
        document.getElementById('mcHandover').textContent = item.handover_label || 'N/A';
        document.getElementById('mcWhatsapp').href = item.whatsapp_url || '#';
        document.getElementById('mcViewUrl').href = item.url || '#';

        document.getElementById('fsMapDetailCard').classList.add('is-open');
        updatePinCollisionState();
    };

    window.closeMapDetailCard = function () {
        selectedItemId = null;
        document.getElementById('fsMapDetailCard').classList.remove('is-open');
        projectMarkers.forEach(function (entry) {
            entry.el.classList.remove('is-selected');
        });
        updatePinCollisionState();
    };

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
})();
</script>
@endsection
