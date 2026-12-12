<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $request->session()->regenerate();

            $request->session()->put('admin_login', true);
            $request->session()->put('admin_name', $user->name);

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

public function dashboard()
{
    $totalMenu = \App\Models\Menu::count();

    $totalTersedia = \App\Models\Menu::where('is_available', true)->count();

    $totalHabis = \App\Models\Menu::where('is_available', false)->count();

    $totalFoto = \App\Models\Menu::whereNotNull('image')
        ->where('image', '!=', '')
        ->count();

    return view('admin.dashboard', compact(
        'totalMenu',
        'totalTersedia',
        'totalHabis',
        'totalFoto'
    ));
}

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
