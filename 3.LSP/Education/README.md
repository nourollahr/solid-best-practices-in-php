# LSP - Education

## EN - Scenario
We are building an educational system with different types of courses:
- Course (physical classroom)
- OnlineCourse
- CancelledCourse

Goal: ensure all subclasses can replace the parent class without breaking the system.

## EN - Bad Example
- `Course` is the base class.
- `OnlineCourse` and `CancelledCourse` override `getLocation` and throw exceptions.
- Violates LSP: they cannot be used as substitutes for `Course`.

## EN - Good Example
- Use `LocatableInterface` for courses with a physical location.
- Only `Course` implements the interface.
- `OnlineCourse` and `CancelledCourse` are handled separately.
- System remains stable and predictable.

Advantages:
- Follows LSP
- Consistent behavior for courses with physical locations
- Easier to extend with new course types

---

## FA - سناریو
ما یک سیستم آموزشی داریم با انواع دوره:
- Course (دوره حضوری)
- OnlineCourse (دوره آنلاین)
- CancelledCourse (دوره کنسل شده)

هدف: هر زیرکلاس بدون خراب کردن سیستم بتواند جایگزین کلاس والد شود.

## FA - مثال بد
- کلاس `Course` پایه تعریف شده.
- کلاس‌های `OnlineCourse` و `CancelledCourse` متد `getLocation` را خراب کرده و Exception می‌دهند.
- اصل LSP نقض شده: این کلاس‌ها نمی‌توانند جایگزین `Course` شوند.

## FA - مثال خوب
- از اینترفیس `LocatableInterface` برای دوره‌هایی که دارای لوکیشن فیزیکی هستند استفاده شده.
- فقط کلاس `Course` اینترفیس را پیاده‌سازی می‌کند.
- کلاس‌های `OnlineCourse` و `CancelledCourse` جداگانه مدیریت می‌شوند.
- سیستم پایدار و قابل پیش‌بینی باقی می‌ماند.

مزایا:
- رعایت اصل LSP
- رفتار سازگار برای دوره‌های دارای لوکیشن فیزیکی
- توسعه آسان با اضافه کردن دوره‌های جدید
