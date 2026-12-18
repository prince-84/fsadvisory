@php
    $homeWatchPage = \App\Models\Page::where('slug', '/')->first();
    $watchSec = $homeWatchPage
        ? $homeWatchPage->sections()->where('section_key', 'watch_stories')->first()
        : null;
    $watchVisible = $watchSec && (bool) $watchSec->is_active && (bool) ($watchSec->is_visible ?? true);
    $watchContent = $watchSec ? ($watchSec->content ?? []) : [];
    $watchHeading = trim((string) ($watchContent['heading'] ?? 'Watch')) ?: 'Watch';
    $watchSubtitle = trim((string) ($watchContent['subtitle'] ?? '60-second answers from our team'));
    $watchAllLabel = trim((string) ($watchContent['all_label'] ?? 'All videos')) ?: 'All videos';
    $watchAllUrl = trim((string) ($watchContent['all_url'] ?? ''));

    $watchItems = collect((array) ($watchContent['items'] ?? []))
        ->filter(function ($item) {
            if (!is_array($item)) return false;
            $title = trim((string) ($item['title'] ?? ''));
            $img = trim((string) ($item['image'] ?? ''));
            $url = trim((string) ($item['url'] ?? ''));
            return $title !== '' || $img !== '' || $url !== '';
        })
        ->values()
        ->map(function ($item) {
            $title = trim((string) ($item['title'] ?? ''));
            $url = trim((string) ($item['url'] ?? ''));
            $videoUrl = trim((string) ($item['video_url'] ?? ''));
            $rawImg = trim((string) ($item['image'] ?? ''));
            $img = $rawImg !== ''
                ? ((str_starts_with($rawImg, 'http') || str_starts_with($rawImg, '/')) ? $rawImg : asset($rawImg))
                : '';

            $mediaType = 'image';
            $embedUrl = '';
            $sourceToCheck = $videoUrl !== '' ? $videoUrl : $url;

            if ($sourceToCheck !== '' && preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $sourceToCheck)) {
                $mediaType = 'video';
                $embedUrl = (str_starts_with($sourceToCheck, 'http') || str_starts_with($sourceToCheck, '/')) ? $sourceToCheck : asset($sourceToCheck);
            } elseif ($sourceToCheck !== '' && preg_match('#(?:youtube\.com/(?:shorts/|watch\?v=)|youtu\.be/)([A-Za-z0-9_-]{6,})#i', $sourceToCheck, $ym)) {
                $mediaType = 'youtube';
                $embedUrl = 'https://www.youtube.com/embed/' . $ym[1] . '?autoplay=1&mute=1&playsinline=1&rel=0&modestbranding=1';
            } elseif ($url !== '' && preg_match('#instagram\.com/(reel|reels|p|tv)/([A-Za-z0-9_-]+)#i', $url, $m)) {
                $mediaType = 'instagram';
                $kind = strtolower($m[1]) === 'reels' ? 'reel' : strtolower($m[1]);
                $embedUrl = 'https://www.instagram.com/' . $kind . '/' . $m[2] . '/embed/';
            }

            return [
                'title'     => $title,
                'url'       => $url,
                'image'     => $img,
                'mediaType' => $mediaType,
                'embedUrl'  => $embedUrl,
            ];
        });
@endphp

@if($watchVisible && $watchItems->isNotEmpty())
<section class="homeWatchSection" aria-label="{{ $watchHeading }}">
    <style>
        .homeWatchSection {
            background: #faf8f5;
            padding: 28px 0 32px;
            border-bottom: 1px solid #f0ebe1;
        }
        .homeWatchSection .hwTopBar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .homeWatchSection .hwTitleGroup {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .homeWatchSection .hwDot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #BFA16A;
            display: inline-block;
            flex-shrink: 0;
        }
        .homeWatchSection .hwTitle {
            font-size: 16px;
            font-weight: 800;
            color: #111827;
            margin: 0;
        }
        .homeWatchSection .hwSep {
            color: #9ca3af;
            font-weight: 600;
        }
        .homeWatchSection .hwSubtitle {
            font-size: 14px;
            color: #6b7280;
        }
        .homeWatchSection .hwAllLink {
            font-size: 13.5px;
            font-weight: 700;
            color: #BFA16A !important;
            text-decoration: none !important;
            transition: color 0.2s ease;
        }
        .homeWatchSection .hwAllLink:hover {
            color: #9e814d !important;
            text-decoration: underline !important;
        }
        .homeWatchSection .hwStoriesRow {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            overflow-x: auto;
            padding: 4px 2px 8px;
            scrollbar-width: thin;
            scrollbar-color: rgba(191, 161, 106, 0.45) transparent;
        }
        .homeWatchSection .hwStoryCard {
            flex: 0 0 auto;
            width: 110px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none !important;
            color: #1f2937 !important;
            cursor: pointer;
            background: transparent !important;
            border: none !important;
            padding: 0 !important;
            box-shadow: none !important;
            transition: transform 0.2s ease;
        }
        .homeWatchSection .hwStoryCard:hover {
            transform: translateY(-3px);
            background: transparent !important;
            box-shadow: none !important;
        }
        .homeWatchSection .hwRingWrap {
            position: relative;
            width: 88px;
            height: 88px;
            border-radius: 50%;
            padding: 3px;
            background: linear-gradient(135deg, #d4b982 0%, #BFA16A 55%, #9d7f48 100%);
            margin-bottom: 10px;
            box-shadow: 0 4px 12px rgba(191, 161, 106, 0.22);
        }
        .homeWatchSection .hwThumbInner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #ffffff;
            padding: 2px;
            overflow: hidden;
        }
        .homeWatchSection .hwThumbInner img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            display: block;
        }
        .homeWatchSection .hwThumbPlaceholder {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #f3efe7;
            color: #BFA16A;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .homeWatchSection .hwReelBadge {
            position: absolute;
            right: -2px;
            bottom: 2px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #1f2937;
            color: #ffffff;
            border: 2px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }
        .homeWatchSection .hwCaption {
            font-size: 12.5px;
            font-weight: 600;
            color: #111827 !important;
            line-height: 1.38;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0;
        }
        .homeWatchSection .hwStoryCard:hover .hwCaption {
            color: #BFA16A !important;
        }

        /* Instagram Story Popup Modal */
        .hwModalBackdrop {
            position: fixed;
            inset: 0;
            z-index: 100001;
            background: rgba(12, 14, 20, 0.88);
            backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px 16px;
        }
        .hwModalBackdrop.is-open {
            display: flex;
        }
        .hwModalProgressRow {
            position: fixed;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            width: min(360px, calc(100vw - 90px));
            display: flex;
            gap: 6px;
            z-index: 100002;
        }
        .hwModalProgressBar {
            flex: 1;
            height: 3.5px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.28);
            cursor: pointer;
            overflow: hidden;
            position: relative;
        }
        .hwModalProgressFill {
            width: 0%;
            height: 100%;
            background: #BFA16A;
            border-radius: 999px;
            transition: width 0.12s linear;
        }
        .hwModalClose {
            position: fixed;
            top: 14px;
            right: 18px;
            z-index: 100002;
            width: 38px;
            height: 38px;
            border-radius: 50% !important;
            background: rgba(255, 255, 255, 0.16) !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
            color: #ffffff !important;
            font-size: 22px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: none !important;
            padding: 0 !important;
        }
        .hwModalClose:hover {
            background: #BFA16A !important;
            border-color: #BFA16A !important;
        }
        .hwModalStage {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            max-width: 100%;
        }
        .hwModalNav {
            width: 42px;
            height: 42px;
            border-radius: 50% !important;
            background: rgba(255, 255, 255, 0.16) !important;
            border: 1px solid rgba(255, 255, 255, 0.24) !important;
            color: #ffffff !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            box-shadow: none !important;
            padding: 0 !important;
        }
        .hwModalNav:hover {
            background: #BFA16A !important;
            border-color: #BFA16A !important;
        }
        .hwModalCenter {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: min(350px, calc(100vw - 32px));
        }
        .hwModalFrameBox {
            width: 100%;
            height: min(500px, 62vh);
            border-radius: 20px;
            overflow: hidden;
            background: #0b0d13;
            border: 1.5px solid rgba(191, 161, 106, 0.45);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65);
            position: relative;
        }
        .hwModalFrameBox iframe,
        .hwModalFrameBox video {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
            background: #0b0d13;
            object-fit: cover;
        }
        /* Crop Instagram embed white header & bottom "View more on Instagram" + likes/comments bar */
        .hwModalFrameBox iframe.hwIgCroppedFrame {
            width: 100%;
            height: calc(100% + 420px);
            margin-top: -64px;
            border: 0;
            display: block;
            background: #0b0d13;
        }
        .hwIgBottomMask {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 44px;
            background: #0b0d13;
            z-index: 4;
            pointer-events: none;
        }
        .hwModalFallbackImg {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        p#hwModalCaption.hwModalCaption {
            color: #ffffff !important;
            opacity: 1 !important;
            font-size: 16px;
            font-weight: 700;
            text-align: center !important;
            width: 100%;
            margin: 14px 0 14px;
            line-height: 1.45;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.55);
        }
        .hwModalActions {
            display: flex;
            align-items: center;
            justify-content: center !important;
            width: 100%;
            gap: 12px;
            flex-wrap: wrap;
        }
        .hwModalWaBtn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #16a34a !important;
            color: #ffffff !important;
            border: none;
            border-radius: 999px;
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.35);
            transition: background 0.2s ease;
        }
        .hwModalWaBtn:hover {
            background: #15803d !important;
            color: #ffffff !important;
        }
        .hwModalIgBtn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.14) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            border-radius: 999px;
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .hwModalIgBtn:hover {
            background: #BFA16A !important;
            border-color: #BFA16A !important;
            color: #ffffff !important;
        }
        @media (max-width: 640px) {
            .homeWatchSection {
                padding: 22px 0 26px;
            }
            .homeWatchSection .hwStoriesRow {
                gap: 14px;
            }
            .homeWatchSection .hwStoryCard {
                width: 96px;
            }
            .homeWatchSection .hwRingWrap {
                width: 78px;
                height: 78px;
            }
            .hwModalNav {
                display: none;
            }
        }
    </style>

    <div class="container">
        <div class="hwTopBar">
            <div class="hwTitleGroup">
                <span class="hwDot"></span>
                <span class="hwTitle">{{ $watchHeading }}</span>
                @if($watchSubtitle !== '')
                    <span class="hwSep">&middot;</span>
                    <span class="hwSubtitle">{{ $watchSubtitle }}</span>
                @endif
            </div>
            @if($watchAllUrl !== '')
                <a href="{{ $watchAllUrl }}" target="_blank" rel="noopener noreferrer" class="hwAllLink">
                    {{ $watchAllLabel }}
                </a>
            @endif
        </div>

        <div class="hwStoriesRow">
            @foreach($watchItems as $wIdx => $wItem)
                <button type="button"
                        class="hwStoryCard"
                        onclick="openWatchStoryModal({{ $wIdx }})"
                        aria-label="{{ $wItem['title'] ?: 'Watch story' }}">
                    <div class="hwRingWrap">
                        <div class="hwThumbInner">
                            @if($wItem['image'] !== '')
                                <img src="{{ $wItem['image'] }}" alt="{{ $wItem['title'] ?: 'Instagram story' }}" loading="lazy" decoding="async">
                            @else
                                <div class="hwThumbPlaceholder">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                </div>
                            @endif
                        </div>
                        <span class="hwReelBadge" aria-hidden="true">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </span>
                    </div>
                    @if($wItem['title'] !== '')
                        <p class="hwCaption">{{ $wItem['title'] }}</p>
                    @endif
                </button>
            @endforeach
        </div>
    </div>

    <!-- Instagram Story Popup Modal -->
    <div id="hwStoryModal" class="hwModalBackdrop" role="dialog" aria-modal="true" aria-label="Instagram Story Viewer">
        <div class="hwModalProgressRow" id="hwModalProgressRow"></div>
        <button type="button" class="hwModalClose" onclick="closeWatchStoryModal()" aria-label="Close popup">&times;</button>

        <div class="hwModalStage">
            <button type="button" class="hwModalNav" onclick="stepWatchStory(-1)" aria-label="Previous story">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <div class="hwModalCenter">
                <div class="hwModalFrameBox" id="hwModalFrameBox"></div>
                <p class="hwModalCaption" id="hwModalCaption"></p>
                <div class="hwModalActions">
                    <a href="https://wa.me/923322495575" target="_blank" rel="noopener noreferrer" id="hwModalWaBtn" class="hwModalWaBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.316 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.818-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>Ask on WhatsApp</span>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" id="hwModalIgBtn" class="hwModalIgBtn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                        <span>Instagram</span>
                    </a>
                </div>
            </div>

            <button type="button" class="hwModalNav" onclick="stepWatchStory(1)" aria-label="Next story">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </div>

    <script>
        (function () {
            var stories = @json($watchItems->values());
            var igProfileUrl = @json($watchAllUrl ?: 'https://www.instagram.com/');
            var modal = document.getElementById('hwStoryModal');
            var frameBox = document.getElementById('hwModalFrameBox');
            var captionEl = document.getElementById('hwModalCaption');
            var waBtn = document.getElementById('hwModalWaBtn');
            var igBtn = document.getElementById('hwModalIgBtn');
            var progressRow = document.getElementById('hwModalProgressRow');
            var currentIdx = 0;
            var fallbackTimer = null;
            var activeFillEl = null;

            function clearFallbackTimer() {
                if (fallbackTimer) {
                    clearInterval(fallbackTimer);
                    fallbackTimer = null;
                }
            }

            function advanceWatchStory() {
                clearFallbackTimer();
                if (currentIdx + 1 < stories.length) {
                    openWatchStoryModal(currentIdx + 1);
                } else {
                    closeWatchStoryModal();
                }
            }

            function renderProgress() {
                if (!progressRow) return;
                progressRow.innerHTML = '';
                activeFillEl = null;
                stories.forEach(function (_, idx) {
                    var bar = document.createElement('div');
                    bar.className = 'hwModalProgressBar';
                    var fill = document.createElement('div');
                    fill.className = 'hwModalProgressFill';
                    if (idx < currentIdx) {
                        fill.style.width = '100%';
                    } else if (idx === currentIdx) {
                        activeFillEl = fill;
                    }
                    bar.appendChild(fill);
                    bar.addEventListener('click', function () {
                        openWatchStoryModal(idx);
                    });
                    progressRow.appendChild(bar);
                });
            }

            function startFallbackProgress(durationMs) {
                clearFallbackTimer();
                var start = Date.now();
                fallbackTimer = setInterval(function () {
                    var pct = Math.min(100, ((Date.now() - start) / durationMs) * 100);
                    if (activeFillEl) activeFillEl.style.width = pct + '%';
                    if (pct >= 100) {
                        advanceWatchStory();
                    }
                }, 100);
            }

            window.openWatchStoryModal = function (idx) {
                if (!modal || !stories.length) return;
                clearFallbackTimer();
                currentIdx = (idx + stories.length) % stories.length;
                var item = stories[currentIdx];

                renderProgress();
                frameBox.innerHTML = '';
                if (item.mediaType === 'video' && item.embedUrl) {
                    var vid = document.createElement('video');
                    vid.src = item.embedUrl;
                    vid.autoplay = true;
                    vid.muted = true;
                    vid.loop = false;
                    vid.playsInline = true;
                    vid.controls = true;
                    vid.setAttribute('playsinline', '');
                    vid.setAttribute('autoplay', '');
                    vid.addEventListener('timeupdate', function () {
                        if (vid.duration && isFinite(vid.duration) && activeFillEl) {
                            activeFillEl.style.width = Math.min(100, (vid.currentTime / vid.duration) * 100) + '%';
                        }
                    });
                    vid.addEventListener('ended', function () {
                        if (activeFillEl) activeFillEl.style.width = '100%';
                        advanceWatchStory();
                    });
                    frameBox.appendChild(vid);
                    vid.play().catch(function () {});
                } else if (item.mediaType === 'youtube' && item.embedUrl) {
                    var yFrame = document.createElement('iframe');
                    yFrame.src = item.embedUrl;
                    yFrame.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture');
                    yFrame.setAttribute('allowfullscreen', 'true');
                    frameBox.appendChild(yFrame);
                    if (activeFillEl) activeFillEl.style.width = '100%';
                } else if (item.mediaType === 'instagram' && item.embedUrl) {
                    var iframe = document.createElement('iframe');
                    iframe.src = item.embedUrl;
                    iframe.className = 'hwIgCroppedFrame';
                    iframe.setAttribute('scrolling', 'no');
                    iframe.setAttribute('allowtransparency', 'true');
                    iframe.setAttribute('allow', 'autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share');
                    frameBox.appendChild(iframe);
                    var mask = document.createElement('div');
                    mask.className = 'hwIgBottomMask';
                    frameBox.appendChild(mask);
                    if (activeFillEl) activeFillEl.style.width = '100%';
                } else if (item.image) {
                    var img = document.createElement('img');
                    img.src = item.image;
                    img.alt = item.title || 'Story';
                    img.className = 'hwModalFallbackImg';
                    frameBox.appendChild(img);
                    startFallbackProgress(7000);
                }

                if (captionEl) captionEl.textContent = item.title || '';

                var waMsg = 'Hello FS Advisory, I watched "' + (item.title || 'your property reel') + '". Please share details.';
                if (item.url) waMsg += '\n' + item.url;
                if (waBtn) waBtn.href = 'https://wa.me/923322495575?text=' + encodeURIComponent(waMsg);

                if (igBtn) igBtn.href = igProfileUrl || item.url || 'https://www.instagram.com/';

                modal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            };

            window.closeWatchStoryModal = function () {
                if (!modal) return;
                clearFallbackTimer();
                modal.classList.remove('is-open');
                frameBox.innerHTML = '';
                document.body.style.overflow = '';
            };

            window.stepWatchStory = function (delta) {
                if (!stories.length) return;
                openWatchStoryModal(currentIdx + delta);
            };

            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeWatchStoryModal();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (!modal || !modal.classList.contains('is-open')) return;
                if (e.key === 'Escape') closeWatchStoryModal();
                if (e.key === 'ArrowLeft') stepWatchStory(-1);
                if (e.key === 'ArrowRight') stepWatchStory(1);
            });
        })();
    </script>
</section>
@endif
