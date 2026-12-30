<?php

namespace Database\Seeders;

use App\Models\ReportCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password123', 'role' => 'admin']);
        User::create(['name' => 'Konselor Satu', 'email' => 'konselor@example.com', 'password' => 'password123', 'role' => 'counselor']);
        User::create(['name' => 'Mahasiswa Satu', 'email' => 'mhs@example.com', 'student_id' => '2024001', 'password' => 'password123', 'role' => 'student']);

        foreach (['Akademik', 'Hubungan Pertemanan', 'Keluarga', 'Keuangan', 'Kesehatan Mental', 'Perundungan', 'Lainnya'] as $name) {
            ReportCategory::create(['name' => $name]);
        }
    }
}