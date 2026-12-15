<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\SubscriberController;

/*
|--------------------------------------------------------------------------
| CUSTOMER PAGE
|--------------------------------------------------------------------------
*/

// HOME
Route::get('/', [HomeController::class, 'index'])->name('home');

// PRODUCT DETAIL
Route::get('/product/{slug}', [HomeController::class, 'show'])
    ->name('product.detail');


/*
|--------------------------------------------------------------------------
| CUSTOMER NEWS
|--------------------------------------------------------------------------
*/

Route::get('/news', [NewsController::class, 'customerIndex'])
    ->name('news.index');

Route::get('/news/{slug}', [NewsController::class, 'show'])
    ->name('news.detail');


/*
|--------------------------------------------------------------------------
| CONTACT CUSTOMER
|--------------------------------------------------------------------------
*/

Route::get('/contact', [ContactController::class, 'create'])
    ->name('customer.contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| STATIC PAGE
|--------------------------------------------------------------------------
*/

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/about-full', [AboutController::class, 'index'])->name('about.full');

Route::view('/menu', 'customer.menu')->name('menu');

Route::view('/testimonials', 'customer.testimonials')->name('testimonials');


/*
|--------------------------------------------------------------------------
| SUBSCRIBE (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::post('/subscribe', [SubscriberController::class, 'store'])
    ->name('subscribe.store');


/*
|--------------------------------------------------------------------------
| ADMIN LOGIN
|--------------------------------------------------------------------------
*/

// LOGIN PAGE
Route::get('/admin/login', function () {

    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    }

    return view('admin.login');

})->name('admin.login');


// LOGIN PROCESS
Route::post('/admin/login', function (Request $request) {

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    return back()->with('error', 'Email atau password salah');

})->name('admin.login.submit');


// LOGOUT
Route::post('/admin/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/admin/login');

})->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {
            $subscriberCount = \App\Models\Subscriber::count();
            return view('admin.dashboard', compact('subscriberCount'));
        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | NEWS MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/news', [NewsController::class, 'adminIndex'])
            ->name('news.index');

        Route::get('/news/create', [NewsController::class, 'create'])
            ->name('news.create');

        Route::post('/news/store', [NewsController::class, 'store'])
            ->name('news.store');

        Route::get('/news/edit/{id}', [NewsController::class, 'edit'])
            ->name('news.edit');

        Route::put('/news/update/{id}', [NewsController::class, 'update'])
            ->name('news.update');

        Route::delete('/news/delete/{id}', [NewsController::class, 'destroy'])
            ->name('news.destroy');


        /*
        |--------------------------------------------------------------------------
        | ABOUT MANAGEMENT
        |--------------------------------------------------------------------------
        */




        Route::get('/about-management', [AboutController::class, 'adminIndex'])
            ->name('about.index');

        Route::get('/about-management/create', [AboutController::class, 'create'])
            ->name('about.create');

        Route::post('/about-management/store', [AboutController::class, 'store'])
            ->name('about.store');

        Route::get('/about-management/edit/{id}', [AboutController::class, 'edit'])
            ->name('about.edit');

        Route::put('/about-management/update/{id}', [AboutController::class, 'update'])
            ->name('about.update');

        Route::delete('/about-management/delete/{id}', [AboutController::class, 'destroy'])
            ->name('about.destroy');

        Route::resource('products', ProductController::class)
            ->except(['show']);

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        Route::get('/contacts/{id}', [ContactController::class, 'show'])
            ->name('contacts.show');
    
        Route::get('/contacts', [ContactController::class, 'index'])
            ->name('contacts.index');
        
        Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])
            ->name('contacts.delete');
        
        Route::get('/contacts/reply/{id}', [ContactController::class, 'reply'])
            ->name('contacts.reply');

        Route::post('/contacts/send-reply/{id}', [ContactController::class, 'sendReply'])
            ->name('contacts.sendReply');


        /*
        |--------------------------------------------------------------------------
        | SUBSCRIBERS
        |--------------------------------------------------------------------------
        */

        Route::get('/subscribers', [SubscriberController::class, 'index'])
            ->name('subscribers.index');
    });


/*
|--------------------------------------------------------------------------
| API (REALTIME COUNTER)
|--------------------------------------------------------------------------
*/

Route::get('/api/subscribers/count', function () {
    return response()->json([
        'count' => \App\Models\Subscriber::count()
    ]);
});


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';