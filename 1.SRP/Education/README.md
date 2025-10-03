# SRP - Education

## EN - Scenario
We are building a simple system to manage students and their grades.
The goal is to add new students, save their information in the database,
and notify their parents without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the StudentManager class does everything:
- Adds a student
- Saves student data to the database
- Notifies the parents

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- StudentRepository → saving student data
- NotificationService → notifying parents
- StudentManager → coordinating the student addition process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای مدیریت دانش‌آموزان و ثبت نمرات بسازیم.
هدف این است که دانش‌آموز جدید اضافه شود، اطلاعات او در دیتابیس ذخیره شود
و والدین مطلع شوند بدون نقض اصل Single Responsibility Principle (SRP).

## FA - مثال بد
در این مثال، کلاس StudentManager همه کارها را انجام می‌دهد:
- افزودن دانش‌آموز
- ذخیره در دیتابیس
- اطلاع‌رسانی به والدین

مشکلات:
- SRP نقض شده است: چند مسئولیت در یک کلاس
- نگهداری و توسعه سخت است

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- StudentRepository → ذخیره داده‌های دانش‌آموز
- NotificationService → اطلاع‌رسانی به والدین
- StudentManager → هماهنگی فرآیند افزودن دانش‌آموز

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری آسان و توسعه ساده‌تر
- کد تمیز و قابل تست
