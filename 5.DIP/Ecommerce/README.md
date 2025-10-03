# DIP - E-Commerce

## EN - Scenario
We are building an e-commerce system with multiple payment methods.
The Checkout class should depend on abstractions, not concrete payment classes.

## EN - Bad Example
- `Checkout` directly depends on `CreditCardPayment`.
- Violates DIP: high-level module depends on low-level module.
- Hard to extend with new payment methods.

## EN - Good Example
- Define `PaymentMethodInterface`.
- `Checkout` depends on this interface, not concrete classes.
- New payment methods can be added without modifying Checkout.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک سیستم فروشگاه آنلاین داریم با چند روش پرداخت.
کلاس Checkout باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `Checkout` مستقیماً به `CreditCardPayment` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن روش‌های جدید پرداخت سخت می‌شود.

## FA - مثال خوب
- اینترفیس `PaymentMethodInterface` تعریف شده است.
- `Checkout` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن روش‌های جدید بدون تغییر Checkout ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر
