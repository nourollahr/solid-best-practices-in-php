# Refactoring - Travel

## EN - Scenario
We are improving a travel booking system.
The original code mixes responsibilities in one class:
saving booking, notifying user, and generating invoice.
Refactoring separates responsibilities into dedicated classes.

## EN - Bad Example
- `BookingManager` handles multiple responsibilities:
    - Saving booking data
    - Notifying user
    - Generating invoice
- Difficult to maintain and test.

## EN - Refactored Example
- `BookingRepository` → saving booking data
- `NotificationService` → notifying user
- `InvoiceService` → generating invoice
- `BookingManager` → coordinating the booking process
- Responsibilities are clearly separated.
- Easier to test, maintain, and extend.

---

## FA - سناریو
ما یک سیستم رزرو سفر داریم که نیاز به Refactoring دارد.
کد اولیه چند مسئولیت را در یک کلاس ترکیب کرده است:
ذخیره رزرو، اطلاع‌رسانی به کاربر و تولید فاکتور.
Refactoring مسئولیت‌ها را به کلاس‌های مجزا تقسیم می‌کند.

## FA - مثال بد
- کلاس `BookingManager` چند مسئولیت دارد:
    - ذخیره داده‌های رزرو
    - اطلاع‌رسانی به کاربر
    - تولید فاکتور
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- `BookingRepository` → ذخیره داده‌های رزرو
- `NotificationService` → اطلاع‌رسانی به کاربر
- `InvoiceService` → تولید فاکتور
- `BookingManager` → هماهنگی فرآیند رزرو
- مسئولیت‌ها کاملاً جدا شده‌اند.
- تست، نگهداری و توسعه آسان‌تر شده است.
