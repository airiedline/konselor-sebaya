<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'student_id', 'password', 'role', 'is_active'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',          // otomatis di-hash (bcrypt)
            'is_active' => 'boolean',
        ];
    }

    public function isStudent(): bool   { return $this->role === 'student'; }
    public function isCounselor(): bool { return $this->role === 'counselor'; }
    public function isAdmin(): bool     { return $this->role === 'admin'; }
    public function whatsappUrl(): ?string
    {
        $n = preg_replace('/\D+/', '', (string) $this->phone);
        if ($n === '') {
            return null;
        }
        if (str_starts_with($n, '0')) {
            $n = '62'.substr($n, 1);
        } elseif (str_starts_with($n, '8')) {
            $n = '62'.$n;
        }
        return 'https://wa.me/'.$n;
}
    
}