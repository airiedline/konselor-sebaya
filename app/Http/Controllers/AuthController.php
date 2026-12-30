<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()    { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($cred + ['is_active' => 1], $request->boolean('remember'))) {
            $request->session()->regenerate();
            ActivityLog::record('auth.login');
            return redirect()->intended($this->home(Auth::user()));
        }
        return back()->withErrors(['email' => 'Email/password salah atau akun nonaktif.'])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'student_id' => 'required|string|max:30|unique:users,student_id',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Role selalu 'student'. Konselor/admin hanya dibuat oleh admin.
        $user = User::create($data + ['role' => 'student']);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect($this->home($user));
    }

    public function logout(Request $request)
    {
        ActivityLog::record('auth.logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function home(User $u): string
    {
        return match ($u->role) {
            'admin' => route('admin.dashboard'),
            'counselor' => route('counselor.dashboard'),
            default => route('student.dashboard'),
        };
    }
}