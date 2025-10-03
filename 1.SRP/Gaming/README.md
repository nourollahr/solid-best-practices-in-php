# SRP - Gaming

## EN - Scenario
We are building a simple system to manage players and scores in an online game.
The goal is to add new players, save their information in the database,
and notify the player without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the PlayerManager class does everything:
- Adds a player
- Saves player data to the database
- Notifies the player

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- PlayerRepository → saving player data
- NotificationService → notifying players
- PlayerManager → coordinating the player addition process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای مدیریت بازیکنان و امتیازات در یک بازی آنلاین بسازیم.
هدف این است که بازیکن جدید اضافه شود، اطلاعات او در دیتابیس ذخیره شود
و بازیکن مطلع شود بدون نقض اصل Single Responsibility Principle (SRP).

## FA - مثال بد
در این مثال، کلاس PlayerManager همه کارها را انجام می‌دهد:
- افزودن بازیکن
- ذخیره در دیتابیس
- اطلاع‌رسانی به بازیکن

مشکلات:
- SRP نقض شده است: چند مسئولیت در یک کلاس
- نگهداری و توسعه سخت است

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- PlayerRepository → ذخیره داده‌های بازیکن
- NotificationService → اطلاع‌رسانی به بازیکن
- PlayerManager → هماهنگی فرآیند افزودن بازیکن

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری آسان و توسعه ساده‌تر
- کد تمیز و قابل تست
