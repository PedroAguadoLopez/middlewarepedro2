<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/panel');
    }

    return back()->with('error', 'Credenciales incorrectas.');
});

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function (Request $request) {
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'age' => $request->age,
        'password' => Hash::make($request->password),
        'is_admin' => false,
    ]);

    Auth::login($user);

    return redirect('/panel');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
});

Route::middleware(['check.auth'])->group(function () {
    Route::get('/panel', function () {
        return view('panel-usuario');
    });

    Route::get('/casino', function () {
        return view('casino');
    })->middleware('check.age');

    Route::get('/admin', function () {
        return view('panel-admin');
    })->middleware('check.admin');
});
