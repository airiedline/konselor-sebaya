<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    private const PHONE_RULE = ['nullable', 'string', 'max:20', 'regex:/^[0-9+\s\-]{8,20}$/'];

    public function index()
    {
        $users = User::orderBy('role')->orderBy('name')->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => self::PHONE_RULE,
            'student_id' => 'nullable|string|max:30|unique:users,student_id',
            'role' => 'required|in:student,counselor,admin',
            'password' => 'required|string|min:8',
        ]);
        $user = User::create($data);
        ActivityLog::record('user.created', 'user', $user->id, ['role' => $user->role]);

        return back()->with('success', 'Akun dibuat.');
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => 'required|string|max:100',
            'phone' => self::PHONE_RULE,
            'password' => 'nullable|string|min:8',
        ];

        // Admin tidak boleh mengubah role/status akunnya sendiri (supaya tidak terkunci).
        if ($user->id !== auth()->id()) {
            $rules['role'] = 'required|in:student,counselor,admin';
            $rules['is_active'] = 'required|boolean';
        }

        $data = $request->validate($rules);
        $passwordChanged = !empty($data['password']);
        if (!$passwordChanged) {
            unset($data['password']);
        }

        $user->update($data);
        ActivityLog::record('user.updated', 'user', $user->id, ['role' => $user->role, 'password_changed' => $passwordChanged]);

        return back()->with('success', 'Data pengguna diperbarui.');
    }

    /** Buat password sementara. Ditampilkan sekali, tidak disimpan dalam bentuk terbaca. */
    public function resetPassword(User $user)
    {
        $temp = Str::password(10, symbols: false);
        $user->update(['password' => $temp]);   // di-hash otomatis oleh cast 'hashed'
        ActivityLog::record('user.password_reset', 'user', $user->id);

        return back()
            ->with('success', 'Password sementara dibuat untuk '.$user->name.'.')
            ->with('temp_password', ['name' => $user->name, 'email' => $user->email, 'password' => $temp]);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['delete' => 'Kamu tidak bisa menghapus akunmu sendiri.']);
        }
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['delete' => 'Admin terakhir tidak dapat dihapus.']);
        }

        $id = $user->id;
        $role = $user->role;

        try {
            $user->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['delete' => 'Akun ini punya riwayat laporan atau catatan, jadi tidak bisa dihapus. Ubah statusnya menjadi Nonaktif agar tidak bisa masuk tanpa menghilangkan riwayat.']);
        }

        ActivityLog::record('user.deleted', 'user', $id, ['role' => $role]);
        return redirect()->route('admin.users.index')->with('success', 'Akun dihapus.');
    }
}