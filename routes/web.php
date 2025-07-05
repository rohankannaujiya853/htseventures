<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EpinController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PinRequestController;

use App\Http\Controllers\KycController;
use App\Http\Controllers\LevelIncomeController;
use App\Http\Controllers\PaymentController;

// 🔐 Login Page Show (Default homepage bhi login page ho)
Route::get('/', [AuthController::class, 'index'])->name('login.index');
Route::get('/login', [AuthController::class, 'index']);

// 🔐 Login Form Submit
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// 📝 Registration Page Show
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.show');

// Route::get('/get-referal-name', [AuthController::class, 'getMemberName'])->name('get.referal.name');

Route::get('/get-referal-name', [AuthController::class, 'getReferalName'])->name('get.referal.name');


Route::get('/get-mamber', [AuthController::class, 'showRegisterForm'])->name('register.show');

// 📝 Registration Form Submit
Route::post('/register', [AuthController::class, 'storeRegistration'])->name('register.store');

// 🚪 Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🏠 Dashboard (after login)

Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

Route::get('/E-pin-generate', [EpinController::class, 'index'])->name('e-pin');

Route::get('/get-memberData-name', [EpinController::class, 'getMemberName'])->name('fetchMemberName');

Route::get('/ticketLiat', function () {
    return view('home.Ticketlist');
})->name('TicketList');






// web.php
Route::post('/epin/store', [EpinController::class, 'store'])->name('epin.store');

Route::get('/check-epin', [AuthController::class, 'check'])->name('epin.check');

// Route::get('/view-epins', [EpinController::class, 'index1'])->name('epin.index');
Route::get('/epins/user/{userId}', [EpinController::class, 'viewByUser'])->name('epin.viewByUser');



Route::get('/view-pin-transactions', [EpinController::class, 'index2'])->name('pin.transaction.index');


// Route::get('/change/password', [AuthController::class, 'changePassword'])->name('change-password');



// Route::get('/epin/transfer/{user_id}', [EpinController::class, 'editTransfer'])->name('epin.transfer.edit');
// Route::post('/epin/transfer/{user_id}', [EpinController::class, 'updateTransfer'])->name('epin.transfer.update');


Route::get('/epin/transfer/{userId}', [EpinController::class, 'edit'])->name('epin.transfer.edit');
Route::post('/epin/transfer/{userId}', [EpinController::class, 'update'])->name('epin.transfer.update');



//member routes define here


Route::get('/members/active', [MemberController::class, 'active'])->name('members.active');
Route::get('/members/inactive', [MemberController::class, 'inactive'])->name('members.inactive');
// Route::get('/members/all', [MemberController::class, 'viewAll'])->name('members.view.all');
Route::get('/members/view/all', [MemberController::class, 'viewAll'])->name('members.view.all');
Route::get('/members/live-search', [MemberController::class, 'liveSearch'])->name('members.live.search'); // 🔴 NEW route

Route::get('/members/referrals/{memberId}', [MemberController::class, 'showReferrals'])->name('members.referrals');

// Route::get('members/level-team/{memberId}', [MemberController::class, 'showLevelTeam'])->name('members.level.team');
// Route::get('members/level-details/{memberId}/{level}', [MemberController::class, 'showLevelDetails'])->name('members.level.details');
Route::get('members/level-team/{memberId}', [MemberController::class, 'showLevelTeam'])->name('members.level.team');
// Route::get('members/level-details/{memberId}/{level}', [MemberController::class, 'showLevelDetails'])->name('members.level.details');
Route::get('members/level-details/{memberId}/{level}', [MemberController::class, 'showLevelDetails'])->name('members.level.details');



// Route::get('members/level/team/{memberId}', [MemberController::class, 'levelTeam'])->name('members.level.team');


// Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');

// View Edit Page
Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');

// Update Status
Route::put('/members/{id}', [MemberController::class, 'update'])->name('members.update');

// Index View
// Route::get('/members', [MemberController::class, ''])->name('members.index');







//pin request for route declear here


// Route::get('/pin-request', [PinRequestController::class, 'create'])->name('pin.request.form');
// Route::post('/pin-request', [PinRequestController::class, 'store'])->name('pin.request.store');


// pin request

// Route::get('/fetch-member-name', [PinRequestController::class, 'fetchMemberName'])->name('fetchMemberName');
Route::get('/pin-request', [PinRequestController::class, 'create'])->name('fetchMemberName');
Route::post('/pin-request', [PinRequestController::class, 'store'])->name('pin.request.store');



Route::get('/admin/pin-requests', [PinRequestController::class, 'index'])->name('admin.pin.request.list');
Route::get('/admin/pin-requests/send/{id}', [PinRequestController::class, 'showSendForm'])->name('admin.pin.request.send');
Route::post('/admin/pin-requests/send/{id}', [PinRequestController::class, 'sendPins'])->name('admin.pin.send.store');
Route::get('/admin/pin-history', [PinRequestController::class, 'history'])->name('admin.pin.history');
Route::post('/admin/pin-request/reject/{id}', [PinRequestController::class, 'reject'])->name('admin.pin.request.reject');

// ✅ web.php
Route::get('/my/received-pins', [PinRequestController::class, 'myReceivedPins'])->name('user.pins.received');




// Route::middleware(['auth'])->group(function () {
//     Route::get('/kyc', [KycController::class, 'index'])->name('kyc.index');
//     Route::post('/kyc/update', [KycController::class, 'update'])->name('kyc.update');
// });

// ✅ routes/web.php
Route::middleware(['auth'])->group(function () {
    Route::get('/kyc', [KycController::class, 'index'])->name('kyc.index');
    Route::get('/kyc/edit', [KycController::class, 'edit'])->name('kyc.edit');
    Route::post('/kyc/update', [KycController::class, 'update'])->name('kyc.update');
});


//payment

// Route::post('/payment-store', [PaymentController::class, 'store'])->name('payment.store');


Route::get('/payment', [PaymentController::class, 'index'])->name('payment.form');
Route::post('/payment-store', [PaymentController::class, 'store'])->name('payment.store');
// routes/web.php
// Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/payments/detail', [PaymentController::class, 'payment_detail'])->name('payment.detail');

    Route::get('/payment/approve/{id}', [PaymentController::class, 'approve'])->name('payment.approve');

    Route::get('/my-payment-history', [PaymentController::class, 'memberHistory'])->name('payment.history');


    // upline payment

    Route::get('/payment/upline', [PaymentController::class, 'showUplineForm'])->name('upline.payment.form');
Route::post('/payment/upline', [PaymentController::class, 'storeUplinePayment'])->name('upline.payment.store');
Route::get('/payment/history', [PaymentController::class, 'paymentHistory'])->name('payment.detail.history');



// change payment

Route::get('/change-password', [AuthController::class, 'showChangeForm'])->name('change-password');
Route::post('/change-password', [AuthController::class, 'update'])->name('password.update');



Route::middleware(['auth'])->group(function () {
    Route::get('/my-level-income', [LevelIncomeController::class, 'index'])->name('level.income');

});

