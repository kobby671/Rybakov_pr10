# Практическая работа №10 — оформление заказа в PHP MVC

## Результат
Самостоятельный учебный MVC-магазин с каталогом, корзиной и оформлением заказа. Реализованы GET `/checkout` и POST `/checkout`, серверная валидация, повторное заполнение формы после ошибки, JSON-сохранение заказа, очистка корзины и страница подтверждения.

## Требования
- PHP 8.1 или новее
- расширение JSON
- Windows PowerShell или любой терминал

## Запуск
Из корня проекта выполните:

```powershell
php -S localhost:8000 -t public public/index.php
```

Откройте `http://localhost:8000`.

## Проверка
1. Откройте каталог и добавьте товар в корзину.
2. Перейдите в корзину и нажмите «Оформить заказ».
3. Отправьте пустую форму — появятся ошибки.
4. Введите некорректный email — форма покажет ошибку и сохранит безопасно выведенные значения.
5. Выберите курьерскую доставку без адреса — появится сообщение об адресе.
6. Заполните форму корректно — заказ сохранится в `dataset/orders_seed.json`, корзина очистится, появится подтверждение с номером и итогом.
7. Запустите сценарии из dataset:

```powershell
php tests/order_cases.php
```

## Использование dataset
- `dataset/delivery_methods.json` читается `DeliveryMethodRepository`; список доставки строится динамически, а не прописывается в HTML.
- `dataset/order_cases.json` используется тестом `tests/order_cases.php`.
- `dataset/orders_seed.json` служит JSON-хранилищем созданных заказов.

## MVC и зависимости
- `public/index.php` — единая точка входа, запуск сессии, автозагрузка, сборка зависимостей и регистрация маршрутов.
- `src/Core/Router.php` — сопоставление HTTP-метода и пути.
- `src/Controllers/CatalogController.php` — каталог.
- `src/Controllers/CartController.php` — POST-действия корзины.
- `src/Controllers/CheckoutController.php` — GET/POST оформления заказа и подтверждение.
- `src/Models/CheckoutData.php` — DTO валидных данных формы.
- `src/Repositories/DeliveryMethodRepository.php` — способы доставки.
- `src/Repositories/OrderRepository.php` — чтение и безопасная запись заказов в JSON.
- `src/Services/OrderValidator.php` — проверки формы.
- `src/Services/CheckoutService.php` — создание заказа, получение состава корзины и её очистка.
- `views/` — только отображение уже подготовленных данных; пользовательские значения выводятся через `e()`.

### Последовательность оформления
```text
GET /checkout
  -> CheckoutController::form()
  -> View checkout/form.php

POST /checkout
  -> CheckoutController::submit()
  -> CSRF check
  -> OrderValidator
     -> ошибки: повторный render формы с errors и old
     -> успех: CheckoutData
  -> CheckoutService::createOrder()
  -> OrderRepository::create() -> orders_seed.json
  -> CartService::clear()
  -> redirect 303 /checkout/success?id=...
  -> CheckoutController::success()
  -> View checkout/success.php
```

## Безопасность и ограничения
- POST используется для изменения корзины и создания заказа.
- Формы защищены учебным CSRF-токеном.
- Вывод пользовательских строк экранируется `htmlspecialchars`.
- Email проверяется `FILTER_VALIDATE_EMAIL`; обязательные поля нормализуются через `trim`.
- В учебном JSON-хранилище нет транзакций и полноценной конкурентной обработки, нет платёжного шлюза, авторизации, уведомлений и интеграции с реальной службой доставки. Это не production-магазин.
- В учебной версии контакты сохраняются локально в JSON; не используйте реальные персональные данные.

## Git
Создайте отдельный репозиторий `trpo-pr10-student`. Для демонстрации процесса можно выполнить `.\create-commits.ps1`, затем проверить `git log --oneline` и отправить проект в свой удалённый репозиторий.
