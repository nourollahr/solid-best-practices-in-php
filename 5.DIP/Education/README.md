# DIP - Education

## EN - Scenario
We are building an education system where courses can be online or offline.
CourseManager should depend on abstractions, not concrete course classes.

## EN - Bad Example
- `CourseManager` directly depends on `OnlineCourse`.
- Violates DIP: high-level module depends on low-level module.
- Adding new types of courses requires changing CourseManager.

## EN - Good Example
- Define `CourseInterface`.
- `CourseManager` depends on this interface, not concrete classes.
- New course types can be added without modifying CourseManager.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک سیستم آموزشی داریم که دوره‌ها می‌توانند آنلاین یا حضوری باشند.
کلاس CourseManager باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `CourseManager` مستقیماً به `OnlineCourse` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن دوره‌های جدید نیاز به تغییر CourseManager دارد.

## FA - مثال خوب
- اینترفیس `CourseInterface` تعریف شده است.
- `CourseManager` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن نوع جدید دوره بدون تغییر CourseManager ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر است
