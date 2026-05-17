<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Неоновая клавиатура SynthWave',
                'description' => 'Механическая клавиатура с RGB подсветкой в стиле синтвейв',
                'price' => 12990.00,
                'stock' => 45,
                'category' => 'Электроника',
                'is_active' => true,
            ],
            [
                'name' => 'Ретро монитор CRT-2000',
                'description' => 'Монитор в ретро стиле с современным экраном',
                'price' => 34990.00,
                'stock' => 12,
                'category' => 'Электроника',
                'is_active' => true,
            ],
            [
                'name' => 'Наушники NeonPulse Pro',
                'description' => 'Беспроводные наушники с неоновой подсветкой',
                'price' => 8990.00,
                'stock' => 78,
                'category' => 'Аксессуары',
                'is_active' => true,
            ],
            [
                'name' => 'Мышь CyberGlow X1',
                'description' => 'Игровая мышь с программируемыми кнопками',
                'price' => 5490.00,
                'stock' => 120,
                'category' => 'Аксессуары',
                'is_active' => true,
            ],
            [
                'name' => 'Коврик для мыши RetroWave',
                'description' => 'Большой коврик с неоновым принтом 80-х',
                'price' => 2490.00,
                'stock' => 200,
                'category' => 'Аксессуары',
                'is_active' => true,
            ],
            [
                'name' => 'USB-хаб NeonStrip',
                'description' => '7-портовый USB 3.0 хаб с неоновой подсветкой',
                'price' => 3990.00,
                'stock' => 65,
                'category' => 'Электроника',
                'is_active' => true,
            ],
            [
                'name' => 'Веб-камера RetroVision',
                'description' => '4K веб-камера в ретро корпусе',
                'price' => 15990.00,
                'stock' => 30,
                'category' => 'Электроника',
                'is_active' => true,
            ],
            [
                'name' => 'Микрофон SynthVoice',
                'description' => 'Конденсаторный микрофон для стримов',
                'price' => 9990.00,
                'stock' => 55,
                'category' => 'Аудио',
                'is_active' => true,
            ],
            [
                'name' => 'Настольная лампа NeonGlow',
                'description' => 'LED лампа с регулировкой цвета и яркости',
                'price' => 4490.00,
                'stock' => 90,
                'category' => 'Освещение',
                'is_active' => true,
            ],
            [
                'name' => 'Подставка для ноутбука RetroStand',
                'description' => 'Алюминиевая подставка в стиле 80-х',
                'price' => 6990.00,
                'stock' => 40,
                'category' => 'Аксессуары',
                'is_active' => true,
            ],
            [
                'name' => 'Кабель HDMI NeonLine 2м',
                'description' => 'HDMI кабель с неоновой оплёткой',
                'price' => 1490.00,
                'stock' => 300,
                'category' => 'Кабели',
                'is_active' => true,
            ],
            [
                'name' => 'Внешний SSD RetroDrive 1TB',
                'description' => 'Портативный SSD в ретро дизайне',
                'price' => 11990.00,
                'stock' => 25,
                'category' => 'Хранение данных',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
