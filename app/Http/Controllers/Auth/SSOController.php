<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SSOController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('sso')->redirect();
    }

    public function callback()
    {
        $ssoUser = Socialite::driver('sso')->user();

        $user = User::updateOrCreate([
            'email' => $ssoUser->getEmail(),
        ],[
            'name' => $ssoUser->getName(),
        ]);

        Auth::login($user);
        return redirect('/dashboard');
    }
}
