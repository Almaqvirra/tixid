<?php

use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'home' ])->name ('home');

Route::get('/schedules/detail/{movie_id}', [MovieController::class, 'movieSchedule'])->name('schedules.detail');
    
Route::middleware('isUser')->group(function() {
    Route::get('/schedules/{scheduleId}/hours/{hourId}', [ScheduleController::class, 'showSeats'])->name('schedules.show-seats');

    Route::prefix('/tickets')->name('tickets.')->group(function() {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticketId}/order', [TicketController::class, 'orderPage'])->name('order');
        Route::post('/qrcode', [TicketController::class, 'createQrcode'])->name('qrcode');
        Route::get('/{ticketId}/payment', [TicketController::class, 'paymentPage'])->name('payment');
        Route::patch('/{ticketId}/payment/status', [TicketController::class, 'updateStatusPayment'])->name('payment.status');
        Route::get('/{ticketId}/payment/proof', [TicketController::class, 'proofPayment'])->name('payment.proof');
        Route::get('/{ticketId}/pdf', [TicketController::class, 'exportPdf'])->name('export_pdf');

    });
});
// menu "bioskop" pada navbar user
Route::get('/cinemas/list', [CinemaController::class, 'cinemaList'])->name('cinemas.list');
Route::get('/cinemas/{cinemas_id}/schedules',[CinemaController::class, 'cinemaSchedules'])->name('cinema.schedules');



//httpmethod
// 1. get :  menampilkan halaman
// 2. post : menampilkan data baru
// 3. patch/put : mengubah data
// 4. delete : menghapus data



Route::get('/logout', [UserController::class, 'logout'])->name('logout');


//halaman khusus admin
// middleware(); memanggil middleware yang akan digunakan
// group(): mengelompojan route agar mengikuti sifat (sblmnya=middleware)
//prefix awalan path. agar /admin ditulis 1 kali tapi digunakan berkali kali

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    //admin dashboard disimpan di group middleware agar dapat menggunakan middleware tsb
    Route::get('tickets/chart', [TicketController::class, 'dataChart'])->name('tickets.chart');
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dasboard');

    // data film
    Route::prefix('/cinemas')->name('cinemas.')->group(function () {
        //ambil banyak data : index
        Route::get('/', [CinemaController::class, 'index'])->name('index');
        //resource create untuk nambahin
        Route::get('/create', [CinemaController::class, 'create'])->name('create');
        //resource store
        Route::post('/store', [CinemaController::class, 'store'])->name('store');
        //id -> parameter placeholder mengirim data ke controller digunakan ketika akan mengambil data spesifik
        Route::get('edit/{id}', [CinemaController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CinemaController::class, 'destroy'])->name('delete');
         Route::get('trash', [CinemaController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        Route::delete('/delete-permenent/{id}', [CinemaController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [CinemaController::class, 'export'])->name('export');
        Route::get('/datatables', [CinemaController::class, 'datatables'])->name('datatables');
        
    
    });

    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
         Route::get('trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permenent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');

    });

    Route::prefix('/movies')->name('movies.')->group(function() {
    Route::get('/chart', [MovieController::class, 'dataChart'])->name('chart');
    Route::get('/', [MovieController::class, 'index'])->name('index');
    Route::get('/create', [MovieController::class, 'create'])->name('create');
    Route::post('/store', [MovieController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [MovieController::class, 'destroy'])->name('delete');
    Route::patch('/nonaktif/{id}', [MovieController::class, 'nonaktif'])->name('nonaktif');
    Route::get('trash', [MovieController::class, 'trash'])->name('trash');
    Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
    Route::delete('/delete-permenent/{id}', [MovieController::class, 'deletePermanent'])->name('delete_permanent');
    Route::get('/export', [MovieController::class, 'export'])->name('export');
    Route::get('/datatables', [MovieController::class, 'datatables'])->name('datatables');
    
    });

});

Route::middleware('isGuest')->group( function () {
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');

Route::post('/signup', [UserController::class, 'register'])->name('signup.register');

Route::post('/login', [UserController::class, 'loginAuth'])->name('login.Auth');
});

 Route::get('/movies/active', [MovieController::class, 'homeMovies'])->name('home.movies.all');
 Route::prefix('/staff')->name('staff.')->group(function(){
    
 Route::get('/dashboard', function(){
    return view('staff.dashboard');

    })->name('dashboard');

    //promo
Route::prefix('promos')->name('promos.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::get('/export', [PromoController::class, 'export'])->name('export');
        Route::get('/datatables', [PromoController::class, 'datatables'])->name('datatables');
    });

    // jadwal tayang
    Route::prefix('/schedules')->name('schedules.')->group(function(){
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        Route::get('trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delete-permenent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [ScheduleController::class, 'export'])->name('export');
        Route::get('/datatables', [ScheduleController::class, 'datatables'])->name('datatables');

    });

});
   