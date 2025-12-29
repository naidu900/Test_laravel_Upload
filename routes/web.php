<?php

use App\Http\Controllers\TestController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/login', function () {
//     return view('authentication.login');
// });

// Route::get('/register', function () {
//     return view('authentication.register');
// });

Route::get("/invokeTest",TestController::class)->middleware('is_admin'); 

Route::get('uploadPage',[UploadController::class,'upload']);

Route::post('uploadProduct',[UploadController::class,'store']);

Route::get('show',[UploadController::class,'show']);

// Route::get('/download/{file}', [UploadController::class, 'downloadFile'])
//      ->name('file.download');



Route::get('/media/download/{media}', [UploadController::class, 'download'])->name('media.download');




