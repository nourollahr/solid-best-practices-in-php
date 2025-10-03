# OCP - IoT

## EN - Scenario
We are building a sensor data management system.
The goal is to save sensor data and send alerts,
without changing the SensorManager class when adding new alert types.

## EN - Bad Example
SensorManager handles alert types directly:
- Email
- SMS

Problems:
- Violates OCP: adding a new alert type requires modifying SensorManager
- Hard to maintain and extend

## EN - Good Example
Responsibilities are separated and depend on abstractions:
- SensorRepository → saving sensor data
- AlertInterface → abstraction for alert types
- SensorManager → coordinating sensor data handling

Advantages:
- Open for extension, closed for modification
- Easy to add new alert types without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم مدیریت داده‌های حسگر بسازیم.
هدف این است که داده‌ها ذخیره شوند و هشدارها ارسال شوند،
بدون اینکه کلاس SensorManager هنگام افزودن نوع هشدار جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس SensorManager نوع هشدار را مستقیم هندل می‌کند:
- ایمیل
- پیامک

مشکلات:
- اصل OCP نقض شده است: اضافه کردن نوع جدید نیاز به تغییر کلاس دارد
- نگهداری سخت است

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- SensorRepository → ذخیره داده‌های حسگر
- AlertInterface → abstraction برای نوع هشدار
- SensorManager → هماهنگی مدیریت داده‌ها

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن نوع هشدار جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
