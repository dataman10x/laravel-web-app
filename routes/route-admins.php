<?php

use App\Http\Middleware\AllowAdminOnly;
use App\Http\Middleware\AllowAnyAdmin;
use App\Http\Middleware\AllowEditorOnly;
use App\Http\Middleware\AllowManagerOnly;
use App\Http\Middleware\AllowSuperadminOnly;
use App\Http\Middleware\PreventRequestsDuringMaintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::middleware([PreventRequestsDuringMaintenance::class])->group(function () {
    
    // role based restriction
    Route::middleware([AllowSuperadminOnly::class])->group(function () {
        //
    });

    Route::middleware([AllowAdminOnly::class])->group(function () {
        //
    });

    Route::middleware([AllowManagerOnly::class])->group(function () {
        //
    });

    Route::middleware([AllowEditorOnly::class])->group(function () {
        //
    });

    Route::middleware([AllowAnyAdmin::class])->group(function () {
        //
    });
});
