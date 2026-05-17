@extends('layouts.app')

@section('title', 'Редактировать заказ - Панель управления')
@section('page-title', 'Редактировать заказ ' . $order->order_number)

@section('content')
<div class="breadcrumb mb-24">
    <a href="{{ route('dashboard') }}">Дашборд</a>
    <span>/</span>
    <a href="{{ route('orders.index') }}">Заказы</a>
    <span>/</span>
    <span>{{ $order->order_number }}</span>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">Изменить статус заказа</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; gap: 16px; margin-bottom: 24px;">
                <div>
                    <div class="text-muted text-sm">Номер заказа</div>
                    <div style="font-size: 18px; font-weight: 600; color: var(--neon-blue);">{{ $order->order_number }}</div>
                </div>
                <div>
                    <div class="text-muted text-sm">Клиент</div>
                    <div>{{ $order->user->name }}</div>
                </div>
                <div>
                    <div class="text-muted text-sm">Товар</div>
                    <div>{{ $order->product->name }}</div>
                </div>
                <div>
                    <div class="text-muted text-sm">Сумма</div>
                    <div style="font-size: 18px; font-weight: 600; color: var(--neon-green);">
                        {{ number_format($order->total_price, 2, ',', ' ') }} &#8381;
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Статус заказа</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>Ожидает</option>
                    <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>В обработке</option>
                    <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>Завершён</option>
                    <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>Отменён</option>
                </select>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
@endsection
