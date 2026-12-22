@extends('layouts.frontend')

@section('content')
@php
    $fullName = trim(($order->custFirstName ?? '') . ' ' . ($order->custLastName ?? ''));
    $guestName = is_numeric($fullName) ? ('Walk-In Guest #' . $fullName) : ($fullName ?: ('Guest #' . $order->orderId));
    $guestMobile = (!empty($order->CustMobileNo) && (string) $order->CustMobileNo !== '0') ? $order->CustMobileNo : 'On File';
    $guestEmail = !empty($order->custEmail) ? $order->custEmail : 'On File';
    $roomName = $room?->room_name ?: (!is_numeric($order->roomtype) && !empty($order->roomtype) ? $order->roomtype : 'Deluxe Room');

    $ciDate = \Carbon\Carbon::parse($order->checkIn);
    $coDate = $order->checkOut ? \Carbon\Carbon::parse($order->checkOut) : $ciDate->copy()->addDay();
    $nights = max(1, $ciDate->diffInDays($coDate));
    $roomsCount = max(1, (int) ($order->totalRoom ?: 1));
    $adultsCount = max(1, (int) ($order->totalAdult ?: 1));
    $kidsCount = max(0, (int) ($order->totalKids ?? 0));

    $statusInt = (int) $order->booking_status;
    $statusLabel = $statusInt === 1 ? 'Confirmed Reservation' : ($statusInt === 2 ? 'Cancelled' : 'Pending Confirmation');
    $statusColor = $statusInt === 1 ? 'vp-rc-st-ok' : ($statusInt === 2 ? 'vp-rc-st-bad' : 'vp-rc-st-wait');

    $payMode = $order->payment_mode ?: ($order->payment_status ?: 'Pay at Hotel');
    $trackingId = $order->tracking_id ?: ('VP-' . $order->orderId);
    $taxTotal = (float) ($order->taxFee ?? 0) + (float) ($order->swachhBharat ?? 0);
@endphp

<section class="vp-rc-page">
    <div class="vp-rc-inner">
        <div class="vp-rc-card" id="vpReceiptCard">
            <!-- Branded Obsidian Header with Logo -->
            <div class="vp-rc-header">
                <div class="vp-rc-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="Villa Paradiso Logo" class="vp-rc-logo">
                    <div>
                        <span class="vp-rc-eyebrow">VILLA PARADISO &bull; MCLEOD GANJ</span>
                        <p class="vp-rc-addr">Potala Road (Old Jogiwara Rd), Dharamsala, HP 176219</p>
                        <p class="vp-rc-phone">+91 99107 44466 &bull; query@villaparadiso.in</p>
                    </div>
                </div>
                <div class="vp-rc-head-right">
                    <span class="vp-rc-status {{ $statusColor }}">{{ $statusLabel }}</span>
                    <h1 class="vp-rc-title">Receipt #{{ $order->orderId }}</h1>
                    <span class="vp-rc-track">Ref: {{ $trackingId }}</span>
                </div>
            </div>

            <!-- Guest & Stay Details -->
            <div class="vp-rc-body">
                <div class="vp-rc-grid">
                    <div class="vp-rc-box">
                        <span class="vp-rc-box-lbl">Guest Details</span>
                        <strong class="vp-rc-box-main">{{ $guestName }}</strong>
                        <div class="vp-rc-meta-list">
                            <div><span>Mobile:</span> <strong>{{ $guestMobile }}</strong></div>
                            <div><span>Email:</span> <strong>{{ $guestEmail }}</strong></div>
                            <div><span>Booking Date:</span> <strong>{{ $order->createDate ? \Carbon\Carbon::parse($order->createDate)->format('d M Y') : $ciDate->format('d M Y') }}</strong></div>
                        </div>
                    </div>

                    <div class="vp-rc-box">
                        <span class="vp-rc-box-lbl">Stay Summary</span>
                        <strong class="vp-rc-box-main">{{ $roomName }}</strong>
                        <div class="vp-rc-meta-list">
                            <div><span>Check-In:</span> <strong>{{ $ciDate->format('d M Y') }} (1:00 PM)</strong></div>
                            <div><span>Check-Out:</span> <strong>{{ $coDate->format('d M Y') }} (11:00 AM)</strong></div>
                            <div><span>Duration &amp; Guests:</span> <strong>{{ $nights }} {{ $nights === 1 ? 'Night' : 'Nights' }} &bull; {{ $roomsCount }} Room(s) &bull; {{ $adultsCount }} Adult(s){{ $kidsCount > 0 ? ', ' . $kidsCount . ' Kid(s)' : '' }}</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Tariff Summary -->
                <div class="vp-rc-tariff">
                    <div class="vp-rc-t-row">
                        <span>Room Tariff ({{ $nights }} {{ $nights === 1 ? 'Night' : 'Nights' }} &times; {{ $roomsCount }} Room)</span>
                        <strong>&#8377;{{ number_format((float) ($order->price ?: $order->totalAmount)) }}</strong>
                    </div>
                    <div class="vp-rc-t-row">
                        <span>Taxes &amp; GST</span>
                        <strong>&#8377;{{ number_format($taxTotal) }}</strong>
                    </div>
                    <div class="vp-rc-t-total">
                        <div>
                            <span>Total Payable</span>
                            <small>({{ $payMode }})</small>
                        </div>
                        <strong>&#8377;{{ number_format((float) $order->totalAmount) }}</strong>
                    </div>
                </div>

                <!-- Policy Note -->
                <div class="vp-rc-policy">
                    <strong>Check-In Guidelines:</strong> Valid Government Photo ID is mandatory at check-in. For early arrival or travel directions from Gaggal Airport / Pathankot, please call our front desk at <strong>+91 99107 44466</strong>.
                </div>

                <!-- Actions (Hidden on Print) -->
                <div class="vp-rc-actions no-print">
                    <a href="{{ route('home') }}" class="vp-rc-btn-home">&larr; Return to Home</a>
                    <div class="vp-rc-act-right">
                        <button type="button" onclick="downloadReceiptPage()" class="vp-rc-btn-outline">Download Receipt</button>
                        <button type="button" onclick="window.print()" class="vp-rc-btn-gold">Print / Save PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .vp-rc-page {
        background: #FAF8F4;
        padding: 46px 0 80px;
    }
    .vp-rc-inner {
        max-width: 880px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .vp-rc-card {
        background: #FFFFFF;
        border: 1px solid #DFD7CA;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 22px 54px rgba(20, 22, 24, 0.08);
    }
    .vp-rc-header {
        background: #141618;
        color: #FFFFFF;
        padding: 28px 34px;
        border-bottom: 3px solid #C59B45;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }
    .vp-rc-brand {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .vp-rc-logo {
        width: 58px;
        height: 58px;
        object-fit: contain;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(226, 189, 107, 0.4);
        border-radius: 10px;
        padding: 6px;
        flex-shrink: 0;
    }
    .vp-rc-eyebrow {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        color: #E2BD6B;
        margin-bottom: 3px;
    }
    .vp-rc-addr,
    .vp-rc-phone {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
        line-height: 1.45;
    }
    .vp-rc-head-right {
        text-align: right;
    }
    .vp-rc-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .vp-rc-st-ok { background: rgba(16, 185, 129, 0.16); color: #6EE7B7; border: 1px solid rgba(16, 185, 129, 0.35); }
    .vp-rc-st-wait { background: rgba(245, 158, 11, 0.16); color: #FCD34D; border: 1px solid rgba(245, 158, 11, 0.35); }
    .vp-rc-st-bad { background: rgba(239, 68, 68, 0.16); color: #FCA5A5; border: 1px solid rgba(239, 68, 68, 0.35); }

    .vp-rc-title {
        font-family: 'Geist', sans-serif !important;
        font-size: 26px !important;
        font-weight: 600 !important;
        color: #FFFFFF !important;
        margin: 0 0 2px !important;
    }
    .vp-rc-track {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.7);
    }

    .vp-rc-body {
        padding: 32px 34px;
    }
    .vp-rc-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .vp-rc-box {
        background: #FAF8F4;
        border: 1px solid #EAE3D8;
        border-radius: 12px;
        padding: 20px 22px;
    }
    .vp-rc-box-lbl {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #9C6D07;
        margin-bottom: 6px;
    }
    .vp-rc-box-main {
        display: block;
        font-family: 'Geist', sans-serif;
        font-size: 18px;
        font-weight: 600;
        color: #141618;
        margin-bottom: 12px;
    }
    .vp-rc-meta-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        color: #4A443F;
    }
    .vp-rc-meta-list strong {
        color: #141618;
        font-weight: 600;
    }

    .vp-rc-tariff {
        border: 1px solid #E5DDD0;
        border-radius: 12px;
        padding: 18px 22px;
        margin-bottom: 20px;
    }
    .vp-rc-t-row {
        display: flex;
        justify-content: space-between;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        color: #3A3530;
        padding: 6px 0;
    }
    .vp-rc-t-total {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        padding-top: 12px;
        margin-top: 8px;
        border-top: 1px solid #EAE3D8;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 600;
        color: #141618;
    }
    .vp-rc-t-total small {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #6B635B;
        margin-left: 4px;
    }
    .vp-rc-t-total strong {
        font-size: 24px;
        color: #141618;
    }

    .vp-rc-policy {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        line-height: 1.6;
        color: #4A443F;
        background: #FAF6EE;
        border-left: 3px solid #C59B45;
        padding: 12px 16px;
        border-radius: 0 8px 8px 0;
        margin-bottom: 26px;
    }

    .vp-rc-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .vp-rc-btn-home {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #141618 !important;
        text-decoration: none !important;
    }
    .vp-rc-act-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .vp-rc-btn-outline,
    .vp-rc-btn-gold {
        padding: 11px 20px;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s ease;
    }
    .vp-rc-btn-outline {
        background: #FFFFFF;
        border: 1px solid #DCD4C7;
        color: #141618;
    }
    .vp-rc-btn-outline:hover {
        border-color: #141618;
    }
    .vp-rc-btn-gold {
        background: #E2BD6B;
        border: none;
        color: #141618;
    }
    .vp-rc-btn-gold:hover {
        background: #141618;
        color: #FFFFFF;
    }

    @media (max-width: 767.98px) {
        .vp-rc-page { padding: 24px 0 48px; }
        .vp-rc-inner { padding: 0 14px; }
        .vp-rc-header, .vp-rc-body { padding: 20px 18px; }
        .vp-rc-head-right { text-align: left; }
        .vp-rc-grid { grid-template-columns: 1fr; }
        .vp-rc-act-right, .vp-rc-btn-outline, .vp-rc-btn-gold { width: 100%; }
    }
    @media print {
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        header, footer, .no-print, .vp-header-overlay { display: none !important; }
        .vp-rc-page { background: #FFFFFF !important; padding: 0 !important; }
        .vp-rc-card { box-shadow: none !important; border: 1px solid #DFD7CA !important; }
    }
</style>
@endpush

@push('scripts')
<script>
function downloadReceiptPage() {
    const card = document.getElementById('vpReceiptCard');
    if (!card) return;
    const clone = card.cloneNode(true);
    clone.querySelectorAll('.no-print').forEach(el => el.remove());
    const html = `<!DOCTYPE html><html><head><meta charset="utf-8"><title>Villa Paradiso Receipt #{{ $order->orderId }}</title>
    <style>body{font-family:Arial,sans-serif;background:#FAF8F4;padding:30px;color:#141618;}.vp-rc-card{max-width:800px;margin:0 auto;background:#fff;border:1px solid #DFD7CA;border-radius:12px;overflow:hidden;}.vp-rc-header{background:#141618;color:#fff;padding:24px 28px;border-bottom:3px solid #C59B45;display:flex;justify-content:space-between;align-items:center;}.vp-rc-brand{display:flex;align-items:center;gap:14px;}.vp-rc-logo{width:52px;height:52px;object-fit:contain;border-radius:8px;padding:4px;}.vp-rc-eyebrow{color:#E2BD6B;font-size:11px;font-weight:700;letter-spacing:1.5px;display:block;}.vp-rc-addr,.vp-rc-phone{font-size:12px;color:#ccc;margin:2px 0 0;}.vp-rc-head-right{text-align:right;}.vp-rc-title{margin:4px 0 0;font-size:22px;}.vp-rc-body{padding:28px;}.vp-rc-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;}.vp-rc-box{background:#FAF8F4;border:1px solid #EAE3D8;border-radius:10px;padding:16px;}.vp-rc-box-lbl{font-size:10px;color:#9C6D07;font-weight:700;text-transform:uppercase;display:block;margin-bottom:4px;}.vp-rc-box-main{font-size:16px;font-weight:700;display:block;margin-bottom:8px;}.vp-rc-meta-list{font-size:12px;line-height:1.6;}.vp-rc-tariff{border:1px solid #E5DDD0;border-radius:10px;padding:16px;margin-bottom:16px;}.vp-rc-t-row{display:flex;justify-content:space-between;font-size:13px;padding:4px 0;}.vp-rc-t-total{display:flex;justify-content:space-between;font-size:16px;font-weight:700;border-top:1px solid #EAE3D8;padding-top:10px;margin-top:6px;}.vp-rc-policy{font-size:12px;background:#FAF6EE;border-left:3px solid #C59B45;padding:10px 14px;}</style>
    </head><body>${clone.outerHTML}</body></html>`;
    const blob = new Blob([html], { type: 'text/html;charset=utf-8' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'Villa-Paradiso-Receipt-{{ $order->orderId }}.html';
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(a.href);
}
</script>
@endpush
