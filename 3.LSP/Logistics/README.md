# LSP - Logistics

## EN - Scenario
We are building a logistics system with different types of packages:
- StandardPackage (can be shipped normally)
- FragilePackage (requires careful handling)
- BrokenPackage (cannot be shipped)

Goal: ensure all subclasses can replace the parent class without breaking the shipment process.

## EN - Bad Example
- `Package` is the base class.
- `BrokenPackage` overrides the `ship` method and throws an exception.
- Violates LSP: `BrokenPackage` cannot be used as a substitute for `Package`.

## EN - Good Example
- Use `ShippableInterface` for packages that can be shipped.
- `StandardPackage` and `FragilePackage` implement the interface.
- `BrokenPackage` does not implement the interface and is handled separately.
- All packages can be used safely without breaking the system.

Advantages:
- Follows LSP
- Consistent behavior across package types
- Easier to extend with new package types

---

## FA - سناریو
ما یک سیستم لجستیک داریم با انواع بسته‌ها:
- StandardPackage (قابل ارسال عادی)
- FragilePackage (نیاز به مراقبت ویژه)
- BrokenPackage (غیرقابل ارسال)

هدف: هر زیرکلاس بدون خراب کردن سیستم بتواند جایگزین کلاس والد شود.

## FA - مثال بد
- کلاس `Package` پایه تعریف شده.
- کلاس `BrokenPackage` متد `ship` را خراب کرده و Exception می‌دهد.
- اصل LSP نقض شده: `BrokenPackage` نمی‌تواند جایگزین `Package` شود.

## FA - مثال خوب
- از اینترفیس `ShippableInterface` برای بسته‌های قابل ارسال استفاده شده.
- کلاس‌های `StandardPackage` و `FragilePackage` اینترفیس را پیاده‌سازی می‌کنند.
- `BrokenPackage` اینترفیس را پیاده‌سازی نمی‌کند و جداگانه مدیریت می‌شود.
- همه بسته‌ها بدون مشکل جایگزین یکدیگر می‌شوند.

مزایا:
- رعایت اصل LSP
- رفتار سازگار بین انواع بسته‌ها
- توسعه آسان با اضافه کردن بسته‌های جدید
