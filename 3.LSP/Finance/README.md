# LSP - Finance

## EN - Scenario
We are building a finance system with different transaction types:
- BankTransfer
- CreditPayment
- UnsupportedTransaction

Goal: ensure all subclasses can replace the parent class without breaking the transaction system.

## EN - Bad Example
- `Transaction` is the base class.
- `UnsupportedTransaction` overrides `execute` and throws an exception.
- Violates LSP: `UnsupportedTransaction` cannot be used as a substitute for `Transaction`.

## EN - Good Example
- Use `TransactionInterface` for all supported transaction types.
- `BankTransfer` and `CreditPayment` implement it differently.
- `UnsupportedTransaction` is handled separately.
- All transaction types can be used safely without breaking the system.

Advantages:
- Follows LSP
- Consistent behavior across transaction types
- Easier to extend with new transaction types

---

## FA - سناریو
ما یک سیستم مالی داریم با انواع تراکنش:
- BankTransfer (انتقال بانکی)
- CreditPayment (پرداخت اعتباری)
- UnsupportedTransaction (تراکنش غیرقابل پشتیبانی)

هدف: هر زیرکلاس بدون خراب کردن سیستم بتواند جایگزین کلاس والد شود.

## FA - مثال بد
- کلاس `Transaction` پایه تعریف شده.
- کلاس `UnsupportedTransaction` متد `execute` را خراب کرده و Exception می‌دهد.
- اصل LSP نقض شده: `UnsupportedTransaction` نمی‌تواند جایگزین `Transaction` شود.

## FA - مثال خوب
- از اینترفیس `TransactionInterface` برای تراکنش‌های پشتیبانی شده استفاده شده.
- کلاس‌های `BankTransfer` و `CreditPayment` آن را پیاده‌سازی می‌کنند.
- `UnsupportedTransaction` جداگانه مدیریت می‌شود.
- همه تراکنش‌ها بدون مشکل جایگزین یکدیگر می‌شوند.

مزایا:
- رعایت اصل LSP
- رفتار سازگار بین انواع تراکنش‌ها
- توسعه آسان با اضافه کردن تراکنش‌های جدید
