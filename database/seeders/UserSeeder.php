<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@dashboard.ru',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Иван Петров',
            'email' => 'ivan@dashboard.ru',
            'password' => Hash::make('user123'),
            'role' => 'manager',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Мария Сидорова',
            'email' => 'maria@dashboard.ru',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $names = [
            'Алексей Козлов', 'Елена Новикова', 'Дмитрий Волков',
            'Анна Морозова', 'Сергей Лебедев', 'Ольга Соколова',
            'Андрей Кузнецов', 'Наталья Попова', 'Михаил Васильев',
            'Татьяна Павлова', 'Виктор Семёнов', 'Екатерина Голубева',
        ];

        foreach ($names as $name) {
            User::create([
                'name' => $name,
                'email' => str($name)->slug().'@dashboard.ru',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }
    }
}
