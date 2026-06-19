<?php

use Illuminate\Support\Facades\Route;
use Modules\CertificateBuilder\app\Http\Controllers\CertificateBuilderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['auth'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('certificate-builder/{id}/design', [CertificateBuilderController::class, 'design'])->name('certificate-builder.design');
    Route::post('certificate-builder/{id}/item/update', [CertificateBuilderController::class, 'updateItem'])->name('certificate-builder.item.update');
    Route::post('certificate-builder/{id}/save-layout', [CertificateBuilderController::class, 'saveLayout'])->name('certificate-builder.save-layout');
    Route::post('certificate-builder/{id}/upload-image', [CertificateBuilderController::class, 'uploadImage'])->name('certificate-builder.upload-image');
    Route::post('certificate-builder/{id}/upload-background', [CertificateBuilderController::class, 'uploadBackground'])->name('certificate-builder.upload-background');
    Route::get('certificate-builder/{id}/preview', [CertificateBuilderController::class, 'preview'])->name('certificate-builder.preview');
});
