<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DerbyController;
use App\Http\Controllers\MatchController;

Route::get('/', [DerbyController::class, 'home'])->name('home');
Route::post('/derbies', [DerbyController::class, 'store'])->name('derbies.store');
Route::get('/derbies', [DerbyController::class, 'index'])->name('derbies.index');
Route::get('/derbies/{id}', [DerbyController::class, 'show'])->name('derbies.show');
Route::post('/owners/{owner}/derbies', [DerbyController::class, 'storeForOwner'])->name('owners.derbies.store');
Route::get('/derbies/{id}/same-weight', [DerbyController::class, 'sameWeight'])->name('derbies.sameWeight');

Route::get('/matches/create', [MatchController::class, 'create'])->name('matches.create');
Route::post('/matches', [MatchController::class, 'store'])->name('matches.store');
Route::get('/matches/{id}', [MatchController::class, 'show'])->name('matches.show');
