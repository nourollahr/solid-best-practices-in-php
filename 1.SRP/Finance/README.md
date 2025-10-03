# SRP - Finance

## EN - Scenario
We are building a simple system to manage customer transactions.
The goal is to add new transactions, save them in the database,
and notify the customer without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the TransactionManager class does everything:
- Adds a transaction
- Saves it to the database
- Notifies the customer

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- TransactionRepository → saving transactions
- NotificationService → notifying customers
- TransactionManager → coordinating the transaction process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای مدیریت تراکنش‌های مشتریان بسازیم.
هدف این است که تراکنش جدید اضافه شود، در دیتابیس ذخیره شود
و مشتری مطلع شود بدون نقض اصل Single Responsibility Principle (SRP).

## FA - مثال بد
در این مثال، کلاس TransactionManager همه کارها را انجام می‌دهد:
- افزودن تراکنش
- ذخیره در دیتابیس
- اطلاع‌رسانی به مشتری

مشکلات:
- SRP نقض شده است: چند مسئولیت در یک کلاس
- نگهداری و توسعه سخت است

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- TransactionRepository → ذخیره تراکنش‌ها
- NotificationService → اطلاع‌رسانی به مشتری
- TransactionManager → هماهنگی فرآیند تراکنش

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری آسان و توسعه ساده‌تر
- کد تمیز و قابل تست
