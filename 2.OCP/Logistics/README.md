# OCP - Logistic

## EN - Scenario
We are building a shipment management system.
The goal is to save shipment data and notify customers,
without changing the ShipmentManager class when adding new notification types.

## EN - Bad Example
ShipmentManager handles notification types directly:
- Email
- SMS

Problems:
- Violates OCP: adding a new notification type requires modifying ShipmentManager
- Hard to maintain and extend

## EN - Good Example
Responsibilities are separated and depend on abstractions:
- ShipmentRepository → saving shipment data
- NotificationInterface → abstraction for notification types
- ShipmentManager → coordinating shipment processing

Advantages:
- Open for extension, closed for modification
- Easy to add new notification types without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم مدیریت ارسال کالا بسازیم.
هدف این است که داده‌های ارسال ذخیره شوند و مشتری اطلاع‌رسانی شود،
بدون اینکه کلاس ShipmentManager هنگام افزودن نوع اطلاع‌رسانی جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس ShipmentManager نوع اطلاع‌رسانی را مستقیم هندل می‌کند:
- ایمیل
- پیامک

مشکلات:
- اصل OCP نقض شده است: اضافه کردن نوع جدید نیاز به تغییر کلاس دارد
- نگهداری سخت است

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- ShipmentRepository → ذخیره ارسال کالا
- NotificationInterface → abstraction برای نوع اطلاع‌رسانی
- ShipmentManager → هماهنگی مدیریت ارسال

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن نوع اطلاع‌رسانی جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
