# Лабораторная работа: Тестирование механизма управления доступом и сессиями

## Установка

1. `composer install`
2. Настройте `.env` файл (база данных)
3. `php artisan key:generate`
4. `php artisan migrate`
5. `npm install && npm run dev`
6. `php artisan db:seed --class=AdminUserSeeder`
7. `php artisan db:seed --class=DemoDataSeeder`

## Тестовые пользователи

- **Администратор:** admin@example.com / password
- **Обычный пользователь:** user@example.com / password
- **Второй пользователь:** other@example.com / password

## Функциональность

- Аутентификация через Laravel Breeze + Vue
- Ролевая система (admin/user)
- Gate для контроля доступа к админ-панели
- Policy для управления правами на посты
- Сессионное управление

## Проверка работы

### Gate (Админ-панель):
- User: `/admin` → 403 Forbidden
- Admin: `/admin` → успешный доступ

### Policy (Посты):
- User может редактировать только свои посты
- Только Admin может удалять посты
- Все аутентифицированные пользователи могут создавать посты