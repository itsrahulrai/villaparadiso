<?php

namespace App\Http\Controllers;

use App\Models\BookingOrder;
use App\Models\ContactInfo;
use App\Models\HomeAttraction;
use App\Models\HomeHotDeal;
use App\Models\HomeSlider;
use App\Models\HotelMaster;
use App\Models\HotelPrice;
use App\Models\PromoAd;
use App\Models\Review;
use App\Models\RoomCategory;
use App\Models\SeoSetting;
use App\Models\ServiceMaster;
use App\Models\TaxCess;
use App\Models\VillaGallery;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $seo = SeoSetting::forPage('home');
        $sliders = HomeSlider::orderBy('Id')->limit(5)->get();
        $rooms = RoomCategory::with(['prices' => fn ($q) => $q->orderByDesc('Id')])->get();
        $gallery = VillaGallery::where('status', 1)->orderByDesc('ID')->limit(6)->get();
        $reviews = Review::where('status', 1)->orderByDesc('id')->limit(6)->get();
        $services = ServiceMaster::where('status', 1)->limit(8)->get();
        $attraction = HomeAttraction::first();
        $hotDeal = HomeHotDeal::first();
        $promoAd = PromoAd::where('is_active', true)->latest('id')->first();
        $hotel = HotelMaster::first();

        return view('frontend.home', compact(
            'seo', 'sliders', 'rooms', 'gallery', 'reviews', 'services', 'attraction', 'hotDeal', 'promoAd', 'hotel'
        ));
    }

    public function rooms(Request $request)
    {
        $seo = SeoSetting::forPage('rooms');
        $checkIn = $request->input('check_in');
        $checkOut = $request->input('check_out');
        $guests = (int) $request->input('guests', 2);

        $rooms = RoomCategory::with(['prices' => fn ($q) => $q->orderByDesc('Id')])
            ->when($guests > 0, fn ($q) => $q->where('max_guest', '>=', $guests))
            ->get();

        $services = ServiceMaster::where('status', 1)->get();
        $tax = TaxCess::first();

        return view('frontend.rooms', compact('seo', 'rooms', 'services', 'tax', 'checkIn', 'checkOut', 'guests'));
    }

    public function roomDetail(string $slug)
    {
        $allRooms = RoomCategory::with(['prices' => fn ($q) => $q->orderByDesc('Id')])->get();
        $room = $allRooms->first(fn ($r) => $r->slug === $slug || (ctype_digit($slug) && (int) $r->Id === (int) $slug));
        abort_if(!$room, 404);

        $price = $room->prices->first();
        $otherRooms = $allRooms->where('Id', '!=', $room->Id)->values();
        $services = ServiceMaster::where('status', 1)->get();
        $tax = TaxCess::first();

        $seo = SeoSetting::forPage('room-' . $room->Id, [
            'meta_title' => $room->room_name . ' | Villa Paradiso',
            'meta_description' => strip_tags(\Illuminate\Support\Str::limit($room->room_desc ?: 'Book ' . $room->room_name . ' at Villa Paradiso.', 155)),
            'meta_keywords' => $room->room_name . ', Villa Paradiso, luxury suite, room booking',
            'og_image' => $room->imageName ? asset('hotel-img/' . $room->imageName) : null,
        ]);

        return view('frontend.room-detail', compact('seo', 'room', 'price', 'otherRooms', 'services', 'tax'));
    }

    public function bookRoom(Request $request)
    {
        $data = $request->validate([
            'roomId' => 'required|integer|exists:room_category,Id',
            'custFirstName' => 'required|string|max:60',
            'custLastName' => 'required|string|max:60',
            'CustMobileNo' => 'required|numeric',
            'custEmail' => 'required|email|max:50',
            'checkIn' => 'required|date',
            'checkOut' => 'required|date|after:checkIn',
            'totalRoom' => 'required|integer|min:1|max:10',
            'totalAdult' => 'required|integer|min:1|max:20',
            'totalKids' => 'nullable|integer|min:0|max:10',
            'custAddress' => 'nullable|string|max:200',
            'city' => 'nullable|string|max:50',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zipCode' => 'nullable|string|max:50',
            'payment_mode' => 'nullable|string|max:100',
        ]);

        $room = RoomCategory::findOrFail($data['roomId']);
        $priceRow = HotelPrice::where('roomId', $room->Id)->orderByDesc('Id')->first();
        $nightlyRate = (int) ($priceRow?->offerRate ?: $priceRow?->rackRate ?: 3500);

        $nights = max(1, Carbon::parse($data['checkIn'])->diffInDays(Carbon::parse($data['checkOut'])));
        $baseAmount = $nightlyRate * $nights * (int) $data['totalRoom'];

        $taxRow = TaxCess::first();
        $taxFee = (int) round($baseAmount * (($taxRow?->taxFee ?? 12) / 100));
        $swachh = (int) round($baseAmount * (($taxRow?->swachhBharat ?? 0) / 100));
        $totalAmount = $baseAmount + $taxFee + $swachh;

        $order = BookingOrder::create([
            'custFirstName' => $data['custFirstName'],
            'custLastName' => $data['custLastName'],
            'CustMobileNo' => $data['CustMobileNo'],
            'alternate' => 0,
            'custEmail' => $data['custEmail'],
            'zipCode' => $data['zipCode'] ?? '',
            'city' => $data['city'] ?? '',
            'state' => $data['state'] ?? '',
            'custAddress' => $data['custAddress'] ?? '',
            'country' => $data['country'] ?? 'India',
            'roomId' => (string) $room->Id,
            'roomtype' => substr($room->room_type ?: $room->room_name, 0, 20),
            'price' => $nightlyRate,
            'totalRoom' => $data['totalRoom'],
            'totalAdult' => $data['totalAdult'],
            'totalKids' => $data['totalKids'] ?? 0,
            'discount' => 0,
            'taxFee' => $taxFee,
            'swachhBharat' => $swachh,
            'totalAmount' => $totalAmount,
            'tracking_id' => 'VP-' . strtoupper(substr(uniqid(), -8)),
            'bank_ref_no' => '',
            'payment_mode' => $data['payment_mode'] ?? 'Pay at Hotel',
            'bank_name' => '',
            'inclusions' => substr((string) ($room->inclusions ?? 'Breakfast & Wi-Fi'), 0, 80),
            'checkIn' => Carbon::parse($data['checkIn'])->format('Y-m-d 14:00:00'),
            'checkOut' => Carbon::parse($data['checkOut'])->format('Y-m-d 11:00:00'),
            'booking_time' => now()->format('Y-m-d H:i:s'),
            'payment_status' => ($data['payment_mode'] ?? '') === 'Online' ? 'Pending' : 'Confirmed (Pay at Hotel)',
            'booking_status' => 1,
        ]);

        return redirect()->route('booking.receipt', $order->orderId)
            ->with('success', 'Your reservation has been confirmed!');
    }

    public function bookingReceipt(int $orderId)
    {
        $order = BookingOrder::findOrFail($orderId);
        $room = RoomCategory::find($order->roomId)
            ?: (is_numeric($order->roomtype) ? RoomCategory::find((int) $order->roomtype) : null);
        $seo = SeoSetting::forPage('booking-receipt', [
            'meta_title' => 'Booking Confirmation #' . $order->orderId . ' | Villa Paradiso',
            'robots_directive' => 'noindex, nofollow',
        ]);

        return view('frontend.booking-receipt', compact('seo', 'order', 'room'));
    }

    public function gallery()
    {
        $seo = SeoSetting::forPage('gallery');
        $gallery = VillaGallery::where('status', 1)->orderByDesc('ID')->get();

        return view('frontend.gallery', compact('seo', 'gallery'));
    }

    public function about()
    {
        $seo = SeoSetting::forPage('about');
        $hotel = HotelMaster::first();
        $page = ContactInfo::where('pageName', 'like', '%about%')->first();
        $services = ServiceMaster::where('status', 1)->get();
        $reviews = Review::where('status', 1)->orderByDesc('id')->limit(4)->get();

        return view('frontend.about', compact('seo', 'hotel', 'page', 'services', 'reviews'));
    }

    public function cafe()
    {
        $seo = SeoSetting::forPage('cafe');
        $hotel = HotelMaster::first();

        return view('frontend.cafe', compact('seo', 'hotel'));
    }

    public function places()
    {
        $seo = SeoSetting::forPage('places');
        $attraction = HomeAttraction::first();
        $hotel = HotelMaster::first();

        return view('frontend.places', compact('seo', 'attraction', 'hotel'));
    }

    public function contact()
    {
        $seo = SeoSetting::forPage('contact');
        $hotel = HotelMaster::first();

        return view('frontend.contact', compact('seo', 'hotel'));
    }

    public function policy(string $slug)
    {
        $map = [
            'privacy-policy' => ['match' => 'Privacy Policy', 'title' => 'Privacy Policy'],
            'terms-and-conditions' => ['match' => 'Terms & Conditions', 'title' => 'Terms & Conditions'],
            'refund-cancellation-policy' => ['match' => 'Refund & Cancellation Policy', 'title' => 'Refund & Cancellation Policy'],
            'booking-delivery-policy' => ['match' => 'Booking & Delivery Policy', 'title' => 'Booking & Service Delivery Policy'],
            'disclaimer' => ['match' => 'Disclaimer', 'title' => 'Disclaimer'],
        ];

        abort_unless(isset($map[$slug]), 404);
        $cfg = $map[$slug];

        $page = ContactInfo::where('pageName', $cfg['match'])->first();
        $pageTitle = ($page && trim((string) $page->pageTitle) !== '') ? $page->pageTitle : $cfg['title'];
        $pageContent = ($page && trim((string) $page->description) !== '') ? $page->description : '<p>Policy details coming soon.</p>';

        $seo = SeoSetting::forPage($slug, [
            'meta_title' => $pageTitle . ' | Villa Paradiso McLeod Ganj',
            'meta_description' => strip_tags(\Illuminate\Support\Str::limit($pageContent, 155)),
        ]);

        return view('frontend.policy', compact('seo', 'pageTitle', 'pageContent'));
    }

    public function submitReview(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|max:50',
            'title' => 'required|string|max:200',
            'reviews' => 'required|string|max:2000',
            'tips' => 'nullable|string|max:500',
        ]);

        Review::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'title' => $data['title'],
            'reviews' => $data['reviews'],
            'tips' => $data['tips'] ?? '',
            'status' => 0, // Pending admin approval
        ]);

        return back()->with('success', 'Thank you! Your review has been submitted and is awaiting moderation.');
    }
}
