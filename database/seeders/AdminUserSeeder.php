<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'admin@zimsad.ru'],
            [
                'name' => 'Администратор',
                'phone' => '+7 (999) 000-00-00',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ],
        );

        $this->command->info("Администратор создан: {$user->email} / admin123");
    }
}
