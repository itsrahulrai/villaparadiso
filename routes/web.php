<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// Dynamic SEO Endpoints
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');

// Public Frontend
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/rooms', [FrontendController::class, 'rooms'])->name('rooms');
Route::get('/rooms/{id}/{slug?}', function (int $id) {
    $room = \App\Models\RoomCategory::findOrFail($id);
    return redirect()->route('rooms.show', ['slug' => $room->slug], 301);
})->whereNumber('id');
Route::get('/rooms/{slug}', [FrontendController::class, 'roomDetail'])->name('rooms.show');
Route::post('/rooms/book', [FrontendController::class, 'bookRoom'])->name('rooms.book');
Route::get('/booking-receipt/{orderId}', [FrontendController::class, 'bookingReceipt'])->name('booking.receipt');

Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery');
Route::get('/about-us', [FrontendController::class, 'about'])->name('about');
Route::get('/cafe-paradiso', [FrontendController::class, 'cafe'])->name('cafe');
Route::get('/places-to-visit', [FrontendController::class, 'places'])->name('places');
Route::get('/contact-us', [FrontendController::class, 'contact'])->name('contact');
Route::post('/reviews', [FrontendController::class, 'submitReview'])->name('reviews.store');

// Payment Gateway & Legal Policy Pages
Route::get('/privacy-policy', fn () => app(FrontendController::class)->policy('privacy-policy'))->name('policy.privacy');
Route::get('/terms-and-conditions', fn () => app(FrontendController::class)->policy('terms-and-conditions'))->name('policy.terms');
Route::get('/refund-cancellation-policy', fn () => app(FrontendController::class)->policy('refund-cancellation-policy'))->name('policy.refund');
Route::get('/booking-delivery-policy', fn () => app(FrontendController::class)->policy('booking-delivery-policy'))->name('policy.delivery');
Route::get('/disclaimer', fn () => app(FrontendController::class)->policy('disclaimer'))->name('policy.disclaimer');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Bookings
        Route::get('/bookings', [DashboardController::class, 'bookings'])->name('bookings');
        Route::post('/bookings/offline', [DashboardController::class, 'storeOfflineBooking'])->name('bookings.offline');
        Route::post('/bookings/{id}/status', [DashboardController::class, 'updateBookingStatus'])->name('bookings.status');
        Route::delete('/bookings/{id}', [DashboardController::class, 'deleteBooking'])->name('bookings.delete');

        // Rooms & Pricing & Tax
        Route::get('/rooms', [DashboardController::class, 'rooms'])->name('rooms');
        Route::post('/rooms', [DashboardController::class, 'storeRoom'])->name('rooms.store');
        Route::post('/rooms/{id}', [DashboardController::class, 'updateRoomPrice'])->name('rooms.update');
        Route::delete('/rooms/{id}', [DashboardController::class, 'deleteRoom'])->name('rooms.delete');
        Route::post('/tax', [DashboardController::class, 'updateTax'])->name('tax.update');

        // Home Sliders
        Route::get('/home-manager', [DashboardController::class, 'homeManager'])->name('home-manager');
        Route::post('/sliders', [DashboardController::class, 'storeSlider'])->name('sliders.store');
        Route::put('/sliders/{id}', [DashboardController::class, 'updateSlider'])->name('sliders.update');
        Route::delete('/sliders/{id}', [DashboardController::class, 'deleteSlider'])->name('sliders.delete');

        // Gallery
        Route::get('/gallery', [DashboardController::class, 'gallery'])->name('gallery');
        Route::post('/gallery', [DashboardController::class, 'storeGallery'])->name('gallery.store');
        Route::put('/gallery/{id}', [DashboardController::class, 'updateGallery'])->name('gallery.update');
        Route::post('/gallery/{id}/toggle', [DashboardController::class, 'toggleGallery'])->name('gallery.toggle');
        Route::delete('/gallery/{id}', [DashboardController::class, 'deleteGallery'])->name('gallery.delete');

        // Ads & Promo Banners
        Route::get('/ads', [DashboardController::class, 'ads'])->name('ads');
        Route::post('/ads', [DashboardController::class, 'storeAd'])->name('ads.store');
        Route::put('/ads/{id}', [DashboardController::class, 'updateAd'])->name('ads.update');
        Route::post('/ads/{id}/toggle', [DashboardController::class, 'toggleAd'])->name('ads.toggle');
        Route::delete('/ads/{id}', [DashboardController::class, 'deleteAd'])->name('ads.delete');

        // Services
        Route::get('/services', [DashboardController::class, 'services'])->name('services');
        Route::post('/services', [DashboardController::class, 'storeService'])->name('services.store');
        Route::put('/services/{id}', [DashboardController::class, 'updateService'])->name('services.update');
        Route::post('/services/{id}/toggle', [DashboardController::class, 'toggleService'])->name('services.toggle');
        Route::delete('/services/{id}', [DashboardController::class, 'deleteService'])->name('services.delete');

        // Reviews
        Route::get('/reviews', [DashboardController::class, 'reviews'])->name('reviews');
        Route::post('/reviews/{id}/toggle', [DashboardController::class, 'toggleReview'])->name('reviews.toggle');
        Route::delete('/reviews/{id}', [DashboardController::class, 'deleteReview'])->name('reviews.delete');

        // CMS & Hotel Info
        Route::get('/cms', [DashboardController::class, 'cmsPages'])->name('cms');
        Route::post('/cms/{id}', [DashboardController::class, 'updateCmsPage'])->name('cms.update');
        Route::post('/hotel', [DashboardController::class, 'updateHotel'])->name('hotel.update');

        // Profile
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/password', [DashboardController::class, 'updateProfilePassword'])->name('profile.password');

        // Users & Admins
        Route::get('/users', [DashboardController::class, 'users'])->name('users');
        Route::post('/users', [DashboardController::class, 'storeAdmin'])->name('users.store');
        Route::post('/users/{id}/toggle', [DashboardController::class, 'toggleAdmin'])->name('users.toggle');
        Route::post('/users/{id}/password', [DashboardController::class, 'resetAdminPassword'])->name('users.password');

        // Dynamic SEO, Sitemap & Robots.txt
        Route::get('/seo', [DashboardController::class, 'seo'])->name('seo');
        Route::post('/seo/robots', [DashboardController::class, 'updateRobots'])->name('seo.robots');
        Route::post('/seo/{id}', [DashboardController::class, 'updateSeoPage'])->name('seo.update');
    });
});
