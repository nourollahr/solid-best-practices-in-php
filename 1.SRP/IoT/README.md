# SRP - IoT

## EN - Scenario
We are building a simple system to manage sensor data in IoT devices.
The goal is to register new sensor data, save it in the database,
and send alerts without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the SensorManager class does everything:
- Adds sensor data
- Saves it to the database
- Sends alerts

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- SensorRepository → saving sensor data
- AlertService → sending alerts
- SensorManager → coordinating the sensor data process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای مدیریت داده‌های حسگرها در دستگاه‌های IoT بسازیم.
هدف این است که داده‌های جدید حسگر ثبت شوند، در دیتابیس ذخیره شوند
و هشدار به کاربر ارسال شود بدون نقض اصل Single Responsibility Principle (SRP).

## FA - مثال بد
در این مثال، کلاس SensorManager همه کارها را انجام می‌دهد:
- افزودن داده حسگر
- ذخیره در دیتابیس
- ارسال هشدار

مشکلات:
- SRP نقض شده است: چند مسئولیت در یک کلاس
- نگهداری و توسعه سخت است

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- SensorRepository → ذخیره داده‌های حسگر
- AlertService → ارسال هشدار
- SensorManager → هماهنگی فرآیند داده حسگر

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری آسان و توسعه ساده‌تر
- کد تمیز و قابل تست
