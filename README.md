# Зимний сад — Система бронирования столов

Современная система онлайн-бронирования для ресторана с полным управлением через админ-панель.

## 🚀 Быстрый старт

### 1. Запуск контейнеров

```bash
docker compose up -d
```

Подождите 30–60 секунд, пока MySQL не станет healthy. Проверить статус:

```bash
docker compose ps
```

### 2. Миграции базы данных

```bash
php artisan migrate --force
```

### 3. Запуск сервера

```bash
php artisan serve --port=8080
```

Приложение доступно по адресу: **http://127.0.0.1:8080**

## 📋 Функциональность

### Для гостей
- Просмотр доступных столов с фотографиями
- Бронирование на выбранную дату и время
- Отмена бронирования
- Подтверждение по email

### Для администратора
- Управление столами (добавление, редактирование, удаление)
- Загрузка уникальных фотографий для каждого стола
- Управление бронированиями
- Аналитика по загрузке

## 🛠 Технологический стек

- **Backend**: Laravel 13, PHP 8.3
- **База данных**: MySQL 8.0 (Docker)
- **Frontend**: Tailwind CSS v4, Alpine.js
- **Контейнеризация**: Docker Compose
- **Email**: SMTP (настраивается в .env)

## 📁 Структура проекта

```
restaurant/
├── app/
│   ├── Http/Controllers/
│   │   ├── BookingController.php
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       └── TableController.php
│   └── Models/
│       ├── Booking.php
│       ├── RestaurantTable.php
│       └── User.php
├── database/
│   └── migrations/
│       ├── 2026_08_23_000001_add_image_to_restaurant_tables_table.php
│       └── ... (остальные миграции)
├── resources/
│   ├── views/
│   │   ├── welcome.blade.php
│   │   ├── bookings/
│   │   └── admin/
│   ├── css/app.css
│   └── js/app.js
├── storage/
│   └── app/public/tables/     # Фотографии столов
├── docker-compose.yml
└── .env.example
```

## ⚙️ Конфигурация

### 1. Копирование .env

```bash
cp .env.example .env
```

### 2. Генерация ключа

```bash
php artisan key:generate
```

### 3. Настройка .env

Обязательные параметры:

```env
DB_CONNECTION=mysql
DB_HOST=zimny-sad-mysql
DB_PORT=33066
DB_DATABASE=zimny_sad
DB_USERNAME=root
DB_PASSWORD=secret

APP_URL=http://127.0.0.1:8080

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@zimsad.ru
MAIL_FROM_NAME="Зимний сад"
```

> **Важно**: MySQL работает на порту **33066** (не 3306) из-за конфликта с Hyper-V/WSL.

## 🖼 Фотографии столов

- Для каждого стола загружено уникальное квадратное фото 800×800 px
- Источник: Wikimedia Commons (CC лицензии)
- Хранение: `storage/app/public/tables/`
- Привязка: путь сохраняется в БД в поле `image` таблицы `restaurant_tables`

### Добавить фото для нового стола

1. Зайдите в админку: http://127.0.0.1:8080/admin
2. Перейдите в «Управление столами»
3. Нажмите «Добавить стол»
4. Заполните данные и загрузите фото

## 🎨 Дизайн и UI

- **Цветовая палитра**: тёмно-фиолетовый + золотой акцент
- **Шрифт**: увеличен до 1.25rem глобально
- **Баннер на главной**: высота 64vh, градиент
- **Кнопки**: стилизованы в royal/gold цветах
- **Адаптивность**: полная поддержка мобильных устройств

## 🔐 Аутентификация

- Регистрация и вход пользователей
- Подтверждение email
- Русскоязычные формы и сообщения
- Разделение ролей: гость / администратор

## 📧 Email уведомления

- Подтверждение регистрации
- Подтверждение бронирования
- Отмена бронирования

Шаблоны переведены на русский язык и стилизованы под бренд.

## 🚦 Автозапуск (Windows)

Создана запланированная задача **ZimnySad-WebServer**:
- Запускается при входе в систему
- Выполняет: `php artisan serve --port=8080`
- Проверяет, свободен ли порт

## 🐛 Известные проблемы

- **Docker не запускается**: убедитесь, что Docker Desktop запущен и путь добавлен в PATH
- **Порт 8080 занят**: используйте другой порт: `php artisan serve --port=8081`
- **Фотографии не отображаются**: выполните `php artisan storage:link`

## 📞 Поддержка

Для вопросов и предложений:
- Проверьте логи: `docker compose logs -f`
- Artisan команды: `php artisan --help`

---

**Приятной работы с системой бронирования «Зимний сад»!** 🌿