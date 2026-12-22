<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\BookingOrder;
use App\Models\ContactInfo;
use App\Models\HomeAttraction;
use App\Models\HomeSlider;
use App\Models\HotelMaster;
use App\Models\HotelPrice;
use App\Models\PromoAd;
use App\Models\Review;
use App\Models\RoomCategory;
use App\Models\SeoSetting;
use App\Models\ServiceMaster;
use App\Models\TaxCess;
use App\Models\UserRegistration;
use App\Models\VillaGallery;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedYear = $request->input('year', 'all');
        if ($selectedYear !== 'all' && !is_numeric($selectedYear)) {
            $selectedYear = 'all';
        }

        $bookingScope = BookingOrder::query()
            ->when($selectedYear !== 'all', fn ($q) => $q->whereYear('checkIn', (int) $selectedYear));

        $totalBookings = (clone $bookingScope)->count();
        $confirmedBookings = (clone $bookingScope)->where('booking_status', 1)->count();
        $pendingBookings = (clone $bookingScope)->where('booking_status', 0)->count();
        $cancelledBookings = (clone $bookingScope)->where('booking_status', 2)->count();
        $totalRevenue = (int) (clone $bookingScope)->where('booking_status', 1)->sum('totalAmount');

        $stats = [
            'total_bookings' => $totalBookings,
            'confirmed_bookings' => $confirmedBookings,
            'pending_bookings' => $pendingBookings,
            'cancelled_bookings' => $cancelledBookings,
            'confirmation_rate' => $totalBookings > 0 ? round(($confirmedBookings / $totalBookings) * 100, 1) : 0,
            'total_revenue' => $totalRevenue,
            'avg_booking_value' => $confirmedBookings > 0 ? (int) round($totalRevenue / $confirmedBookings) : 0,
            'today_checkins' => BookingOrder::where('booking_status', '!=', 2)->whereDate('checkIn', today())->count(),
            'today_checkouts' => BookingOrder::where('booking_status', '!=', 2)->whereDate('checkOut', today())->count(),
            'total_rooms' => RoomCategory::count(),
            'total_inventory_rooms' => (int) RoomCategory::sum('total_room'),
            'pending_reviews' => Review::where('status', 0)->count(),
            'approved_reviews' => Review::where('status', 1)->count(),
            'total_gallery' => VillaGallery::count(),
            'total_users' => UserRegistration::count(),
        ];

        $rooms = RoomCategory::with(['prices' => fn ($q) => $q->orderByDesc('Id')])->orderBy('Id')->get();
        $roomMap = $rooms->pluck('room_name', 'Id')->toArray();

        $recentBookings = BookingOrder::orderByDesc('orderId')->limit(10)->get();
        $recentReviews = Review::orderByDesc('id')->limit(5)->get();

        // Top room categories by booking count (merge roomId + roomtype aliases into clean category totals)
        $rawRoomRows = (clone $bookingScope)->selectRaw('roomId, roomtype, COUNT(*) as bookings_count, SUM(CASE WHEN booking_status = 1 THEN totalAmount ELSE 0 END) as revenue')
            ->groupBy('roomId', 'roomtype')
            ->get();

        $mergedRooms = [];
        foreach ($rawRoomRows as $row) {
            $label = null;
            if (is_numeric($row->roomId) && isset($roomMap[(int) $row->roomId])) {
                $label = $roomMap[(int) $row->roomId];
            } elseif (!empty(trim((string) $row->roomId))) {
                $label = trim((string) $row->roomId);
            } elseif (is_numeric($row->roomtype) && isset($roomMap[(int) $row->roomtype])) {
                $label = $roomMap[(int) $row->roomtype];
            } elseif (!empty(trim((string) $row->roomtype))) {
                $label = trim((string) $row->roomtype);
            } else {
                $label = 'Other / Unspecified';
            }

            if (!isset($mergedRooms[$label])) {
                $mergedRooms[$label] = [
                    'name' => $label,
                    'bookings' => 0,
                    'revenue' => 0,
                ];
            }
            $mergedRooms[$label]['bookings'] += (int) $row->bookings_count;
            $mergedRooms[$label]['revenue'] += (int) $row->revenue;
        }

        $roomBreakdown = collect($mergedRooms)
            ->sortByDesc('bookings')
            ->take(5)
            ->values();

        $currentYear = (int) date('Y');
        $yearlyTrend = BookingOrder::selectRaw('YEAR(checkIn) as yr, COUNT(*) as bookings, SUM(CASE WHEN booking_status = 1 THEN 1 ELSE 0 END) as confirmed_bookings, SUM(CASE WHEN booking_status = 1 THEN totalAmount ELSE 0 END) as revenue')
            ->whereNotNull('checkIn')
            ->whereRaw('YEAR(checkIn) BETWEEN 2015 AND ?', [$currentYear])
            ->groupBy('yr')
            ->orderBy('yr')
            ->get();

        $availableYears = $yearlyTrend->pluck('yr')->sortDesc()->values();

        return view('admin.dashboard', compact(
            'stats',
            'rooms',
            'roomMap',
            'recentBookings',
            'recentReviews',
            'roomBreakdown',
            'yearlyTrend',
            'availableYears',
            'selectedYear'
        ));
    }

    // --- Bookings & Offline Booking ---
    public function bookings(Request $request)
    {
        $search = $request->input('q');
        $status = $request->input('status');
        $roomFilter = $request->input('room');

        $rooms = RoomCategory::with(['prices' => fn ($q) => $q->orderByDesc('Id')])->orderBy('Id')->get();
        $roomMap = $rooms->pluck('room_name', 'Id')->toArray();
        $roomIdByName = $rooms->pluck('Id', 'room_name')->toArray();

        $bookings = BookingOrder::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('custFirstName', 'like', "%{$search}%")
                        ->orWhere('custLastName', 'like', "%{$search}%")
                        ->orWhere('custEmail', 'like', "%{$search}%")
                        ->orWhere('CustMobileNo', 'like', "%{$search}%")
                        ->orWhere('tracking_id', 'like', "%{$search}%")
                        ->orWhere('orderId', $search);
                });
            })
            ->when($status !== null && $status !== '', fn ($q) => $q->where('booking_status', (int) $status))
            ->when($roomFilter, function ($q) use ($roomFilter, $roomIdByName) {
                $matchedId = $roomIdByName[$roomFilter] ?? null;
                $q->where(function ($sub) use ($roomFilter, $matchedId) {
                    $sub->where('roomId', $roomFilter)
                        ->orWhere('roomtype', $roomFilter);
                    if ($matchedId !== null) {
                        $sub->orWhere('roomId', (string) $matchedId)
                            ->orWhere('roomtype', (string) $matchedId);
                    }
                });
            })
            ->orderByDesc('orderId')
            ->paginate(20)
            ->withQueryString();

        $bookingSummary = [
            'all' => BookingOrder::count(),
            'confirmed' => BookingOrder::where('booking_status', 1)->count(),
            'pending' => BookingOrder::where('booking_status', 0)->count(),
            'cancelled' => BookingOrder::where('booking_status', 2)->count(),
            'revenue' => (int) BookingOrder::where('booking_status', 1)->sum('totalAmount'),
        ];

        return view('admin.bookings', compact('bookings', 'rooms', 'roomMap', 'search', 'status', 'roomFilter', 'bookingSummary'));
    }

    public function storeOfflineBooking(Request $request)
    {
        $data = $request->validate([
            'roomId' => 'required|integer|exists:room_category,Id',
            'custFirstName' => 'required|string|max:60',
            'custLastName' => 'required|string|max:60',
            'CustMobileNo' => 'required|numeric',
            'custEmail' => 'required|email|max:50',
            'checkIn' => 'required|date',
            'checkOut' => 'required|date|after:checkIn',
            'totalRoom' => 'required|integer|min:1',
            'totalAdult' => 'required|integer|min:1',
            'totalAmount' => 'required|integer|min:0',
            'payment_mode' => 'required|string|max:50',
            'payment_status' => 'nullable|string|max:60',
            'bank_ref_no' => 'nullable|string|max:120',
            'bank_name' => 'nullable|string|max:120',
        ]);

        $room = RoomCategory::findOrFail($data['roomId']);
        $paymentStatus = $data['payment_status'] ?: 'Confirmed (Offline)';
        $isPending = stripos($paymentStatus, 'Pending') !== false;

        BookingOrder::create([
            'custFirstName' => $data['custFirstName'],
            'custLastName' => $data['custLastName'],
            'CustMobileNo' => $data['CustMobileNo'],
            'alternate' => 0,
            'custEmail' => $data['custEmail'],
            'zipCode' => '',
            'city' => '',
            'state' => '',
            'custAddress' => 'Offline Booking',
            'country' => 'India',
            'roomId' => (string) $room->Id,
            'roomtype' => substr($room->room_type ?: $room->room_name, 0, 20),
            'price' => $data['totalAmount'],
            'totalRoom' => $data['totalRoom'],
            'totalAdult' => $data['totalAdult'],
            'totalKids' => 0,
            'discount' => 0,
            'taxFee' => 0,
            'swachhBharat' => 0,
            'totalAmount' => $data['totalAmount'],
            'tracking_id' => 'OFF-' . strtoupper(substr(uniqid(), -7)),
            'bank_ref_no' => trim((string) ($data['bank_ref_no'] ?? '')),
            'payment_mode' => $data['payment_mode'],
            'bank_name' => trim((string) ($data['bank_name'] ?? '')),
            'inclusions' => substr((string) ($room->inclusions ?? ''), 0, 80),
            'checkIn' => Carbon::parse($data['checkIn'])->format('Y-m-d 14:00:00'),
            'checkOut' => Carbon::parse($data['checkOut'])->format('Y-m-d 11:00:00'),
            'booking_time' => now()->format('Y-m-d H:i:s'),
            'payment_status' => $paymentStatus,
            'booking_status' => $isPending ? 0 : 1,
        ]);

        return back()->with('success', 'Offline booking created successfully.');
    }

    public function updateBookingStatus(Request $request, int $id)
    {
        $booking = BookingOrder::findOrFail($id);
        $booking->booking_status = (int) $request->input('booking_status', 1);
        $booking->payment_status = $request->input('payment_status', $booking->payment_status);
        $booking->save();

        return back()->with('success', "Booking #{$id} status updated.");
    }

    public function deleteBooking(int $id)
    {
        BookingOrder::where('orderId', $id)->delete();
        return back()->with('success', "Booking #{$id} deleted.");
    }

    // --- Rooms & Pricing ---
    public function rooms()
    {
        $rooms = RoomCategory::with(['prices' => fn ($q) => $q->orderByDesc('Id')])->get();
        $tax = TaxCess::first();
        return view('admin.rooms', compact('rooms', 'tax'));
    }

    public function storeRoom(Request $request)
    {
        $data = $request->validate([
            'room_name' => 'required|string|max:100',
            'room_type' => 'nullable|string|max:20',
            'total_room' => 'required|integer|min:1',
            'max_guest' => 'required|integer|min:1',
            'room_desc' => 'nullable|string',
            'inclusions' => 'nullable|string',
            'rackRate' => 'required|integer|min:0',
            'offerRate' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
        ]);

        $imageName = '';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('hotel-img'), $imageName);
        }

        $room = RoomCategory::create([
            'countryId' => 1,
            'stateId' => 1,
            'cityId' => 1,
            'hotelId' => 1,
            'room_name' => $data['room_name'],
            'room_type' => $data['room_type'] ?? 'Deluxe',
            'total_room' => $data['total_room'],
            'max_guest' => $data['max_guest'],
            'room_desc' => $data['room_desc'] ?? '',
            'inclusions' => $data['inclusions'] ?? '',
            'AddOn' => '',
            'policy' => '',
            'amenities' => '',
            'imageName' => $imageName,
        ]);

        HotelPrice::create([
            'countryId' => 1,
            'stateId' => 1,
            'cityId' => 1,
            'hotelId' => 1,
            'roomId' => $room->Id,
            'currency' => 'INR',
            'rackRate' => $data['rackRate'],
            'offerRate' => $data['offerRate'],
            'extraAdult' => 500,
            'extraChild' => 300,
            'childAge' => 5,
            'fromDate' => date('Y-m-d'),
            'endDate' => date('Y-m-d', strtotime('+1 year')),
            'createDate' => now(),
            'updateDate' => now(),
            'userID' => session('admin_user_id', 101),
            'updateUserID' => session('admin_user_id', 101),
        ]);

        return back()->with('success', 'Room category and pricing added.');
    }

    public function updateRoomPrice(Request $request, int $id)
    {
        $room = RoomCategory::findOrFail($id);
        $room->update([
            'room_name' => $request->input('room_name', $room->room_name),
            'total_room' => (int) $request->input('total_room', $room->total_room),
            'max_guest' => (int) $request->input('max_guest', $room->max_guest),
            'room_desc' => $request->input('room_desc', $room->room_desc),
            'inclusions' => $request->input('inclusions', $room->inclusions),
        ]);

        $price = HotelPrice::where('roomId', $id)->orderByDesc('Id')->first();
        if ($price) {
            $price->update([
                'rackRate' => (int) $request->input('rackRate', $price->rackRate),
                'offerRate' => (int) $request->input('offerRate', $price->offerRate),
                'updateDate' => now(),
            ]);
        } else {
            HotelPrice::create([
                'countryId' => 1, 'stateId' => 1, 'cityId' => 1, 'hotelId' => 1,
                'roomId' => $id, 'currency' => 'INR',
                'rackRate' => (int) $request->input('rackRate', 4000),
                'offerRate' => (int) $request->input('offerRate', 3500),
                'extraAdult' => 500, 'extraChild' => 300, 'childAge' => 5,
                'fromDate' => date('Y-m-d'), 'endDate' => date('Y-m-d', strtotime('+1 year')),
                'createDate' => now(), 'updateDate' => now(),
                'userID' => session('admin_user_id', 101), 'updateUserID' => session('admin_user_id', 101),
            ]);
        }

        return back()->with('success', 'Room & pricing updated.');
    }

    public function deleteRoom(int $id)
    {
        RoomCategory::where('Id', $id)->delete();
        HotelPrice::where('roomId', $id)->delete();
        return back()->with('success', 'Room category deleted.');
    }

    public function updateTax(Request $request)
    {
        $tax = TaxCess::first();
        if ($tax) {
            $tax->update([
                'taxFee' => (float) $request->input('taxFee', 12),
                'swachhBharat' => (float) $request->input('swachhBharat', 0),
            ]);
        }
        return back()->with('success', 'Tax configuration updated.');
    }

    // --- Home Page Sliders & Gallery & Services ---
    public function homeManager()
    {
        $sliders = HomeSlider::orderBy('Id')->get();
        $attraction = HomeAttraction::first();
        return view('admin.home-manager', compact('sliders', 'attraction'));
    }

    public function storeSlider(Request $request)
    {
        $data = $request->validate([
            'title1' => 'required|string|max:250',
            'discountmsg' => 'nullable|string|max:250',
            'title2' => 'nullable|string|max:250',
            'linkName' => 'nullable|string|max:250',
            'image' => 'required|image|max:6144',
        ]);

        $file = $request->file('image');
        $imageName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('home-img'), $imageName);

        HomeSlider::create([
            'imageName' => $imageName,
            'title1' => $data['title1'],
            'title2' => $data['title2'] ?? '',
            'linkName' => $data['linkName'] ?? '',
            'discountmsg' => $data['discountmsg'] ?? '',
            'design' => '3',
        ]);

        return back()->with('success', 'Slider added.');
    }

    public function updateSlider(Request $request, int $id)
    {
        $slider = HomeSlider::where('Id', $id)->firstOrFail();

        $data = $request->validate([
            'title1' => 'required|string|max:250',
            'discountmsg' => 'nullable|string|max:250',
            'title2' => 'nullable|string|max:250',
            'linkName' => 'nullable|string|max:250',
            'image' => 'nullable|image|max:6144',
        ]);

        $updateData = [
            'title1' => $data['title1'],
            'discountmsg' => $data['discountmsg'] ?? '',
            'title2' => $data['title2'] ?? '',
            'linkName' => $data['linkName'] ?? '',
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('home-img'), $imageName);
            $updateData['imageName'] = $imageName;
        }

        HomeSlider::where('Id', $id)->update($updateData);

        return back()->with('success', 'Slider updated successfully.');
    }

    public function deleteSlider(int $id)
    {
        HomeSlider::where('Id', $id)->delete();
        return back()->with('success', 'Slider removed.');
    }

    public function gallery(Request $request)
    {
        $status = $request->input('status');
        $search = trim((string) $request->input('q', ''));

        $gallery = VillaGallery::query()
            ->when($status !== null && $status !== '', fn ($q) => $q->where('status', (int) $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('altText', 'like', "%{$search}%")
                        ->orWhere('imageName', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('ID')
            ->paginate(12)
            ->withQueryString();

        $gallerySummary = [
            'all' => VillaGallery::count(),
            'active' => VillaGallery::where('status', 1)->count(),
            'hidden' => VillaGallery::where('status', 0)->count(),
        ];

        return view('admin.gallery', compact('gallery', 'gallerySummary', 'status', 'search'));
    }

    public function storeGallery(Request $request)
    {
        $data = $request->validate([
            'altText' => 'nullable|string|max:50',
            'image' => 'required|image|max:4096',
        ]);

        $file = $request->file('image');
        $imageName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('hotel-img'), $imageName);

        VillaGallery::create([
            'imageName' => $imageName,
            'altText' => $data['altText'] ?? 'Villa Paradiso',
            'imageType' => 1,
            'status' => 1,
            'userId' => (string) session('admin_user_id', 101),
            'createTime' => now(),
            'updateDate' => now(),
            'updateBy' => (int) session('admin_user_id', 101),
        ]);

        return back()->with('success', 'Gallery image uploaded.');
    }

    public function toggleGallery(int $id)
    {
        $item = VillaGallery::findOrFail($id);
        $item->status = $item->status ? 0 : 1;
        $item->save();
        return back()->with('success', 'Gallery item status updated.');
    }

    public function updateGallery(Request $request, int $id)
    {
        $item = VillaGallery::findOrFail($id);

        $data = $request->validate([
            'altText' => 'nullable|string|max:50',
            'status' => 'nullable|in:0,1',
            'image' => 'nullable|image|max:6144',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('hotel-img'), $imageName);
            $item->imageName = $imageName;
        }

        $item->altText = $data['altText'] ?? $item->altText;
        if (isset($data['status'])) {
            $item->status = (int) $data['status'];
        }
        $item->updateDate = now();
        $item->updateBy = (int) session('admin_user_id', 101);
        $item->save();

        return back()->with('success', 'Gallery photo updated successfully.');
    }

    public function deleteGallery(int $id)
    {
        VillaGallery::where('ID', $id)->delete();
        return back()->with('success', 'Gallery image deleted.');
    }

    // --- Ads & Promo Banners ---
    public function ads()
    {
        $ads = PromoAd::orderByDesc('id')->get();
        return view('admin.ads', compact('ads'));
    }

    public function storeAd(Request $request)
    {
        $data = $request->validate([
            'badge' => 'nullable|string|max:120',
            'title' => 'nullable|string|max:200',
            'subtitle' => 'nullable|string|max:350',
            'cta_text' => 'nullable|string|max:60',
            'cta_url' => 'required|string|max:255',
            'image' => 'required|image|max:6144',
            'mobile_image' => 'nullable|image|max:6144',
        ]);

        $dest = public_path('images/ads');
        if (!is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $file = $request->file('image');
        $imageName = time() . '_desktop_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move($dest, $imageName);

        $mobileImageName = null;
        if ($request->hasFile('mobile_image')) {
            $mFile = $request->file('mobile_image');
            $mobileImageName = time() . '_mobile_' . preg_replace('/\s+/', '_', $mFile->getClientOriginalName());
            $mFile->move($dest, $mobileImageName);
        }

        PromoAd::create([
            'badge' => $data['badge'] ?? 'DISPLAY AD',
            'title' => $data['title'] ?: 'Villa Paradiso Special Offer',
            'subtitle' => $data['subtitle'] ?? null,
            'cta_text' => $data['cta_text'] ?? 'Explore',
            'cta_url' => $data['cta_url'],
            'image' => $imageName,
            'mobile_image' => $mobileImageName,
            'is_active' => true,
        ]);

        return back()->with('success', 'Ads banner published.');
    }

    public function updateAd(Request $request, int $id)
    {
        $ad = PromoAd::findOrFail($id);

        $data = $request->validate([
            'badge' => 'nullable|string|max:120',
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:350',
            'cta_text' => 'nullable|string|max:60',
            'cta_url' => 'required|string|max:255',
            'image' => 'nullable|image|max:6144',
            'mobile_image' => 'nullable|image|max:6144',
        ]);

        $dest = public_path('images/ads');
        if (!is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_desktop_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move($dest, $imageName);
            $ad->image = $imageName;
        }

        if ($request->hasFile('mobile_image')) {
            $mFile = $request->file('mobile_image');
            $mobileImageName = time() . '_mobile_' . preg_replace('/\s+/', '_', $mFile->getClientOriginalName());
            $mFile->move($dest, $mobileImageName);
            $ad->mobile_image = $mobileImageName;
        }

        $ad->badge = $data['badge'] ?? $ad->badge;
        $ad->title = $data['title'];
        $ad->subtitle = $data['subtitle'] ?? null;
        $ad->cta_text = $data['cta_text'] ?? $ad->cta_text;
        $ad->cta_url = $data['cta_url'];
        $ad->save();

        return back()->with('success', 'Ads banner updated.');
    }

    public function toggleAd(int $id)
    {
        $ad = PromoAd::findOrFail($id);
        $ad->is_active = !$ad->is_active;
        $ad->save();
        return back()->with('success', 'Ads banner status updated.');
    }

    public function deleteAd(int $id)
    {
        PromoAd::where('id', $id)->delete();
        return back()->with('success', 'Ads banner deleted.');
    }

    // --- Services ---
    public function services()
    {
        $services = ServiceMaster::orderByDesc('ID')->get();
        $serviceSummary = [
            'all' => $services->count(),
            'active' => $services->where('status', 1)->count(),
            'inactive' => $services->where('status', 0)->count(),
        ];
        return view('admin.services', compact('services', 'serviceSummary'));
    }

    public function storeService(Request $request)
    {
        $request->validate(['service_name' => 'required|string|max:50']);
        ServiceMaster::create([
            'service_name' => $request->input('service_name'),
            'other_name1' => '', 'other_name2' => '', 'other_name3' => '', 'other_name4' => '',
            'cssName' => '',
            'status' => 1,
        ]);
        return back()->with('success', 'Service added.');
    }

    public function updateService(Request $request, int $id)
    {
        $svc = ServiceMaster::findOrFail($id);
        $data = $request->validate([
            'service_name' => 'required|string|max:50',
            'status' => 'nullable|in:0,1',
        ]);
        $svc->service_name = $data['service_name'];
        if (isset($data['status'])) {
            $svc->status = (int) $data['status'];
        }
        $svc->save();
        return back()->with('success', 'Amenity updated.');
    }

    public function toggleService(int $id)
    {
        $svc = ServiceMaster::findOrFail($id);
        $svc->status = $svc->status ? 0 : 1;
        $svc->save();
        return back()->with('success', 'Service status updated.');
    }

    public function deleteService(int $id)
    {
        ServiceMaster::where('ID', $id)->delete();
        return back()->with('success', 'Service deleted.');
    }

    // --- Reviews ---
    public function reviews(Request $request)
    {
        $status = $request->input('status');
        $search = trim((string) $request->input('q', ''));

        $reviews = Review::query()
            ->when($status !== null && $status !== '', fn ($q) => $q->where('status', (int) $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('reviews', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $reviewSummary = [
            'all' => Review::count(),
            'approved' => Review::where('status', 1)->count(),
            'pending' => Review::where('status', 0)->count(),
        ];

        return view('admin.reviews', compact('reviews', 'reviewSummary', 'status', 'search'));
    }

    public function toggleReview(int $id)
    {
        $rev = Review::findOrFail($id);
        $rev->status = $rev->status ? 0 : 1;
        $rev->save();
        return back()->with('success', 'Review visibility updated.');
    }

    public function deleteReview(int $id)
    {
        Review::where('id', $id)->delete();
        return back()->with('success', 'Review deleted.');
    }

    // --- CMS & Hotel Info ---
    public function cmsPages()
    {
        $pages = ContactInfo::all();
        $hotel = HotelMaster::first();
        return view('admin.cms', compact('pages', 'hotel'));
    }

    public function updateCmsPage(Request $request, int $id)
    {
        $page = ContactInfo::findOrFail($id);
        $page->update([
            'pageTitle' => $request->input('pageTitle', $page->pageTitle),
            'description' => $request->input('description', $page->description),
            'lastUpdate' => now(),
        ]);
        return back()->with('success', 'Page content updated.');
    }

    public function updateHotel(Request $request)
    {
        $request->validate([
            'hotelName' => 'required|string|max:120',
            'address' => 'nullable|string|max:500',
            'zipCode' => 'nullable|string|max:20',
            'checkIn' => 'nullable|string|max:40',
            'checkOut' => 'nullable|string|max:40',
            'contact_phone' => 'nullable|string|max:60',
            'contact_email' => 'nullable|email|max:120',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'tripadvisor_url' => 'nullable|url|max:350',
            'logo' => 'nullable|image|max:4096',
            'favicon' => 'nullable|mimes:png,jpg,jpeg,webp,ico,svg|max:2048',
        ]);

        $hotel = HotelMaster::first();
        if ($hotel) {
            $updateData = [
                'hotelName' => $request->input('hotelName', $hotel->hotelName),
                'address' => $request->input('address', $hotel->address),
                'zipCode' => $request->input('zipCode', $hotel->zipCode),
                'checkIn' => $request->input('checkIn', $hotel->checkIn),
                'checkOut' => $request->input('checkOut', $hotel->checkOut),
                'contact_phone' => trim((string) $request->input('contact_phone', $hotel->contact_phone)),
                'contact_email' => trim((string) $request->input('contact_email', $hotel->contact_email)),
                'facebook_url' => trim((string) $request->input('facebook_url', '')),
                'instagram_url' => trim((string) $request->input('instagram_url', '')),
                'twitter_url' => trim((string) $request->input('twitter_url', '')),
                'tripadvisor_url' => trim((string) $request->input('tripadvisor_url', '')),
            ];

            $brandDir = public_path('images/branding');
            if (!is_dir($brandDir)) {
                mkdir($brandDir, 0755, true);
            }

            if ($request->hasFile('logo')) {
                $logoFile = $request->file('logo');
                $logoName = 'logo_' . time() . '.' . $logoFile->getClientOriginalExtension();
                $logoFile->move($brandDir, $logoName);
                $updateData['logo_path'] = 'images/branding/' . $logoName;
            }

            if ($request->hasFile('favicon')) {
                $favFile = $request->file('favicon');
                $favName = 'favicon_' . time() . '.' . $favFile->getClientOriginalExtension();
                $favFile->move($brandDir, $favName);
                $updateData['favicon_path'] = 'images/branding/' . $favName;
            }

            $hotel->update($updateData);
        }
        return back()->with('success', 'Hotel branding, contact & social settings updated.');
    }

    // --- Admin Users & Guests ---
    public function users()
    {
        $admins = AdminUser::all();
        $guests = UserRegistration::orderByDesc('uid')->paginate(15);
        return view('admin.users', compact('admins', 'guests'));
    }

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'loginName' => 'required|string|max:50|unique:usertbl,loginName',
            'userName' => 'required|string|max:60',
            'email' => 'required|email|max:60',
            'password' => 'required|string|min:5',
        ]);

        AdminUser::create([
            'loginName' => $data['loginName'],
            'password' => md5($data['password']),
            'permission' => '',
            'status' => 'permitted',
            'dateCreated' => date('Y-m-d'),
            'userTitle' => 'Mr.',
            'userName' => $data['userName'],
            'email' => $data['email'],
            'mobile' => '',
            'image' => '',
        ]);

        return back()->with('success', 'Admin user created.');
    }

    public function toggleAdmin(int $id)
    {
        $admin = AdminUser::findOrFail($id);
        $admin->status = $admin->status === 'permitted' ? 'blocked' : 'permitted';
        $admin->save();
        return back()->with('success', 'Admin status updated.');
    }

    public function resetAdminPassword(Request $request, int $id)
    {
        $request->validate(['password' => 'required|string|min:4']);
        $admin = AdminUser::findOrFail($id);
        $admin->password = md5($request->input('password'));
        $admin->save();
        return back()->with('success', "Password updated for {$admin->loginName}.");
    }

    // --- Dynamic SEO, Sitemap & Robots.txt Manager ---
    public function seo()
    {
        $defaults = [
            'home' => ['title' => 'Villa Paradiso | Boutique Mountain Resort in McLeod Ganj', 'priority' => '1.0', 'freq' => 'daily'],
            'rooms' => ['title' => 'Rooms & Suites | Villa Paradiso McLeod Ganj', 'priority' => '0.9', 'freq' => 'weekly'],
            'about' => ['title' => 'About Us | Villa Paradiso Dharamshala', 'priority' => '0.8', 'freq' => 'monthly'],
            'cafe' => ['title' => 'Cafe Paradiso | Multi-Cuisine Dining in McLeod Ganj', 'priority' => '0.8', 'freq' => 'weekly'],
            'places' => ['title' => 'Places to Visit | Around Villa Paradiso McLeod Ganj', 'priority' => '0.8', 'freq' => 'monthly'],
            'gallery' => ['title' => 'Gallery | Moments at Villa Paradiso', 'priority' => '0.7', 'freq' => 'monthly'],
            'contact' => ['title' => 'Contact Us | Villa Paradiso McLeod Ganj', 'priority' => '0.8', 'freq' => 'monthly'],
            'privacy-policy' => ['title' => 'Privacy Policy | Villa Paradiso McLeod Ganj', 'priority' => '0.5', 'freq' => 'yearly'],
            'terms-and-conditions' => ['title' => 'Terms & Conditions | Villa Paradiso McLeod Ganj', 'priority' => '0.5', 'freq' => 'yearly'],
            'refund-cancellation-policy' => ['title' => 'Refund & Cancellation Policy | Villa Paradiso McLeod Ganj', 'priority' => '0.6', 'freq' => 'monthly'],
            'booking-delivery-policy' => ['title' => 'Booking & Service Delivery Policy | Villa Paradiso McLeod Ganj', 'priority' => '0.5', 'freq' => 'yearly'],
            'disclaimer' => ['title' => 'Disclaimer | Villa Paradiso McLeod Ganj', 'priority' => '0.4', 'freq' => 'yearly'],
        ];

        foreach ($defaults as $slug => $meta) {
            SeoSetting::firstOrCreate(
                ['page_slug' => $slug],
                [
                    'meta_title' => $meta['title'],
                    'meta_description' => 'Villa Paradiso — European-styled boutique resort in McLeod Ganj, Dharamshala overlooking the Kangra Valley and Dhauladhar range.',
                    'meta_keywords' => 'Villa Paradiso, McLeod Ganj hotel, Dharamshala resort, Kangra Valley',
                    'robots_directive' => 'index, follow',
                    'sitemap_priority' => $meta['priority'],
                    'sitemap_changefreq' => $meta['freq'],
                    'include_in_sitemap' => 1,
                ]
            );
        }

        $roomUrlMap = [];
        foreach (\App\Models\RoomCategory::all() as $room) {
            $rSlug = 'room-' . $room->Id;
            $roomUrlMap[$rSlug] = route('rooms.show', ['slug' => $room->slug]);
            SeoSetting::firstOrCreate(
                ['page_slug' => $rSlug],
                [
                    'meta_title' => $room->room_name . ' | Villa Paradiso McLeod Ganj',
                    'meta_description' => strip_tags(\Illuminate\Support\Str::limit($room->room_desc ?: 'Book ' . $room->room_name . ' at Villa Paradiso, McLeod Ganj.', 155)),
                    'meta_keywords' => $room->room_name . ', Villa Paradiso, McLeod Ganj rooms',
                    'og_image' => $room->imageName ? asset('hotel-img/' . $room->imageName) : null,
                    'robots_directive' => 'index, follow',
                    'sitemap_priority' => '0.9',
                    'sitemap_changefreq' => 'weekly',
                    'include_in_sitemap' => 1,
                ]
            );
        }

        $seoPages = SeoSetting::where('page_slug', '!=', 'robots')->orderBy('id')->get();
        $robots = SeoSetting::where('page_slug', 'robots')->first();
        return view('admin.seo', compact('seoPages', 'robots', 'roomUrlMap'));
    }

    public function updateSeoPage(Request $request, int $id)
    {
        $seo = SeoSetting::findOrFail($id);
        $seo->update([
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords' => $request->input('meta_keywords'),
            'canonical_url' => $request->input('canonical_url') ?: null,
            'og_image' => $request->input('og_image') ?: null,
            'robots_directive' => $request->input('robots_directive', 'index, follow'),
            'sitemap_priority' => $request->input('sitemap_priority', '0.8'),
            'sitemap_changefreq' => $request->input('sitemap_changefreq', 'weekly'),
            'include_in_sitemap' => $request->has('include_in_sitemap') ? 1 : 0,
        ]);
        return back()->with('success', "SEO settings updated for '{$seo->page_slug}'.");
    }

    public function updateRobots(Request $request)
    {
        SeoSetting::updateOrCreate(
            ['page_slug' => 'robots'],
            [
                'meta_title' => 'Robots.txt Configuration',
                'robots_txt' => $request->input('robots_txt', ''),
                'include_in_sitemap' => 0,
            ]
        );
        return back()->with('success', 'Dynamic robots.txt updated.');
    }

    // --- Admin Profile ---
    public function profile()
    {
        $admin = AdminUser::findOrFail(session('admin_user_id'));
        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = AdminUser::findOrFail(session('admin_user_id'));
        $data = $request->validate([
            'userTitle' => 'nullable|string|max:6',
            'userName' => 'required|string|max:60',
            'email' => 'nullable|email|max:60',
            'mobile' => 'nullable|string|max:50',
        ]);

        $admin->update([
            'userTitle' => $data['userTitle'] ?? '',
            'userName' => $data['userName'],
            'email' => $data['email'] ?? '',
            'mobile' => $data['mobile'] ?? '',
        ]);

        session([
            'admin_name' => trim(($admin->userTitle ?? '') . ' ' . ($admin->userName ?: $admin->loginName)),
        ]);

        return back()->with('success', 'Profile details updated successfully.');
    }

    public function updateProfilePassword(Request $request)
    {
        $admin = AdminUser::findOrFail(session('admin_user_id'));
        $data = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:4|confirmed',
        ]);

        if (md5($data['current_password']) !== $admin->password) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $admin->password = md5($data['new_password']);
        $admin->save();

        return back()->with('success', 'Password changed successfully.');
    }
}
