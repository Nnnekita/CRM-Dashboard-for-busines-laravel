@extends('layouts.app')

@section('title', 'Создать товар - Панель управления')
@section('page-title', 'Создать товар')

@section('content')
<div class="breadcrumb mb-24">
    <a href="{{ route('dashboard') }}">Дашборд</a>
    <span>/</span>
    <a href="{{ route('products.index') }}">Товары</a>
    <span>/</span>
    <span>Создать</span>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">Новый товар</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Название</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Введите название товара" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Описание</label>
                <textarea id="description" name="description" class="form-control" placeholder="Описание товара">{{ old('description') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="price">Цена (&#8381;)</label>
                    <input type="number" id="price" name="price" class="form-control" value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="stock">Остаток (шт.)</label>
                    <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', 0) }}" placeholder="0" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="category">Категория</label>
                <input type="text" id="category" name="category" class="form-control" value="{{ old('category') }}" placeholder="Например: Электроника">
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <label for="is_active" style="color: var(--text-secondary); font-size: 14px;">Товар активен</label>
                </div>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">Создать товар</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
@endsection
