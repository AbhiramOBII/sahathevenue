<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnquiryController;

Route::get('/', function () {
    return view('index');
});

Route::post('/enquiry', [EnquiryController::class, 'send'])->name('enquiry.send');
