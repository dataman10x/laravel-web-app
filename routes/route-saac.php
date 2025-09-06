<?php

use App\Http\Middleware\PreventRequestsDuringMaintenance;
use App\Livewire\Saac\Pages\DynamicPages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('/saac')->group(function() {
    Route::get('/', function () {
        return view('saac.home');
    })->name('saac.home');
    
    Route::get('/contact', function () {
        return view('saac.contact');
    })->name('saac.contact');
    
    Route::get('/help', function () {
        return view('saac.help');
    })->name('saac.help');
    
    
    Route::middleware([PreventRequestsDuringMaintenance::class])->group(function () {
    
        Route::get('/gallery/{collection?}/{id?}', function (Request $request) {
            $collection = $request->collection??null;
            $id = $request->id??null;
            return view('gallery', ['collection' => $collection, 'id' => $id]);
        })->name('saac.gallery');

        Route::get('/pages/{slug?}/{extras?}/{cid?}', DynamicPages::class)->name('saac.pages');
    
    });
});