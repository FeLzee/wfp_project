<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('home');
// });
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    if (Auth::user()->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::user()->role == 'doctor') {
        return redirect()->route('doctor.dashboard');
    }
    return redirect()->route('member.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('articles', ArticleController::class);
    Route::resource('bookings', BookingController::class)->except(['create', 'store']);
    Route::resource('consultations', ConsultationController::class);
    Route::post('/consultations/{consultation}/messages', [ConsultationController::class, 'sendMessage'])
        ->name('consultations.messages.store');
    Route::patch('/consultations/{consultation}/close', [ConsultationController::class, 'close'])
        ->name('consultations.close');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->middleware('auth')
        ->name('admin.dashboard');

    Route::get('/doctor/dashboard', [DashboardController::class,'doctor'])->middleware('auth')
        ->name('doctor.dashboard');
    Route::get('/doctor/profile', function(){
        if (auth()->user()->role !== 'doctor') {
            abort(403, 'Forbidden Access');
        }

        if (!auth()->user()->doctor) {
            abort(403, 'Forbidden Access');
        }

        return redirect()->route('doctors.show',auth()->user()->doctor->id);
    })->middleware('auth')
        ->name('doctor.profile');
    Route::get('/doctor/consultation-history', [ConsultationController::class, 'doctorHistory'])->middleware('auth')
        ->name('doctor.consultations.history');

    Route::get('/member/dashboard', [DashboardController::class, 'member'])->middleware('auth')
        ->name('member.dashboard');
    Route::get('/member/doctors', [DoctorController::class, 'memberIndex'])->middleware('auth')
        ->name('member.doctors');
    Route::get('/member/doctors/{doctor}', [DoctorController::class, 'memberShow'])->middleware('auth')
        ->name('member.doctors.show');
    Route::get('/member/bookings/createBooking/{doctor}', [BookingController::class, 'memberCreate'])->middleware('auth')
        ->name('member.bookings.create');
    Route::post('/member/bookings', [BookingController::class,'memberStore'])->middleware('auth')
        ->name('member.bookings.store');
    Route::get('/member/bookings',[BookingController::class,'myBookings'])->middleware('auth')
        ->name('member.bookings');
    Route::post('/member/bookings/{booking}/consultation', [ConsultationController::class, 'startFromBooking'])->middleware('auth')
        ->name('member.consultations.start');
    Route::get('/member/consultations/{consultation}', [ConsultationController::class, 'memberShow'])->middleware('auth')
        ->name('member.consultations.show');
    Route::get('/member/consultation-history', [ConsultationController::class, 'memberHistory'])->middleware('auth')
        ->name('member.consultations.history');
    Route::get('/member/articles', [ArticleController::class,'memberIndex'])->middleware('auth')
        ->name('member.articles');
    Route::get('/member/articles/{article}', [ArticleController::class,'memberShow'])->middleware('auth')
        ->name('member.articles.show');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
