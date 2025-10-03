# LSP - Health

## EN - Scenario
We are building a system for handling patients.
The goal is to allow different types of patients (general, emergency)
to be treated uniformly without breaking functionality.

## EN - Bad Example
- Patient is the base class.
- EmergencyPatient overrides a method and throws an exception.
- Violates LSP: EmergencyPatient cannot be used as a substitute for Patient.

## EN - Good Example
- Use an interface (PatientInterface) for medical info.
- GeneralPatient and EmergencyPatient implement it differently.
- Both can be used interchangeably without errors.

Advantages:
- Follows LSP
- Cleaner design
- Extensible and testable

---

## FA - سناریو
ما می‌خواهیم سیستمی برای مدیریت بیماران طراحی کنیم.
هدف این است که انواع مختلف بیماران (عمومی، اورژانسی) بدون شکستن سیستم
به‌صورت یکپارچه مدیریت شوند.

## FA - مثال بد
- کلاس Patient به عنوان کلاس والد تعریف شده.
- کلاس EmergencyPatient متد والد را خراب کرده و Exception برمی‌گرداند.
- اصل LSP نقض شده: EmergencyPatient نمی‌تواند جایگزین Patient شود.

## FA - مثال خوب
- از یک اینترفیس (PatientInterface) استفاده شده.
- GeneralPatient و EmergencyPatient آن را پیاده‌سازی کرده‌اند.
- هر دو بدون مشکل قابل جایگزینی و استفاده هستند.

مزایا:
- رعایت اصل LSP
- طراحی تمیزتر
- توسعه و تست آسان‌تر
