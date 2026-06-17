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

Route::group(['middleware' => ['web', 'auth'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::post('certificate-builder/save-layout/{template?}', [CertificateBuilderController::class, 'saveLayout'])->name('certificate-builder.save-layout');
    Route::post('certificate-builder/upload-image', [CertificateBuilderController::class, 'uploadImage'])->name('certificate-builder.upload-image');
    Route::post('certificate-builder/upload-background/{template}', [CertificateBuilderController::class, 'uploadBackground'])->name('certificate-builder.upload-background');
    Route::get('certificate-builder/{certificate_builder}/preview', [CertificateBuilderController::class, 'preview'])->name('certificate-builder.preview');
});
