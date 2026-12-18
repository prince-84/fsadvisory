@php
    $homeDevelopers = \App\Models\Developer::where('is_active', true)
        ->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'draft');
        })
        ->orderBy('order', 'asc')
        ->orderBy('id', 'desc')
        ->get();
@endphp

@if($homeDevelopers->count() > 0)
<!-- Home Page Dynamic Featured Developers Slider -->
<section class="homePartners" aria-label="Featured Developers">
    <style>
        .homePartners {
            background: #faf8f5;
            padding: 64px 0 70px 0;
            border-top: 1px solid #f0ebe1;
            border-bottom: 1px solid #f0ebe1;
        }
        .homePartners .hpWrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
        }
        .homePartners .hpHead {
            text-align: center;
            margin-bottom: 38px;
        }
        .homePartners .hpHead h2 {
            font-size: clamp(26px, 3.2vw, 34px);
            font-weight: 800;
            color: #111827 !important;
            margin: 0 0 8px 0;
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }
        .homePartners .hpHead h2::before,
        .homePartners .hpHead h2::after {
            content: "";
            width: 38px;
            height: 2px;
            background: #BFA16A;
        }
        .homePartners .hpSub {
            font-size: 14.5px;
            color: #64748b;
            margin: 0;
            line-height: 1.5;
        }
        .homePartners .hpSliderOuter {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .homePartners .hpViewport {
            overflow: hidden;
            width: 100%;
            padding: 8px 2px 14px;
        }
        .homePartners .hpTrack {
            display: flex;
            gap: 22px;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .homePartners .hpCard {
            flex: 0 0 calc((100% - 44px) / 3);
            background: #ffffff;
            border: 1px solid #ece7df;
            border-radius: 16px;
            padding: 28px 24px 24px;
            box-shadow: 0 4px 18px rgba(17, 24, 39, 0.045);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
            box-sizing: border-box;
        }
        .homePartners .hpCard:hover {
            border-color: #BFA16A;
            box-shadow: 0 12px 28px rgba(191, 161, 106, 0.16);
            transform: translateY(-4px);
        }
        .homePartners .hpLogoCircle {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: #f5f2ec;
            border: 1px solid rgba(191, 161, 106, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0 auto 16px;
            padding: 10px;
            flex-shrink: 0;
        }
        .homePartners .hpLogoCircle img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        .homePartners .hpLogoFallback {
            font-size: 22px;
            font-weight: 800;
            color: #BFA16A;
            letter-spacing: 0.5px;
        }
        .homePartners .hpCardTitle {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 8px 0;
            line-height: 1.3;
        }
        .homePartners .hpCardDesc {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.55;
            margin: 0 0 22px 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 42px;
        }
        .homePartners .hpCardBtn {
            margin-top: auto;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #BFA16A;
            color: #ffffff !important;
            border: none;
            border-radius: 999px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none !important;
            transition: background 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 12px rgba(191, 161, 106, 0.25);
        }
        .homePartners .hpCardBtn:hover {
            background: #a68853;
            color: #ffffff !important;
            box-shadow: 0 6px 16px rgba(191, 161, 106, 0.35);
        }
        .homePartners .hpCardBtn span {
            color: #ffffff !important;
        }
        .homePartners .hpNavBtn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid rgba(191, 161, 106, 0.4);
            color: #BFA16A;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .homePartners .hpNavBtn:hover {
            background: #BFA16A;
            color: #ffffff;
            border-color: #BFA16A;
        }
        .homePartners .hpDots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 16px;
        }
        .homePartners .hpDot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #d8cfc0;
            border: none;
            padding: 0;
            cursor: pointer;
            transition: width 0.25s ease, background 0.25s ease;
        }
        .homePartners .hpDot.is-active {
            width: 24px;
            background: #BFA16A;
        }

        @media (max-width: 991px) {
            .homePartners .hpCard {
                flex: 0 0 calc((100% - 22px) / 2);
            }
        }
        @media (max-width: 639px) {
            .homePartners {
                padding: 46px 0 50px 0;
            }
            .homePartners .hpWrap {
                padding: 0 14px;
            }
            .homePartners .hpTrack {
                gap: 14px;
            }
            .homePartners .hpCard {
                flex: 0 0 100%;
                padding: 24px 18px 20px;
            }
            .homePartners .hpNavBtn {
                display: none;
            }
            .homePartners .hpHead h2 {
                font-size: clamp(15px, 4.3vw, 20px);
                gap: 8px;
                white-space: nowrap;
            }
            .homePartners .hpHead h2::before,
            .homePartners .hpHead h2::after {
                width: 18px;
                flex-shrink: 0;
            }
        }
    </style>

    <div class="hpWrap">
        <div class="hpHead">
            <h2 style="color: #111827 !important;"><span style="color: #111827 !important;">Featured Developers in <em style="font-style: italic; color: #BFA16A !important;">Karachi</em></span></h2>
            <p class="hpSub">Discover properties from Pakistan's most trusted and prestigious developers</p>
        </div>

        <div class="hpSliderOuter" id="hpSliderOuter">
            <button type="button" class="hpNavBtn" id="hpPrevBtn" aria-label="Previous developer">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <div class="hpViewport" id="hpViewport">
                <div class="hpTrack" id="hpTrack">
                    @foreach($homeDevelopers as $dev)
                        @php
                            $devName = trim((string) ($dev->name ?: $dev->h1 ?: 'Developer'));
                            $devSlug = ltrim((string) $dev->slug, '/');
                            $devUrl = url('/developer/' . $devSlug);

                            $rawLogo = trim((string) ($dev->logo ?: $dev->image ?: ''));
                            $devLogo = $rawLogo !== ''
                                ? (str_starts_with($rawLogo, 'http') ? $rawLogo : asset($rawLogo))
                                : null;

                            $devDesc = trim(strip_tags((string) ($dev->tagline ?: $dev->short_content ?: '')));
                            if ($devDesc === '') {
                                $devDesc = 'Explore verified residential & commercial projects by ' . $devName . '.';
                            } else {
                                $devDesc = \Illuminate\Support\Str::limit($devDesc, 95);
                            }

                            $initials = collect(explode(' ', $devName))
                                ->filter()
                                ->take(2)
                                ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                ->implode('');
                        @endphp
                        <article class="hpCard">
                            <div class="hpLogoCircle">
                                @if($devLogo)
                                    <img src="{{ $devLogo }}" alt="{{ $devName }} logo" loading="lazy" decoding="async">
                                @else
                                    <span class="hpLogoFallback">{{ $initials ?: 'FS' }}</span>
                                @endif
                            </div>
                            <h3 class="hpCardTitle">{{ $devName }}</h3>
                            <p class="hpCardDesc">{{ $devDesc }}</p>
                            <a href="{{ $devUrl }}" class="hpCardBtn">
                                <span>View Projects</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>

            <button type="button" class="hpNavBtn" id="hpNextBtn" aria-label="Next developer">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>

        <div class="hpDots" id="hpDots"></div>
    </div>

    <script>
        (function () {
            var outer = document.getElementById('hpSliderOuter');
            var track = document.getElementById('hpTrack');
            var prevBtn = document.getElementById('hpPrevBtn');
            var nextBtn = document.getElementById('hpNextBtn');
            var dotsWrap = document.getElementById('hpDots');
            if (!track) return;

            var cards = track.querySelectorAll('.hpCard');
            var total = cards.length;
            var currentIndex = 0;
            var timer = null;

            function getPerView() {
                if (window.innerWidth <= 639) return 1;
                if (window.innerWidth <= 991) return 2;
                return 3;
            }

            function getMaxIndex() {
                return Math.max(0, total - getPerView());
            }

            function buildDots() {
                if (!dotsWrap) return;
                var maxIdx = getMaxIndex();
                dotsWrap.innerHTML = '';
                if (maxIdx <= 0) {
                    dotsWrap.style.display = 'none';
                    return;
                }
                dotsWrap.style.display = 'flex';
                for (var i = 0; i <= maxIdx; i++) {
                    (function (idx) {
                        var btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'hpDot' + (idx === currentIndex ? ' is-active' : '');
                        btn.setAttribute('aria-label', 'Slide ' + (idx + 1));
                        btn.addEventListener('click', function () {
                            goTo(idx);
                            restartAuto();
                        });
                        dotsWrap.appendChild(btn);
                    })(i);
                }
            }

            function update() {
                var maxIdx = getMaxIndex();
                if (currentIndex > maxIdx) currentIndex = 0;
                if (currentIndex < 0) currentIndex = maxIdx;

                var card = cards[0];
                var gap = parseFloat(window.getComputedStyle(track).gap || window.getComputedStyle(track).columnGap || '22') || 22;
                var step = card ? (card.getBoundingClientRect().width + gap) : 0;
                track.style.transform = 'translateX(-' + (currentIndex * step) + 'px)';

                if (dotsWrap) {
                    var dots = dotsWrap.querySelectorAll('.hpDot');
                    dots.forEach(function (d, idx) {
                        d.classList.toggle('is-active', idx === currentIndex);
                    });
                }
            }

            function goTo(idx) {
                var maxIdx = getMaxIndex();
                if (idx > maxIdx) {
                    currentIndex = 0;
                } else if (idx < 0) {
                    currentIndex = maxIdx;
                } else {
                    currentIndex = idx;
                }
                update();
            }

            function startAuto() {
                stopAuto();
                if (getMaxIndex() <= 0) return;
                timer = setInterval(function () {
                    goTo(currentIndex + 1);
                }, 3500);
            }

            function stopAuto() {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            }

            function restartAuto() {
                stopAuto();
                startAuto();
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    goTo(currentIndex - 1);
                    restartAuto();
                });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    goTo(currentIndex + 1);
                    restartAuto();
                });
            }
            if (outer) {
                outer.addEventListener('mouseenter', stopAuto);
                outer.addEventListener('mouseleave', startAuto);
            }

            window.addEventListener('resize', function () {
                buildDots();
                update();
            });

            buildDots();
            update();
            startAuto();
        })();
    </script>
</section>
@endif
