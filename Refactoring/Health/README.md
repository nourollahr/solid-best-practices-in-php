# Refactoring - Health

## EN - Scenario
We are improving a patient management system.
The original code violates SRP by mixing responsibilities.
Refactoring separates responsibilities into clear classes.

## EN - Bad Example
- `PatientManager` handles multiple responsibilities:
    - Adding patients
    - Saving to database
    - Notifying doctors
- Difficult to maintain and test.

## EN - Refactored Example
- `PatientRepository` → saving patient data
- `NotificationService` → notifying doctors
- `PatientManager` → coordinating the process
- Responsibilities are clearly separated.
- Easier to test, maintain, and extend.

---

## FA - سناریو
ما یک سیستم مدیریت بیماران داریم که نیاز به بهینه‌سازی دارد.
کد اولیه SRP را نقض کرده و چند مسئولیت را با هم ترکیب کرده است.
Refactoring مسئولیت‌ها را به کلاس‌های مجزا تقسیم می‌کند.

## FA - مثال بد
- کلاس `PatientManager` چند مسئولیت دارد:
    - افزودن بیمار
    - ذخیره در دیتابیس
    - ارسال نوتیفیکیشن به دکتر
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- `PatientRepository` → ذخیره داده‌های بیمار
- `NotificationService` → اطلاع‌رسانی به دکتر
- `PatientManager` → هماهنگی فرآیند اضافه کردن بیمار
- مسئولیت‌ها کاملاً جدا شده‌اند.
- تست، نگهداری و توسعه آسان‌تر شده است.
