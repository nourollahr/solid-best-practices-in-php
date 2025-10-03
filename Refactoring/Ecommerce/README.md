# Refactoring - Ecommerce

## EN - Scenario
We are improving a payment system in an e-commerce platform.
The original code mixes payment processing and logging inside one class,
violating OCP and DIP.

## EN - Bad Example
- `PaymentManager` handles all payment methods inside a single class.
- Adding new payment methods requires modifying the class.
- Difficult to maintain and test.

## EN - Refactored Example
- `PaymentMethodInterface` → abstraction for payment types
- `CreditCardPayment` & `CashOnDelivery` → implement payment logic
- `PaymentLogger` → logging payments
- `PaymentManager` → coordinates payment processing and logging

Advantages:
- OCP & DIP followed
- Easy to extend with new payment types
- Easier to test and maintain

---

## FA - سناریو
ما یک سیستم پرداخت در فروشگاه آنلاین داریم که نیاز به Refactoring دارد.
کد اولیه پردازش و ثبت پرداخت‌ها را در یک کلاس انجام می‌دهد،
که OCP و DIP نقض شده است.

## FA - مثال بد
- کلاس `PaymentManager` تمام روش‌های پرداخت را در یک کلاس مدیریت می‌کند.
- اضافه کردن روش جدید نیازمند تغییر کلاس است.
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- اینترفیس `PaymentMethodInterface` → انتزاع برای انواع پرداخت
- کلاس‌های `CreditCardPayment` و `CashOnDelivery` → پیاده‌سازی منطق پرداخت
- کلاس `PaymentLogger` → ثبت پرداخت‌ها
- کلاس `PaymentManager` → هماهنگی پردازش پرداخت و ثبت آن

مزایا:
- رعایت OCP و DIP
- افزودن روش جدید بدون تغییر PaymentManager
- تست و نگهداری آسان‌تر
