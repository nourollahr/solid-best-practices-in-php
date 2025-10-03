# Refactoring - Finance

## EN - Scenario
We are improving a transaction management system.
The original code violates SRP by mixing responsibilities.
Refactoring separates responsibilities into clear classes.

## EN - Bad Example
- `TransactionManager` handles multiple responsibilities:
    - Processing transactions
    - Saving to database
    - Notifying accountant
- Difficult to maintain and test.

## EN - Refactored Example
- `TransactionRepository` → saving transaction data
- `NotificationService` → notifying accountant
- `TransactionManager` → coordinating the process
- Responsibilities are clearly separated.
- Easier to test, maintain, and extend.

---

## FA - سناریو
ما یک سیستم مدیریت تراکنش‌ها داریم که نیاز به Refactoring دارد.
کد اولیه SRP را نقض کرده و چند مسئولیت را با هم ترکیب کرده است.
Refactoring مسئولیت‌ها را به کلاس‌های مجزا تقسیم می‌کند.

## FA - مثال بد
- کلاس `TransactionManager` چند مسئولیت دارد:
    - پردازش تراکنش‌ها
    - ذخیره در دیتابیس
    - اطلاع‌رسانی به حسابدار
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- `TransactionRepository` → ذخیره داده‌های تراکنش
- `NotificationService` → اطلاع‌رسانی به حسابدار
- `TransactionManager` → هماهنگی فرآیند پردازش تراکنش
- مسئولیت‌ها کاملاً جدا شده‌اند.
- تست، نگهداری و توسعه آسان‌تر شده است.
