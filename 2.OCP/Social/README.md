# OCP - Social

## EN - Scenario
We are building a messaging system.
The goal is to save messages and notify recipients,
without changing the MessageManager class when adding new notification types.

## EN - Bad Example
MessageManager handles notification types directly:
- Email
- SMS

Problems:
- Violates OCP: adding a new notification type requires modifying MessageManager
- Hard to maintain and extend

## EN - Good Example
Responsibilities are separated and depend on abstractions:
- MessageRepository → saving message data
- MessageNotifierInterface → abstraction for notification types
- MessageManager → coordinating message sending

Advantages:
- Open for extension, closed for modification
- Easy to add new notification types without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم پیام‌رسانی بسازیم.
هدف این است که پیام‌ها ذخیره شوند و اطلاع‌رسانی انجام شود،
بدون اینکه کلاس MessageManager هنگام افزودن نوع اطلاع‌رسانی جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس MessageManager نوع اطلاع‌رسانی را مستقیم هندل می‌کند:
- ایمیل
- پیامک

مشکلات:
- اصل OCP نقض شده است: اضافه کردن نوع جدید نیاز به تغییر کلاس دارد
- نگهداری سخت است

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- MessageRepository → ذخیره پیام
- MessageNotifierInterface → abstraction برای نوع اطلاع‌رسانی
- MessageManager → هماهنگی ارسال پیام

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن نوع اطلاع‌رسانی جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
