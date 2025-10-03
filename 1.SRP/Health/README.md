# SRP - Health

## EN - Scenario
We are building a simple system to manage patient information
and send medical reports to doctors.
The goal is to add new patients, save their data in the database,
and notify the doctor without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the PatientManager class does everything:
- Adds a patient
- Saves patient data to the database
- Sends an email to the doctor

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- PatientRepository → saving patient data
- NotificationService → sending emails to doctors
- PatientManager → coordinating the patient addition process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای مدیریت اطلاعات بیماران
و ارسال گزارش پزشکی به دکتر طراحی کنیم.
هدف این است که بتوانیم بیمار جدید اضافه کنیم، داده‌های او را در دیتابیس ذخیره کنیم
و دکتر را مطلع کنیم، بدون اینکه اصل Single Responsibility Principle (SRP) نقض شود.

## FA - مثال بد
در این مثال، کلاس PatientManager همه کارها را انجام می‌دهد:
- افزودن بیمار
- ذخیره داده‌های بیمار در دیتابیس
- ارسال ایمیل به دکتر

مشکلات:
- SRP نقض شده است: کلاس چند مسئولیت دارد
- نگهداری و توسعه سخت می‌شود

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- PatientRepository → ذخیره داده‌های بیمار
- NotificationService → ارسال ایمیل به دکتر
- PatientManager → هماهنگی فرآیند افزودن بیمار

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری و توسعه آسان‌تر است
- کد تمیزتر و قابل تست است
