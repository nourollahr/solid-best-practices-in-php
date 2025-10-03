# OCP - Ecommerce

## EN - Scenario
We are building an order management system.
The goal is to save orders and notify customers,
without changing the OrderManager class when adding new notification methods.

## EN - Bad Example
OrderManager directly handles notification types:
- Email
- SMS

Problems:
- Violates OCP: adding a new notification method requires modifying OrderManager
- Hard to maintain and extend

## EN - Good Example
Responsibilities are separated and rely on abstractions:
- OrderRepository → saving order data
- OrderNotifierInterface → abstraction for notification methods
- OrderManager → coordinating order placement

Advantages:
- Open for extension, closed for modification
- Easy to add new notification methods without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم مدیریت سفارش بسازیم.
هدف این است که سفارش ذخیره شود و مشتری اطلاع‌رسانی شود،
بدون اینکه کلاس OrderManager هنگام افزودن روش اطلاع‌رسانی جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس OrderManager روش اطلاع‌رسانی را مستقیم هندل می‌کند:
- ایمیل
- پیامک

مشکلات:
- اصل OCP نقض شده است: اضافه کردن روش جدید نیاز به تغییر کلاس دارد
- نگهداری سخت‌تر می‌شود

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- OrderRepository → ذخیره سفارش
- OrderNotifierInterface → abstraction برای روش اطلاع‌رسانی
- OrderManager → هماهنگی فرآیند ثبت سفارش

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن روش اطلاع‌رسانی جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
