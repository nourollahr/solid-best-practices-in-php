# SRP - Travel / Booking

## EN - Scenario
We are building a simple system to manage travel bookings.
The goal is to add new bookings, save them in the database,
and notify the customer without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the BookingManager class does everything:
- Adds a booking
- Saves it to the database
- Notifies the customer

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- BookingRepository → saving booking data
- NotificationService → notifying customers
- BookingManager → coordinating the booking process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای مدیریت رزرو هتل یا بلیط سفر بسازیم.
هدف این است که رزرو جدید ثبت شود، در دیتابیس ذخیره شود
و مشتری مطلع شود بدون نقض اصل Single Responsibility Principle (SRP).

## FA - مثال بد
در این مثال، کلاس BookingManager همه کارها را انجام می‌دهد:
- افزودن رزرو
- ذخیره در دیتابیس
- اطلاع‌رسانی به مشتری

مشکلات:
- SRP نقض شده است: چند مسئولیت در یک کلاس
- نگهداری و توسعه سخت است

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- BookingRepository → ذخیره داده‌های رزرو
- NotificationService → اطلاع‌رسانی به مشتری
- BookingManager → هماهنگی فرآیند رزرو

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری آسان و توسعه ساده‌تر
- کد تمیز و قابل تست
