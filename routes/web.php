<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScrapeController;



Route::get('/', [ScrapeController::class, 'index']);
Route::post('/', [ScrapeController::class, 'scrape'])->name('scrape');