<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/auth/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/auth/authenticate', [AuthController::class, 'authenticate'])->name('auth.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/book', [BookController::class, 'index'])->name('book.index');
    Route::middleware('role:admin,librarian')->group(function () {
        Route::get('/book/create', [BookController::class, 'create'])->name('book.create');
        Route::post('/book/store', [BookController::class, 'store'])->name('book.store');
        Route::get('/book/edit/{book}', [BookController::class, 'edit'])->name('book.edit');
        Route::put('/book/update/{book}', [BookController::class, 'update'])->name('book.update');
        Route::delete('/book/delete/{book}', [BookController::class, 'destroy'])->name('book.destroy');
    });

    Route::middleware('role:admin,librarian')->group(function () {
        Route::get('/member', [MemberController::class, 'index'])->name('member.index');
        Route::get('/member/create', [MemberController::class, 'create'])->name('member.create');
        Route::post('/member/store', [MemberController::class, 'store'])->name('member.store');
        Route::get('/member/edit/{member}', [MemberController::class, 'edit'])->name('member.edit');
        Route::put('/member/update/{member}', [MemberController::class, 'update'])->name('member.update');
        Route::post('/member/renew/{member}', [MemberController::class, 'renew'])->name('member.renew');
        Route::post('/member/suspend/{member}', [MemberController::class, 'suspend'])->name('member.suspend');
        Route::post('/member/activate/{member}', [MemberController::class, 'activate'])->name('member.activate');
    });
    Route::get('/member/history', [MemberController::class, 'history'])->name('member.history');

    Route::middleware('role:admin,librarian')->group(function () {
        Route::get('/borrowing', [BorrowingController::class, 'index'])->name('borrowing.index');
        Route::get('/borrowing/issue', [BorrowingController::class, 'issue'])->name('borrowing.issue');
        Route::post('/borrowing/storeIssue', [BorrowingController::class, 'storeIssue'])->name('borrowing.storeIssue');
        Route::get('/borrowing/returnPage', [BorrowingController::class, 'returnPage'])->name('borrowing.returnPage');
        Route::post('/borrowing/storeReturn', [BorrowingController::class, 'storeReturn'])->name('borrowing.storeReturn');
    });
    Route::get('/borrowing/reserve', [BorrowingController::class, 'reserve'])->name('borrowing.reserve');
    Route::post('/borrowing/storeReserve', [BorrowingController::class, 'storeReserve'])->name('borrowing.storeReserve');

    Route::get('/fine', [FineController::class, 'index'])->name('fine.index');
    Route::post('/fine/pay/{fine}', [FineController::class, 'pay'])->name('fine.pay');

    Route::middleware('role:admin,librarian')->prefix('report')->name('report.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/mostBorrowed', [ReportController::class, 'mostBorrowed'])->name('mostBorrowed');
        Route::get('/overdue', [ReportController::class, 'overdue'])->name('overdue');
        Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
        Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
        Route::get('/outstandingFines', [ReportController::class, 'outstandingFines'])->name('outstandingFines');
    });
});
