@extends('layouts.app')

@section('title', 'Заказы - Панель управления')
@section('page-title', 'Заказы')

@section('content')
<div class="breadcrumb mb-24">
    <a href="{{ route('dashboard') }}">Дашборд</a>
    <span>/</span>
    <span>Заказы</span>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Номер заказа</th>
                        <th>Клиент</th>
                        <th>Товар</th>
                        <th>Кол-во</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" style="color: var(--neon-blue); text-decoration: none; font-weight: 500;">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->product->name }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>{{ number_format($order->total_price, 2, ',', ' ') }} &#8381;</td>
                            <td>
                                <span class="badge badge-{{ $order->getStatusColor() }}">
                                    {{ $order->getStatusLabel() }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-secondary btn-sm">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px;" class="text-muted">
                                Заказы не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="pagination">
                {{ $orders->links('vendor.pagination.synthwave') }}
            </div>
        @endif
    </div>
</div>
@endsection
