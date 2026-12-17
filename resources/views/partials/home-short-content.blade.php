@php
    $homePageForShort = \App\Models\Page::where('slug', '/')->first();
    $homeContentSec = $homePageForShort
        ? $homePageForShort->sections()->whereIn('section_key', ['content', 'overview'])->first()
        : null;
    $shortVisible = !$homeContentSec || ((bool) $homeContentSec->is_active && (bool) ($homeContentSec->is_visible ?? true));
    $shortHtml = $homeContentSec ? trim((string) (($homeContentSec->content ?? [])['intro'] ?? '')) : '';
    $longHtmlCheck = $homeContentSec ? trim((string) (($homeContentSec->content ?? [])['html'] ?? (($homeContentSec->content ?? [])['body'] ?? ''))) : '';
@endphp

@if($shortVisible && strip_tags($shortHtml) !== '')
<section class="homeShortContentSection" aria-label="Introduction">
    <style>
        .homeShortContentSection {
            background: #ffffff;
            padding: 36px 0 8px 0;
        }
        .homeShortContentSection .hscWrap {
            width: 100%;
            font-size: 16px;
            line-height: 1.8;
            color: #374151;
        }
        .homeShortContentSection .hscWrap p {
            margin: 0 0 12px 0;
        }
        .homeShortContentSection .hscWrap p:last-child {
            margin-bottom: 0;
        }
        .homeShortContentSection .hscSeeMore {
            display: inline-block;
            color: #BFA16A !important;
            font-weight: 700;
            text-decoration: none !important;
            margin-left: 6px;
            cursor: pointer;
            white-space: nowrap;
            font-size: 15.5px;
            transition: color 0.2s ease;
        }
        .homeShortContentSection .hscSeeMore:hover {
            color: #9e814d !important;
            text-decoration: underline !important;
        }
        @media (max-width: 600px) {
            .homeShortContentSection {
                padding: 26px 0 4px 0;
            }
            .homeShortContentSection .hscWrap {
                font-size: 15px;
            }
        }
    </style>

    <div class="container">
        <div class="hscWrap">
            @php
                $finalShort = $shortHtml;
                if (strip_tags($longHtmlCheck) !== '') {
                    $seeMoreLink = '<a href="#home-long-content" class="hscSeeMore" onclick="event.preventDefault(); document.getElementById(\'home-long-content\')?.scrollIntoView({behavior:\'smooth\'});">See More &darr;</a>';
                    if (str_contains($finalShort, '</p>')) {
                        $lastPos = strrpos($finalShort, '</p>');
                        $finalShort = substr_replace($finalShort, ' ' . $seeMoreLink . '</p>', $lastPos, 4);
                    } else {
                        $finalShort .= ' ' . $seeMoreLink;
                    }
                }
            @endphp
            {!! $finalShort !!}
        </div>
    </div>
</section>
@endif

