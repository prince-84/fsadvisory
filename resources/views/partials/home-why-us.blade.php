<!-- Home Page Static Advisory Process Section (Below Featured Developers) -->
<section class="homeWhySection" aria-label="Buy with clear prices and checked papers">
    <style>
        .homeWhySection {
            background: #f8fafc;
            padding: 64px 0 68px 0;
            border-top: 1px solid #eef2f6;
            border-bottom: 1px solid #eef2f6;
            content-visibility: auto;
            contain-intrinsic-size: auto 480px;
        }
        .homeWhySection .hwWrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .homeWhySection .hwHead {
            text-align: center;
            margin-bottom: 34px;
        }
        .homeWhySection h2.hwTitle {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(28px, 3.3vw, 40px);
            font-weight: 800;
            color: #BFA16A !important;
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }
        .homeWhySection .hwTitleAccent {
            color: #BFA16A !important;
            font-style: italic;
            font-weight: 700;
        }
        .homeWhySection .hwGrid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            align-items: stretch;
        }
        .homeWhySection .hwCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 26px 22px 26px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            box-shadow: 0 2px 12px rgba(17, 24, 39, 0.035);
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
        }
        .homeWhySection .hwCard:hover {
            border-color: #BFA16A;
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.07);
            transform: translateY(-3px);
        }
        .homeWhySection .hwBadge {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #BFA16A;
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
            box-shadow: 0 4px 10px rgba(191, 161, 106, 0.25);
            flex-shrink: 0;
        }
        .homeWhySection h3.hwCardTitle {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 19px;
            font-weight: 700;
            color: #111827 !important;
            margin: 0 0 10px 0;
            line-height: 1.3;
        }
        .homeWhySection .hwCardDesc {
            font-size: 14px;
            color: #4b5563;
            line-height: 1.6;
            margin: 0;
        }

        @media (max-width: 1024px) {
            .homeWhySection .hwGrid {
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
            }
        }
        @media (max-width: 600px) {
            .homeWhySection {
                padding: 46px 0 50px 0;
            }
            .homeWhySection .hwWrap {
                padding: 0 14px;
            }
            .homeWhySection .hwGrid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .homeWhySection .hwCard {
                padding: 22px 18px;
            }
        }
    </style>

    <div class="hwWrap">
        <div class="hwHead">
            <h2 class="hwTitle">
                Buy with clear prices <span class="hwTitleAccent">and checked papers</span>
            </h2>
        </div>

        <div class="hwGrid">
            <article class="hwCard">
                <span class="hwBadge">1</span>
                <h3 class="hwCardTitle">Shortlist, not a sales pitch</h3>
                <p class="hwCardDesc">Tell us your budget and area. We bring only the projects that fit, with reasons for and against each one.</p>
            </article>

            <article class="hwCard">
                <span class="hwBadge">2</span>
                <h3 class="hwCardTitle">Real monthly, not headline monthly</h3>
                <p class="hwCardDesc">Booking, monthly, quarterly and possession charges added up, so you know the full burden before booking.</p>
            </article>

            <article class="hwCard">
                <span class="hwBadge">3</span>
                <h3 class="hwCardTitle">Papers verified before token</h3>
                <p class="hwCardDesc">Fard, seller CNIC, approval letter and site visit checked in writing before you pay anything.</p>
            </article>

            <article class="hwCard">
                <span class="hwBadge">4</span>
                <h3 class="hwCardTitle">With you till handover</h3>
                <p class="hwCardDesc">From booking form to instalment reminders, transfer and possession, one advisor stays with your file.</p>
            </article>
        </div>
    </div>
</section>

