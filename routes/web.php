<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;

Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/contents', [ContentController::class, 'index'])
    ->name('contents.index');

Route::get('/contents/create', [ContentController::class, 'create'])
    ->name('contents.create');

Route::post('/contents', [ContentController::class, 'store'])
    ->name('contents.store');

Route::get('/contents/{content}', [ContentController::class, 'show'])
    ->name('contents.show');

Route::get('/contents/{content}/edit', [ContentController::class, 'edit'])
    ->name('contents.edit');

Route::put('/contents/{content}', [ContentController::class, 'update'])
    ->name('contents.update');

Route::delete('/contents/{content}', [ContentController::class, 'destroy'])
    ->name('contents.destroy');



Route::get('/contents/{content}/translate', [ContentController::class, 'createTranslation'])
    ->name('contents.createTranslation');

Route::post('/contents/{content}/translate', [ContentController::class, 'storeTranslation'])
    ->name('contents.storeTranslation');
