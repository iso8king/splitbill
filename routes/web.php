<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SplitBillController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return app(SplitBillController::class)->index();
    }
    return redirect()->route('register');
})->name('splitbill.index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/groups', [SplitBillController::class, 'storeGroup'])->name('groups.store');
    Route::post('/groups/{group}/members', [SplitBillController::class, 'storeMember'])->name('members.store');
    Route::post('/groups/{group}/expenses', [SplitBillController::class, 'storeExpense'])->name('expenses.store');
    Route::patch('/splits/{split}/toggle', [SplitBillController::class, 'togglePaid'])->name('splits.toggle');
    Route::get('/groups/{group}/pdf', [SplitBillController::class, 'downloadPdf'])->name('groups.pdf');
});