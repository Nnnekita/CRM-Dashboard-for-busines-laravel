<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionLabel(): string
    {
        return match($this->action) {
            'login' => 'Вход в систему',
            'logout' => 'Выход из системы',
            'order_create' => 'Создание заказа',
            'order_update' => 'Обновление заказа',
            'product_create' => 'Создание товара',
            'product_update' => 'Обновление товара',
            'user_create' => 'Создание пользователя',
            'user_update' => 'Обновление пользователя',
            default => $this->action,
        };
    }
}
