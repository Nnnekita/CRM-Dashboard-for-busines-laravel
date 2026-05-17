@extends('layouts.app')

@section('title', 'Дашборд - Панель управления')
@section('page-title', 'Дашборд')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon pink">&#128101;</div>
            <span class="stat-change positive">+12%</span>
        </div>
        <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
        <div class="stat-label">Всего пользователей</div>
    </div>

    <div class="stat-card blue">
        <div class="stat-header">
            <div class="stat-icon blue">&#128230;</div>
            <span class="stat-change positive">+8%</span>
        </div>
        <div class="stat-value">{{ number_format($stats['total_products']) }}</div>
        <div class="stat-label">Товаров в каталоге</div>
    </div>

    <div class="stat-card purple">
        <div class="stat-header">
            <div class="stat-icon purple">&#128722;</div>
            <span class="stat-change positive">+23%</span>
        </div>
        <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
        <div class="stat-label">Всего заказов</div>
    </div>

    <div class="stat-card green">
        <div class="stat-header">
            <div class="stat-icon green">&#128176;</div>
            <span class="stat-change positive">+18%</span>
        </div>
        <div class="stat-value">{{ number_format($stats['total_revenue'], 2, ',', ' ') }} &#8381;</div>
        <div class="stat-label">Общая выручка</div>
    </div>
</div>

<!-- Charts and Tables Row -->
<div class="grid-2">
    <!-- Orders by Status -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Заказы по статусам</h3>
        </div>
        <div class="card-body">
            @php
                $statusLabels = [
                    'pending' => 'Ожидает',
                    'processing' => 'В обработке',
                    'completed' => 'Завершён',
                    'cancelled' => 'Отменён'
                ];
                $statusColors = [
                    'pending' => 'yellow',
                    'processing' => 'blue',
                    'completed' => 'green',
                    'cancelled' => 'pink'
                ];
                $maxCount = max($ordersByStatus->values()->toArray() + [1]);
            @endphp

            @foreach($ordersByStatus as $status => $count)
                <div style="margin-bottom: 16px;">
                    <div class="flex-between" style="margin-bottom: 8px;">
                        <span style="font-size: 14px;">{{ $statusLabels[$status] ?? $status }}</span>
                        <span style="font-size: 14px; color: var(--text-secondary);">{{ $count }} шт.</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-bar-fill {{ $statusColors[$status] ?? 'pink' }}" style="width: {{ ($count / $maxCount) * 100 }}%"></div>
                    </div>
                </div>
            @endforeach

            @if($ordersByStatus->isEmpty())
                <p class="text-muted" style="text-align: center; padding: 20px;">Нет данных о заказах</p>
            @endif
        </div>
    </div>

    <!-- Top Products -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Популярные товары</h3>
        </div>
        <div class="card-body">
            @if($topProducts->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Название</th>
                            <th>Заказы</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $index => $product)
                            <tr>
                                <td style="color: var(--text-muted);">{{ $index + 1 }}</td>
                                <td>{{ $product->name }}</td>
                                <td>
                                    <span class="badge badge-info">{{ $product->orders_count }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted" style="text-align: center; padding: 20px;">Нет данных о товарах</p>
            @endif
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Последние заказы</h3>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">Все заказы</a>
    </div>
    <div class="card-body">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Номер заказа</th>
                        <th>Клиент</th>
                        <th>Товар</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" style="color: var(--neon-blue); text-decoration: none;">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->product->name }}</td>
                            <td>{{ number_format($order->total_price, 2, ',', ' ') }} &#8381;</td>
                            <td>
                                <span class="badge badge-{{ $order->getStatusColor() }}">
                                    {{ $order->getStatusLabel() }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px;" class="text-muted">
                                Заказы пока не созданы
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Последняя активность</h3>
        </div>
        <div class="card-body">
            <ul class="activity-list">
                @forelse($recentActivities->take(8) as $activity)
                    <li class="activity-item">
                        <div class="activity-icon">
                            @switch($activity->action)
                                @case('login') &#128275; @break
                                @case('logout') &#128274; @break
                                @case('order_create') &#128722; @break
                                @case('order_update') &#9999;&#65039; @break
                                @case('product_create') &#128230; @break
                                @case('product_update') &#128221; @break
                                @default &#128204;
                            @endswitch
                        </div>
                        <div class="activity-content">
                            <div class="activity-text">
                                <strong>{{ $activity->user->name ?? 'Система' }}</strong> - {{ $activity->getActionLabel() }}
                            </div>
                            <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
                        </div>
                    </li>
                @empty
                    <li style="text-align: center; padding: 20px;" class="text-muted">
                        Нет записей активности
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Быстрая статистика</h3>
        </div>
        <div class="card-body">
            <div style="margin-bottom: 24px;">
                <div class="flex-between" style="margin-bottom: 8px;">
                    <span style="font-size: 14px;">Активных товаров</span>
                    <span style="font-size: 14px; color: var(--neon-green);">{{ $stats['active_products'] }} / {{ $stats['total_products'] }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-bar-fill green" style="width: {{ $stats['total_products'] > 0 ? ($stats['active_products'] / $stats['total_products']) * 100 : 0 }}%"></div>
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <div class="flex-between" style="margin-bottom: 8px;">
                    <span style="font-size: 14px;">Заказов в ожидании</span>
                    <span style="font-size: 14px; color: var(--neon-yellow);">{{ $stats['pending_orders'] }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-bar-fill pink" style="width: {{ $stats['total_orders'] > 0 ? ($stats['pending_orders'] / $stats['total_orders']) * 100 : 0 }}%"></div>
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <div class="flex-between" style="margin-bottom: 8px;">
                    <span style="font-size: 14px;">Средний чек</span>
                    <span style="font-size: 14px; color: var(--neon-blue);">
                        @php
                            $avgCheck = $stats['total_orders'] > 0 ? $stats['total_revenue'] / $stats['total_orders'] : 0;
                        @endphp
                        {{ number_format($avgCheck, 2, ',', ' ') }} &#8381;
                    </span>
                </div>
            </div>

            <div>
                <div class="flex-between" style="margin-bottom: 8px;">
                    <span style="font-size: 14px;">Конверсия заказов</span>
                    <span style="font-size: 14px; color: var(--neon-purple);">
                        @php
                            $conversion = $stats['total_orders'] > 0 ? (($ordersByStatus['completed'] ?? 0) / $stats['total_orders']) * 100 : 0;
                        @endphp
                        {{ number_format($conversion, 1) }}%
                    </span>
                </div>
                <div class="progress-bar">
                    <div class="progress-bar-fill blue" style="width: {{ $conversion }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
