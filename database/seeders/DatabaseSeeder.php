<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Tạo 3 tài khoản mặc định: Admin, Teacher, Student.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name'     => 'Quản Trị Viên',
                'email'    => 'admin123@gmail.com',
                'role'     => 'admin',
                'password' => Hash::make('123456'),
            ],
            [
                'name'     => 'Giáo Viên Mẫu',
                'email'    => 'teacher123@gmail.com',
                'role'     => 'teacher',
                'password' => Hash::make('123456'),
            ],
            [
                'name'     => 'Học Sinh Mẫu',
                'email'    => 'student123@gmail.com',
                'role'     => 'student',
                'password' => Hash::make('123456'),
            ],
        ];

        foreach ($accounts as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                $data
            );

            // Tạo profile nếu chưa có
            if (! $user->profile) {
                $user->profile()->create(['gender' => 'Nam']);
            }
        }
    }
}
