<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    /** Ubah nama dan email. Ganti email wajib konfirmasi password saat ini. */
    public function update(Request $request)
    {
        $user = $request->user();
        $emailChanged = strcasecmp(trim((string) $request->input('email')), $user->email) !== 0;

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'email_password' => $emailChanged ? ['required', 'current_password'] : ['nullable'],
        ], $this->messages());

        $user->update([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
        ]);

        ActivityLog::record('profile.updated', 'user', $user->id, ['email_changed' => $emailChanged]);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], $this->messages());

        $request->user()->update(['password' => $request->input('password')]);   // di-hash otomatis
        $request->session()->regenerate();

        ActivityLog::record('profile.password_changed', 'user', $request->user()->id);

        return redirect()->route('profile.edit')->with('success', 'Password berhasil diganti.');
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'email_password.required' => 'Masukkan password saat ini untuk mengganti email.',
            'email_password.current_password' => 'Password saat ini salah.',
            'current_password.required' => 'Masukkan password saat ini.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ];
    }
}