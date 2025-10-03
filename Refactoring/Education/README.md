# Refactoring - Education

## EN - Scenario
We are improving a course management system.
The original code violates SRP by mixing responsibilities.
Refactoring separates responsibilities into clear classes.

## EN - Bad Example
- `CourseManager` handles multiple responsibilities:
    - Adding courses
    - Saving to database
    - Notifying students
- Difficult to maintain and test.

## EN - Refactored Example
- `CourseRepository` → saving course data
- `NotificationService` → notifying students
- `CourseManager` → coordinating the process
- Responsibilities are clearly separated.
- Easier to test, maintain, and extend.

---

## FA - سناریو
ما یک سیستم مدیریت دوره داریم که نیاز به Refactoring دارد.
کد اولیه SRP را نقض کرده و چند مسئولیت را با هم ترکیب کرده است.
Refactoring مسئولیت‌ها را به کلاس‌های مجزا تقسیم می‌کند.

## FA - مثال بد
- کلاس `CourseManager` چند مسئولیت دارد:
    - افزودن دوره‌ها
    - ذخیره در دیتابیس
    - اطلاع‌رسانی به دانشجویان
- نگهداری و تست سخت است.

## FA - مثال اصلاح‌شده
- `CourseRepository` → ذخیره داده‌های دوره
- `NotificationService` → اطلاع‌رسانی به دانشجویان
- `CourseManager` → هماهنگی فرآیند اضافه کردن دوره
- مسئولیت‌ها کاملاً جدا شده‌اند.
- تست، نگهداری و توسعه آسان‌تر شده است.
