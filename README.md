# SynthWave CRM Dashboard

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)](LICENSE)

> Панель управления для бизнеса на Laravel 11 в стиле Synthwave

## 📸 Скриншоты

### Дашборд

[![Dashboard](./screenshots/dashboard.png)](./screenshots/dashboard.png)
*Главная панель со статистикой, заказами и активностью*

### Управление заказами

[![Orders](./screenshots/orders.png)](./screenshots/orders.png)
*Таблица заказов с фильтрацией по статусам*

### Каталог товаров

[![Products](./screenshots/products.png)](./screenshots/products.png)
*Управление товарами с ценами и остатками*

### Пользователи

[![Users](./screenshots/users.png)](./screenshots/users.png)
*CRUD пользователей с ролевой системой*

### Авторизация

[![Login](./screenshots/login.png)](./screenshots/login.png)
*Страница входа в стиле Synthwave*

---

## ✨ Возможности

| Модуль | Описание |
|--------|----------|
| 📊 **Дашборд** | Сводная статистика: пользователи, товары, заказы, выручка, конверсия |
| 👥 **Пользователи** | Управление аккаунтами, роли (админ/менеджер/пользователь) |
| 📦 **Товары** | Каталог с ценами, остатками, категориями, статусами |
| 🛒 **Заказы** | Создание, отслеживание статусов, история изменений |
| 🔐 **Аутентификация** | Вход/выход, запоминание сессии, защита роутов |
| 📝 **Активность** | Лог действий пользователей в системе |

---

## 🚀 Быстрый старт

### Требования

- PHP >= 8.2
- Composer
- SQLite или MySQL

### Установка

```bash
# Клонирование репозитория
git clone https://github.com/Nnnekita/CRM-Dashboard-for-busines-laravel.git
cd CRM-Dashboard-for-busines-laravel

# Установка зависимостей
composer install

# Копирование конфигурации
cp .env.example .env

# Генерация ключа приложения
php artisan key:generate

# Создание базы данных SQLite
touch database/database.sqlite

# Миграции и заполнение демо-данными
php artisan migrate --seed

# Запуск сервера разработки
php artisan serve
```

Откройте [http://localhost:8000](http://localhost:8000)

---

## 🔑 Демо-доступ

| Роль | Email | Пароль |
|------|-------|--------|
| Администратор | `admin@dashboard.ru` | `admin123` |
| Менеджер | `ivan@dashboard.ru` | `user123` |
| Пользователь | `maria@dashboard.ru` | `user123` |

---

## 🎨 Стиль Synthwave

- 🌑 Тёмный фон с неоновыми акцентами
- 💜 Градиенты розового, голубого и фиолетового
- ✨ Неоновое свечение элементов
- 🎬 Анимации при наведении
- 📱 Адаптивный дизайн

---

## 📁 Структура проекта

```
├── app/
│   ├── Http/Controllers/     # Контроллеры
│   ├── Http/Middleware/      # Middleware
│   ├── Models/               # Eloquent модели
│   └── Providers/            # Service провайдеры
├── config/                   # Конфигурация
├── database/
│   ├── migrations/           # Миграции БД
│   ├── seeders/              # Сидеры
│   └── factories/            # Фабрики
├── public/css/               # Synthwave стили
├── resources/views/          # Blade шаблоны
│   ├── layouts/              # Основной макет
│   ├── auth/                 # Авторизация
│   ├── dashboard/            # Дашборд
│   ├── users/                # Пользователи
│   ├── products/             # Товары
│   ├── orders/               # Заказы
│   └── vendor/pagination/    # Кастомная пагинация
└── routes/                   # Маршруты
```

---

## 🛠 Технологии

- **Backend:** Laravel 11, PHP 8.2+
- **Database:** SQLite / MySQL
- **Frontend:** Blade Templates, CSS3 (без JS-фреймворков)
- **Auth:** Laravel Breeze (сессии)
- **Pagination:** Кастомный synthwave-стиль

---

## 📝 Лицензия

Этот проект распространяется под лицензией MIT.

---

## 👤 Автор

**Nnnekita**
- GitHub: [@Nnnekita](https://github.com/Nnnekita)

---

© 2026 Nnnekita. Создано на Laravel 11.
