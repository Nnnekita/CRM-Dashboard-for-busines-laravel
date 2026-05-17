@extends('layouts.app')

@section('title', 'Заказ ' . $order->order_number . ' - Панель управления')
@section('page-title', 'Заказ ' . $order->order_number)

@section('content')
<div class="breadcrumb mb-24">
    <a href="{{ route('dashboard') }}">Дашборд</a>
    <span>/</span>
    <a href="{{ route('orders.index') }}">Заказы</a>
    <span>/</span>
    <span>{{ $order->order_number }}</span>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Информация о заказе</h3>
        </div>
        <div class="card-body">
            <div style="display: grid; gap: 16px;">
                <div>
                    <div class="text-muted text-sm">Номер заказа</div>
                    <div style="font-size: 18px; font-weight: 600; color: var(--neon-blue);">{{ $order->order_number }}</div>
                </div>
                <div>
                    <div class="text-muted text-sm">Статус</div>
                    <div style="margin-top: 4px;">
                        <span class="badge badge-{{ $order->getStatusColor() }}" style="font-size: 14px; padding: 6px 12px;">
                            {{ $order->getStatusLabel() }}
                        </span>
                    </div>
                </div>
                <div>
                    <div class="text-muted text-sm">Дата создания</div>
                    <div>{{ $order->created_at->format('d.m.Y H:i') }}</div>
                </div>
                <div>
                    <div class="text-muted text-sm">Дата обновления</div>
                    <div>{{ $order->updated_at->format('d.m.Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Клиент и товар</h3>
        </div>
        <div class="card-body">
            <div style="display: grid; gap: 20px;">
                <div>
                    <div class="text-muted text-sm">Клиент</div>
                    <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                        <div class="user-avatar">{{ substr($order->user->name, 0, 1) }}</div>
                        <div>
                            <div style="font-weight: 500;">{{ $order->user->name }}</div>
                            <div class="text-muted text-sm">{{ $order->user->email }}</div>
                        </div>
                    </div>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 20px;">
                    <div class="text-muted text-sm">Товар</div>
                    <div style="margin-top: 8px;">
                        <div style="font-weight: 500;">{{ $order->product->name }}</div>
                        <div class="text-muted text-sm">{{ $order->product->category ?? 'Без категории' }}</div>
                    </div>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 20px;">
                    <div class="text-muted text-sm">Количество</div>
                    <div style="font-size: 18px; font-weight: 600; margin-top: 4px;">{{ $order->quantity }} шт.</div>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 20px;">
                    <div class="text-muted text-sm">Итого</div>
                    <div style="font-size: 24px; font-weight: 700; color: var(--neon-green); margin-top: 4px;">
                        {{ number_format($order->total_price, 2, ',', ' ') }} &#8381;
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
