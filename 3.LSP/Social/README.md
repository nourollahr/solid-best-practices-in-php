# LSP - Social

## EN - Scenario
We are building a social network system with different types of users:
- RegularUser (can post)
- AdminUser (can post and manage content)
- GuestUser (cannot post)

Goal: ensure all subclasses can replace the parent class without breaking the system.

## EN - Bad Example
- `User` is the base class.
- `GuestUser` overrides the `post` method and throws an exception.
- Violates LSP: `GuestUser` cannot be used as a substitute for `User`.

## EN - Good Example
- Use `PostableInterface` for users who can post.
- `RegularUser` and `AdminUser` implement the interface.
- `GuestUser` does not implement the interface and is handled separately.
- All users can be used safely without breaking the system.

Advantages:
- Follows LSP
- Consistent behavior across user types
- Easier to extend with new roles

---

## FA - سناریو
ما یک شبکه اجتماعی داریم با انواع کاربر:
- RegularUser (می‌تواند پست بگذارد)
- AdminUser (می‌تواند پست بگذارد و مدیریت کند)
- GuestUser (نمی‌تواند پست بگذارد)

هدف: هر زیرکلاس بدون خراب کردن سیستم بتواند جایگزین کلاس والد شود.

## FA - مثال بد
- کلاس `User` پایه تعریف شده.
- کلاس `GuestUser` متد `post` را خراب کرده و Exception می‌دهد.
- اصل LSP نقض شده: `GuestUser` نمی‌تواند جایگزین `User` شود.

## FA - مثال خوب
- از اینترفیس `PostableInterface` برای کاربرانی که می‌توانند پست بگذارند استفاده شده است.
- کلاس‌های `RegularUser` و `AdminUser` اینترفیس را پیاده‌سازی می‌کنند.
- `GuestUser` اینترفیس را پیاده‌سازی نمی‌کند و جداگانه مدیریت می‌شود.
- همه کاربران بدون مشکل جایگزین یکدیگر می‌شوند.

مزایا:
- رعایت اصل LSP
- رفتار سازگار بین انواع کاربران
- توسعه آسان با اضافه کردن نقش‌های جدید
