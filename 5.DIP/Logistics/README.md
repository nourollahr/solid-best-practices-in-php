# DIP - Logistics

## EN - Scenario
We are building a logistics system for package delivery.
DeliveryManager should depend on abstractions, not concrete delivery classes.

## EN - Bad Example
- `DeliveryManager` directly depends on `TruckDelivery`.
- Violates DIP: high-level module depends on low-level module.
- Hard to extend with new delivery types.

## EN - Good Example
- Define `DeliveryInterface`.
- `DeliveryManager` depends on this interface, not concrete classes.
- New delivery types can be added without modifying DeliveryManager.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک سیستم لجستیک داریم برای ارسال بسته‌ها.
کلاس DeliveryManager باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `DeliveryManager` مستقیماً به `TruckDelivery` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن روش جدید ارسال سخت است.

## FA - مثال خوب
- اینترفیس `DeliveryInterface` تعریف شده است.
- `DeliveryManager` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن نوع جدید ارسال بدون تغییر DeliveryManager ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر است
