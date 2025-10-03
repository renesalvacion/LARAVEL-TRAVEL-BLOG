<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\BlogController;
use App\Models\Blog;


Route::get('/test', function () {
    return 'You are logged in.';
})->middleware('check.session');


// Protected home route
Route::get('/', [BlogController::class, 'index'])->middleware('check.session')->name('home');
// Auth pages
// 👇 This should be the route for logged-in users to see top liked blogs
Route::get('/login', function () {
    $blogs = Blog::with('user')
        ->withCount('likes')
        ->orderByDesc('likes_count')
        ->paginate(6); // ✅ pagination

    return view('login', compact('blogs'));
})->name('login');

Route::get('/signup', function () {
    return view('signup');
});

// ✅ Corrected forgot password reset form route (missing part was `->name('password.reset')`)
Route::get('/forgot/{token}', function ($token) {
    return view('resetpassword', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::get('/forgot', function () {
    return view('forgotpassword');
})->name('forgot.password.form');

// ✅ This is the correct one you want (calls BlogController@profile)
Route::get('/profile', [BlogController::class, 'profile'])
    ->middleware('check.session');

Route::get('/about', function () {
    return view('about');
})->middleware('check.session');


// Register and login actions
Route::post('/signup', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ✅ Logout (only need one route)
Route::post('/logout', function () {
    session()->forget('user');
    return redirect('/login')->with('success', 'Logged out successfully.');
})->name('logout');

// ✅ Password reset form submission (called when submitting new password)
Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

   // ✅ Here is where $status is defined
    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect('/login')->with('success', 'Password has been reset.')
        : back()->withErrors(['email' => [__($status)]]);
})->name('password.update');

// ✅ Forgot password request (sends email with reset link)
Route::post('/forgot', [AuthController::class, 'forgotPassword'])->name('forgot.password');

//blog post
Route::post('/blog', [BlogController::class, 'store']);




Route::middleware('web')->group(function () {
    Route::post('/blog/{id}/like', [BlogController::class, 'like'])->name('blog.like');
    Route::post('/blog/{id}/save', [BlogController::class, 'save'])->name('blog.save');
});


Route::post('/blogs/{id}/save', [BlogController::class, 'save'])->name('blog.save');
Route::post('/blogs/{id}/unsave', [BlogController::class, 'unsave'])->name('blog.unsave');
