<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;

Route::get('/', function () {
    return redirect()->route('contents.index');
});

Route::get('/contents', [ContentController::class, 'index'])
    ->name('contents.index');

Route::get('/contents/create', [ContentController::class, 'create'])
    ->name('contents.create');

Route::get('/contents/store', [ContentController::class, 'store'])
    ->name('contents.store');

Route::get('/contents/{content}', [ContentController::class, 'show'])
    ->name('contents.show');

Route::get('/contents/{content}/edit', [ContentController::class, 'edit'])
    ->name('contents.edit');

Route::get('/contents/{content}/update', [ContentController::class, 'update'])
    ->name('contents.update');

Route::get('/contents/{content}/delete', [ContentController::class, 'destroy'])
    ->name('contents.destroy');

Route::get('/contents/{content}/translate', [ContentController::class, 'createTranslation'])
    ->name('contents.translations.create');

Route::get('/contents/{content}/translate/save', [ContentController::class, 'storeTranslation'])
    ->name('contents.translations.store');