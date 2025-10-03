# Refactoring - Logistics

## EN - Scenario
We are improving a shipment management system.
The original code violates SRP by mixing responsibilities.
Refactoring separates responsibilities into clear classes.

## EN - Bad Example
- `ShipmentManager` handles multiple responsibilities:
    - Creating shipments
    - Saving to database
    - Notifying warehouse
- Difficult to maintain and test.

## EN - Refactored Example
- `ShipmentRepository` → saving shipment data
- `NotificationService` → notifying warehouse
- `ShipmentManager` → coordinating shipment creation
- Responsibilities are clearly separated.
- Easier to test, maintain, and extend.

---

## FA - سناریو
ما یک سیستم مدیریت محموله داریم که نیاز به Refactoring دارد.
کد اولیه SRP را نقض کرده و چند مسئولیت را با هم ترکیب کرده است.
Refactoring مسئولیت‌ها را به کلاس‌های مجزا تقسیم می‌کند.

## FA - مثال بد
- کلاس `ShipmentManager` چند مسئولیت دارد:
    - ایجاد محموله
    - ذخیره در دیتابیس
    - اطلاع‌رسانی به انبار
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- `ShipmentRepository` → ذخیره داده‌های محموله
- `NotificationService` → اطلاع‌رسانی به انبار
- `ShipmentManager` → هماهنگی فرآیند ایجاد محموله
- مسئولیت‌ها کاملاً جدا شده‌اند.
- تست، نگهداری و توسعه آسان‌تر شده است.
