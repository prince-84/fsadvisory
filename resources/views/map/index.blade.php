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
        height: 620px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        background: #e5e7eb;
    }
    .fsMapStage:fullscreen {
        border-radius: 0;
        border: none;
        width: 100vw;
        height: 100vh;
    }
    #fsInteractiveMap {
        width: 100%;
        height: 100%;
        transition: filter 0.35s ease;
    }
    .fsMapAtmosphere {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 2;
        transition: background 0.35s ease, opacity 0.35s ease;
        opacity: 0;
    }
    .fsMapFloatingSearch {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 25;
        width: min(290px, calc(100vw - 150px));
    }
    .fsMapFloatingSearch input {
        width: 100%;
        height: 40px;
        border-radius: 999px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background: rgba(255, 255, 255, 0.96);
        color: #111827;
        padding: 0 16px;
        font-size: 13px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        outline: none;
    }
    .fsMapFloatingSearch input:focus {
        border-color: #BFA16A;
    }

    /* Top-Right Day / Sunset / Night Control */
    .fsMapTimeWrap {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 25;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }
    #fsMapPageWrap button.fsMapTimePillBtn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #111827 !important;
        border: 1px solid rgba(191, 161, 106, 0.55) !important;
        border-radius: 999px !important;
        padding: 7px 14px !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        cursor: pointer;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.14) !important;
        white-space: nowrap;
    }
    .fsMapTimePopover {
        display: none;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, 0.97);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 8px 12px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        backdrop-filter: blur(6px);
    }
    .fsMapTimePopover.is-open {
        display: flex;
        flex-wrap: wrap;
    }
    .fsMapDayGroup {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    #fsMapPageWrap button.fsMapDayBtn {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #374151 !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        padding: 5px 10px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        cursor: pointer;
        box-shadow: none !important;
        white-space: nowrap;
    }
    #fsMapPageWrap button.fsMapDayBtn:hover,
    #fsMapPageWrap button.fsMapDayBtn.is-active {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        border-color: #BFA16A !important;
        color: #ffffff !important;
    }
    .fsMapTimeSlider {
        width: 110px;
        accent-color: #BFA16A;
        cursor: pointer;
    }
    .fsMapTimeLabel {
        font-size: 12px;
        font-weight: 700;
        color: #111827;
        min-width: 58px;
        text-align: right;
    }

    /* Bottom-Right 2x4 Navigation Pad (matching homes.me/map) */
    .fsMapNavPad {
        position: absolute;
        right: 14px;
        bottom: 14px;
        z-index: 25;
        display: grid;
        grid-template-columns: repeat(2, 34px);
        gap: 4px;
        background: rgba(255, 255, 255, 0.92);
        padding: 6px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.16);
    }
    #fsMapPageWrap button.fsMapPadBtn {
        width: 34px !important;
        height: 30px !important;
        padding: 0 !important;
        border-radius: 7px !important;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #111827 !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer;
        box-shadow: none !important;
    }
    #fsMapPageWrap button.fsMapPadBtn:hover,
    #fsMapPageWrap button.fsMapPadBtn.is-active {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        border-color: #BFA16A !important;
        color: #ffffff !important;
    }

    /* Info Box */
    .fsMapInfoBox {
        position: absolute;
        bottom: 14px;
        left: 14px;
        z-index: 24;
        max-width: 300px;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 12px;
        color: #334155;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.14);
        display: none;
    }
    .fsMapInfoBox.is-open {
        display: block;
    }

    /* Bottom Action Buttons Row */
    .fsMapActionsBar {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    #fsMapPageWrap button.fsMapBottomBtn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #1f2937 !important;
        border: 1px solid #d1d5db !important;
        border-radius: 999px !important;
        padding: 6px 13px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }
    #fsMapPageWrap button.fsMapBottomBtn:hover,
    #fsMapPageWrap button.fsMapBottomBtn.is-active {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        border-color: #BFA16A !important;
        color: #ffffff !important;
    }
    #fsMapPageWrap button.fsMapFullscreenBtn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        color: #ffffff !important;
        border: 1px solid #BFA16A !important;
        border-radius: 999px !important;
        padding: 6px 15px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(191, 161, 106, 0.3) !important;
    }
    #fsMapPageWrap button.fsMapFullscreenBtn:hover {
        background: #a58652 !important;
        background-color: #a58652 !important;
    }
    #fsMapPageWrap button.fsMapExitFsBtn {
        display: none !important;
        position: absolute;
        bottom: 16px;
        left: 16px;
        z-index: 35;
        align-items: center;
        gap: 6px;
        background: #111827 !important;
        background-color: #111827 !important;
        color: #ffffff !important;
        border: 1.5px solid #BFA16A !important;
        border-radius: 999px !important;
        padding: 8px 16px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        cursor: pointer;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35) !important;
        white-space: nowrap;
    }
    #fsMapPageWrap button.fsMapExitFsBtn:hover {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
    }
    .fsMapStage:fullscreen button.fsMapExitFsBtn {
        display: inline-flex !important;
    }

    /* Project Black Pill Marker */
    .fsMapPinWrap {
        cursor: pointer;
        user-select: none;
        z-index: 15;
    }
    .fsMapPinWrap.is-dot-only {
        z-index: 4;
    }
    .fsMapPinWrap.is-selected {
        z-index: 30;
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
        .fsMapFloatingSearch {
            width: calc(100% - 135px);
            top: 10px;
            left: 10px;
        }
        .fsMapFloatingSearch input {
            height: 36px;
            font-size: 12px;
        }
        .fsMapTimeWrap {
            top: 10px;
            right: 10px;
        }
        .fsMapTimePopover {
            max-width: calc(100vw - 40px);
        }
        .fsMapNavPad {
            right: 10px;
            bottom: 10px;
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

                <button type="button" id="btnResetFilters" class="fsMapResetBtn" onclick="resetAllMapFilters()">Clear &times;</button>
            </div>

            <div class="fsMapCountText" id="mapProjectCount">
                {{ count($mapItems) }} of {{ $totalDatabaseProjects }} projects
            </div>
        </div>
    </div>

    <!-- Interactive Map Stage -->
    <div class="fsMapStage" id="fsMapStage">
        <div id="fsInteractiveMap"></div>
        <div id="fsMapAtmosphere" class="fsMapAtmosphere"></div>

        <!-- Floating Top-Left Search (matching reference) -->
        <div class="fsMapFloatingSearch">
            <input type="search" id="floatingMapSearch" placeholder="Search the projects on this map" oninput="applyMapFilters()" aria-label="Search projects on map">
        </div>

        <!-- Floating Top-Right Day / Sunset / Night + Time Slider -->
        <div class="fsMapTimeWrap">
            <button type="button" id="btnTimeToggle" class="fsMapTimePillBtn" onclick="toggleTimePopover()">
                <span id="timeSunIcon" aria-hidden="true">&#9728;</span>
                <span id="timePillText">10:00 AM</span>
            </button>
            <div id="fsMapTimePopover" class="fsMapTimePopover">
                <div class="fsMapDayGroup">
                    <button type="button" class="fsMapDayBtn is-active" data-mode="day" onclick="setLightingMode('day')">Day</button>
                    <button type="button" class="fsMapDayBtn" data-mode="sunset" onclick="setLightingMode('sunset')">Sunset</button>
                    <button type="button" class="fsMapDayBtn" data-mode="night" onclick="setLightingMode('night')">Night</button>
                </div>
                <input type="range" id="fsMapTimeSlider" class="fsMapTimeSlider" min="6" max="22" step="1" value="10" oninput="onTimeSliderChange(this.value)" aria-label="Time of day">
                <span id="timeSliderLabel" class="fsMapTimeLabel">10:00 AM</span>
            </div>
        </div>

        <!-- Bottom-Right 2x4 Navigation Pad (matching reference: rotate left/right, tilt up/down) -->
        <div class="fsMapNavPad" aria-label="Map navigation controls">
            <button type="button" class="fsMapPadBtn" onclick="rotateMapBy(-25)" title="Rotate Left">&#9664;</button>
            <button type="button" class="fsMapPadBtn" onclick="rotateMapBy(25)" title="Rotate Right">&#9654;</button>
            <button type="button" class="fsMapPadBtn" onclick="pitchMapBy(10)" title="Tilt Up (3D)">&#9650;</button>
            <button type="button" class="fsMapPadBtn" onclick="pitchMapBy(-10)" title="Tilt Down (Flat)">&#9660;</button>
            <button type="button" class="fsMapPadBtn" onclick="zoomMapBy(1)" title="Zoom In">+</button>
            <button type="button" class="fsMapPadBtn" onclick="zoomMapBy(-1)" title="Zoom Out">&minus;</button>
            <button type="button" class="fsMapPadBtn" id="padModeBtn" onclick="setMapDimension(window.__fsMapIs3D ? '2d' : '3d')" title="Toggle 2D/3D">2D</button>
            <button type="button" class="fsMapPadBtn" onclick="resetNorthBearing()" title="Reset North">N</button>
        </div>

        <!-- Exit Fullscreen Button (visible only in fullscreen mode) -->
        <button type="button" class="fsMapExitFsBtn" onclick="toggleMapFullscreen()" aria-label="Exit full screen">&times; Exit Full Screen</button>

        <!-- Info Tooltip Box -->
        <div id="fsMapInfoBox" class="fsMapInfoBox">
            <strong>FS Advisory Pakistan Map</strong><br>
            Pins color price ke hisaab se hain. Kisi bhi black project pin par click karke details aur WhatsApp option dekhen.
        </div>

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

    <!-- Price Legend + Map Action Buttons Bar -->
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
            <div class="fsMapActionsBar">
                <button type="button" class="fsMapBottomBtn" id="btnMapInfo" onclick="toggleMapInfoBox(this)" title="Map info">i</button>
                <button type="button" class="fsMapBottomBtn" id="btnTransitLines" onclick="toggleTransitLines(this)">Main Roads</button>
                <button type="button" class="fsMapBottomBtn" id="btnCarsAnim" onclick="toggleTrafficCars(this)">Cars</button>
                <button type="button" class="fsMapBottomBtn is-active" id="btnShadows" onclick="toggleShadows(this)">Shadows</button>
                <button type="button" class="fsMapBottomBtn" onclick="resetMapView()">Reset view</button>
                <button type="button" class="fsMapFullscreenBtn" onclick="toggleMapFullscreen()">&#x26F6; Full screen</button>
            </div>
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
    window.__fsMapIs3D = true;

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
        var forceDots = zoom < 10.0;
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
                return !(rect.right < b.left - 8 || rect.left > b.right + 8 || rect.bottom < b.top - 6 || rect.top > b.bottom + 6);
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
        window.__fsMapIs3D = is3D;
        document.getElementById('btnMap2D').classList.toggle('is-active', !is3D);
        document.getElementById('btnMap3D').classList.toggle('is-active', is3D);
        var padBtn = document.getElementById('padModeBtn');
        if (padBtn) padBtn.textContent = is3D ? '2D' : '3D';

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

    window.syncSearchFromFloating = function (val) {
        var topInput = document.getElementById('filterSearch');
        if (topInput && topInput.value !== val) topInput.value = val;
        applyMapFilters();
    };

    window.toggleTimePopover = function () {
        document.getElementById('fsMapTimePopover')?.classList.toggle('is-open');
    };

    function formatHourLabel(hour) {
        var h = parseInt(hour, 10);
        var suffix = h >= 12 ? 'PM' : 'AM';
        var h12 = h % 12;
        if (h12 === 0) h12 = 12;
        return h12 + ':00 ' + suffix;
    }

    var currentLightMode = 'day';
    var shadowsEnabled = true;

    window.setLightingMode = function (mode) {
        currentLightMode = mode;
        var slider = document.getElementById('fsMapTimeSlider');
        var hour = mode === 'day' ? 10 : (mode === 'sunset' ? 18 : 21);
        if (slider) slider.value = hour;
        applyAtmosphere(mode, hour);
    };

    window.onTimeSliderChange = function (val) {
        var h = parseInt(val, 10);
        var mode = (h >= 17 && h <= 19) ? 'sunset' : (h >= 20 || h <= 5 ? 'night' : 'day');
        currentLightMode = mode;
        applyAtmosphere(mode, h);
    };

    function applyAtmosphere(mode, hour) {
        var label = formatHourLabel(hour);
        document.getElementById('timePillText').textContent = label;
        document.getElementById('timeSliderLabel').textContent = label;
        document.getElementById('timeSunIcon').innerHTML = mode === 'night' ? '&#9790;' : '&#9728;';
        document.querySelectorAll('.fsMapDayBtn').forEach(function (b) {
            b.classList.toggle('is-active', b.getAttribute('data-mode') === mode);
        });

        var mapEl = document.getElementById('fsInteractiveMap');
        var atmo = document.getElementById('fsMapAtmosphere');
        if (mode === 'day') {
            mapEl.style.filter = shadowsEnabled ? 'contrast(1.04) saturate(1.05)' : 'none';
            atmo.style.opacity = '0';
        } else if (mode === 'sunset') {
            mapEl.style.filter = 'sepia(0.24) saturate(1.35) brightness(0.95)';
            atmo.style.background = 'linear-gradient(180deg, rgba(245, 158, 11, 0.22) 0%, rgba(191, 161, 106, 0.08) 100%)';
            atmo.style.opacity = '1';
        } else {
            mapEl.style.filter = 'brightness(0.55) contrast(1.2) saturate(0.75) hue-rotate(190deg)';
            atmo.style.background = 'linear-gradient(180deg, rgba(15, 23, 42, 0.42) 0%, rgba(15, 23, 42, 0.22) 100%)';
            atmo.style.opacity = '1';
        }

        if (map.getLayer('fs-3d-buildings')) {
            var bColor = mode === 'night' ? '#334155' : (mode === 'sunset' ? '#d6c3a5' : '#cbd5e1');
            map.setPaintProperty('fs-3d-buildings', 'fill-extrusion-color', bColor);
            map.setPaintProperty('fs-3d-buildings', 'fill-extrusion-opacity', shadowsEnabled ? 0.84 : 0.45);
        }
    }

    window.rotateMapBy = function (deg) {
        map.easeTo({ bearing: map.getBearing() + deg, duration: 350 });
    };
    window.pitchMapBy = function (deg) {
        var nextPitch = Math.max(0, Math.min(75, map.getPitch() + deg));
        map.easeTo({ pitch: nextPitch, duration: 320 });
    };
    window.zoomMapBy = function (delta) {
        if (delta > 0) map.zoomIn({ duration: 250 });
        else map.zoomOut({ duration: 250 });
    };
    window.resetNorthBearing = function () {
        map.easeTo({ bearing: 0, duration: 400 });
    };

    window.toggleMapInfoBox = function (btn) {
        var box = document.getElementById('fsMapInfoBox');
        var open = box.classList.toggle('is-open');
        btn.classList.toggle('is-active', open);
    };

    var transitVisible = false;
    window.toggleTransitLines = function (btn) {
        transitVisible = !transitVisible;
        btn.classList.toggle('is-active', transitVisible);
        if (transitVisible) {
            if (!map.getSource('fs-karachi-corridors')) {
                map.addSource('fs-karachi-corridors', {
                    type: 'geojson',
                    data: {
                        type: 'FeatureCollection',
                        features: [
                            { type: 'Feature', geometry: { type: 'LineString', coordinates: [[67.012, 24.849], [67.075, 24.867], [67.160, 24.906], [67.220, 24.915]] } },
                            { type: 'Feature', geometry: { type: 'LineString', coordinates: [[67.028, 24.814], [67.043, 24.845], [67.042, 24.937], [67.085, 25.008]] } },
                            { type: 'Feature', geometry: { type: 'LineString', coordinates: [[67.065, 24.892], [67.099, 24.912], [67.145, 24.962], [67.314, 25.036]] } }
                        ]
                    }
                });
                map.addLayer({
                    id: 'fs-karachi-corridors-layer',
                    type: 'line',
                    source: 'fs-karachi-corridors',
                    paint: { 'line-color': '#BFA16A', 'line-width': 4, 'line-opacity': 0.9 }
                });
            } else {
                map.setLayoutProperty('fs-karachi-corridors-layer', 'visibility', 'visible');
            }
        } else if (map.getLayer('fs-karachi-corridors-layer')) {
            map.setLayoutProperty('fs-karachi-corridors-layer', 'visibility', 'none');
        }
    };

    var carsTimer = null;
    var carsActive = false;
    var carProgress = 0;
    var carRoutes = [
        [[67.015, 24.850], [67.160, 24.906]],
        [[67.030, 24.814], [67.042, 24.937]],
        [[67.090, 24.908], [67.168, 24.972]]
    ];
    window.toggleTrafficCars = function (btn) {
        carsActive = !carsActive;
        btn.classList.toggle('is-active', carsActive);
        if (carsActive) {
            if (!map.getSource('fs-cars-source')) {
                map.addSource('fs-cars-source', {
                    type: 'geojson',
                    data: { type: 'FeatureCollection', features: [] }
                });
                map.addLayer({
                    id: 'fs-cars-layer',
                    type: 'circle',
                    source: 'fs-cars-source',
                    paint: {
                        'circle-radius': 5,
                        'circle-color': '#BFA16A',
                        'circle-stroke-width': 2,
                        'circle-stroke-color': '#111827'
                    }
                });
            } else {
                map.setLayoutProperty('fs-cars-layer', 'visibility', 'visible');
            }
            carsTimer = setInterval(function () {
                carProgress = (carProgress + 0.025) % 1;
                var feats = carRoutes.map(function (r) {
                    var lng = r[0][0] + (r[1][0] - r[0][0]) * carProgress;
                    var lat = r[0][1] + (r[1][1] - r[0][1]) * carProgress;
                    return { type: 'Feature', geometry: { type: 'Point', coordinates: [lng, lat] } };
                });
                map.getSource('fs-cars-source')?.setData({ type: 'FeatureCollection', features: feats });
            }, 90);
        } else {
            clearInterval(carsTimer);
            if (map.getLayer('fs-cars-layer')) {
                map.setLayoutProperty('fs-cars-layer', 'visibility', 'none');
            }
        }
    };

    window.toggleShadows = function (btn) {
        shadowsEnabled = !shadowsEnabled;
        btn.classList.toggle('is-active', shadowsEnabled);
        var h = document.getElementById('fsMapTimeSlider')?.value || 10;
        applyAtmosphere(currentLightMode, h);
    };

    window.resetMapView = function () {
        setLightingMode('day');
        setMapDimension('3d');
        map.easeTo({
            center: [67.0650, 24.8750],
            zoom: 12.6,
            pitch: 56,
            bearing: -18,
            duration: 700
        });
    };

    window.toggleMapFullscreen = function () {
        var stage = document.getElementById('fsMapStage');
        if (!stage) return;
        if (!document.fullscreenElement) {
            stage.requestFullscreen?.();
        } else {
            document.exitFullscreen?.();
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
        var fSearch = document.getElementById('floatingMapSearch');
        if (fSearch) fSearch.value = '';
        applyMapFilters();
    };

    window.applyMapFilters = function () {
        var bedsVal = document.getElementById('filterBeds').value;
        var handoverVal = document.getElementById('filterHandover').value;
        var priceMax = document.getElementById('filterPrice').value;
        var fSearch = document.getElementById('floatingMapSearch');
        var searchVal = (fSearch ? fSearch.value : '').trim().toLowerCase();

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
