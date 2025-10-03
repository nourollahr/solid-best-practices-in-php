# LSP - IoT

## EN - Scenario
We are building an IoT system with different types of sensors:
- TemperatureSensor
- MotionSensor
- BrokenSensor

Goal: ensure all subclasses can replace the parent class without breaking the system.

## EN - Bad Example
- `Sensor` is the base class.
- `BrokenSensor` overrides the `readData` method and throws an exception.
- Violates LSP: `BrokenSensor` cannot be used as a substitute for `Sensor`.

## EN - Good Example
- Use `SensorInterface` for sensors that can read data.
- `TemperatureSensor` and `MotionSensor` implement it.
- `BrokenSensor` does not implement the interface and is handled separately.
- All sensors can be used safely without breaking the system.

Advantages:
- Follows LSP
- Consistent behavior across sensor types
- Easier to extend with new sensor types

---

## FA - سناریو
ما یک سیستم IoT داریم با انواع سنسور:
- TemperatureSensor
- MotionSensor
- BrokenSensor

هدف: هر زیرکلاس بدون خراب کردن سیستم بتواند جایگزین کلاس والد شود.

## FA - مثال بد
- کلاس `Sensor` پایه تعریف شده.
- کلاس `BrokenSensor` متد `readData` را خراب کرده و Exception می‌دهد.
- اصل LSP نقض شده: `BrokenSensor` نمی‌تواند جایگزین `Sensor` شود.

## FA - مثال خوب
- از اینترفیس `SensorInterface` برای سنسورهایی که می‌توانند داده بدهند استفاده شده.
- کلاس‌های `TemperatureSensor` و `MotionSensor` اینترفیس را پیاده‌سازی می‌کنند.
- `BrokenSensor` اینترفیس را پیاده‌سازی نمی‌کند و جداگانه مدیریت می‌شود.
- همه سنسورها بدون مشکل جایگزین یکدیگر می‌شوند.

مزایا:
- رعایت اصل LSP
- رفتار سازگار بین انواع سنسورها
- توسعه آسان با اضافه کردن سنسورهای جدید
