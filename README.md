# Интернет-магазин (Internet Shop)

Полнофункциональный интернет-магазин с REST API, админ-панелью и современным фронтендом.

## 📋 Содержание

- [Технологии](#технологии)
- [Архитектура](#архитектура)
- [Функциональность](#функциональность)
- [Требования](#требования)
- [Установка](#установка)
- [Структура проекта](#структура-проекта)
- [API](#api)
- [Разработка](#разработка)
- [Конвенции](#конвенции)

## 🛠 Технологии

### Backend
- **PHP 8.2+**
- **Laravel 12.x** — фреймворк
- **MySQL** — база данных
- **Redis** — кэширование и очереди
- **Laravel Sanctum** — аутентификация (API tokens)
- **l5-swagger** — API документация (OpenAPI 3.0)
- **predis** — Redis клиент

### Frontend
- **Vue 3.5+** — фронтенд фреймворк (Options API)
- **vue-router 4.5+** — маршрутизация
- **axios 1.8+** — HTTP клиент
- **Vite 6.2+** — сборщик
- **Tailwind CSS 4.0** — стилизация
- **jQuery** — кросс-компонентная коммуникация

## 🏗 Архитектура

Проект использует сервисную архитектуру с чётким разделением ответственности:

```
┌─────────────────────────────────────────────────────┐
│                    Frontend (Vue 3)                  │
│  ┌──────────┐  ┌──────────┐  ┌──────────────────┐  │
│  │  Views   │  │Components│  │  Router/Axios    │  │
│  └──────────┘  └──────────┘  └──────────────────┘  │
└─────────────────────────────────────────────────────┘
                         │ REST API (JSON)
┌─────────────────────────────────────────────────────┐
│                    Backend (Laravel 12)              │
│  ┌──────────┐  ┌──────────┐  ┌──────────────────┐  │
│  │Controllers│ │ Services │  │  Models/Repositories│ │
│  └──────────┘  └──────────┘  └──────────────────┘  │
│  ┌──────────┐  ┌──────────┐  ┌──────────────────┐  │
│  │  Filters │ │  Requests│  │  Resources/API    │  │
│  └──────────┘  └──────────┘  └──────────────────┘  │
└─────────────────────────────────────────────────────┘
                         │
┌─────────────────────────────────────────────────────┐
│                  Infrastructure                      │
│  ┌──────────┐  ┌──────────┐  ┌──────────────────┐  │
│  │  MySQL   │ │  Redis   │  │   Queue/Jobs     │  │
│  └──────────┘  └──────────┘  └──────────────────┘  │
└─────────────────────────────────────────────────────┘
```

### Ключевые принципы
- **Сервисная архитектура** — вся бизнес-логика в Services
- **Тонкие контроллеры** — только HTTP concerns
- **ФормRequest** — валидация в контроллерах
- **API Resources** — трансформация ответов
- **Фильтры запросов** — переиспользуемые query filters
- **Кэширование с автоинвалидацией** — Redis cache keys management
- **Очередные задачи** — фоновая обработка через Laravel Jobs

## ✨ Функциональность

### Для покупателей
- Каталог товаров с фильтрацией по категориям, цветам, тегам, цене
- Поиск по названию и артикулу
- Сортировка по различным параметрам
- Карточки товаров с характеристиками
- Корзина с управлением количеством
- Избранное (Wishlist)
- Оформление заказа с выбором доставки и оплаты
- Личный кабинет с историей заказов
- Отзывы и рейтинги товаров
- Подписка на рассылку
- Восстановление пароля

### Для администраторов
- Полноценная админ-панель
- CRUD для всех сущностей (товары, категории, бренды, цвета, заказы и т.д.)
- Управление заказами (статусы, оплата, возвраты)
- Управление баннерами и меню
- Управление подписками
- Управление тегами и группами товаров
- Просмотр и редактирование продуктов

## 📦 Требования

- **PHP** ≥ 8.2
- **Composer** ≥ 2.0
- **Node.js** ≥ 18
- **npm** ≥ 9
- **MySQL** ≥ 5.7 / **MariaDB** ≥ 10.3
- **Redis** ≥ 6.0

## 🚀 Установка

### 1. Клонирование репозитория
```bash
git clone <repository-url>
cd laravel-internetshop
```

### 2. Установка PHP зависимостей
```bash
composer install
```

### 3. Установка JS зависимостей
```bash
npm install
```

### 4. Настройка окружения
```bash
cp .env.example .env
php artisan key:generate
```

Отредактируйте `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

APP_URL=http://localhost
```

### 5. Инициализация базы данных
```bash
php artisan migrate --seed
```

### 6. Настройка хранилища
```bash
php artisan storage:link
```

### 7. Запуск разработки
```bash
# Backend + Queue
php artisan serve
php artisan queue:listen

# Frontend
npm run dev

# Или все вместе
npm run dev
```

## 📁 Структура проекта

### Backend (`app/`)
```
app/
├── Http/
│   ├── Controllers/          # Web контроллеры (админка)
│   │   └── {Entity}/         # Index, Create, Store, Edit, Show, Update, Delete
│   ├── Controllers/API/      # API контроллеры
│   │   └── {Entity}/         # Index, Show, Store и т.д.
│   ├── Filters/              # Query фильтры
│   │   ├── AbstractFilter.php
│   │   └── {Entity}Filter.php
│   ├── Requests/             # FormRequest (валидация)
│   │   └── {Entity}/
│   └── Resources/            # API Resources (трансформеры)
│       └── {Entity}/
├── Models/                   # Eloquent модели
│   └── Traits/               # Traits моделей
├── Services/                 # Слой бизнес-логики
│   ├── BaseService.php       # Общие утилиты
│   └── {Entity}/             # Service + Interface + DataService
├── Jobs/                     # Очередные задачи
├── Mail/                     # Mailable классы
└── Policies/                 # Политики авторизации
```

### Frontend (`resources/js/`)
```
resources/js/
├── app.js                    # Точка входа
├── bootstrap.js              # Axios setup + interceptors
├── App.vue                   # Корневой компонент
├── router/                   # Vue Router
├── views/                    # Страницы
│   ├── auth/                 # Аутентификация
│   ├── cart/                 # Корзина
│   ├── category/             # Категории
│   ├── personal/             # Личный кабинет
│   ├── product/              # Продукты
│   └── wishlist/             # Избранное
└── components/               # Переиспользуемые компоненты
    ├── Input/                # Инпуты форм
    ├── Form/                 # Контейнеры форм
    ├── Cart/                 # Корзина
    ├── Product/              # Продукты
    ├── Order/                # Заказы
    ├── Layout/               # Лейауты
    └── Pagination/           # Пагинация
```

## 🔌 API

### Аутентификация
Проект использует Laravel Sanctum для token-based аутентификации.

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "secret"
}

# Response
{
  "status": "success",
  "message": "OK",
  "token": "1|abc123..."
}
```

### Общая структура ответа
```json
{
  "response_code": 200,
  "status": "success",
  "message": "OK",
  "data": { ... },
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 73,
    "links": [...]
  }
}
```

### Основные эндпоинты
| Метод | Путь | Описание |
|-------|------|----------|
| `POST` | `/api/auth/login` | Вход |
| `POST` | `/api/auth/register` | Регистрация |
| `POST` | `/api/auth/forgot-password` | Запрос сброса пароля |
| `POST` | `/api/auth/reset-password` | Сброс пароля |
| `GET` | `/api/products` | Список продуктов |
| `GET` | `/api/products/{sku}` | Детали продукта |
| `POST` | `/api/products/filters` | Доступные фильтры |
| `GET` | `/api/categories` | Категории |
| `GET` | `/api/categories/{code}` | Категория по коду |
| `POST` | `/api/cart` | Корзина |
| `POST` | `/api/orders` | Создать заказ |
| `GET` | `/api/personal` | Личный кабинет |
| `POST` | `/api/subscriptions` | Подписаться |
| `GET` | `/api/banners` | Баннеры |

### Документация API
```bash
php artisan l5-swagger:generate
```
Доступно по адресу: `http://localhost/api/documentation`

## 💻 Разработка

### Генерация кода
```bash
# Модель + миграция + контроллер + ресурс + фабрика + сидер
php artisan make:model Product -mcrfs

# Контроллер для сущности
php artisan make:controller Product/StoreController

# FormRequest
php artisan make:request Product/ProductStoreRequest

# Фильтр
php artisan make:filter ProductFilter

# API Resource
php artisan make:resource ProductResource

# Job
php artisan make:job Order/SendConfirmationMail

# Mailable
php artisan make:mail Order/OrderConfirmationMail

# Policy
php artisan make:policy OrderPolicy --model=Order
```

### Команды
```bash
# Разработка
php artisan serve                  # Запуск сервера
php artisan queue:listen          # Worker очереди
php artisan pail                   # Логи
npm run dev                       # Frontend dev server
npm run build                     # Production build

# БД
php artisan migrate               # Миграции
php artisan migrate:fresh --seed  # Сброс и сидирование
php artisan db:seed               # Сидирование

# Кэш
php artisan cache:clear           # Очистка кэша
php artisan config:clear          # Очистка конфига
php artisan route:clear           # Очистка маршрутов
php artisan view:clear            # Очистка view
php artisan queue:clear           # Очистка очереди
```

## 📐 Конвенции

### Именование компонентов (Vue)
```
InputTextComponent          — инпут формы
CartIndexComponent          — страница корзины
ProductPriceComponent       — цена продукта
OrderCreateComponent        — оформление заказа
```

### Структура контроллеров (Laravel)
```
Product/
├── IndexController.php     # Список
├── CreateController.php    # Форма создания
├── StoreController.php     # Создание
├── EditController.php      # Форма редактирования
├── ShowController.php      # Просмотр
├── UpdateController.php    # Обновление
└── DeleteController.php    # Удаление
```

### Паттерн сервиса
```php
interface ProductServiceInterface { ... }
class ProductService extends BaseService implements ProductServiceInterface { ... }
class ProductDataService { ... } // DTO
```

### Типы `type` в компонентах
```
popup    — popup/модальное окно
show     — детальная страница продукта
index    — список продуктов
main     — главная страница
cart     — корзина
wishlist — избранное
order    — заказ
```

---
