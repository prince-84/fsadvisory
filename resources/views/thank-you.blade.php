@extends('layouts.app')

@section('title', 'Thank You | FS Real Estate Advisory')
@section('meta_description', 'Thank you for contacting FS Real Estate and Advisory. Your request has been received.')
@section('robots', 'noindex, nofollow')

@section('content')
<style>
  .tyPageSection {
    background: #faf8f5;
    padding: 56px 20px 72px;
    min-height: calc(100vh - 160px);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .tyCard {
    width: 100%;
    max-width: 820px;
    background: #ffffff;
    border: 1px solid #efe9df;
    border-radius: 18px;
    box-shadow: 0 18px 48px rgba(17, 24, 39, 0.06);
    padding: 48px 44px 42px;
    text-align: center;
    box-sizing: border-box;
  }
  .tyIconCircle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #faf6ef;
    border: 1px solid #e7d9bf;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    color: #BFA16A;
  }
  .tyBadge {
    display: inline-block;
    padding: 7px 18px;
    border-radius: 999px;
    background: #faf6ef;
    border: 1px solid #eadec8;
    color: #8c6d3b;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    margin-bottom: 18px;
  }
  .tyHeading {
    font-family: 'Playfair Display', Georgia, serif !important;
    font-size: clamp(32px, 4.5vw, 46px);
    font-weight: 700;
    color: #111827;
    margin: 0 0 14px 0;
    line-height: 1.15;
  }
  .tyMessage {
    max-width: 620px;
    margin: 0 auto;
    font-size: 15.5px;
    line-height: 1.7;
    color: #4b5563;
  }
  .tyMessage a {
    color: #BFA16A;
    font-weight: 700;
    text-decoration: underline;
    white-space: nowrap;
  }
  .tyDivider {
    height: 1px;
    background: #eee7db;
    margin: 34px 0 28px;
    border: none;
  }
  .tyNextLabel {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    color: #4b5563;
    margin: 0 0 20px 0;
  }
  .tyStepsGrid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    text-align: left;
    margin-bottom: 32px;
  }
  .tyStepCard {
    background: #fcfaf7;
    border: 1px solid #efe9df;
    border-radius: 12px;
    padding: 20px 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .tyStepNum {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #BFA16A;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .tyStepText {
    font-size: 14px;
    line-height: 1.55;
    color: #374151;
    margin: 0;
  }
  .tyActions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 28px;
  }
  .tyBtn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.7px;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
    box-sizing: border-box;
  }
  .tyBtnWhatsapp {
    background: #25D366;
    color: #ffffff !important;
    border: 1px solid #25D366;
    box-shadow: 0 6px 18px rgba(37, 211, 102, 0.24);
  }
  .tyBtnWhatsapp:hover {
    background: #1ebe5b;
    border-color: #1ebe5b;
    transform: translateY(-1px);
  }
  .tyBtnPrimary {
    background: #BFA16A;
    color: #ffffff !important;
    border: 1px solid #BFA16A;
    box-shadow: 0 6px 18px rgba(191, 161, 106, 0.28);
  }
  .tyBtnPrimary:hover {
    background: #aa8d58;
    border-color: #aa8d58;
    transform: translateY(-1px);
  }
  .tyBtnOutline {
    background: #ffffff;
    color: #111827 !important;
    border: 1px solid #dfd6c7;
  }
  .tyBtnOutline:hover {
    border-color: #BFA16A;
    color: #8c6d3b !important;
    background: #faf6ef;
  }
  .tyFooterNote {
    padding-top: 20px;
    border-top: 1px solid #f1ece3;
    font-size: 13px;
    line-height: 1.6;
    color: #6b7280;
    margin: 0;
  }
  @media (max-width: 768px) {
    .tyPageSection {
      padding: 28px 14px 48px;
      min-height: auto;
    }
    .tyCard {
      padding: 32px 20px 28px;
      border-radius: 14px;
    }
    .tyStepsGrid {
      grid-template-columns: 1fr;
      gap: 12px;
    }
    .tyActions {
      flex-direction: column;
      align-items: stretch;
    }
    .tyBtn {
      width: 100%;
    }
  }
</style>

<section class="tyPageSection">
  <div class="tyCard">
    <div class="tyIconCircle" aria-hidden="true">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="20 6 9 17 4 12"></polyline>
      </svg>
    </div>

    <div>
      <span class="tyBadge">Your request has been received.</span>
    </div>

    <h1 class="tyHeading">Thank You</h1>

    <p class="tyMessage">
      Thank you for contacting FS Real Estate and Advisory. Our team will call or WhatsApp you shortly with verified prices, payment plans and available units for the project you asked about. For a faster response, message us on WhatsApp at <a href="https://wa.me/923322495575" target="_blank" rel="noopener noreferrer">+92 332 2495575</a>.
    </p>

    <hr class="tyDivider">

    <h2 class="tyNextLabel">What happens next:</h2>

    <div class="tyStepsGrid">
      <div class="tyStepCard">
        <span class="tyStepNum">01</span>
        <p class="tyStepText">We review your request and check current availability.</p>
      </div>
      <div class="tyStepCard">
        <span class="tyStepNum">02</span>
        <p class="tyStepText">We contact you on call or WhatsApp with verified schedules.</p>
      </div>
      <div class="tyStepCard">
        <span class="tyStepNum">03</span>
        <p class="tyStepText">We help you shortlist, visit and book with full paper trail.</p>
      </div>
    </div>

    <div class="tyActions">
      <a href="https://wa.me/923322495575" target="_blank" rel="noopener noreferrer" class="tyBtn tyBtnWhatsapp">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.344-1.766-.656-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.625-.391.828-.391.203 0 .422 0 .609.016.188.016.453-.078.703.531.266.641.891 2.188.969 2.344.078.156.125.344.031.547-.109.203-.156.328-.313.516-.156.188-.328.406-.469.547-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.266.219-.328.422-.266.719-.156.297.109 1.875.891 2.203 1.047.328.156.547.234.625.359.078.125.078.734-.172 1.438z"/>
        </svg>
        Chat on WhatsApp
      </a>
      <a href="/projects" class="tyBtn tyBtnPrimary">Browse Projects</a>
      <a href="/" class="tyBtn tyBtnOutline">Back to Home</a>
    </div>

    <p class="tyFooterNote">
      FS Real Estate and Advisory, Plot SB-15/1, K.D.A Block 11, Gulistan-e-Johar, Karachi. Open Monday to Friday, 10:00 AM to 7:00 PM.
    </p>
  </div>
</section>
@endsection

