# DIP - IoT

## EN - Scenario
We are building an IoT system to read sensor data.
SensorManager should depend on abstractions, not concrete sensor classes.

## EN - Bad Example
- `SensorManager` directly depends on `TemperatureSensor`.
- Violates DIP: high-level module depends on low-level module.
- Hard to extend with new sensor types.

## EN - Good Example
- Define `SensorInterface`.
- `SensorManager` depends on this interface, not concrete classes.
- New sensor types can be added without modifying SensorManager.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک سیستم IoT داریم برای خواندن داده‌های سنسورها.
کلاس SensorManager باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `SensorManager` مستقیماً به `TemperatureSensor` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن نوع جدید سنسور سخت است.

## FA - مثال خوب
- اینترفیس `SensorInterface` تعریف شده است.
- `SensorManager` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن نوع جدید سنسور بدون تغییر SensorManager ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر است
