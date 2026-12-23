@extends('layouts.app')

@section('title', 'Karachi Projects Map: Off Plan Projects by Area')
@section('meta_description', 'Explore Karachi off plan projects on map by area, price and beds. Scheme 33, Gulistan-e-Johar, Clifton, DHA Phase 8 and North Nazimabad projects checked Dec 2026.')
@section('canonical', url('/map'))

@section('content')
<link rel="stylesheet" href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css" />
<style>
    .fsMapPageWrap {
        background: #ffffff;
        padding: 22px 0 42px;
    }
    .fsMapIntroHeader {
        margin-bottom: 16px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .fsMapIntroH1 {
        font-size: 30px;
        font-weight: 800;
        color: #111827;
        margin: 0 0 6px 0;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }
    .fsMapIntroPara {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin: 0;
        max-width: 920px;
    }
    #fsMapFullscreenWrap {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
        box-sizing: border-box;
        width: 100%;
    }

    /* Filter Toolbar inside container (matching homes.me/map) */
    .fsMapFilterBar {
        background: transparent;
        padding: 0 0 14px;
        position: relative;
        z-index: 40;
    }
    .fsMapTopSwitchRow {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }
    .fsMapTopSearchWrap {
        flex: 1;
        min-width: 220px;
        max-width: 340px;
        display: none;
    }
    .fsMapTopSearchWrap.is-visible {
        display: block;
    }
    .fsMapTopSearchInput {
        width: 100%;
        height: 40px;
        padding: 0 16px;
        border-radius: 999px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        font-size: 13px;
        color: #111827;
        outline: none;
        box-sizing: border-box;
    }
    .fsMapTopSearchInput:focus {
        border-color: #BFA16A;
    }
    .fsMapViewSwitcher {
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 4px;
        gap: 2px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        margin-left: auto;
    }
    button.fsMapViewBtn {
        border: none !important;
        background: transparent !important;
        background-color: transparent !important;
        color: #334155 !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        padding: 7px 18px !important;
        border-radius: 999px !important;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        box-shadow: none !important;
    }
    button.fsMapViewBtn:hover,
    button.fsMapViewBtn.is-active {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(191, 161, 106, 0.35) !important;
    }
    .fsMapGridView {
        display: none;
        margin-top: 8px;
        width: 100%;
    }
    .fsMapGridView.is-active {
        display: block;
    }
    .fsMapGridWrap {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        width: 100%;
    }
    .fsMapGridItem {
        min-width: 0;
        width: 100%;
        display: flex;
    }
    .fsMapGridItem.is-filtered-out {
        display: none !important;
    }
    .fsMapListView {
        display: none;
        margin-top: 8px;
    }
    .fsMapListView.is-active {
        display: block;
    }
    .fsMapListStack {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    .fsMapListCard {
        display: flex;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        height: 232px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        transition: box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .fsMapListCard:hover {
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.09);
        border-color: rgba(191, 161, 106, 0.55);
    }
    .fsMapListMedia {
        position: relative;
        width: 300px;
        min-width: 300px;
        height: 232px;
        background: #e2e8f0;
        flex-shrink: 0;
        overflow: hidden;
    }
    .fsMapListMedia a {
        display: block;
        width: 100%;
        height: 100%;
    }
    .fsMapListMedia img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .fsMapListBadges {
        position: absolute;
        top: 12px;
        left: 12px;
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .fsMapListBadge {
        background: #BFA16A;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .fsMapListBadge.is-white {
        background: rgba(255,255,255,0.95);
        color: #111827;
    }
    .fsMapListBody {
        flex: 1;
        min-width: 0;
        padding: 16px 20px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 8px;
    }
    .fsMapListStats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    .fsMapListStatBox {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 12px;
        background: #f8fafc;
        min-width: 0;
    }
    .fsMapListStatLbl {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 2px;
    }
    .fsMapListStatVal {
        font-size: 13.5px;
        font-weight: 800;
        color: #111827;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .fsMapListStatVal.is-gold {
        color: #BFA16A;
    }
    .fsMapListMeta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 13px;
        color: #475569;
    }
    .fsMapListMetaItem {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .fsMapListMetaItem svg,
    .fsMapListLocItem svg {
        width: 14px;
        height: 14px;
        color: #64748b;
        flex-shrink: 0;
    }
    .fsMapListLocItem {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    a.fsMapListTitle {
        font-size: 19px;
        font-weight: 800;
        color: #111827 !important;
        margin: 0 0 4px 0;
        line-height: 1.25;
        text-decoration: none !important;
        display: inline-block;
    }
    a.fsMapListTitle:hover {
        color: #BFA16A !important;
        text-decoration: none !important;
    }
    .fsMapListLocRow {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: #64748b;
    }
    button.fsMapSeeOnMapBtn {
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #111827 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        padding: 4px 12px !important;
        border-radius: 999px !important;
        cursor: pointer;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        box-shadow: none !important;
    }
    button.fsMapSeeOnMapBtn:hover,
    button.fsMapSeeOnMapBtn:active,
    button.fsMapSeeOnMapBtn:focus {
        border-color: #BFA16A !important;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #111827 !important;
        box-shadow: 0 0 0 2px rgba(191, 161, 106, 0.16) !important;
    }
    .fsMapListActions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 4px;
    }
    .fsMapListLeftBtns {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    a.fsMapListWaBtn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        background: #16a34a !important;
        background-color: #16a34a !important;
        color: #ffffff !important;
        padding: 8px 16px !important;
        border-radius: 999px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        border: 1px solid #16a34a !important;
        transition: border-color 0.2s ease, opacity 0.2s ease;
    }
    a.fsMapListWaBtn:hover,
    a.fsMapListWaBtn:active,
    a.fsMapListWaBtn:focus {
        background: #16a34a !important;
        background-color: #16a34a !important;
        color: #ffffff !important;
        border-color: #15803d !important;
        box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.2) !important;
    }
    button.fsMapListEnqBtn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #111827 !important;
        border: 1px solid #cbd5e1 !important;
        padding: 8px 16px !important;
        border-radius: 999px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        cursor: pointer;
        box-shadow: none !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    button.fsMapListEnqBtn:hover,
    button.fsMapListEnqBtn:active,
    button.fsMapListEnqBtn:focus {
        border-color: #BFA16A !important;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #111827 !important;
        box-shadow: 0 0 0 2px rgba(191, 161, 106, 0.16) !important;
    }
    a.fsMapListViewBtn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        color: #ffffff !important;
        padding: 8px 18px !important;
        border-radius: 999px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        border: 1px solid #BFA16A !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    a.fsMapListViewBtn:hover,
    a.fsMapListViewBtn:active,
    a.fsMapListViewBtn:focus {
        background: #BFA16A !important;
        background-color: #BFA16A !important;
        color: #ffffff !important;
        border-color: #8f7240 !important;
        box-shadow: 0 0 0 2px rgba(191, 161, 106, 0.25) !important;
    }
    .fsMapEmptyBlock {
        text-align: center;
        padding: 50px 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        color: #64748b;
        font-size: 15px;
    }
    @media (max-width: 1100px) {
        .fsMapGridWrap {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
    }
    @media (max-width: 900px) {
        .fsMapListCard {
            flex-direction: column;
            height: auto;
        }
        .fsMapListMedia {
            width: 100%;
            min-width: 0;
            height: 210px;
        }
        .fsMapListStats {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        #btnViewList,
        #fsMapListView {
            display: none !important;
        }
    }
    @media (max-width: 640px) {
        #fsMapFullscreenWrap {
            padding: 0 14px;
        }
        .fsMapGridWrap {
            grid-template-columns: minmax(0, 1fr);
            max-width: 400px;
            margin: 0 auto;
        }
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
    #fsMapFullscreenWrap:fullscreen {
        background: #ffffff;
        padding: 12px 18px;
        width: 100vw;
        height: 100vh;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
        overflow: hidden;
    }
    #fsMapFullscreenWrap:fullscreen .fsMapStage {
        flex: 1;
        height: auto !important;
        min-height: 0;
    }
    #fsInteractiveMap {
        width: 100%;
        height: 100%;
        transition: filter 0.35s ease;
    }
    #fsMapPageWrap .maplibregl-ctrl-attrib {
        display: none !important;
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
    .fsMapPinPill:hover {
        background: #000000;
        border-color: #BFA16A;
        transform: scale(1.06);
        z-index: 20;
    }
    .fsMapPinWrap.is-selected .fsMapPinPill {
        background: #ef4444;
        color: #ffffff;
        border-color: #ffffff;
        box-shadow: 0 8px 24px rgba(239, 68, 68, 0.58);
        transform: scale(1.1);
        z-index: 30;
    }
    .fsMapPinWrap.is-selected .fsMapPinPrice {
        color: #ffffff;
    }
    .fsMapPinWrap.is-selected::after {
        content: '';
        position: absolute;
        left: 50%;
        top: 50%;
        width: 44px;
        height: 44px;
        transform: translate(-50%, -50%);
        border-radius: 50%;
        background: rgba(239, 68, 68, 0.28);
        border: 2px solid rgba(239, 68, 68, 0.85);
        z-index: -1;
        pointer-events: none;
        animation: fsPinPulseRed 1.6s ease-out infinite;
    }
    @keyframes fsPinPulseRed {
        0% { transform: translate(-50%, -50%) scale(0.75); opacity: 0.95; }
        100% { transform: translate(-50%, -50%) scale(1.9); opacity: 0; }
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
        justify-content: flex-end;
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
        .fsMapFilterScroll {
            scrollbar-width: thin;
            scrollbar-color: #BFA16A #f1f5f9;
            -ms-overflow-style: auto;
            padding: 2px 0 8px;
        }
        .fsMapFilterScroll::-webkit-scrollbar {
            display: block;
            height: 4px;
        }
        .fsMapFilterScroll::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 999px;
        }
        .fsMapFilterScroll::-webkit-scrollbar-thumb {
            background: #BFA16A;
            border-radius: 999px;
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
        .fsMapPageWrap {
            padding: 12px 0 24px;
        }
        .fsMapIntroHeader {
            margin-bottom: 12px;
            padding-bottom: 10px;
        }
        .fsMapIntroH1 {
            font-size: 22px;
            margin-bottom: 5px;
        }
        .fsMapIntroPara {
            font-size: 13px;
            line-height: 1.5;
        }
        .fsMapPinPill {
            font-size: 10.5px;
            padding: 4px 8px 4px 6px;
            gap: 5px;
        }
        .fsMapPinPrice {
            font-size: 10px;
        }
        .fsMapNavPad {
            right: 8px;
            bottom: 8px;
            padding: 4px;
            gap: 3px;
        }
        #fsMapPageWrap button.fsMapPadBtn {
            width: 28px !important;
            height: 28px !important;
            font-size: 11px !important;
        }
        .fsMapFloatingSearch {
            width: calc(100% - 126px);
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
            position: absolute;
            top: auto;
            left: 10px;
            right: 10px;
            bottom: 10px;
            width: auto;
            max-width: calc(100% - 20px);
            border-radius: 14px;
            z-index: 45;
            max-height: 48%;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.28);
        }
        .fsMapCardMedia {
            height: 92px;
        }
        .fsMapCardBody {
            padding: 10px 12px 12px;
        }
        .fsMapCardTitle {
            font-size: 15px;
            margin: 0 0 2px;
        }
        .fsMapCardLoc {
            font-size: 11.5px;
            margin: 0 0 8px;
        }
        .fsMapCardMeta {
            padding: 7px 9px;
            gap: 6px 10px;
            margin-bottom: 10px;
        }
        .fsMapMetaLbl {
            font-size: 9.5px;
        }
        .fsMapMetaVal {
            font-size: 11.5px;
        }
        .fsMapCardBtn {
            padding: 8px 10px;
            font-size: 12px;
        }
        .fsMapLegendBar {
            padding: 10px 12px 72px;
        }
    }
</style>

<div id="fsMapPageWrap" class="fsMapPageWrap">
  <div class="container" id="fsMapFullscreenWrap">
    <!-- SEO H1 & Intro Paragraph below Navbar -->
    <div class="fsMapIntroHeader">
        <h1 class="fsMapIntroH1">Karachi Projects Map</h1>
        <p class="fsMapIntroPara">Explore Karachi off plan and ready projects on one map. Filter by area, price and bedrooms, then open any project for payment plan, approval status and December 2026 prices. FS Advisory checks papers in writing before you pay any token.</p>
    </div>

    <!-- Top Right View Switcher (List / Grid / Map) -->
    <div class="fsMapTopSwitchRow">
        <div class="fsMapTopSearchWrap" id="fsMapTopSearchWrap">
            <input type="search" id="topViewSearch" class="fsMapTopSearchInput" placeholder="Search projects, developer or area..." oninput="syncTopSearch(this.value)" aria-label="Search projects">
        </div>
        <div class="fsMapViewSwitcher" role="group" aria-label="View Mode">
            <button type="button" class="fsMapViewBtn" id="btnViewList" onclick="setMapPageView('list')">List</button>
            <button type="button" class="fsMapViewBtn" id="btnViewGrid" onclick="setMapPageView('grid')">Grid</button>
            <button type="button" class="fsMapViewBtn is-active" id="btnViewMap" onclick="setMapPageView('map')">Map</button>
        </div>
    </div>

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

        <!-- Info Tooltip Box -->
        <div id="fsMapInfoBox" class="fsMapInfoBox">
            <strong>FS Advisory Pakistan Map</strong><br>
            Pin colors indicate price ranges. Click any project pin to view details or chat on WhatsApp.
        </div>

        <div id="fsMapEmptyToast" class="fsMapEmptyToast">
            @if(count($mapItems) === 0)
                No projects with map coordinates found.
            @else
                No projects match the selected filters.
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

    <!-- Map Action Buttons Bar -->
    <div class="fsMapLegendBar" id="fsMapLegendBar">
        <div class="fsMapLegendInner">
            <div class="fsMapActionsBar">
                <button type="button" class="fsMapBottomBtn" onclick="resetMapView()">Reset view</button>
                <button type="button" id="btnMapFullscreen" class="fsMapFullscreenBtn" onclick="toggleMapFullscreen()">&#x26F6; Full screen</button>
            </div>
        </div>
    </div>

    <!-- Grid View (Identical to Home Page Cards) -->
    <div class="fsMapGridView" id="fsMapGridView">
        <div class="fsMapGridWrap communitiesGrid" id="fsMapGridWrap">
            @foreach($projects as $proj)
                <div class="fsMapGridItem" data-map-id="project-{{ $proj->id }}">
                    @include('partials.project-card', ['proj' => $proj])
                </div>
            @endforeach
        </div>
        <div class="fsMapEmptyBlock" id="fsMapGridEmpty" style="display: none;">No projects match the selected filters.</div>
    </div>

    <!-- List View (Horizontal Wide Cards) -->
    <div class="fsMapListView" id="fsMapListView">
        <div class="fsMapListStack" id="fsMapListStack"></div>
        <div class="fsMapEmptyBlock" id="fsMapListEmpty" style="display: none;">No projects match the selected filters.</div>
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

    var initialMapZoom = window.innerWidth <= 768 ? 11.4 : 12.6;
    var map = new maplibregl.Map({
        container: 'fsInteractiveMap',
        style: 'https://tiles.openfreemap.org/styles/liberty',
        center: [67.0650, 24.8750],
        zoom: initialMapZoom,
        minZoom: 5,
        maxZoom: 18.2,
        pitch: 56,
        bearing: -18,
        antialias: true,
        attributionControl: false
    });
    window.__fsMapIs3D = true;

    // Default: wheel scrolls the page, NOT the map. Click inside map to activate map wheel zoom.
    map.scrollZoom.disable();
    var mapEl = document.getElementById('fsInteractiveMap');
    if (mapEl) {
        mapEl.addEventListener('click', function () {
            if (!map.scrollZoom.isEnabled()) {
                map.scrollZoom.enable();
            }
        });
        document.addEventListener('click', function (ev) {
            if (!mapEl.contains(ev.target) && !document.fullscreenElement) {
                map.scrollZoom.disable();
            }
        });
    }
    document.addEventListener('fullscreenchange', function () {
        if (document.fullscreenElement) {
            map.scrollZoom.enable();
        } else {
            map.scrollZoom.disable();
        }
    });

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
        // startAnimatedCars(); // Temporarily hidden; code preserved for future work
    });
    map.on('style.load', function () {
        add3DBuildingsLayer();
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
    var originalLayerPaints = null;

    function captureOriginalPaints() {
        if (originalLayerPaints || !map.getStyle()) return;
        originalLayerPaints = {};
        (map.getStyle().layers || []).forEach(function (layer) {
            if (layer.id === 'fs-3d-buildings' || layer.id.indexOf('fs-cars') === 0) return;
            var saved = {};
            ['background-color', 'fill-color', 'line-color', 'text-color', 'text-halo-color'].forEach(function (prop) {
                try {
                    var v = map.getPaintProperty(layer.id, prop);
                    if (v !== undefined) saved[prop] = v;
                } catch (e) {}
            });
            originalLayerPaints[layer.id] = saved;
        });
    }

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

        captureOriginalPaints();
        var mapEl = document.getElementById('fsInteractiveMap');
        var atmo = document.getElementById('fsMapAtmosphere');
        mapEl.style.filter = 'none';

        if (originalLayerPaints && map.getStyle()) {
            (map.getStyle().layers || []).forEach(function (layer) {
                if (layer.id === 'fs-3d-buildings' || layer.id.indexOf('fs-cars') === 0) return;
                var orig = originalLayerPaints[layer.id] || {};
                var id = layer.id.toLowerCase();

                if (mode === 'night') {
                    try {
                        if (layer.type === 'background') {
                            map.setPaintProperty(layer.id, 'background-color', '#141722');
                        } else if (layer.type === 'fill') {
                            if (id.indexOf('water') !== -1) {
                                map.setPaintProperty(layer.id, 'fill-color', '#0c1322');
                            } else if (id.indexOf('building') !== -1) {
                                map.setPaintProperty(layer.id, 'fill-color', '#202436');
                            } else if (id.indexOf('park') !== -1 || id.indexOf('green') !== -1 || id.indexOf('landcover') !== -1) {
                                map.setPaintProperty(layer.id, 'fill-color', '#161b28');
                            } else {
                                map.setPaintProperty(layer.id, 'fill-color', '#181c29');
                            }
                        } else if (layer.type === 'line') {
                            if (id.indexOf('water') !== -1) {
                                map.setPaintProperty(layer.id, 'line-color', '#0c1322');
                            } else if (id.indexOf('motorway') !== -1 || id.indexOf('trunk') !== -1 || id.indexOf('primary') !== -1) {
                                map.setPaintProperty(layer.id, 'line-color', '#2e354d');
                            } else {
                                map.setPaintProperty(layer.id, 'line-color', '#22283a');
                            }
                        } else if (layer.type === 'symbol') {
                            if (orig['text-color'] !== undefined) map.setPaintProperty(layer.id, 'text-color', '#94a3b8');
                            if (orig['text-halo-color'] !== undefined) map.setPaintProperty(layer.id, 'text-halo-color', '#0f172a');
                        }
                    } catch (e) {}
                } else {
                    Object.keys(orig).forEach(function (prop) {
                        try { map.setPaintProperty(layer.id, prop, orig[prop]); } catch (e) {}
                    });
                }
            });
        }

        if (mode === 'day') {
            atmo.style.opacity = '0';
        } else if (mode === 'sunset') {
            atmo.style.background = 'linear-gradient(180deg, rgba(245, 158, 11, 0.22) 0%, rgba(191, 161, 106, 0.08) 100%)';
            atmo.style.opacity = '1';
        } else {
            atmo.style.opacity = '0';
        }

        if (map.getLayer('fs-3d-buildings')) {
            if (mode === 'night') {
                map.setPaintProperty('fs-3d-buildings', 'fill-extrusion-color', [
                    'case',
                    ['>', ['coalesce', ['get', 'render_height'], 0], 22],
                    '#7c663e',
                    '#2a2f44'
                ]);
                map.setPaintProperty('fs-3d-buildings', 'fill-extrusion-opacity', 0.92);
            } else {
                var bColor = mode === 'sunset' ? '#d6c3a5' : '#cbd5e1';
                map.setPaintProperty('fs-3d-buildings', 'fill-extrusion-color', bColor);
                map.setPaintProperty('fs-3d-buildings', 'fill-extrusion-opacity', shadowsEnabled ? 0.84 : 0.45);
            }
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

    var carRoutes = [
        { from: [67.015, 24.850], to: [67.160, 24.906], speed: 0.0018, offset: 0.00, color: '#ffffff' },
        { from: [67.015, 24.850], to: [67.160, 24.906], speed: 0.0015, offset: 0.35, color: '#BFA16A' },
        { from: [67.160, 24.906], to: [67.015, 24.850], speed: 0.0019, offset: 0.18, color: '#e2e8f0' },
        { from: [67.160, 24.906], to: [67.015, 24.850], speed: 0.0016, offset: 0.68, color: '#ef4444' },
        { from: [67.030, 24.814], to: [67.042, 24.937], speed: 0.0020, offset: 0.12, color: '#ffffff' },
        { from: [67.030, 24.814], to: [67.042, 24.937], speed: 0.0017, offset: 0.55, color: '#BFA16A' },
        { from: [67.042, 24.937], to: [67.030, 24.814], speed: 0.0018, offset: 0.38, color: '#94a3b8' },
        { from: [67.042, 24.937], to: [67.030, 24.814], speed: 0.0021, offset: 0.82, color: '#ffffff' },
        { from: [67.090, 24.908], to: [67.168, 24.972], speed: 0.0019, offset: 0.25, color: '#BFA16A' },
        { from: [67.168, 24.972], to: [67.090, 24.908], speed: 0.0022, offset: 0.75, color: '#ffffff' },
        { from: [67.058, 24.798], to: [67.115, 24.835], speed: 0.0023, offset: 0.10, color: '#e2e8f0' },
        { from: [67.115, 24.835], to: [67.058, 24.798], speed: 0.0020, offset: 0.60, color: '#BFA16A' },
        { from: [67.012, 24.868], to: [67.095, 24.920], speed: 0.0017, offset: 0.50, color: '#ffffff' },
        { from: [67.095, 24.920], to: [67.012, 24.868], speed: 0.0019, offset: 0.05, color: '#ef4444' },
        { from: [67.002, 24.935], to: [67.085, 25.005], speed: 0.0018, offset: 0.28, color: '#BFA16A' },
        { from: [67.045, 24.842], to: [67.075, 24.867], speed: 0.0024, offset: 0.72, color: '#ffffff' },
        { from: [67.026, 24.810], to: [67.064, 24.777], speed: 0.0021, offset: 0.42, color: '#e2e8f0' },
        { from: [67.064, 24.777], to: [67.026, 24.810], speed: 0.0019, offset: 0.90, color: '#BFA16A' }
    ];

    function calcBearing(from, to) {
        var dLng = (to[0] - from[0]) * Math.cos(((from[1] + to[1]) / 2) * Math.PI / 180);
        var dLat = to[1] - from[1];
        return (Math.atan2(dLng, dLat) * 180 / Math.PI + 360) % 360;
    }

    function registerCarSprite() {
        if (map.hasImage('fs-car-sdf')) return;
        var canvas = document.createElement('canvas');
        canvas.width = 24;
        canvas.height = 44;
        var ctx = canvas.getContext('2d');
        ctx.fillStyle = '#ffffff';
        ctx.beginPath();
        ctx.roundRect ? ctx.roundRect(4, 3, 16, 38, 5) : ctx.fillRect(4, 3, 16, 38);
        ctx.fill();
        ctx.fillStyle = '#94a3b8';
        ctx.fillRect(6, 11, 12, 8);
        ctx.fillRect(6, 27, 12, 6);
        var imgData = ctx.getImageData(0, 0, 24, 44);
        map.addImage('fs-car-sdf', imgData, { sdf: true });
    }

    function startAnimatedCars() {
        carRoutes.forEach(function (r) {
            r.bearing = calcBearing(r.from, r.to);
        });
        registerCarSprite();

        if (!map.getSource('fs-cars-source')) {
            map.addSource('fs-cars-source', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] }
            });
            // Zoomed-out glowing dots
            map.addLayer({
                id: 'fs-cars-glow',
                type: 'circle',
                source: 'fs-cars-source',
                paint: {
                    'circle-radius': ['interpolate', ['linear'], ['zoom'], 10, 3, 13.5, 5],
                    'circle-color': '#fde68a',
                    'circle-opacity': ['interpolate', ['linear'], ['zoom'], 13.4, 0.38, 14.2, 0]
                }
            });
            map.addLayer({
                id: 'fs-cars-dots',
                type: 'circle',
                source: 'fs-cars-source',
                paint: {
                    'circle-radius': ['interpolate', ['linear'], ['zoom'], 10, 1.8, 13.5, 2.8],
                    'circle-color': '#fef08a',
                    'circle-opacity': ['interpolate', ['linear'], ['zoom'], 13.4, 0.95, 14.2, 0]
                }
            });
            // Zoomed-in rotated car shapes
            map.addLayer({
                id: 'fs-cars-sprites',
                type: 'symbol',
                source: 'fs-cars-source',
                layout: {
                    'icon-image': 'fs-car-sdf',
                    'icon-size': ['interpolate', ['linear'], ['zoom'], 13.5, 0.38, 16, 0.78],
                    'icon-rotate': ['get', 'bearing'],
                    'icon-rotation-alignment': 'map',
                    'icon-allow-overlap': true,
                    'icon-ignore-placement': true
                },
                paint: {
                    'icon-color': ['get', 'color'],
                    'icon-halo-color': '#111827',
                    'icon-halo-width': 1,
                    'icon-opacity': ['interpolate', ['linear'], ['zoom'], 13.4, 0, 14.2, 0.96]
                }
            });
        }

        function tickCars() {
            var feats = carRoutes.map(function (r) {
                r.offset = (r.offset + r.speed) % 1;
                var lng = r.from[0] + (r.to[0] - r.from[0]) * r.offset;
                var lat = r.from[1] + (r.to[1] - r.from[1]) * r.offset;
                return {
                    type: 'Feature',
                    properties: { bearing: r.bearing, color: r.color },
                    geometry: { type: 'Point', coordinates: [lng, lat] }
                };
            });
            var src = map.getSource('fs-cars-source');
            if (src) src.setData({ type: 'FeatureCollection', features: feats });
            requestAnimationFrame(tickCars);
        }
        requestAnimationFrame(tickCars);
    }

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
            zoom: window.innerWidth <= 768 ? 11.4 : 12.6,
            pitch: 56,
            bearing: -18,
            duration: 700
        });
    };

    window.toggleMapFullscreen = function () {
        var wrap = document.getElementById('fsMapFullscreenWrap');
        if (!wrap) return;
        if (!document.fullscreenElement) {
            wrap.requestFullscreen?.();
        } else {
            document.exitFullscreen?.();
        }
    };
    document.addEventListener('fullscreenchange', function () {
        var btn = document.getElementById('btnMapFullscreen');
        if (btn) {
            btn.innerHTML = document.fullscreenElement ? '&#x2715; Exit full screen' : '&#x26F6; Full screen';
        }
        setTimeout(function () { map.resize(); }, 80);
    });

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

    var activeViewMode = 'map';

    window.syncTopSearch = function (val) {
        var fSearch = document.getElementById('floatingMapSearch');
        if (fSearch && fSearch.value !== val) fSearch.value = val;
        applyMapFilters();
    };

    window.setMapPageView = function (mode) {
        if (mode === 'list' && window.innerWidth <= 768) {
            mode = 'grid';
        }
        activeViewMode = mode;
        document.getElementById('btnViewList').classList.toggle('is-active', mode === 'list');
        document.getElementById('btnViewGrid').classList.toggle('is-active', mode === 'grid');
        document.getElementById('btnViewMap').classList.toggle('is-active', mode === 'map');

        var mapStage = document.getElementById('fsMapStage');
        var legendBar = document.getElementById('fsMapLegendBar');
        var gridView = document.getElementById('fsMapGridView');
        var listView = document.getElementById('fsMapListView');
        var topSearchWrap = document.getElementById('fsMapTopSearchWrap');

        if (mode === 'map') {
            mapStage.style.display = '';
            if (legendBar) legendBar.style.display = '';
            gridView.classList.remove('is-active');
            listView.classList.remove('is-active');
            if (topSearchWrap) topSearchWrap.classList.remove('is-visible');
            setTimeout(function () { if (map && map.resize) map.resize(); }, 60);
        } else if (mode === 'grid') {
            mapStage.style.display = 'none';
            if (legendBar) legendBar.style.display = 'none';
            gridView.classList.add('is-active');
            listView.classList.remove('is-active');
            if (topSearchWrap) topSearchWrap.classList.add('is-visible');
        } else if (mode === 'list') {
            mapStage.style.display = 'none';
            if (legendBar) legendBar.style.display = 'none';
            gridView.classList.remove('is-active');
            listView.classList.add('is-active');
            if (topSearchWrap) topSearchWrap.classList.add('is-visible');
        }
    };

    window.addEventListener('resize', function () {
        if (window.innerWidth <= 768 && activeViewMode === 'list') {
            setMapPageView('grid');
        }
    });

    window.seeProjectOn3DMap = function (itemId) {
        var found = ALL_ITEMS.find(function (i) { return i.id === itemId; });
        setMapPageView('map');
        if (found) {
            setTimeout(function () {
                openMapDetailCard(found);
            }, 120);
        }
    };

    function renderGridAndListViews(filtered) {
        var allowedIds = {};
        filtered.forEach(function (item) { allowedIds[item.id] = true; });

        var gridItems = document.querySelectorAll('#fsMapGridWrap .fsMapGridItem');
        var visibleGridCount = 0;
        gridItems.forEach(function (el) {
            var id = el.getAttribute('data-map-id');
            if (allowedIds[id]) {
                el.classList.remove('is-filtered-out');
                visibleGridCount++;
            } else {
                el.classList.add('is-filtered-out');
            }
        });
        var gridEmpty = document.getElementById('fsMapGridEmpty');
        if (gridEmpty) gridEmpty.style.display = visibleGridCount === 0 ? 'block' : 'none';

        var listStack = document.getElementById('fsMapListStack');
        var listEmpty = document.getElementById('fsMapListEmpty');
        if (!listStack) return;

        if (filtered.length === 0) {
            listStack.innerHTML = '';
            if (listEmpty) listEmpty.style.display = 'block';
            return;
        }
        if (listEmpty) listEmpty.style.display = 'none';

        listStack.innerHTML = filtered.map(function (item) {
            var badgesHtml = '';
            if (Array.isArray(item.badges)) {
                item.badges.slice(0, 2).forEach(function (b) {
                    badgesHtml += '<span class="fsMapListBadge">' + escapeHtml(b) + '</span>';
                });
            }

            var statsHtml = '<div class="fsMapListStatBox"><div class="fsMapListStatLbl">From</div><div class="fsMapListStatVal is-gold">' + escapeHtml(item.price_label || 'Price on request') + '</div></div>';
            if (item.payment_plan) {
                statsHtml += '<div class="fsMapListStatBox"><div class="fsMapListStatLbl">Payment Plan</div><div class="fsMapListStatVal">' + escapeHtml(item.payment_plan) + '</div></div>';
            } else if (item.developer) {
                statsHtml += '<div class="fsMapListStatBox"><div class="fsMapListStatLbl">Developer</div><div class="fsMapListStatVal">' + escapeHtml(item.developer) + '</div></div>';
            }
            if (item.handover_label) {
                statsHtml += '<div class="fsMapListStatBox"><div class="fsMapListStatLbl">Handover</div><div class="fsMapListStatVal">' + escapeHtml(item.handover_label) + '</div></div>';
            }

            var homeSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>';
            var bedSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>';
            var pinSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';
            var waSvg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.03 2a9.97 9.97 0 0 0-8.44 15.27L2 22l4.86-1.56A9.97 9.97 0 1 0 12.03 2zm5.82 14.11c-.24.68-1.42 1.3-1.95 1.38-.5.07-1.13.1-1.82-.12-.42-.13-.96-.31-1.65-.61-2.9-1.26-4.79-4.18-4.94-4.38-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1-2.41.26-.29.57-.36.76-.36h.55c.18 0 .42-.07.66.5.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.19-.15.32-.29.48-.15.17-.31.38-.44.51-.14.14-.3.3-.13.59.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.64-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.69-.17 1.37z"/></svg>';
            var msgSvg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>';

            var metaParts = [];
            if (item.property_type) metaParts.push('<span class="fsMapListMetaItem">' + homeSvg + '<span>' + escapeHtml(item.property_type) + '</span></span>');
            if (item.beds_label) metaParts.push('<span class="fsMapListMetaItem">' + bedSvg + '<span>' + escapeHtml(item.beds_label) + '</span></span>');
            var metaHtml = metaParts.length ? '<div class="fsMapListMeta">' + metaParts.join('') + '</div>' : '';

            var locText = [item.area, item.city].filter(Boolean).join(', ') || 'Pakistan';
            var devInline = item.developer ? ' &middot; by ' + escapeHtml(item.developer) : '';

            return '<div class="fsMapListCard">' +
                '<div class="fsMapListMedia">' +
                    '<a href="' + escapeHtml(item.url || '#') + '"><img src="' + escapeHtml(item.image || '') + '" alt="' + escapeHtml(item.title || '') + '" loading="lazy"></a>' +
                    '<div class="fsMapListBadges">' + badgesHtml + '</div>' +
                '</div>' +
                '<div class="fsMapListBody">' +
                    '<div class="fsMapListStats">' + statsHtml + '</div>' +
                    metaHtml +
                    '<div>' +
                        '<a href="' + escapeHtml(item.url || '#') + '" class="fsMapListTitle">' + escapeHtml(item.title || '') + '</a>' +
                        '<div class="fsMapListLocRow">' +
                            '<span class="fsMapListLocItem">' + pinSvg + '<span>' + escapeHtml(locText) + devInline + '</span></span>' +
                            '<button type="button" class="fsMapSeeOnMapBtn" onclick="seeProjectOn3DMap(\'' + escapeHtml(item.id) + '\')">See in 3D map</button>' +
                        '</div>' +
                    '</div>' +
                    '<div class="fsMapListActions">' +
                        '<div class="fsMapListLeftBtns">' +
                            '<a href="' + escapeHtml(item.whatsapp_url || '#') + '" target="_blank" rel="noopener" class="fsMapListWaBtn">' + waSvg + '<span>WhatsApp</span></a>' +
                            '<button type="button" class="fsMapListEnqBtn" data-enq-title="' + escapeHtml(item.title || '') + '" data-enq-url="' + escapeHtml(item.url || '') + '" onclick="openFsEnquireModal(this.getAttribute(\'data-enq-title\'), this.getAttribute(\'data-enq-url\'))">' + msgSvg + '<span>Enquire Now</span></button>' +
                        '</div>' +
                        '<a href="' + escapeHtml(item.url || '#') + '" class="fsMapListViewBtn">View Project &rarr;</a>' +
                    '</div>' +
                '</div>' +
            '</div>';
        }).join('');
    }

    window.applyMapFilters = function () {
        var bedsVal = document.getElementById('filterBeds').value;
        var handoverVal = document.getElementById('filterHandover').value;
        var priceMax = document.getElementById('filterPrice').value;
        var fSearch = document.getElementById('floatingMapSearch');
        var searchVal = (fSearch ? fSearch.value : '').trim().toLowerCase();
        var topSearchEl = document.getElementById('topViewSearch');
        if (topSearchEl && topSearchEl.value !== (fSearch ? fSearch.value : '')) {
            topSearchEl.value = fSearch ? fSearch.value : '';
        }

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
        renderGridAndListViews(filtered);

        var countText = filtered.length + ' of ' + TOTAL_DB_PROJECTS + ' projects';
        document.getElementById('mapProjectCount').textContent = countText;

        var toast = document.getElementById('fsMapEmptyToast');
        if (ALL_ITEMS.length === 0) {
            toast.textContent = 'No projects with map coordinates found.';
            toast.classList.add('is-visible');
        } else if (filtered.length === 0) {
            toast.textContent = 'No projects match the selected filters.';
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

            var marker = new maplibregl.Marker({ element: wrap, anchor: 'bottom', offset: [0, -6] })
                .setLngLat([item.lng, item.lat])
                .addTo(map);

            projectMarkers.push({ item: item, el: wrap, marker: marker });
        });

        setTimeout(updatePinCollisionState, 50);
    }

    function ensureSelectedHighlightLayer() {
        if (!map.getSource('fs-selected-spot')) {
            map.addSource('fs-selected-spot', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] }
            });
        }
        if (!map.getLayer('fs-selected-spot-glow')) {
            map.addLayer({
                id: 'fs-selected-spot-glow',
                type: 'circle',
                source: 'fs-selected-spot',
                paint: {
                    'circle-radius': 24,
                    'circle-color': '#ef4444',
                    'circle-opacity': 0.25,
                    'circle-stroke-width': 2.5,
                    'circle-stroke-color': '#ef4444'
                }
            });
        }
        if (!map.getSource('fs-selected-building')) {
            map.addSource('fs-selected-building', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] }
            });
        }
        if (!map.getLayer('fs-selected-building-3d')) {
            map.addLayer({
                id: 'fs-selected-building-3d',
                type: 'fill-extrusion',
                source: 'fs-selected-building',
                paint: {
                    'fill-extrusion-color': '#ef4444',
                    'fill-extrusion-height': ['coalesce', ['get', 'render_height'], 22],
                    'fill-extrusion-base': ['coalesce', ['get', 'render_min_height'], 0],
                    'fill-extrusion-opacity': 0.92
                }
            });
        }
    }

    function buildFallbackBuildingFeature(lng, lat) {
        var dLng = 0.00014;
        var dLat = 0.00012;
        return {
            type: 'Feature',
            properties: { render_height: 24, render_min_height: 0 },
            geometry: {
                type: 'Polygon',
                coordinates: [[
                    [lng - dLng, lat - dLat],
                    [lng + dLng, lat - dLat],
                    [lng + dLng, lat + dLat],
                    [lng - dLng, lat + dLat],
                    [lng - dLng, lat - dLat]
                ]]
            }
        };
    }

    function highlightNearest3DBuilding(item) {
        ensureSelectedHighlightLayer();
        var bSrc = map.getSource('fs-selected-building');
        if (!bSrc) return;
        if (!item || typeof item.lng !== 'number' || typeof item.lat !== 'number') {
            bSrc.setData({ type: 'FeatureCollection', features: [] });
            return;
        }
        var pt = map.project([item.lng, item.lat]);
        var pad = 28;
        var features = [];
        try {
            if (map.getLayer('fs-3d-buildings')) {
                features = map.queryRenderedFeatures(
                    [[pt.x - pad, pt.y - pad], [pt.x + pad, pt.y + pad]],
                    { layers: ['fs-3d-buildings'] }
                ) || [];
            }
        } catch (e) {}

        if (features.length > 0) {
            var best = null;
            var bestDist = Infinity;
            features.forEach(function (f) {
                var geom = f.geometry;
                if (!geom || !geom.coordinates) return;
                var ring = geom.type === 'Polygon' ? geom.coordinates[0] : (geom.type === 'MultiPolygon' ? geom.coordinates[0][0] : null);
                if (!ring || !ring.length) return;
                var sx = 0, sy = 0;
                ring.forEach(function (c) { sx += c[0]; sy += c[1]; });
                var cx = sx / ring.length, cy = sy / ring.length;
                var d = Math.hypot(cx - item.lng, cy - item.lat);
                if (d < bestDist) {
                    bestDist = d;
                    best = {
                        type: 'Feature',
                        properties: {
                            render_height: (f.properties && f.properties.render_height) ? f.properties.render_height + 0.5 : 18,
                            render_min_height: (f.properties && f.properties.render_min_height) ? f.properties.render_min_height : 0
                        },
                        geometry: geom
                    };
                }
            });
            if (best) {
                bSrc.setData({ type: 'FeatureCollection', features: [best] });
                return;
            }
        }
        bSrc.setData({ type: 'FeatureCollection', features: [buildFallbackBuildingFeature(item.lng, item.lat)] });
    }

    function setSelectedSpotHighlight(item) {
        ensureSelectedHighlightLayer();
        var src = map.getSource('fs-selected-spot');
        if (src) {
            if (item && typeof item.lng === 'number' && typeof item.lat === 'number') {
                src.setData({
                    type: 'FeatureCollection',
                    features: [{
                        type: 'Feature',
                        geometry: { type: 'Point', coordinates: [item.lng, item.lat] }
                    }]
                });
            } else {
                src.setData({ type: 'FeatureCollection', features: [] });
            }
        }
        highlightNearest3DBuilding(item);
    }

    var activeSelectedItem = null;
    map.on('idle', function () {
        if (activeSelectedItem) {
            try { highlightNearest3DBuilding(activeSelectedItem); } catch (e) {}
        }
    });

    window.openMapDetailCard = function (item) {
        selectedItemId = item.id;
        activeSelectedItem = item;
        projectMarkers.forEach(function (entry) {
            entry.el.classList.toggle('is-selected', entry.item.id === item.id);
        });

        try { setSelectedSpotHighlight(item); } catch (e) {}

        if (typeof item.lng === 'number' && typeof item.lat === 'number') {
            map.flyTo({
                center: [item.lng, item.lat],
                zoom: Math.min(Math.max(map.getZoom(), 16.8), 17.6),
                pitch: window.__fsMapIs3D ? 58 : 0,
                duration: 900,
                essential: true
            });
        }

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
        activeSelectedItem = null;
        document.getElementById('fsMapDetailCard').classList.remove('is-open');
        projectMarkers.forEach(function (entry) {
            entry.el.classList.remove('is-selected');
        });
        try { setSelectedSpotHighlight(null); } catch (e) {}
        updatePinCollisionState();
    };

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    // Render project & area markers immediately after all functions are defined
    renderAreaLabels();
    if (typeof window.applyMapFilters === 'function') {
        window.applyMapFilters();
    }
})();
</script>
@endsection
