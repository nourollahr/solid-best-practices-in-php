# OCP - Travel

## EN - Scenario
We are building a booking management system.
The goal is to save bookings and notify customers,
without changing the BookingManager class when adding new notification types.

## EN - Bad Example
BookingManager handles notification types directly:
- Email
- SMS

Problems:
- Violates OCP: adding a new notification type requires modifying BookingManager
- Hard to maintain and extend

## EN - Good Example
Responsibilities are separated and depend on abstractions:
- BookingRepository → saving booking data
- BookingNotifierInterface → abstraction for notification types
- BookingManager → coordinating booking process

Advantages:
- Open for extension, closed for modification
- Easy to add new notification types without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم مدیریت رزرو بسازیم.
هدف این است که رزروها ذخیره شوند و مشتری اطلاع‌رسانی شود،
بدون اینکه کلاس BookingManager هنگام افزودن نوع اطلاع‌رسانی جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس BookingManager نوع اطلاع‌رسانی را مستقیم هندل می‌کند:
- ایمیل
- پیامک

مشکلات:
- اصل OCP نقض شده است: اضافه کردن نوع جدید نیاز به تغییر کلاس دارد
- نگهداری سخت است

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- BookingRepository → ذخیره رزرو
- BookingNotifierInterface → abstraction برای نوع اطلاع‌رسانی
- BookingManager → هماهنگی فرآیند رزرو

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن نوع اطلاع‌رسانی جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
