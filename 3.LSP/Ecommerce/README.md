# LSP - E-Commerce

## EN - Scenario
We are building an e-commerce system with different payment methods:
- CreditCardPayment
- CashOnDelivery
- UnsupportedPayment

Goal: ensure all subclasses can replace the parent class without breaking the payment process.

## EN - Bad Example
- `PaymentMethod` is the base class.
- `CashOnDelivery` overrides `pay` and throws an exception.
- Violates LSP: `CashOnDelivery` cannot be used as a substitute for `PaymentMethod`.

## EN - Good Example
- Use `PaymentMethodInterface` for all supported payment methods.
- `CreditCardPayment` and `CashOnDelivery` implement it differently.
- `UnsupportedPayment` is handled separately.
- All payment methods can be used safely without breaking the system.

Advantages:
- Follows LSP
- Consistent behavior across payment methods
- Easier to extend with new payment types

---

## FA - سناریو
ما یک فروشگاه آنلاین داریم با انواع روش پرداخت:
- CreditCardPayment (پرداخت با کارت اعتباری)
- CashOnDelivery (پرداخت در محل)
- UnsupportedPayment (روش غیرقابل پشتیبانی)

هدف: هر زیرکلاس بدون خراب کردن سیستم بتواند جایگزین کلاس والد شود.

## FA - مثال بد
- کلاس `PaymentMethod` پایه تعریف شده.
- کلاس `CashOnDelivery` متد `pay` را خراب کرده و Exception می‌دهد.
- اصل LSP نقض شده: `CashOnDelivery` نمی‌تواند جایگزین `PaymentMethod` شود.

## FA - مثال خوب
- از اینترفیس `PaymentMethodInterface` برای روش‌های پرداخت استفاده شده.
- کلاس‌های `CreditCardPayment` و `CashOnDelivery` آن را پیاده‌سازی می‌کنند.
- `UnsupportedPayment` جداگانه مدیریت می‌شود.
- همه روش‌های پرداخت بدون مشکل جایگزین یکدیگر می‌شوند.

مزایا:
- رعایت اصل LSP
- رفتار سازگار بین روش‌های پرداخت
- توسعه آسان با اضافه کردن روش‌های جدید
