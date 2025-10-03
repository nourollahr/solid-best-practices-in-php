# Refactoring - Social

## EN - Scenario
We are improving a social media post management system.
The original code violates SRP by mixing responsibilities.
Refactoring separates responsibilities into clear classes.

## EN - Bad Example
- `PostManager` handles multiple responsibilities:
    - Creating posts
    - Saving to database
    - Notifying followers
- Difficult to maintain and test.

## EN - Refactored Example
- `PostRepository` → saving post data
- `NotificationService` → notifying followers
- `PostManager` → coordinating post creation
- Responsibilities are clearly separated.
- Easier to test, maintain, and extend.

---

## FA - سناریو
ما یک سیستم مدیریت پست در شبکه اجتماعی داریم که نیاز به Refactoring دارد.
کد اولیه SRP را نقض کرده و چند مسئولیت را با هم ترکیب کرده است.
Refactoring مسئولیت‌ها را به کلاس‌های مجزا تقسیم می‌کند.

## FA - مثال بد
- کلاس `PostManager` چند مسئولیت دارد:
    - ایجاد پست
    - ذخیره در دیتابیس
    - اطلاع‌رسانی به دنبال‌کنندگان
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- `PostRepository` → ذخیره داده‌های پست
- `NotificationService` → اطلاع‌رسانی به دنبال‌کنندگان
- `PostManager` → هماهنگی فرآیند ایجاد پست
- مسئولیت‌ها کاملاً جدا شده‌اند.
- تست، نگهداری و توسعه آسان‌تر شده است.
