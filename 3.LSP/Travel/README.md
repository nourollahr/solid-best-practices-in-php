# LSP - Travel

## EN - Scenario
We are building a travel booking system with different types of tickets:
- RegularTicket
- VIPTicket
- CancelledTicket

Goal: ensure all subclasses can replace the parent class without breaking the booking system.

## EN - Bad Example
- `Ticket` is the base class.
- `CancelledTicket` overrides the `book` method and throws an exception.
- Violates LSP: `CancelledTicket` cannot be used as a substitute for `Ticket`.

## EN - Good Example
- Use `BookableInterface` for tickets that can be booked.
- `RegularTicket` and `VIPTicket` implement the interface.
- `CancelledTicket` does not implement the interface and is handled separately.
- All tickets can be used safely without breaking the system.

Advantages:
- Follows LSP
- Consistent behavior across ticket types
- Easier to extend with new ticket types

---

## FA - سناریو
ما یک سیستم رزرو سفر داریم با انواع بلیط:
- RegularTicket (بلیط عادی)
- VIPTicket (بلیط ویژه)
- CancelledTicket (بلیط کنسل شده)

هدف: هر زیرکلاس بدون خراب کردن سیستم بتواند جایگزین کلاس والد شود.

## FA - مثال بد
- کلاس `Ticket` پایه تعریف شده.
- کلاس `CancelledTicket` متد `book` را خراب کرده و Exception می‌دهد.
- اصل LSP نقض شده: `CancelledTicket` نمی‌تواند جایگزین `Ticket` شود.

## FA - مثال خوب
- از اینترفیس `BookableInterface` برای بلیط‌هایی که قابل رزرو هستند استفاده شده.
- کلاس‌های `RegularTicket` و `VIPTicket` اینترفیس را پیاده‌سازی می‌کنند.
- `CancelledTicket` اینترفیس را پیاده‌سازی نمی‌کند و جداگانه مدیریت می‌شود.
- همه بلیط‌ها بدون مشکل جایگزین یکدیگر می‌شوند.

مزایا:
- رعایت اصل LSP
- رفتار سازگار بین انواع بلیط‌ها
- توسعه آسان با اضافه کردن بلیط‌های جدید
