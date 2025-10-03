# ISP - Social

## EN - Scenario
We are building a social media system with multiple services:
- PostManagement
- FriendManagement
- NotificationService

Goal: each class should implement only the interfaces it needs (Interface Segregation Principle).

## EN - Bad Example
- `SocialService` interface contains all methods.
- `PostManager` is forced to implement methods it does not need.
- Violates ISP: class depends on methods it does not use.

## EN - Good Example
- Split interfaces into `PostManagementInterface`, `FriendManagementInterface`, and `NotificationInterface`.
- Each class implements only the interface it needs.
- No class is forced to depend on unused methods.

Advantages:
- Follows ISP
- Classes have focused responsibilities
- Easier to maintain and extend

---

## FA - سناریو
ما یک شبکه اجتماعی داریم با چند سرویس:
- PostManagement
- FriendManagement
- NotificationService

هدف: هر کلاس تنها اینترفیس‌هایی را پیاده‌سازی کند که به آن نیاز دارد (رعایت ISP).

## FA - مثال بد
- اینترفیس `SocialService` شامل همه متدها است.
- `PostManager` مجبور است متدهایی را پیاده‌سازی کند که نیاز ندارد.
- اصل ISP نقض شده: کلاس به متدهایی وابسته است که استفاده نمی‌کند.

## FA - مثال خوب
- اینترفیس‌ها به `PostManagementInterface`، `FriendManagementInterface` و `NotificationInterface` تقسیم شده‌اند.
- هر کلاس تنها اینترفیس مورد نیاز خود را پیاده‌سازی می‌کند.
- هیچ کلاس مجبور نیست به متدهای غیرضروری وابسته باشد.

مزایا:
- رعایت اصل ISP
- کلاس‌ها مسئولیت‌های متمرکز دارند
- نگهداری و توسعه آسان‌تر است
