<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EpinController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PinRequestController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamQuestionController;
use App\Http\Controllers\ExamResultController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\StudentExamController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\RepurchaseController;
use App\Http\Controllers\LevelIncomeController;
use App\Http\Controllers\MarriageFundController;
use App\Http\Controllers\MedicalClaimController;
use App\Http\Controllers\SisterSpotClaimController;
use App\Http\Controllers\GiftClaimController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\MlmControlController;

Route::get('/', [AuthController::class, 'index'])->name('login.index');
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.show');
Route::get('/get-referal-name', [AuthController::class, 'getReferalName'])->name('get.referal.name');
Route::post('/register', [AuthController::class, 'storeRegistration'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/change-password', [AuthController::class, 'showChangeForm'])->name('change-password');
    Route::post('/change-password', [AuthController::class, 'update'])->name('password.update');

    Route::get('/kyc', [KycController::class, 'index'])->name('kyc.index');
    Route::get('/kyc/edit', [KycController::class, 'edit'])->name('kyc.edit');
    Route::post('/kyc/update', [KycController::class, 'update'])->name('kyc.update');

    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.form');
    Route::post('/payment-store', [PaymentController::class, 'store'])->name('payment.store');
    Route::get('/payments/detail', [PaymentController::class, 'payment_detail'])->name('payment.detail');
    Route::get('/my-payment-history', [PaymentController::class, 'memberHistory'])->name('payment.history');
    Route::get('/payment/upline', [PaymentController::class, 'showUplineForm'])->name('upline.payment.form');
    Route::post('/payment/upline', [PaymentController::class, 'storeUplinePayment'])->name('upline.payment.store');
    Route::get('/payment/history', [PaymentController::class, 'paymentHistory'])->name('payment.detail.history');
    Route::get('/payment/approve/{id}', [PaymentController::class, 'approve'])->name('payment.approve');
    Route::get('/payment/reject/{id}', [PaymentController::class, 'reject'])->name('payment.reject');

    Route::get('/get-member-name', [EpinController::class, 'getMemberName'])->name('fetchMemberName');
    Route::get('/pin-request', [PinRequestController::class, 'create'])->name('fetchMemberName.create');
    Route::post('/pin-request', [PinRequestController::class, 'store'])->name('pin.request.store');
    Route::get('/view-pin-transactions', [EpinController::class, 'index2'])->name('pin.transaction.index');
    Route::get('/my/received-pins', [PinRequestController::class, 'myReceivedPins'])->name('user.pins.received');
    Route::get('/check-epin', [AuthController::class, 'check'])->name('epin.check');

    Route::get('/level-bonus', [LevelController::class, 'index'])->name('level.bonus');
    Route::get('/members/referrals/{memberId}', [MemberController::class, 'showReferrals'])->name('members.referrals');
    Route::get('/members/level-team/{memberId}', [MemberController::class, 'showLevelTeam'])->name('members.level.team');
    Route::get('/members/level-details/{memberId}/{level}', [MemberController::class, 'showLevelDetails'])->name('members.level.details');

    Route::get('/donations/create', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/donations/store', [DonationController::class, 'store'])->name('donations.store');
    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');

    Route::get('/my-repurchases', [RepurchaseController::class, 'myHistory'])->name('repurchase.my');
    Route::post('/my-repurchases', [RepurchaseController::class, 'memberStore'])->name('repurchase.my.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/benefits/marriage', [MarriageFundController::class, 'memberIndex'])->name('marriage.index');
    Route::post('/benefits/marriage', [MarriageFundController::class, 'memberStore'])->name('marriage.store');

    Route::get('/benefits/medical', [MedicalClaimController::class, 'index'])->name('medical.index');
    Route::post('/benefits/medical', [MedicalClaimController::class, 'store'])->name('medical.store');

    Route::get('/benefits/sister-spot', [SisterSpotClaimController::class, 'index'])->name('sister_spot.index');
    Route::post('/benefits/sister-spot', [SisterSpotClaimController::class, 'store'])->name('sister_spot.store');

    Route::get('/benefits/gifts', [GiftClaimController::class, 'index'])->name('gifts.index');
    Route::post('/benefits/gifts/{id}/shipping', [GiftClaimController::class, 'updateShipping'])->name('gifts.shipping');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/history', [WalletController::class, 'history'])->name('wallet.history');
    Route::get('/wallet/send-to-admin', [WalletController::class, 'sendToAdminForm'])->name('wallet.send.form');
    Route::post('/wallet/send-to-admin/create', [WalletController::class, 'sendToAdmin'])->name('wallet.send.to.admin');

    Route::get('/student/exam/new', [StudentExamController::class, 'newExam'])->name('student.exam.new');
    Route::get('/student/exam/list', [StudentExamController::class, 'examList'])->name('student.exam.list');
    Route::get('/student/exam/result', [StudentExamController::class, 'examResult'])->name('student.exam.result');
    Route::get('/student/exam/{exam}/attend', [StudentExamController::class, 'attendExam'])->name('student.exam.attend');
    Route::post('/student/exam/{exam}/submit', [StudentExamController::class, 'submitExam'])->name('student.exam.submit');
    Route::get('/student/exam/{exam}/result', [StudentExamController::class, 'viewResult'])->name('student.exam.view.result');

    Route::get('/exam/{exam_id}/online-paper', [ExamResultController::class, 'show'])->name('exam.online.paper');
    Route::get('/exam/start/{id}', [ExamResultController::class, 'startExam'])->name('exam.start');
    Route::post('/exam/{exam_id}/online-paper', [ExamResultController::class, 'submit'])->name('exam.online-paper.submit');
    Route::get('/exam/{exam_id}/result/{result_id}', [ExamResultController::class, 'showResult'])->name('exam.result');
    Route::get('/exam/{exam_id}/result/{result_id}/view-paper', [ExamResultController::class, 'viewPaper'])->name('exam.result.view-paper');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/members/active', [MemberController::class, 'active'])->name('members.active');
    Route::get('/members/inactive', [MemberController::class, 'inactive'])->name('members.inactive');
    Route::get('/members/view/all', [MemberController::class, 'viewAll'])->name('members.view.all');
    Route::get('/members/live-search', [MemberController::class, 'liveSearch'])->name('members.live.search');
    Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');
    Route::put('/members/{id}', [MemberController::class, 'update'])->name('members.update');

    Route::post('/epin/store', [EpinController::class, 'store'])->name('epin.store');
    Route::get('/epins/user/{userId}', [EpinController::class, 'viewByUser'])->name('epin.viewByUser');
    Route::get('/epin/transfer/{userId}', [EpinController::class, 'edit'])->name('epin.transfer.edit');
    Route::post('/epin/transfer/{userId}', [EpinController::class, 'update'])->name('epin.transfer.update');
    Route::get('/admin/pin-requests', [PinRequestController::class, 'index'])->name('admin.pin.request.list');
    Route::get('/admin/pin-requests/send/{id}', [PinRequestController::class, 'showSendForm'])->name('admin.pin.request.send');
    Route::post('/admin/pin-requests/send/{id}', [PinRequestController::class, 'sendPins'])->name('admin.pin.send.store');
    Route::get('/admin/pin-history', [PinRequestController::class, 'history'])->name('admin.pin.history');
    Route::post('/admin/pin-request/reject/{id}', [PinRequestController::class, 'reject'])->name('admin.pin.request.reject');
    Route::post('/admin/pin-request/accept/{id}', [PinRequestController::class, 'accept'])->name('admin.pin.request.accept');

    Route::get('/member-payment-requests', [AdminPaymentController::class, 'index'])->name('admin.payment.requests');
    Route::post('/member-payment-requests/{id}/approve', [AdminPaymentController::class, 'approve'])->name('admin.payment.requests.approve');
    Route::post('/member-payment-requests/{id}/reject', [AdminPaymentController::class, 'reject'])->name('admin.payment.reject');

    Route::get('/subject/create', [SubjectController::class, 'create'])->name('subject.create');
    Route::post('/subject/store', [SubjectController::class, 'store'])->name('subject.store');
    Route::get('/subject/edit/{id}', [SubjectController::class, 'edit'])->name('subject.edit');
    Route::put('/subject/update/{id}', [SubjectController::class, 'update'])->name('subject.update');
    Route::get('/subject/index', [SubjectController::class, 'index'])->name('subject.index');
    Route::delete('/subject/destroy/{id}', [SubjectController::class, 'destroy'])->name('subject.destroy');

    Route::get('/class/create', [ClassController::class, 'create'])->name('class.create');
    Route::post('/class/store', [ClassController::class, 'store'])->name('class.store');
    Route::get('/class/edit/{id}', [ClassController::class, 'edit'])->name('class.edit');
    Route::put('/class/update/{id}', [ClassController::class, 'update'])->name('class.update');
    Route::get('/class/index', [ClassController::class, 'index'])->name('class.index');
    Route::delete('/class/destroy/{id}', [ClassController::class, 'destroy'])->name('class.destroy');

    Route::get('/exam-question/create/', [ExamController::class, 'create'])->name('exam-question.create');
    Route::post('/exam-question/store', [ExamController::class, 'store'])->name('exam-question.store');
    Route::get('/exam-question/edit/{id}', [ExamController::class, 'edit'])->name('exam-question.edit');
    Route::put('/exam-question/update/{id}', [ExamController::class, 'update'])->name('exam-question.update');
    Route::get('/exam-question/index', [ExamController::class, 'index'])->name('exam-question.index');
    Route::delete('/exam-question/destroy/{id}', [ExamController::class, 'destroy'])->name('exam-question.destroy');
    Route::post('/exam/{exam}/publish', [ExamController::class, 'publish'])->name('exam.publish');
    Route::post('/exam/{exam}/unpublish', [ExamController::class, 'unpublish'])->name('exam.unpublish');
    Route::post('/publish-student-result', [ExamResultController::class, 'publishStudentResult'])->name('admin.publish.student.result');

    Route::get('/exam/{exam_id}/questions', [ExamQuestionController::class, 'index'])->name('exam-question.paper.index');
    Route::get('/exam/{exam_id}/questions/create', [ExamQuestionController::class, 'create'])->name('exam-question.paper.create');
    Route::post('/exam/{exam_id}/questions/store', [ExamQuestionController::class, 'store'])->name('exam-question.paper.store');
    Route::get('/exam/{exam_id}/questions/edit/{id}', [ExamQuestionController::class, 'edit'])->name('exam-question.paper.edit');
    Route::put('/exam/{exam_id}/questions/update/{id}', [ExamQuestionController::class, 'update'])->name('exam-question.paper.update');
    Route::delete('/exam/{exam_id}/questions/destroy/{id}', [ExamQuestionController::class, 'destroy'])->name('exam-question.paper.pop');
    Route::get('/exam/{exam_id}/results', [ExamResultController::class, 'resultList'])->name('exam.result.list');
    Route::get('/exam-results/classes', [ExamResultController::class, 'classList'])->name('exam.result.class.list');
    Route::get('/exam-results/class/{class_id}', [ExamResultController::class, 'classStudentResults'])->name('exam.result.class.students');

    Route::get('/admin/search', [\App\Http\Controllers\AdminDashboardController::class, 'search'])->name('admin.search');
    Route::get('/admin/report', [\App\Http\Controllers\AdminDashboardController::class, 'report'])->name('admin.report');
    Route::get('/admin/plan', [MlmControlController::class, 'plan'])->name('admin.plan');
    Route::get('/admin/mlm-control', [MlmControlController::class, 'edit'])->name('admin.mlm');
    Route::post('/admin/mlm-control', [MlmControlController::class, 'update'])->name('admin.mlm.update');

    Route::get('/districts', [DistrictController::class, 'index'])->name('districts.index');
    Route::post('/districts', [DistrictController::class, 'store'])->name('districts.store');
    Route::put('/districts/{id}', [DistrictController::class, 'update'])->name('districts.update');
    Route::delete('/districts/{id}', [DistrictController::class, 'destroy'])->name('districts.destroy');

    Route::get('/branches', [BranchController::class, 'index'])->name('branch.index');
    Route::get('/branches/create', [BranchController::class, 'create'])->name('branch.create');
    Route::post('/branches', [BranchController::class, 'store'])->name('branch.store');
    Route::get('/branches/{branch}/edit', [BranchController::class, 'edit'])->name('branch.edit');
    Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branch.update');
    Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branch.destroy');

    Route::get('/repurchases', [RepurchaseController::class, 'index'])->name('repurchase.index');
    Route::get('/repurchases/create', [RepurchaseController::class, 'create'])->name('repurchase.create');
    Route::post('/repurchases', [RepurchaseController::class, 'store'])->name('repurchase.store');
    Route::get('/repurchases/{id}', [RepurchaseController::class, 'show'])->name('repurchase.show');
    Route::get('/repurchases/{id}/edit', [RepurchaseController::class, 'edit'])->name('repurchase.edit');
    Route::put('/repurchases/{id}', [RepurchaseController::class, 'update'])->name('repurchase.update');
    Route::delete('/repurchases/{id}', [RepurchaseController::class, 'destroy'])->name('repurchase.destroy');
    Route::post('/repurchases/{id}/approve', [RepurchaseController::class, 'approve'])->name('repurchase.approve');
    Route::get('/repurchase-rates', [LevelIncomeController::class, 'index'])->name('repurchase.rates');
    Route::get('/repurchase-rates/{id}/edit', [LevelIncomeController::class, 'edit'])->name('repurchase.rates.edit');
    Route::put('/repurchase-rates/{id}', [LevelIncomeController::class, 'update'])->name('repurchase.rates.update');

    Route::get('/admin/income/distribute', [IncomeController::class, 'distributeForm'])->name('income.distribute.form');
    Route::post('/admin/income/distribute', [IncomeController::class, 'distributePost'])->name('income.distribute.post');
    Route::post('/distribute/{userId}/{amount}', [IncomeController::class, 'distribute'])->name('income.distribute');

    Route::get('/admin/marriage-fund', [MarriageFundController::class, 'adminPools'])->name('marriage.admin');
    Route::post('/admin/marriage-applications/{id}/approve', [MarriageFundController::class, 'adminApproveApplication'])->name('marriage.application.approve');
    Route::post('/admin/marriage-applications/{id}/reject', [MarriageFundController::class, 'adminRejectApplication'])->name('marriage.application.reject');
    Route::post('/admin/marriage-fund/distribute', [MarriageFundController::class, 'adminDistribute'])->name('marriage.distribute');

    Route::get('/admin/medical-claims', [MedicalClaimController::class, 'adminIndex'])->name('medical.admin');
    Route::post('/admin/medical-claims/{id}/approve', [MedicalClaimController::class, 'adminApprove'])->name('medical.admin.approve');
    Route::post('/admin/medical-claims/{id}/reject', [MedicalClaimController::class, 'adminReject'])->name('medical.admin.reject');

    Route::get('/admin/sister-spot-claims', [SisterSpotClaimController::class, 'adminIndex'])->name('sister_spot.admin');
    Route::post('/admin/sister-spot-claims/{id}/approve', [SisterSpotClaimController::class, 'adminApprove'])->name('sister_spot.admin.approve');
    Route::post('/admin/sister-spot-claims/{id}/reject', [SisterSpotClaimController::class, 'adminReject'])->name('sister_spot.admin.reject');

    Route::get('/admin/gift-claims', [GiftClaimController::class, 'adminIndex'])->name('gifts.admin');
    Route::post('/admin/gift-claims/{id}/dispatch', [GiftClaimController::class, 'adminDispatch'])->name('gifts.admin.dispatch');
});
