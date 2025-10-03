# SOLID Best Practices in PHP / بهترین تمرین‌های SOLID در PHP

This repository demonstrates **SOLID principles** in PHP (8.4) with **practical examples** across multiple domains:
Health, Finance, Ecommerce, Education, Social, Travel, Logistics, Gaming, IoT.

این مخزن، **اصول SOLID** را در PHP (نسخه 8.4) با **مثال‌های واقعی و قابل لمس** در حوزه‌های مختلف نشان می‌دهد:  
سلامت، مالی، فروشگاه آنلاین، آموزش، شبکه‌های اجتماعی، سفر، لجستیک، بازی، و اینترنت اشیا.

Each principle is shown with **Bad Examples** (violating the principle) and **Good Examples / Refactored** (following the principle).

برای هر اصل، **مثال‌های بد (نقض اصل)** و **مثال‌های خوب / Refactored (رعایت اصل)** ارائه شده است.

---

## SOLID Principles / اصول SOLID

1. **SRP - Single Responsibility Principle / اصل مسئولیت واحد**  
   Each class should have a single responsibility.  
   هر کلاس باید یک مسئولیت مشخص داشته باشد.  
   [Examples → SRP folder](./1.SRP/)

2. **OCP - Open/Closed Principle / اصل باز/بسته**  
   Software entities should be open for extension but closed for modification.  
   موجودیت‌های نرم‌افزاری باید برای توسعه باز و برای تغییر بسته باشند.  
   [Examples → OCP folder](./2.OCP/)

3. **LSP - Liskov Substitution Principle / اصل جایگزینی لیسکوف**  
   Subtypes must be substitutable for their base types.  
   زیرکلاس‌ها باید قابل جایگزینی با کلاس پایه خود باشند.  
   [Examples → LSP folder](./3.LSP/)

4. **ISP - Interface Segregation Principle / اصل تفکیک اینترفیس**  
   Clients should not be forced to depend on interfaces they do not use.  
   کلاینت‌ها نباید مجبور شوند به اینترفیس‌هایی که استفاده نمی‌کنند وابسته باشند.  
   [Examples → ISP folder](./4.ISP/)

5. **DIP - Dependency Inversion Principle / اصل وارونگی وابستگی**  
   High-level modules should not depend on low-level modules; both should depend on abstractions.  
   ماژول‌های سطح بالا نباید به ماژول‌های سطح پایین وابسته باشند؛ هر دو باید به انتزاع‌ها وابسته باشند.  
   [Examples → DIP folder](./5.DIP/)

---

## Refactoring / Best Practices / بازسازی و بهترین تمرین‌ها
This folder demonstrates how to **refactor code** to follow SOLID principles.  
It includes domain-specific examples where Bad Code is improved into clean, maintainable, and testable code.

این پوشه نشان می‌دهد چگونه می‌توان **کد را بازسازی کرد** تا اصول SOLID رعایت شود.  
شامل مثال‌های حوزه‌ای است که در آن‌ها کد بد به کدی تمیز، قابل نگهداری و تست‌پذیر تبدیل شده است.

[Refactoring examples → Refactoring folder](./Refactoring/)

---

## Domains / حوزه‌ها
- Health / سلامت
- Finance / مالی
- Ecommerce / فروشگاه آنلاین
- Education / آموزش
- Social / شبکه‌های اجتماعی
- Travel / سفر
- Logistics / لجستیک
- Gaming / بازی
- IoT / اینترنت اشیا

---

## Usage / استفاده
1. Clone the repository / کلون کردن مخزن:
```bash
git clone https://github.com/your-username/solid-best-practices-in-php.git
```

2. Explore the folders for each principle and domain / پوشه‌ها را برای هر اصل و حوزه بررسی کنید.

3. Run the PHP examples with PHP 8.4 / اجرای مثال‌ها با PHP 8.4:
```bash
php ExampleFile.php
```

## Contribution / مشارکت
Feel free to submit PRs for:
- Adding new examples
- Supporting other languages or frameworks
- Improving existing examples and documentation

می‌توانید PR ارسال کنید برای:
- افزودن مثال‌های جدید
- پشتیبانی از زبان‌ها یا فریمورک‌های دیگر
- بهبود مثال‌ها و مستندات موجود