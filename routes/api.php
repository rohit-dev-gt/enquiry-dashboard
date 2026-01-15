<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EnquiryApiController;

Route::middleware(['validate.domain'])->group(function () {
    Route::post('/enquiry', [EnquiryApiController::class, 'store']);
});
