# DIP - Health

## EN - Scenario
We are building a health system to notify patients.
PatientNotifier should depend on abstractions, not concrete notification classes.

## EN - Bad Example
- `PatientNotifier` directly depends on `EmailNotification`.
- Violates DIP: high-level module depends on low-level module.
- Hard to extend with other notification types.

## EN - Good Example
- Define `NotificationInterface`.
- `PatientNotifier` depends on this interface, not concrete classes.
- New notification types can be added without modifying the notifier.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک سیستم سلامت داریم برای اطلاع‌رسانی به بیماران.
کلاس PatientNotifier باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `PatientNotifier` مستقیماً به `EmailNotification` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن نوع جدید اطلاع‌رسانی سخت است.

## FA - مثال خوب
- اینترفیس `NotificationInterface` تعریف شده است.
- `PatientNotifier` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن نوع جدید اطلاع‌رسانی بدون تغییر PatientNotifier ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر است
