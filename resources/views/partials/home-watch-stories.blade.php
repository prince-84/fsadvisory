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
        ->values();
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
            transition: transform 0.2s ease;
        }
        .homeWatchSection .hwStoryCard:hover {
            transform: translateY(-3px);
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
            font-weight: 500;
            color: #1f2937;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0;
        }
        .homeWatchSection .hwStoryCard:hover .hwCaption {
            color: #BFA16A;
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
            @foreach($watchItems as $wItem)
                @php
                    $wTitle = trim((string) ($wItem['title'] ?? ''));
                    $wUrl = trim((string) ($wItem['url'] ?? '')) ?: '#';
                    $wRawImg = trim((string) ($wItem['image'] ?? ''));
                    $wImg = $wRawImg !== ''
                        ? ((str_starts_with($wRawImg, 'http') || str_starts_with($wRawImg, '/')) ? $wRawImg : asset($wRawImg))
                        : '';
                @endphp
                <a href="{{ $wUrl }}"
                   @if($wUrl !== '#') target="_blank" rel="noopener noreferrer" @endif
                   class="hwStoryCard"
                   aria-label="{{ $wTitle ?: 'Watch story' }}">
                    <div class="hwRingWrap">
                        <div class="hwThumbInner">
                            @if($wImg !== '')
                                <img src="{{ $wImg }}" alt="{{ $wTitle ?: 'Instagram story' }}" loading="lazy" decoding="async">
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
                    @if($wTitle !== '')
                        <p class="hwCaption">{{ $wTitle }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

