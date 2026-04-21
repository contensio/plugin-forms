<?php

use Contensio\Forms\Http\Controllers\Admin\BuilderController;
use Contensio\Forms\Http\Controllers\Admin\FormController;
use Contensio\Forms\Http\Controllers\Admin\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->name('contensio-forms.')
    ->group(function () {

        // Forms CRUD
        Route::prefix('forms')->name('admin.')->group(function () {
            Route::get('/',               [FormController::class, 'index'])          ->name('index');
            Route::get('/create',         [FormController::class, 'create'])         ->name('create');
            Route::post('/',              [FormController::class, 'store'])          ->name('store');
            Route::get('/{id}/settings',  [FormController::class, 'settings'])      ->name('settings');
            Route::post('/{id}/settings', [FormController::class, 'updateSettings'])->name('settings.update');
            Route::delete('/{id}',        [FormController::class, 'destroy'])       ->name('destroy');
        });

        // Builder
        Route::prefix('forms/{formId}/builder')->name('admin.')->group(function () {
            Route::get('/',                      [BuilderController::class, 'show'])          ->name('builder');
            Route::post('/fields',               [BuilderController::class, 'storeField'])    ->name('builder.fields.store');
            Route::put('/fields/{fieldId}',      [BuilderController::class, 'updateField'])   ->name('builder.fields.update');
            Route::delete('/fields/{fieldId}',   [BuilderController::class, 'destroyField'])  ->name('builder.fields.destroy');
            Route::post('/fields/reorder',       [BuilderController::class, 'reorderFields']) ->name('builder.fields.reorder');
        });

        // Submissions
        Route::prefix('forms/{formId}/submissions')->name('admin.')->group(function () {
            Route::get('/',                      [SubmissionController::class, 'index'])       ->name('submissions');
            Route::get('/export',                [SubmissionController::class, 'export'])      ->name('submissions.export');
            Route::get('/{submissionId}',        [SubmissionController::class, 'show'])        ->name('submissions.show');
            Route::patch('/{submissionId}',      [SubmissionController::class, 'updateStatus'])->name('submissions.update');
            Route::delete('/{submissionId}',     [SubmissionController::class, 'destroy'])     ->name('submissions.destroy');
        });
    });
