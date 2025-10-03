# DIP - Travel

## EN - Scenario
We are building a travel booking system.
BookingManager should depend on abstractions, not concrete booking classes.

## EN - Bad Example
- `BookingManager` directly depends on `FlightBooking`.
- Violates DIP: high-level module depends on low-level module.
- Hard to extend with new booking types.

## EN - Good Example
- Define `BookingInterface`.
- `BookingManager` depends on this interface, not concrete classes.
- New booking types can be added without modifying the manager.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک سیستم رزرو سفر داریم.
کلاس BookingManager باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `BookingManager` مستقیماً به `FlightBooking` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن نوع جدید رزرو سخت است.

## FA - مثال خوب
- اینترفیس `BookingInterface` تعریف شده است.
- `BookingManager` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن نوع جدید رزرو بدون تغییر BookingManager ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر است
