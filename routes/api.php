<?php

use App\Http\Controllers\TestController;


Route::get("/invokeTest",TestController::class)->middleware('is_admin'); 
?>