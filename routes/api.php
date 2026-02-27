<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IpnController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CallbackUrlController;
use App\Http\Controllers\CedulaDetailsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UploadedFilesController;

// Payment Controller routes
Route::controller(PaymentController::class)->group(function () {
    Route::post('insert-payment-details', 'insertPaymentDetails')->name('payment.insert');
    Route::get('verify-qrcode', 'verifyQr')->name('payment.verifyQr');
});

// Cedula Details Controller routes
Route::controller(CedulaDetailsController::class)->group(function () {
    Route::get('get-cedula-list', 'fetch')->name('cedula.fetch');
});

// CallbackUrl resource routes (Laravel auto-generates names)
Route::apiResource("callback-url", CallbackUrlController::class);

// IPN Controller routes
Route::controller(IpnController::class)->group(function () {
    Route::post('ipn', 'ipn')->name('ipn.handle');
});

// UploadedFiles Controller routes
Route::controller(UploadedFilesController::class)->group(function () {
    Route::get('file-download', 'fileDownload')->name('files.download');
});

Route::controller(ActivityLogController::class)->group(function () {
    Route::get('activity-logs', 'index')->name('activity-logs.index');
    Route::get('activity-logs/search-data', 'searchData')->name('activity-logs.search');
    Route::get('activity-logs/{id}', 'show')->name('activity-logs.show');
    Route::get('etracs-logs', 'getEtracsPostingLogs')->name('activity-logs.etracs-logs');
    Route::get('get-cedula-posting-logs', 'getEcedulaPostingLogs')->name('activity-logs.cedula-logs');
});

// Reports Controller routes
Route::controller(ReportController::class)->group(function () {
    Route::get('generate-report-daily-collection', 'reportDailyCollection')->name('reports.daily-collection');
});



Route::get('/sentry-test', function () {
    throw new \Exception('Laravel 12 123');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
