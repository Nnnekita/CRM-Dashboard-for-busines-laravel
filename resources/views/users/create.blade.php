@extends('layouts.app')

@section('title', 'Создать пользователя - Панель управления')
@section('page-title', 'Создать пользователя')

@section('content')
<div class="breadcrumb mb-24">
    <a href="{{ route('dashboard') }}">Дашборд</a>
    <span>/</span>
    <a href="{{ route('users.index') }}">Пользователи</a>
    <span>/</span>
    <span>Создать</span>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title">Новый пользователь</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Имя</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Введите имя" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Электронная почта</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="name@example.com" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Пароль</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Минимум 8 символов" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Подтверждение пароля</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Повторите пароль" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Роль</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Пользователь</option>
                    <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Менеджер</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Администратор</option>
                </select>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">Создать пользователя</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
@endsection
