# DIP - Social

## EN - Scenario
We are building a social system to notify users.
NotificationManager should depend on abstractions, not concrete notification classes.

## EN - Bad Example
- `NotificationManager` directly depends on `EmailNotification`.
- Violates DIP: high-level module depends on low-level module.
- Hard to extend with new notification types.

## EN - Good Example
- Define `NotificationInterface`.
- `NotificationManager` depends on this interface, not concrete classes.
- New notification types can be added without modifying the manager.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک شبکه اجتماعی داریم برای اطلاع‌رسانی به کاربران.
کلاس NotificationManager باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `NotificationManager` مستقیماً به `EmailNotification` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن نوع جدید اطلاع‌رسانی سخت است.

## FA - مثال خوب
- اینترفیس `NotificationInterface` تعریف شده است.
- `NotificationManager` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن نوع جدید اطلاع‌رسانی بدون تغییر NotificationManager ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر است
