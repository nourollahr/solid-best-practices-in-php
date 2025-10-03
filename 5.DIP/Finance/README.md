# DIP - Finance

## EN - Scenario
We are building a finance system where accounts can be bank or cryptocurrency.
AccountManager should depend on abstractions, not concrete account classes.

## EN - Bad Example
- `AccountManager` directly depends on `BankAccount`.
- Violates DIP: high-level module depends on low-level module.
- Adding new account types requires changing AccountManager.

## EN - Good Example
- Define `AccountInterface`.
- `AccountManager` depends on this interface, not concrete classes.
- New account types can be added without modifying AccountManager.

Advantages:
- Follows DIP
- High-level modules depend on abstractions
- Easier to extend and maintain

---

## FA - سناریو
ما یک سیستم مالی داریم که حساب‌ها می‌توانند بانکی یا رمزارزی باشند.
کلاس AccountManager باید به انتزاع‌ها وابسته باشد، نه کلاس‌های جزئی.

## FA - مثال بد
- `AccountManager` مستقیماً به `BankAccount` وابسته است.
- اصل DIP نقض شده: ماژول بالا‌رده به ماژول پایین‌رده وابسته است.
- اضافه کردن نوع جدید حساب نیاز به تغییر AccountManager دارد.

## FA - مثال خوب
- اینترفیس `AccountInterface` تعریف شده است.
- `AccountManager` به این اینترفیس وابسته است، نه کلاس‌های جزئی.
- افزودن نوع جدید حساب بدون تغییر AccountManager ممکن است.

مزایا:
- رعایت اصل DIP
- ماژول‌های بالا‌رده به انتزاع‌ها وابسته‌اند
- توسعه و نگهداری آسان‌تر است
