# OCP - Education

## EN - Scenario
We are building a student management system.
The goal is to add new students and notify them,
without changing the StudentManager class when adding new notification types.

## EN - Bad Example
StudentManager handles notification types directly:
- Email
- SMS

Problems:
- Violates OCP: adding a new notification type requires modifying StudentManager
- Hard to maintain and extend

## EN - Good Example
Responsibilities are separated and depend on abstractions:
- StudentRepository → saving student data
- GradeNotificationInterface → abstraction for notifications
- StudentManager → coordinating student addition

Advantages:
- Open for extension, closed for modification
- Easy to add new notification types without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم مدیریت دانش‌آموز بسازیم.
هدف این است که دانش‌آموز جدید اضافه شود و اطلاع‌رسانی انجام شود،
بدون اینکه کلاس StudentManager هنگام افزودن نوع اطلاع‌رسانی جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس StudentManager نوع اطلاع‌رسانی را مستقیم هندل می‌کند:
- ایمیل
- پیامک

مشکلات:
- اصل OCP نقض شده است: اضافه کردن نوع جدید نیاز به تغییر کلاس دارد
- نگهداری سخت است

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- StudentRepository → ذخیره دانش‌آموز
- GradeNotificationInterface → abstraction برای اطلاع‌رسانی
- StudentManager → هماهنگی افزودن دانش‌آموز

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن نوع اطلاع‌رسانی جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
