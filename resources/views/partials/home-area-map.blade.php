@php
    $mapAreas = \App\Models\Community::where('is_active', true)
        ->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'draft');
        })
        ->with('city')
        ->orderBy('order', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    $totalActiveProjects = \App\Models\Project::where('is_active', true)
        ->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'draft');
        })
        ->count();

    // Known Karachi / Pakistan area coordinates
    $knownCoords = [
        'clifton'                => [24.8138, 67.0299],
        'do talwar'              => [24.8285, 67.0345],
        'dha phase 8'            => [24.7775, 67.0640],
        'dha phase 7'            => [24.8035, 67.0665],
        'dha phase 6'            => [24.7980, 67.0530],
        'dha phase 5'            => [24.7920, 67.0390],
        'dha'                    => [24.7937, 67.0644],
        'hmr waterfront'         => [24.7690, 67.0430],
        'gulshan-e-iqbal'        => [24.9204, 67.0942],
        'gulistan-e-johar'       => [24.9180, 67.1310],
        'scheme 33'              => [24.9620, 67.1450],
        'gulzar-e-hijri'         => [24.9495, 67.1380],
        'north nazimabad'        => [24.9372, 67.0422],
        'naya nazimabad'         => [24.9690, 66.9985],
        'northern bypass'        => [25.0080, 67.0850],
        'bahria town karachi'    => [25.0365, 67.3145],
        'pechs'                  => [24.8719, 67.0598],
        'i.i. chundrigar road'   => [24.8495, 67.0075],
        'm.a. jinnah road'       => [24.8595, 67.0185],
        'sultanabad'             => [24.8408, 67.0128],
        'main university road'   => [24.9120, 67.0990],
        'korangi creek road'     => [24.8165, 67.1155],
        'pidc karachi'           => [24.8442, 67.0265],
        'main super highway'     => [24.9720, 67.1680],
        'jinnah international airport' => [24.9065, 67.1608],
        'main jinnah avenue'     => [24.9090, 67.1850],
        'memon goth'             => [24.9310, 67.2240],
        'shahrah-e-faisal'       => [24.8675, 67.0750],
        'nazimabad'              => [24.9125, 67.0315],
        'tariq road'             => [24.8712, 67.0565],
        'malir'                  => [24.8937, 67.1965],
        'korangi'                => [24.8350, 67.1320],
    ];

    $areaMapPoints = [];
    foreach ($mapAreas as $idx => $area) {
        $nameKey = strtolower(trim((string) $area->name));
        $slugKey = strtolower(trim((string) $area->slug, '/'));
        $coords = null;

        foreach ($knownCoords as $k => $latLng) {
            if ($nameKey === $k || $slugKey === str_replace(' ', '-', $k) || str_contains($nameKey, $k)) {
                $coords = $latLng;
                break;
            }
        }

        if (!$coords) {
            // Deterministic spread around central Karachi so custom CMS areas stay visible
            $angle = ($idx * 137.5) * (M_PI / 180);
            $dist = 0.035 + (($idx % 4) * 0.018);
            $coords = [
                round(24.8607 + sin($angle) * $dist, 4),
                round(67.0550 + cos($angle) * $dist, 4),
            ];
        }

        $areaMapPoints[] = [
            'name' => $area->name,
            'city' => $area->city?->name ?? 'Karachi',
            'url'  => url('/area/' . ltrim((string) $area->slug, '/')),
            'lat'  => $coords[0],
            'lng'  => $coords[1],
        ];
    }
@endphp

@if(count($areaMapPoints) > 0)
<section class="homeAreaMapSection" id="homeAreaMapSection" aria-label="Explore Karachi by area">
    <style>
        .homeAreaMapSection {
            background: #ffffff;
            padding: 64px 0 72px;
            content-visibility: auto;
            contain-intrinsic-size: auto 660px;
        }
        .homeAreaMapSection .hmHead {
            margin-bottom: 26px;
        }
        .homeAreaMapSection h2.hmTitle {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(30px, 3.4vw, 42px);
            font-weight: 800;
            color: #111827 !important;
            margin: 0 0 8px 0;
            line-height: 1.2;
        }
        .homeAreaMapSection .hmTitleAccent {
            color: #BFA16A !important;
            font-style: italic;
            font-weight: 700;
        }
        .homeAreaMapSection .hmSub {
            font-size: 15.5px;
            color: #4b5563;
            margin: 0;
            line-height: 1.55;
            max-width: 620px;
        }
        .homeAreaMapSection .hmMapShell {
            position: relative;
            width: 100%;
            height: 520px;
            border-radius: 18px;
            overflow: hidden;
            background: #eaecef;
            border: 1px solid #e5e7eb;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
        }
        .homeAreaMapSection #homeAreaLeafletMap {
            width: 100%;
            height: 100%;
            z-index: 1;
            background: #eaecef;
        }
        .homeAreaMapSection .hmAreaMarker {
            background: transparent;
            border: none;
        }
        .homeAreaMapSection .hmAreaPill,
        .hmFullModal .hmAreaPill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ffffff;
            color: #111827 !important;
            border: 1px solid rgba(191, 161, 106, 0.55);
            border-radius: 999px;
            padding: 3px 9px;
            font-size: 10.5px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.14);
            text-decoration: none !important;
            transform: translate(-50%, -50%);
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }
        .homeAreaMapSection .hmAreaPill:hover,
        .hmFullModal .hmAreaPill:hover {
            background: #BFA16A !important;
            color: #ffffff !important;
            border-color: #BFA16A !important;
            transform: translate(-50%, -52%) scale(1.04);
        }
        .homeAreaMapSection .leaflet-control-attribution,
        .hmFullModal .leaflet-control-attribution {
            display: none !important;
        }
        .homeAreaMapSection .hmFullMapBtn {
            position: absolute;
            right: 18px;
            bottom: 24px;
            z-index: 450;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #111827 !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 999px !important;
            padding: 8px 10px 8px 18px !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(17, 24, 39, 0.28) !important;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .homeAreaMapSection .hmFullMapBtn:hover {
            background: #1f2937 !important;
            transform: translateY(-2px);
        }
        .homeAreaMapSection .hmFullMapArrow {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #BFA16A;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            line-height: 1;
        }

        /* Fullscreen Map Modal */
        .hmFullModal {
            position: fixed;
            inset: 0;
            z-index: 100001;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .hmFullModal.is-open {
            display: flex;
        }
        .hmFullModalBox {
            position: relative;
            width: min(1240px, 100%);
            height: min(760px, 86vh);
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
        }
        .hmFullModalClose {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 500;
            width: 38px;
            height: 38px;
            border-radius: 50% !important;
            background: #111827 !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
            font-size: 20px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25) !important;
            padding: 0 !important;
        }
        .hmFullModalClose:hover {
            background: #BFA16A !important;
        }
        #homeAreaFullLeafletMap {
            width: 100%;
            height: 100%;
        }

        @media (max-width: 640px) {
            .homeAreaMapSection {
                padding: 44px 0 48px;
            }
            .homeAreaMapSection .hmMapShell {
                height: 380px;
                border-radius: 14px;
            }
            .homeAreaMapSection .hmAreaPill,
            .hmFullModal .hmAreaPill {
                font-size: 11px;
                padding: 4px 10px;
            }
            .homeAreaMapSection .leaflet-control-attribution,
        .hmFullModal .leaflet-control-attribution {
            display: none !important;
        }
        .homeAreaMapSection .hmFullMapBtn {
                right: 12px;
                bottom: 18px;
                font-size: 12.5px !important;
                padding: 6px 8px 6px 14px !important;
            }
        }
    </style>

    <div class="container">
        <div class="hmHead">
            <h2 class="hmTitle">
                Explore Karachi <span class="hmTitleAccent">by area</span>
            </h2>
            <p class="hmSub">
                {{ $totalActiveProjects }} projects across {{ count($areaMapPoints) }} communities. Every area and verified project on one map.
            </p>
        </div>

        <div class="hmMapShell">
            <div id="homeAreaLeafletMap"></div>
            <a href="{{ url('/map') }}" class="hmFullMapBtn" style="text-decoration:none !important;">
                <span>View full map</span>
                <span class="hmFullMapArrow" aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>

    <div id="hmFullMapModal" class="hmFullModal" role="dialog" aria-modal="true" aria-label="Karachi Areas Full Map">
        <div class="hmFullModalBox">
            <button type="button" class="hmFullModalClose" onclick="closeHomeFullAreaMap()" aria-label="Close map">&times;</button>
            <div id="homeAreaFullLeafletMap"></div>
        </div>
    </div>

    <script>
        (function () {
            var areas = @json($areaMapPoints);
            var section = document.getElementById('homeAreaMapSection');
            var modal = document.getElementById('hmFullMapModal');
            var leafletLoaded = false;
            var mainMap = null;
            var fullMap = null;

            function loadLeaflet(cb) {
                if (window.L) { cb(); return; }
                if (!document.getElementById('leaflet-css-cdn')) {
                    var link = document.createElement('link');
                    link.id = 'leaflet-css-cdn';
                    link.rel = 'stylesheet';
                    link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                    document.head.appendChild(link);
                }
                if (!document.getElementById('leaflet-js-cdn')) {
                    var script = document.createElement('script');
                    script.id = 'leaflet-js-cdn';
                    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                    script.onload = cb;
                    document.head.appendChild(script);
                } else {
                    var wait = setInterval(function () {
                        if (window.L) { clearInterval(wait); cb(); }
                    }, 50);
                }
            }

            function populateMap(targetId, interactiveZoom) {
                var L = window.L;
                if (!L) return null;
                var map = L.map(targetId, {
                    center: [24.8850, 67.0850],
                    zoom: interactiveZoom ? 12 : 12,
                    scrollWheelZoom: interactiveZoom,
                    zoomControl: interactiveZoom,
                    attributionControl: false
                });

                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 16
                }).addTo(map);

                var bounds = [];
                var placedPills = [];
                var offsets = [
                    [0, 0],
                    [0, -18],
                    [0, 18],
                    [28, -12],
                    [-28, 12],
                    [0, -30],
                    [0, 30]
                ];

                areas.forEach(function (a) {
                    if (a.lng <= 67.25) {
                        bounds.push([a.lat, a.lng]);
                    }

                    var circle = L.circle([a.lat, a.lng], {
                        color: '#BFA16A',
                        weight: 1.5,
                        opacity: 0.85,
                        fillColor: '#BFA16A',
                        fillOpacity: 0.28,
                        radius: interactiveZoom ? 950 : 1200
                    }).addTo(map);

                    circle.on('click', function () {
                        window.location.href = a.url;
                    });
                    circle.bindTooltip(a.name, { direction: 'top', sticky: true });

                    var nearCount = placedPills.filter(function (p) {
                        return Math.abs(p.lat - a.lat) < 0.025 && Math.abs(p.lng - a.lng) < 0.055;
                    }).length;
                    placedPills.push(a);

                    var nudge = offsets[nearCount % offsets.length];
                    var styleOffset = (nudge[0] !== 0 || nudge[1] !== 0)
                        ? ' style="margin-left:' + nudge[0] + 'px;margin-top:' + nudge[1] + 'px;"'
                        : '';

                    var icon = L.divIcon({
                        className: 'hmAreaMarker',
                        iconSize: [0, 0],
                        html: '<a href="' + a.url + '" class="hmAreaPill"' + styleOffset + '>' + a.name + '</a>'
                    });
                    L.marker([a.lat, a.lng], { icon: icon }).addTo(map);
                });

                if (bounds.length > 1) {
                    map.fitBounds(bounds, { padding: [30, 30], maxZoom: interactiveZoom ? 13 : 12 });
                }
                return map;
            }

            function initPreviewMap() {
                if (leafletLoaded) return;
                leafletLoaded = true;
                loadLeaflet(function () {
                    if (!mainMap) {
                        mainMap = populateMap('homeAreaLeafletMap', false);
                    }
                });
            }

            if ('IntersectionObserver' in window && section) {
                var obs = new IntersectionObserver(function (entries) {
                    if (entries.some(function (e) { return e.isIntersecting; })) {
                        obs.disconnect();
                        initPreviewMap();
                    }
                }, { rootMargin: '300px 0px' });
                obs.observe(section);
            } else {
                initPreviewMap();
            }

            window.openHomeFullAreaMap = function () {
                if (!modal) return;
                modal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
                loadLeaflet(function () {
                    setTimeout(function () {
                        if (!fullMap) {
                            fullMap = populateMap('homeAreaFullLeafletMap', true);
                        } else {
                            fullMap.invalidateSize();
                        }
                    }, 60);
                });
            };

            window.closeHomeFullAreaMap = function () {
                if (!modal) return;
                modal.classList.remove('is-open');
                document.body.style.overflow = '';
            };

            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) window.closeHomeFullAreaMap();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                    window.closeHomeFullAreaMap();
                }
            });
        })();
    </script>
</section>
@endif

