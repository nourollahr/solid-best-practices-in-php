# SRP - Social / Messaging

## EN - Scenario
We are building a simple system to manage messaging between users.
The goal is to send new messages, save them in the database,
and notify the recipient without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the MessageManager class does everything:
- Sends a message
- Saves it to the database
- Notifies the recipient

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- MessageRepository → saving messages
- NotificationService → notifying recipients
- MessageManager → coordinating the message sending process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای ارسال پیام بین کاربران بسازیم.
هدف این است که پیام جدید ارسال شود، در دیتابیس ذخیره شود
و دریافت‌کننده مطلع شود بدون نقض اصل Single Responsibility Principle (SRP).

## FA - مثال بد
در این مثال، کلاس MessageManager همه کارها را انجام می‌دهد:
- ارسال پیام
- ذخیره در دیتابیس
- اطلاع‌رسانی به دریافت‌کننده

مشکلات:
- SRP نقض شده است: چند مسئولیت در یک کلاس
- نگهداری و توسعه سخت است

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- MessageRepository → ذخیره پیام‌ها
- NotificationService → اطلاع‌رسانی به دریافت‌کننده
- MessageManager → هماهنگی فرآیند ارسال پیام

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری آسان و توسعه ساده‌تر
- کد تمیز و قابل تست
