# OCP - Gaming

## EN - Scenario
We are building a player management system.
The goal is to save player scores and notify them,
without changing the PlayerManager class when adding new notification types.

## EN - Bad Example
PlayerManager handles notification types directly:
- Email
- SMS

Problems:
- Violates OCP: adding a new notification type requires modifying PlayerManager
- Hard to maintain and extend

## EN - Good Example
Responsibilities are separated and depend on abstractions:
- PlayerRepository → saving player data
- ScoreNotifierInterface → abstraction for notifications
- PlayerManager → coordinating score addition

Advantages:
- Open for extension, closed for modification
- Easy to add new notification types without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم مدیریت بازیکنان بسازیم.
هدف این است که امتیاز بازیکن ذخیره شود و اطلاع‌رسانی انجام شود،
بدون اینکه کلاس PlayerManager هنگام افزودن نوع اطلاع‌رسانی جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس PlayerManager نوع اطلاع‌رسانی را مستقیم هندل می‌کند:
- ایمیل
- پیامک

مشکلات:
- اصل OCP نقض شده است: اضافه کردن نوع جدید نیاز به تغییر کلاس دارد
- نگهداری سخت است

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- PlayerRepository → ذخیره بازیکن
- ScoreNotifierInterface → abstraction برای اطلاع‌رسانی
- PlayerManager → هماهنگی افزودن امتیاز بازیکن

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن نوع اطلاع‌رسانی جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
