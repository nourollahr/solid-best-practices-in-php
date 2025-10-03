# OCP - Finance

## EN - Scenario
We are building a financial transaction system.
The goal is to process transactions and notify the payment method,
without changing the TransactionManager class when adding new payment types.

## EN - Bad Example
TransactionManager handles payment types directly:
- Bank
- Card

Problems:
- Violates OCP: adding a new payment type requires modifying TransactionManager
- Hard to maintain and extend

## EN - Good Example
Responsibilities are separated and depend on abstractions:
- TransactionRepository → saving transaction data
- PaymentInterface → abstraction for payment methods
- TransactionManager → coordinating transaction processing

Advantages:
- Open for extension, closed for modification
- Easy to add new payment types without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم مدیریت تراکنش مالی بسازیم.
هدف این است که تراکنش پردازش شود و روش پرداخت مدیریت شود،
بدون اینکه کلاس TransactionManager هنگام افزودن روش جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس TransactionManager روش پرداخت را مستقیم هندل می‌کند:
- بانک
- کارت

مشکلات:
- اصل OCP نقض شده است: اضافه کردن روش جدید نیاز به تغییر کلاس دارد
- نگهداری سخت است

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- TransactionRepository → ذخیره تراکنش‌ها
- PaymentInterface → abstraction برای روش‌های پرداخت
- TransactionManager → هماهنگی پردازش تراکنش

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن روش پرداخت جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
