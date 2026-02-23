<?php

use App\Http\Controllers\Auth\SSOController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    $appName = env('APP_NAME');
    return view('welcome', compact('appName'));
});

Route::get('/login', function (){
    return redirect()->route('sso.login');
})->name('login');

Route::get('dashboard', function (){
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/auth/redirect',[SSOController::class,'redirect'])->name('sso.login');
Route::get('/auth/callback',[SSOController::class,'callback']);

Route::get('/sso-logout-trigger', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    $returnTo = url('/');
    return redirect("http://auth-server.test/global-logout?return_to={$returnTo}");
})->name('sso.logout.trigger');
