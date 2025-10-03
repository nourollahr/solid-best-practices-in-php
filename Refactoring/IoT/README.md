# Refactoring - IoT

## EN - Scenario
We are improving an IoT device management system.
The original code violates SRP by mixing responsibilities.
Refactoring separates responsibilities into clear classes.

## EN - Bad Example
- `DeviceManager` handles multiple responsibilities:
    - Registering devices
    - Saving to database
    - Sending notifications
- Difficult to maintain and test.

## EN - Refactored Example
- `DeviceRepository` → saving device data
- `NotificationService` → sending notifications
- `DeviceManager` → coordinating the registration process
- Responsibilities are clearly separated.
- Easier to test, maintain, and extend.

---

## FA - سناریو
ما یک سیستم مدیریت دستگاه‌های IoT داریم که نیاز به Refactoring دارد.
کد اولیه SRP را نقض کرده و چند مسئولیت را با هم ترکیب کرده است.
Refactoring مسئولیت‌ها را به کلاس‌های مجزا تقسیم می‌کند.

## FA - مثال بد
- کلاس `DeviceManager` چند مسئولیت دارد:
    - ثبت دستگاه‌ها
    - ذخیره در دیتابیس
    - ارسال اطلاع‌رسانی
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- `DeviceRepository` → ذخیره داده‌های دستگاه
- `NotificationService` → ارسال اطلاع‌رسانی
- `DeviceManager` → هماهنگی فرآیند ثبت دستگاه
- مسئولیت‌ها کاملاً جدا شده‌اند.
- تست، نگهداری و توسعه آسان‌تر شده است.
