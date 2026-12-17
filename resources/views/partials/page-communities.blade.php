@php
    $secHeading = page_section('communities', 'heading', 'Projects', $page->slug ?? null);
    $secSubtitle = $customSubtitle ?? page_section('communities', 'subtitle', '', $page->slug ?? null);
    $isEmbedded = $embedded ?? false;
    
    $isCity = isset($city) || (isset($page) && \App\Models\City::where('page_id', $page->id)->exists());
    if ($isCity && !isset($city)) {
        $city = \App\Models\City::where('page_id', $page->id)->first();
    }

    $hasDbProjects = false;
    $dbProjects = collect();

    if ($isCity && $city) {
        $rawSelectedCommIds = !empty($city->featured_communities)
            ? $city->featured_communities
            : (page_section('communities', 'selected_ids', null, $page->slug ?? null)
                ?: page_section('communities', 'project_ids', null, $page->slug ?? null));
        $selectedCommIds = is_array($rawSelectedCommIds) ? array_values(array_filter($rawSelectedCommIds)) : [];

        if (!empty($selectedCommIds)) {
            $comms = \App\Models\Community::whereIn('id', $selectedCommIds)
                ->where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('status')->orWhere('status', '!=', 'draft');
                })
                ->get()
                ->sortBy(function($model) use ($selectedCommIds) {
                    return array_search($model->id, $selectedCommIds);
                });

            $dbProjects = $comms->map(function($c) use ($city) {
                return (object) [
                    'id'        => $c->id,
                    'title'     => $c->name,
                    'location'  => $city->name,
                    'image_url' => $c->image ? (str_starts_with($c->image, 'http') ? $c->image : asset(ltrim($c->image, '/'))) : asset('images/default-project.jpg'),
                    'url'       => $c->url,
                    'badges'    => [],
                    'status'    => $c->status,
                    'page'      => $c->page,
                ];
            });
            $hasDbProjects = $dbProjects->isNotEmpty();
        }
    } else {
        $rawSelectedProjectIds = (isset($community) && !empty($community->featured_projects))
            ? $community->featured_projects
            : (page_section('communities', 'selected_ids', null, $page->slug ?? null)
                ?: page_section('communities', 'project_ids', null, $page->slug ?? null));

        $selectedProjectIds = is_array($rawSelectedProjectIds) ? array_values(array_filter($rawSelectedProjectIds)) : [];

        if (!empty($selectedProjectIds)) {
            $dbProjects = \App\Models\Project::whereIn('id', $selectedProjectIds)
                ->where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('status')->orWhere('status', '!=', 'draft');
                })
                ->whereDoesntHave('page', function($q) {
                    $q->where('status', 'draft')->orWhere('is_published', false);
                })
                ->with('page')
                ->get()
                ->sortBy(function($model) use ($selectedProjectIds) {
                    return array_search($model->id, $selectedProjectIds);
                });
            $hasDbProjects = $dbProjects->isNotEmpty();
        }
    }

    if (!$hasDbProjects) {
        return;
    }
@endphp

@if(!$isEmbedded)
<section id="communities" aria-label="Featured Residential Projects and Communities" class="communitiesSection" style="padding: 10px 0 50px 0; background: #ffffff;">
    <div class="container" style="max-width: 1240px; margin: 0 auto; padding: 0 20px;">
        <!-- Section Header -->
        <div class="section-header" style="text-align: center; margin-bottom: 24px;">
            <h2 style="font-size: 32px; font-weight: 700; color: #111827; margin: 0 0 10px 0;">{{ $secHeading }}</h2>
            @if(!empty($secSubtitle))
                <p style="font-size: 15px; color: #6b7280; max-width: 700px; margin: 0 auto; line-height: 1.6;">{{ $secSubtitle }}</p>
            @endif
        </div>

        <!-- Communities Grid -->
        <div class="communitiesGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 26px;">
@else
<div id="communities" class="saimaInlineProjectsArea" style="margin-bottom: 24px;">
    @if(!empty($secHeading))
        <h2 style="font-size: 26px; font-weight: 700; color: #111827; margin: 0 0 14px 0; text-align: left;">{{ $secHeading }}</h2>
    @endif
    @if(!empty($secSubtitle))
        <p style="font-size: 14.5px; color: #6b7280; margin: 0 0 14px 0; line-height: 1.5; text-align: left;">{{ $secSubtitle }}</p>
    @endif
    <div class="communitiesGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px;">
@endif
            @if($hasDbProjects)
                @foreach($dbProjects as $index => $item)
                    @php
                        $imgSrc = $item->image_url;
                        $cardHref = $item->url;
                        $isSoldOut = ($item->status === 'sold_out') || ($item->page?->status === 'sold_out');
                    @endphp
                    <div class="cardCustom" style="cursor: pointer;" onclick="window.location='{{ $cardHref }}'" role="link" tabindex="0" aria-label="{{ $item->title }}">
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

                        <!-- Main Image -->
                        <img src="{{ $imgSrc }}" alt="{{ $item->title }} luxury property" class="mainImage" loading="lazy" decoding="async">

                        <!-- Bottom Content Area -->
                        <div class="bottomContent">
                            <h3 class="cardTitle">{{ $item->title }}</h3>
                            <p class="cardLocation">{{ $item->location ?? 'Saima, Pakistan' }}</p>

                            <!-- Big Green Rounded BOOK NOW Button -->
                            @include('partials.project-card-actions', ['proj' => $item, 'href' => $cardHref])
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
@if(!$isEmbedded)
    </div>
</section>
@else
</div>
@endif

<style>
.cardCustom {
    position: relative;
    height: 460px;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    cursor: pointer;
    transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.35s ease;
    background: #111111;
    display: block;
}

.cardCustom:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 42px rgba(0, 0, 0, 0.22);
}

.imgWrapper {
    width: 100%;
    height: 100%;
}

.mainImage {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.6s ease;
}

.cardCustom:hover .mainImage {
    transform: scale(1.06);
}

.topTags {
    position: absolute;
    top: 14px;
    left: 14px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    z-index: 3;
}

.badgeTag {
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 999px;
    width: fit-content;
    letter-spacing: 0.2px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

.sparkleBtn {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #BFA16A;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 3;
    box-shadow: 0 4px 14px rgba(191, 161, 106, 0.45);
    transition: transform 0.25s ease, background-color 0.25s ease;
}

.cardCustom:hover .sparkleBtn {
    transform: scale(1.08);
    background: #aa8d58;
}

.bottomContent {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 35px 20px 22px;
    background: linear-gradient(
        to top,
        rgba(0, 0, 0, 0.94) 0%,
        rgba(0, 0, 0, 0.75) 50%,
        rgba(0, 0, 0, 0.3) 80%,
        transparent 100%
    );
    z-index: 2;
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.modonBadge {
    background: #ffffff;
    padding: 5px 12px;
    border-radius: 5px;
    width: fit-content;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
    margin-bottom: 4px;
}

.modonText {
    font-weight: 900;
    font-size: 13.5px;
    letter-spacing: 1.6px;
    color: #111111;
    text-transform: uppercase;
    font-family: inherit;
    line-height: 1.1;
}

.cardTitle {
    font-size: 21px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.22;
    margin: 0;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
}

.cardLocation {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.88);
    margin: 0;
    line-height: 1.4;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
}

.planBadge {
    background: #ffffff;
    color: #1a1a1a;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 999px;
    width: fit-content;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    margin-top: 3px;
}

.cardBookBtn {
    background: #BFA16A;
    color: #ffffff;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 0.8px;
    padding: 11px 24px;
    border-radius: 999px;
    text-transform: uppercase;
    text-align: center;
    width: 100%;
    box-sizing: border-box;
    margin-top: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(191, 161, 106, 0.45);
    border: 1.5px solid rgba(255, 255, 255, 0.25);
    transition: all 0.25s ease;
}

.cardCustom:hover .cardBookBtn {
    background: #aa8d58;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(191, 161, 106, 0.6);
}

.soldOutBadge {
    position: absolute;
    top: 14px;
    right: 14px;
    background: #ffffff;
    color: #dc2626;
    font-size: 11.5px;
    font-weight: 800;
    -webkit-text-stroke: 0.3px #dc2626;
    padding: 5px 14px;
    border-radius: 999px;
    width: fit-content;
    letter-spacing: 0.3px;
    border: 1px solid rgba(220, 38, 38, 0.25);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    text-transform: capitalize;
    z-index: 3;
}

@media (max-width: 768px) {
    .communitiesGrid {
        grid-template-columns: 1fr !important;
    }
}
</style>

