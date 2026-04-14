<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\ContactController;

/*

|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('welcome'); })->name('home');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*

|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->group(function() {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Event Contact CRUD
    // Pass {id} to the form to associate the contact with a specific event
    Route::get('/contacts/form/{id}', [ContactController::class, 'form'])->name('admin.contacts.form');
    Route::post('/contacts/store', [ContactController::class, 'store'])->name('contacts.store');
    
    // Explicit route for viewing a single contact if needed
    Route::get('/contacts/{id}', [ContactController::class, 'show'])->name('contacts.show');
    Route::get('/contact/edit/{contact}',[ContactController::class,'edit'])->name('contacts.edit');
    Route::put('/contact/update/{contact}',[ContactController::class,'update'])->name('contacts.update');
    Route::delete('/contact/delete/{contact}',[ContactController::class,'destroy'])->name('contacts.destroy');

    // Event CRUD 
    // This creates 'events.index', 'events.show', 'events.store', etc.
    Route::resource('events', EventController::class);

    // Guest CRUD
    Route::get('/guest/invitation/{token}',[GuestController::class,'invitationShow'])->name('invitation.show');
    Route::get('/guest/search',[GuestController::class,'searchGuest'])->name('guests.search');
    Route::resource('guests', GuestController::class);


    // Mark guest as attended via QR scan
    Route::post('guests/{guest}/attended', [GuestController::class, 'markAttended'])
        ->name('guests.attended');

    // QR Scanner Page
    Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner');

    // Generate invitation cards workflow
    Route::get('/generate-cards', [GuestController::class, 'selectEvent'])->name('generate.select');
    Route::post('/generate-cards', [GuestController::class, 'generateCards'])->name('generate.cards');
    
});
