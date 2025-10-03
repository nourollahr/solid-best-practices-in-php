# Refactoring - Gaming

## EN - Scenario
We are improving a game management system.
The original code violates SRP by mixing responsibilities.
Refactoring separates responsibilities into clear classes.

## EN - Bad Example
- `GameManager` handles multiple responsibilities:
    - Adding games
    - Saving to database
    - Notifying players
- Difficult to maintain and test.

## EN - Refactored Example
- `GameRepository` → saving game data
- `NotificationService` → notifying players
- `GameManager` → coordinating the process
- Responsibilities are clearly separated.
- Easier to test, maintain, and extend.

---

## FA - سناریو
ما یک سیستم مدیریت بازی داریم که نیاز به Refactoring دارد.
کد اولیه SRP را نقض کرده و چند مسئولیت را با هم ترکیب کرده است.
Refactoring مسئولیت‌ها را به کلاس‌های مجزا تقسیم می‌کند.

## FA - مثال بد
- کلاس `GameManager` چند مسئولیت دارد:
    - افزودن بازی
    - ذخیره در دیتابیس
    - اطلاع‌رسانی به بازیکنان
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- `GameRepository` → ذخیره داده‌های بازی
- `NotificationService` → اطلاع‌رسانی به بازیکنان
- `GameManager` → هماهنگی فرآیند اضافه کردن بازی
- مسئولیت‌ها کاملاً جدا شده‌اند.
- تست، نگهداری و توسعه آسان‌تر شده است.
