<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Auth;

// Debug route
Route::get('/events/create-test', function () {
    return view('events.create');
});

// Home page: shows event list (landing page)
Route::get('/', [EventController::class, 'index'])->name('home');
// Privacy terms 
Route::view('/privacy-policy', 'legal.privacy')->name('privacy.policy');
Route::view('/terms-of-use', 'legal.terms')->name('terms.of.use');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile (only for logged-in users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('bookings.attendeeBookings');
    Route::post('/events/{event}/waitlist', [BookingController::class, 'joinWaitlist'])->name('waitlist.join');
    Route::delete('/events/{event}/waitlist', [BookingController::class, 'leaveWaitlist'])->name('waitlist.leave');
    Route::get('/my-waitlists', [BookingController::class, 'myWaitlists'])->name('bookings.waitlists');
    // organiser: view waitlist for a specific event
    Route::get('/organiser/events/{event}/waitlist', [BookingController::class, 'organiserWaitlist'])
        ->name('organiser.waitlist');
 

});
Route::middleware(['auth'])->group(function () {
    Route::get('/organiser/dashboard', [EventController::class, 'Dashboard'])
        ->name('organiser.OrgDash');
});


// Debug route for New event creation
Route::middleware('auth')->get('/events/create', [EventController::class, 'create'])->name('events.create');

// Public event routes: Visible to all
Route::resource('events', EventController::class)->only(['index', 'show']);

// Protected event routes: only logged-in users (organisers) can create/update/delete
Route::middleware('auth')->group(function () {
    Route::resource('events', EventController::class)->except(['index', 'show', 'create']);
});

// Booking route
Route::post('/events/{event}/book', [BookingController::class, 'store'])->name('bookings.store');

// Debugging: check if user type
// Route::get('/whoami', function () {
//     if (Auth::check()) {
//         return [
//             'id' => Auth::id(),
//             'name' => Auth::user()->name,
//             'email' => Auth::user()->email,
//             'type' => Auth::user()->type,
//         ];
//     }
//     return ['status' => 'not logged in'];
// });

require __DIR__.'/auth.php';
