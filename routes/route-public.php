<?php

use App\Http\Middleware\PreventRequestsDuringMaintenance;
use App\Livewire\Pages\DynamicPages;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * public paths visible
 * with token on maintenance
 */
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/broadcasts/{id?}', function (Request $request) {
    $id = $request->id??null;
    return view('broadcasts', ['id' => $id]);
})->name('broadcasts');

Route::get('/profile/{id?}/{gallery?}', function (Request $request) {
    $id = $request->id??null;
    $gallery = $request->gallery??null;
    return view('profile', ['id' => $id, 'gallery' => $gallery]);
})->name('profile');

Route::get('/testimonials/{list?}', function (Request $request) {
    $list = $request->list??null;
    return view('testimonials', ['list' => $list]);
})->name('testimonials');

Route::get('/help/{type?}', function (Request $request) {
    $type = $request->type??null;
    return view('help', ['type' => $type]);
})->name('help');

Route::middleware([PreventRequestsDuringMaintenance::class])->group(function () {
    // public paths for both users and guests, hidden even with token on maintenance

    Route::get('/blog/{category?}/{id?}/{extras?}/{cid?}', function (Request $request) {
        $category = $request->category??null;
        $id = $request->id??null;
        $cid = $request->cid??null;
        $extras = $request->extras??null;
        return view('blog', ['category' => $category, 'id' => $id, 'extras' => $extras, 'cid' => $cid]);
    })->name('blog');

    Route::get('/messenger/{id?}/{message?}/{reply?}/{extras?}/{action?}', function (Request $request) {
        $id = $request->id??null;
        $message = $request->message??null;
        $reply = $request->reply??null;
        $extras = $request->extras??null;
        return view('direct-messenger', ['id' => $id, 'message' => $message, 'reply' => $reply, 'extras' => $extras]);
    })->name('messenger');

    Route::get('/pages/{slug?}/{extras?}/{cid?}', DynamicPages::class)->name('pages');

    // Route::get('/pages/{slug?}', [DynamicPages::class, 'routes'])->name('pages');
        // try {
        //     $pages = Page::all();
        //     if(!is_null($pages)) {
        //         /***** Dynamic Page Routes *****/
        //         foreach ($pages as $page) {
        //             Route::view($page->slug, 'livewire.pages.dynamic-pages', [
        //                 'page' => $page
        //                 ])->name($page->slug);
        //         }
        //     }

        // } catch (\Throwable $th) {
        //     //throw $th;
        // }


});
