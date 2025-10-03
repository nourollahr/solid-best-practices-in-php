# SRP - Ecommerce

## EN - Scenario
We are building a simple system to manage orders in an online store.
The goal is to add new orders, save them in the database,
and notify the customer without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the OrderManager class does everything:
- Adds an order
- Saves it to the database
- Notifies the customer

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- OrderRepository → saving orders
- NotificationService → notifying customers
- OrderManager → coordinating the order process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای مدیریت سفارش‌ها در فروشگاه آنلاین بسازیم.
هدف این است که سفارش جدید اضافه شود، در دیتابیس ذخیره شود
و مشتری مطلع شود بدون نقض اصل Single Responsibility Principle (SRP).

## FA - مثال بد
در این مثال، کلاس OrderManager همه کارها را انجام می‌دهد:
- افزودن سفارش
- ذخیره در دیتابیس
- اطلاع‌رسانی به مشتری

مشکلات:
- SRP نقض شده است: چند مسئولیت در یک کلاس
- نگهداری و توسعه سخت است

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- OrderRepository → ذخیره سفارش‌ها
- NotificationService → اطلاع‌رسانی به مشتری
- OrderManager → هماهنگی فرآیند سفارش

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری آسان و توسعه ساده‌تر
- کد تمیز و قابل تست
