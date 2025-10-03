# SRP - Logistic

## EN - Scenario
We are building a simple system to manage shipments in a logistics company.
The goal is to add new shipments, save them in the database,
and notify the customer without violating the Single Responsibility Principle (SRP).

## EN - Bad Example
In this example, the ShipmentManager class does everything:
- Adds a shipment
- Saves it to the database
- Notifies the customer

Problems:
- Violates SRP: the class has multiple responsibilities
- Difficult to maintain and extend

## EN - Good Example
Responsibilities are separated into distinct classes:
- ShipmentRepository → saving shipment data
- NotificationService → notifying customers
- ShipmentManager → coordinating the shipment process

Advantages:
- Each class has a single responsibility
- Easier to maintain and extend
- Code is cleaner and testable

---

## FA - سناریو
ما می‌خواهیم یک سیستم ساده برای مدیریت ارسال سفارش‌ها و کالاها در لجستیک بسازیم.
هدف این است که ارسال جدید ثبت شود، در دیتابیس ذخیره شود
و مشتری مطلع شود بدون نقض اصل Single Responsibility Principle (SRP).

## FA - مثال بد
در این مثال، کلاس ShipmentManager همه کارها را انجام می‌دهد:
- افزودن ارسال
- ذخیره در دیتابیس
- اطلاع‌رسانی به مشتری

مشکلات:
- SRP نقض شده است: چند مسئولیت در یک کلاس
- نگهداری و توسعه سخت است

## FA - مثال خوب
مسئولیت‌ها در کلاس‌های جداگانه تقسیم شده‌اند:
- ShipmentRepository → ذخیره داده‌های ارسال
- NotificationService → اطلاع‌رسانی به مشتری
- ShipmentManager → هماهنگی فرآیند ارسال

مزایا:
- هر کلاس یک مسئولیت مشخص دارد
- نگهداری آسان و توسعه ساده‌تر
- کد تمیز و قابل تست
