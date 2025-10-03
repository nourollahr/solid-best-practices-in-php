# OCP - Health

## EN - Scenario
We are building a patient management system.
The goal is to add new patients and notify doctors,
without changing the PatientManager class when adding new notification types.

## EN - Bad Example
In this example, PatientManager handles notification types directly:
- Email
- SMS

Problems:
- Violates OCP: adding a new notification type requires modifying PatientManager
- Difficult to maintain

## EN - Good Example
Responsibilities are separated and depend on abstractions:
- PatientRepository → saving patient data
- NotificationInterface → abstraction for notifications
- PatientManager → coordinates patient addition and uses the interface

Advantages:
- Open for extension, closed for modification
- Easy to add new notification types without changing existing code
- Cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم مدیریت بیماران بسازیم.
هدف این است که بیمار جدید اضافه شود و دکتر مطلع شود،
بدون اینکه کلاس PatientManager هنگام افزودن نوع اطلاع‌رسانی جدید تغییر کند.

## FA - مثال بد
در این مثال، کلاس PatientManager نوع اطلاع‌رسانی را مستقیم هندل می‌کند:
- ایمیل
- پیامک

مشکلات:
- اصل OCP نقض شده است: اضافه کردن نوع جدید نیاز به تغییر کلاس دارد
- نگهداری سخت است

## FA - مثال خوب
مسئولیت‌ها جدا شده‌اند و کلاس‌ها به abstraction وابسته‌اند:
- PatientRepository → ذخیره داده‌های بیمار
- NotificationInterface → abstraction برای اطلاع‌رسانی
- PatientManager → هماهنگی افزودن بیمار و استفاده از interface

مزایا:
- باز برای توسعه، بسته برای تغییر
- افزودن نوع اطلاع‌رسانی جدید بدون تغییر کد موجود
- کد تمیز و قابل تست
