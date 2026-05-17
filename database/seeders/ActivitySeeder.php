<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $actions = ['login', 'logout', 'order_create', 'order_update', 'product_create', 'product_update'];
        $descriptions = [
            'login' => 'Выполнен вход в систему',
            'logout' => 'Выполнен выход из системы',
            'order_create' => 'Создан новый заказ',
            'order_update' => 'Обновлён статус заказа',
            'product_create' => 'Добавлен новый товар',
            'product_update' => 'Обновлена информация о товаре',
        ];

        for ($i = 0; $i < 100; $i++) {
            $user = $users->random();
            $action = $actions[array_rand($actions)];

            Activity::create([
                'user_id' => $user->id,
                'action' => $action,
                'description' => $descriptions[$action],
                'ip_address' => '192.168.' . rand(1, 255) . '.' . rand(1, 255),
                'created_at' => now()->subMinutes(rand(0, 10080)),
            ]);
        }
    }
}
