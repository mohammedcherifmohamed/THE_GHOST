<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/unternehmen', 'unternehmen')->name('unternehmen');
    Route::get('/bewerber', 'bewerber')->name('bewerber');
    Route::get('/aerzte', 'aerzte')->name('aerzte');
    Route::get('/academy', 'academy')->name('academy');
    Route::get('/ueber-uns', 'ueberUns')->name('ueber-uns');
    Route::get('/kontakt', 'kontakt')->name('kontakt');
    Route::get('/kontakt/danke', 'kontaktDanke')->name('contact.sent');
    Route::get('/impressum', 'impressum')->name('impressum');
    Route::get('/datenschutz', 'datenschutz')->name('datenschutz');
});

Route::post('/kontakt', ContactController::class)
    ->middleware('throttle:contact')
    ->name('contact.send');

Route::get('/lang/{locale}', [LocaleController::class, 'switch'])
    ->whereIn('locale', ['fr', 'de'])
    ->name('lang.switch');
