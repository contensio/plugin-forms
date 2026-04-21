<?php

use Contensio\Forms\Http\Controllers\Frontend\FormController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->prefix('forms')->group(function () {
    Route::get('/{slug}',          [FormController::class, 'show'])    ->name('contensio-forms.public.show');
    Route::post('/{slug}',         [FormController::class, 'submit'])  ->name('contensio-forms.public.submit');
    Route::get('/{slug}/success',  [FormController::class, 'success']) ->name('contensio-forms.public.success');
});
