# LSP - Gaming

## EN - Scenario
We are building a game with different characters:
- Warrior (can attack)
- Ghost (cannot attack)

## EN - Bad Example
- Base class Character has an attack method.
- Ghost overrides attack and throws an exception.
- Violates LSP: Ghost cannot be substituted for Character.

## EN - Good Example
- Use two interfaces: CharacterInterface and AttackableInterface.
- Warrior implements AttackableInterface.
- Ghost only implements CharacterInterface.
- No broken substitutions.

Advantages:
- Follows LSP
- Each character only implements what it can actually do
- Extensible for future abilities (e.g., Healable, Defendable)

---

## FA - سناریو
ما یک بازی داریم با کاراکترهای مختلف:
- جنگجو (می‌تواند حمله کند)
- شبح (نمی‌تواند حمله کند)

## FA - مثال بد
- کلاس Character پایه متدی برای attack دارد.
- کلاس Ghost این متد را خراب کرده و Exception می‌دهد.
- اصل LSP نقض شده چون Ghost نمی‌تواند جایگزین Character شود.

## FA - مثال خوب
- از دو اینترفیس CharacterInterface و AttackableInterface استفاده شده.
- Warrior از AttackableInterface پیروی می‌کند.
- Ghost فقط CharacterInterface را پیاده‌سازی می‌کند.
- هیچ جایگزینی شکسته نمی‌شود.

مزایا:
- رعایت اصل LSP
- هر کاراکتر فقط توانایی‌های واقعی خودش را پیاده‌سازی می‌کند
- توسعه‌پذیری آسان برای قابلیت‌های جدید (مثل Heal یا Defend)
