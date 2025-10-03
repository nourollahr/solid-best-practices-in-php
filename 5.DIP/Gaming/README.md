# DIP - Gaming

## EN - Scenario
We are building a gaming system with in-game purchases.
InGamePurchaseManager should depend on abstractions, not concrete payment classes.

## EN - Bad Example
- `InGamePurchaseManager` directly depends on `PayPalPayment`.
- Violates DIP: high-level module depends on low-level module.
- Hard to extend with new payment methods.

## EN - Good Example
- Define `PaymentInterface`.
- `InGamePurchaseManager` depends on this interface, not concrete classes.
- New payment methods can be added without modifying the manager.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک سیستم بازی داریم با خریدهای داخل بازی.
کلاس InGamePurchaseManager باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `InGamePurchaseManager` مستقیماً به `PayPalPayment` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن روش‌های جدید پرداخت سخت است.

## FA - مثال خوب
- اینترفیس `PaymentInterface` تعریف شده است.
- `InGamePurchaseManager` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن روش جدید پرداخت بدون تغییر مدیر خرید ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر است
