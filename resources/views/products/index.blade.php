@extends('layouts.app')

@section('title', 'Товары - Панель управления')
@section('page-title', 'Товары')

@section('content')
<div class="flex-between mb-24">
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Дашборд</a>
        <span>/</span>
        <span>Товары</span>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Добавить товар
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Остаток</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td style="color: var(--text-muted);">{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category ?? '-' }}</td>
                            <td>{{ number_format($product->price, 2, ',', ' ') }} &#8381;</td>
                            <td>
                                @if($product->stock > 50)
                                    <span class="badge badge-success">{{ $product->stock }} шт.</span>
                                @elseif($product->stock > 10)
                                    <span class="badge badge-warning">{{ $product->stock }} шт.</span>
                                @else
                                    <span class="badge badge-danger">{{ $product->stock }} шт.</span>
                                @endif
                            </td>
                            <td>
                                @if($product->is_active)
                                    <span class="badge badge-success">Активен</span>
                                @else
                                    <span class="badge badge-danger">Неактивен</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary btn-sm">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить этот товар?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px;" class="text-muted">
                                Товары не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="pagination">
                {{ $products->links('vendor.pagination.synthwave') }}
            </div>
        @endif
    </div>
</div>
@endsection
