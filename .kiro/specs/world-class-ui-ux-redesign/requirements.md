# Requirements Document — إعادة تصميم واجهة المستخدم لمنصة EduGate

## Introduction

EduGate هي منصة منح دراسية مبنية على Laravel 13 + Tailwind CSS v4 + Alpine.js. الهدف من هذه المرحلة هو إعادة تصميم شاملة وعميقة لواجهة المستخدم (UI/UX) بحيث ترقى المنصة لمستوى أفضل المواقع التعليمية العالمية (Coursera, LinkedIn Learning, Common App). يشمل التصميم نظام تصميم موحد، جميع الصفحات الرئيسية، استجابة كاملة للجوال، دعم ثنائي اللغة (عربي/إنجليزي مع RTL)، وإمكانية وصول WCAG 2.1 AA.

---

## Glossary

- **Design_System**: منظومة التصميم الموحدة التي تشمل الألوان والخطوط والمسافات ومكتبة المكونات
- **Component_Library**: مكتبة مكونات Blade/Alpine.js القابلة لإعادة الاستخدام
- **Navbar**: شريط التنقل العلوي الرئيسي
- **Sidebar**: الشريط الجانبي للفلترة أو التنقل
- **Hero_Section**: القسم الرئيسي في أعلى الصفحة
- **Scholarship_Card**: بطاقة عرض المنحة الدراسية
- **University_Card**: بطاقة عرض الجامعة
- **Country_Card**: بطاقة عرض الدولة
- **Filter_Panel**: لوحة الفلاتر المتقدمة
- **Dashboard**: لوحة تحكم الطالب
- **Student_Profile**: ملف الطالب الشخصي الكامل
- **Compare_Tool**: أداة المقارنة جنباً إلى جنب
- **Skeleton_Loader**: مكون التحميل الهيكلي (placeholder أثناء تحميل البيانات)
- **Micro_Interaction**: تأثيرات تفاعلية صغيرة (hover, focus, click)
- **RTL_Support**: دعم الكتابة من اليمين إلى اليسار للغة العربية
- **Dark_Mode**: وضع الألوان الداكنة
- **Blade_Template**: قالب Laravel Blade
- **Alpine_Component**: مكون Alpine.js للتفاعلية
- **Vite**: أداة البناء المستخدمة في المشروع
- **WCAG**: معايير إمكانية الوصول لمحتوى الويب (Web Content Accessibility Guidelines)
- **Pricing_Card**: بطاقة عرض خطة الاشتراك
- **Notification_Bell**: أيقونة الإشعارات في الـ Navbar
- **Breadcrumb**: مسار التنقل التدريجي (Home > Countries > Germany)
- **CTA**: زر أو قسم الدعوة للتصرف (Call To Action)

---

## Requirements

---

### Requirement 1: نظام التصميم الموحد (Design System)

**User Story:** بصفتي مطوّراً على منصة EduGate، أريد نظام تصميم موحداً ومتسقاً، حتى تظهر جميع صفحات المنصة بمظهر احترافي متناسق ويسهل صيانتها وتطويرها.

#### معايير القبول

1. THE Design_System SHALL يحدد لوحة ألوان رئيسية تتضمن: اللون الأساسي (Orange-600 `#EA580C`) كـ brand color، واللون الثانوي (Slate-900 `#0F172A`) كـ dark neutral، واللون الخلفي (White `#FFFFFF` وSlate-50 `#F8FAFC`) كـ surface colors، ولون النجاح (Emerald-500) والتحذير (Amber-500) والخطأ (Red-500) كـ semantic colors.
2. THE Design_System SHALL يحدد نظام خطوط يعتمد `Inter` للغة الإنجليزية و`Cairo` للغة العربية، مع مقاييس: `xs:12px`، `sm:14px`، `base:16px`، `lg:18px`، `xl:20px`، `2xl:24px`، `3xl:30px`، `4xl:36px`، `5xl:48px`، `6xl:60px`، `7xl:72px`، `8xl:96px`.
3. THE Design_System SHALL يحدد نظام مسافات (spacing scale) مبني على 4px base: `1:4px`، `2:8px`، `3:12px`، `4:16px`، `6:24px`، `8:32px`، `10:40px`، `12:48px`، `16:64px`، `20:80px`، `24:96px`، `32:128px`.
4. THE Design_System SHALL يحدد نظام border-radius موحد: `sm:8px`، `md:12px`، `lg:16px`، `xl:20px`، `2xl:24px`، `3xl:30px`، `full:9999px`.
5. THE Design_System SHALL يحدد نظام shadows: `sm`، `md`، `lg`، `xl`، `2xl` مع قيم محددة وألوان ملونة للـ brand (مثل `shadow-orange-600/20`).
6. THE Component_Library SHALL تتضمن المكونات الأساسية التالية كـ Blade partials قابلة لإعادة الاستخدام: `x-btn-primary`، `x-btn-secondary`، `x-btn-ghost`، `x-badge`، `x-card`، `x-input`، `x-select`، `x-modal`، `x-dropdown`، `x-tooltip`، `x-avatar`، `x-alert`، `x-skeleton`.
7. WHEN يُحمّل أي صفحة، THE Component_Library SHALL تعرض رموز Lucide Icons من خلال `data-lucide` attributes مع تهيئة JavaScript موحدة.
8. THE Design_System SHALL يدعم متغيرات CSS (`--color-primary`، `--color-secondary`، إلخ) في ملف `resources/css/app.css` باستخدام Tailwind CSS v4 `@theme` directive.
9. WHERE تُفعَّل خاصية RTL، THE Design_System SHALL يعكس جميع المكونات بشكل صحيح: padding، margin، text-align، flex-direction، أيقونات الأسهم.
10. THE Component_Library SHALL توثَّق في ملف `resources/views/components/README.md` مع مثال استخدام لكل مكون.

---

### Requirement 2: التنقل والتخطيط العام (Navigation & Layout)

**User Story:** بصفتي مستخدماً للمنصة، أريد تنقلاً واضحاً وسريعاً بين الصفحات على جميع الأجهزة، حتى أصل لأي محتوى في خطوات قليلة.

#### معايير القبول

1. THE Navbar SHALL يعرض على سطح المكتب: شعار EduGate، روابط رئيسية (المنح، الجامعات، الدول، البحث، المقارنة)، زر تغيير اللغة (AR/EN)، Notification_Bell للمستخدمين المسجلين فقط، صورة المستخدم مع Dropdown للمستخدمين المسجلين، وزر "ابدأ مجاناً" للزوار غير المسجلين.
2. WHEN عرض الشاشة يقل عن 768px بناءً على قياس العرض في الوقت الفعلي، THE Navbar SHALL يطوي روابط التنقل في قائمة جانبية (drawer) تنزلق من اليسار في وضع الإنجليزية ومن اليمين في وضع العربية.
3. THE Navbar SHALL يتغير مظهره عند الـ scroll بأكثر من 80px: يكتسب خلفية بيضاء translucent مع `backdrop-blur-xl` و`shadow-lg`، مع انتقال سلس `transition-all duration-300`.
4. WHEN يكون المستخدم في صفحة معينة، THE Navbar SHALL يبرز الرابط النشط بلون `orange-600` وفق الـ `active` state.
5. WHEN يكون المستخدم مسجلاً ولديه إشعارات غير مقروءة، THE Navbar SHALL يعرض Notification_Bell مع badge يحتوي عدد الإشعارات غير المقروءة وتُحدَّث بدون تحديث الصفحة (Alpine.js polling أو Livewire). الـ Notification_Bell لا تظهر للزوار غير المسجلين.
6. THE Sidebar SHALL تُستخدم حصراً في صفحات الفلترة (المنح، الجامعات، البحث) ولا تظهر في الصفحات الأخرى. تحتوي على: فلاتر متعددة، زر "تطبيق الفلاتر"، زر "إعادة ضبط"، وعداد نتائج ديناميكي.
7. WHEN تكون الصفحة من صفحات الدول ذات التسلسل الهرمي (مثل: الدول > ألمانيا)، THE Blade_Template SHALL يعرض Breadcrumb مع structured data schema.org BreadcrumbList. الـ Breadcrumb يظهر فقط في الصفحات المرتبطة بالدول.
8. THE Footer SHALL يتضمن: شعار + وصف قصير، روابط سريعة مقسمة لأعمدة، روابط اجتماعية، نص حقوق الملكية، ومبدّل اللغة.
9. THE Navbar SHALL يكون sticky مع `z-50` ولا يختفي عند الـ scroll لأسفل (always visible).
10. IF المستخدم غير مسجل ويحاول الوصول لصفحة محمية، THEN THE Navbar SHALL يعيد توجيهه لصفحة تسجيل الدخول مع رسالة توضيحية.

---

### Requirement 3: الصفحة الرئيسية (Landing Page)

**User Story:** بصفتي زائراً جديداً للمنصة، أريد صفحة رئيسية جذابة ومقنعة توضح قيمة المنصة وتدفعني للتسجيل والبحث عن المنح.

#### معايير القبول

1. THE Hero_Section SHALL يحتوي على: عنوان رئيسي بخط لا يقل عن `5xl` (48px)، وصف فرعي، شارة badge متحركة "منصة رقم 1 للمنح في الوطن العربي"، وشريط بحث ذكي متكامل مع حقل نص وقائمتي اختيار (الدولة، المجال).
2. WHEN يكتب المستخدم في شريط البحث أكثر من 2 حرف، THE Hero_Section SHALL يعرض اقتراحات بحث فورية (instant search) باستخدام Alpine.js و debounce 300ms من API `/api/v1/search`.
3. THE Hero_Section SHALL يعرض إحصائيات تفاعلية (animated counters) تشمل: عدد المنح، عدد الجامعات، عدد الدول، عدد المستخدمين — تكون دائماً مرئية في الصفحة، وتتحرك CountUp animation مرة واحدة فقط عند دخول القسم في الـ viewport لأول مرة (Intersection Observer).
4. THE Hero_Section SHALL يعرض شعارات المنظمات الداعمة (UNESCO، EU، DAAD، إلخ) بـ grayscale تتحول لألوانها عند hover، في شريط أفقي.
5. THE Blade_Template SHALL يعرض قسم "المنح المميزة" يحتوي 6 Scholarship_Cards على الأقل، مع زر "عرض الكل".
6. THE Scholarship_Card SHALL تعرض: صورة/أيقونة، اسم المنحة، اسم الجامعة/المزود، نوع التمويل (كاملة/جزئية) كـ badge ملون، تاريخ الإغلاق، وعلامة "ينتهي قريباً" إذا كان أقل من 30 يوماً.
7. THE Blade_Template SHALL يعرض قسم "أفضل الجامعات" بـ University_Cards تحتوي: صورة الغلاف، شعار الجامعة، الاسم، المدينة، ترتيب QS.
8. THE Blade_Template SHALL يعرض قسم "استكشف بالدولة" بـ Country_Cards بصرية كبيرة (صورة خلفية + overlay gradient + اسم الدولة + عدد الجامعات).
9. THE Blade_Template SHALL يعرض قسم "شهادات الطلاب" (Testimonials) يحتوي على 3-5 شهادات مع صورة الطالب، الاسم، البلد، المنحة التي حصل عليها.
10. THE Blade_Template SHALL يعرض قسم CTA نهائي بخلفية ملونة بلون العلامة التجارية، مع زر "ابدأ مجاناً" وزر "استكشف المنح".
11. WHEN تُحمّل الصفحة الرئيسية، THE Blade_Template SHALL يعرض Skeleton_Loader لمدة تحميل تحاكي البيانات الحقيقية قبل ظهور المحتوى.
12. THE Blade_Template SHALL يحتوي قسم "كيف يعمل" (How It Works) بـ 3 خطوات مرقمة مع أيقونات ووصف مختصر.

---

### Requirement 4: صفحة قائمة المنح (Scholarships Index)

**User Story:** بصفتي طالباً يبحث عن منح دراسية، أريد صفحة بحث متقدمة مع فلاتر شاملة تساعدني على إيجاد المنحة المناسبة لي بسرعة.

#### معايير القبول

1. THE Filter_Panel SHALL تحتوي الفلاتر التالية: البحث النصي، الدولة (multi-select)، الدرجة العلمية، المجال الدراسي، نوع التمويل (كاملة/جزئية/أخرى)، التغطية (رسوم دراسية / معيشة / تذكرة طيران / تأمين صحي)، الموعد النهائي، الحد الأدنى لـ GPA، شرط اللغة الإنجليزية.
2. WHEN يغيّر المستخدم أي فلتر، THE Filter_Panel SHALL تُحدّث قائمة النتائج فورياً دون تحديث الصفحة باستخدام Alpine.js + Fetch API مع debounce 400ms.
3. THE Blade_Template SHALL يعرض عدد النتائج الحالي بجانب عنوان الصفحة ("127 منحة متاحة").
4. THE Scholarship_Card SHALL تعرض في وضع العرض الشبكي (grid): صورة، badge نوع التمويل، اسم المنحة، اسم الجهة المانحة، علامات التغطية (chips)، تاريخ الإغلاق مع عداد تنازلي إذا كان أقل من 30 يوماً، زر حفظ (bookmark icon).
5. THE Blade_Template SHALL يدعم تبديل العرض بين Grid (3 أعمدة) وList (صف واحد عريض) مع حفظ التفضيل في localStorage.
6. THE Blade_Template SHALL يتضمن قائمة ترتيب (Sort By): الأحدث، أقرب موعد، الأكثر مشاهدة، الأكثر حفظاً.
7. THE Blade_Template SHALL يعرض Skeleton_Loader (6 بطاقات) أثناء تحميل النتائج، بصرف النظر عن احتمال عدم وجود نتائج.
8. IF لا توجد نتائج للفلاتر المطبقة، THEN THE Blade_Template SHALL يعرض رسالة "لا توجد نتائج" مع اقتراحين: إعادة ضبط الفلاتر، ومقترحات بحث بديلة.
9. THE Blade_Template SHALL تدعم Pagination بتصميم احترافي أو Infinite Scroll، وتكون إحدى الطريقتين مُفعّلة دائماً عند وجود نتائج.
10. WHERE كان المستخدم مسجلاً، THE Scholarship_Card SHALL تعرض زر حفظ/إلغاء حفظ يتحول فورياً عند الضغط (optimistic UI).

---

### Requirement 5: صفحة تفاصيل المنحة (Scholarship Show)

**User Story:** بصفتي طالباً مهتماً بمنحة معينة، أريد صفحة تفاصيل شاملة وواضحة تعطيني كل المعلومات التي أحتاجها لاتخاذ قرار التقديم.

#### معايير القبول

1. THE Blade_Template SHALL يعرض Hero Section للمنحة يتضمن: صورة الغلاف أو gradient ملون، اسم المنحة، اسم الجهة المانحة، بلد الدراسة، نوع التمويل كـ badge كبير، زر "تقدم الآن" (رابط خارجي `application_link`)، وزر "احفظ المنحة".
2. THE Blade_Template SHALL يعرض قسم "نظرة عامة سريعة" كـ info cards أفقية تتضمن: القيمة الإجمالية، المدة، الموعد النهائي مع عداد تنازلي، الجنسيات المؤهلة، الدرجة العلمية.
3. THE Blade_Template SHALL يعرض قسم "ما تغطيه المنحة" بـ chips/badges ملونة: رسوم دراسية، معيشة، تذكرة طيران، تأمين صحي، كتب — مع علامة ✓ أو ✗ لكل بند.
4. THE Blade_Template SHALL يعرض قسم "متطلبات التقديم" يشمل: الحد الأدنى لـ GPA، شروط اللغة (IELTS/TOEFL/Duolingo)، شروط الجنس، الحد الأدنى/الأقصى للسن، عدد خطابات التوصية، هل يتطلب مقابلة.
5. THE Blade_Template SHALL يعرض وصف المنحة (description/description_ar) كنص منسق بـ prose typography.
6. THE Blade_Template SHALL يعرض قسم "الجامعة المضيفة" بمعلومات مختصرة مع رابط لصفحة الجامعة الكاملة.
7. THE Blade_Template SHALL يعرض قسم "منح مشابهة" (Related Scholarships) بـ 3-4 Scholarship_Cards.
8. WHEN تبقى أقل من 7 أيام على Deadline أو حتى بعد انتهائه، THE Blade_Template SHALL يعرض banner تحذيري أحمر في أعلى الصفحة.
9. THE Blade_Template SHALL يتضمن sticky sidebar على سطح المكتب يحتوي: زر "تقدم الآن"، الموعد النهائي، Progress Bar يبيّن الأيام المتبقية، وزر المشاركة (Share).
10. THE Blade_Template SHALL يعرض بيانات Schema.org JSON-LD من نوع `Scholarship` أو `EducationalOccupationalCredential` لتحسين SEO.

---

### Requirement 6: صفحة قائمة الجامعات (Universities Index)

**User Story:** بصفتي طالباً يستكشف الجامعات، أريد صفحة تعرض الجامعات بشكل جذاب مع إمكانية الفلترة والمقارنة السريعة.

#### معايير القبول

1. THE Filter_Panel SHALL تتضمن فلاتر: البحث النصي، الدولة، نوع الجامعة (حكومية/خاصة/تقنية)، نطاق الرسوم الدراسية (range slider)، نطاق ترتيب QS، الجامعات التي تقدم منحاً فقط.
2. THE University_Card SHALL تعرض في Grid Mode: صورة الغلاف، شعار الجامعة floating، الاسم، المدينة + الدولة (مع علم)، ترتيب QS badge، نوع الجامعة، عدد المنح المتاحة، زر "مقارنة" (checkbox يضيف للـ Compare Tool).
3. THE Blade_Template SHALL تدعم Grid View (3-4 أعمدة) وList View مع حفظ التفضيل.
4. WHEN يحدد المستخدم جامعة ثانية للمقارنة تلقائياً، THE Blade_Template SHALL يعرض floating bar في أسفل الشاشة مع أزرار الجامعات المحددة وزر "قارن الآن" — يستمر ظهور الـ bar حتى لو كانت نتائج البحث الحالية فارغة، إذ يمكن للمستخدم مقارنة الجامعات التي حددها مسبقاً.
5. THE Blade_Template SHALL يعرض عدد النتائج وخيار الترتيب (ترتيب QS، الأحدث، الأكثر منحاً).
6. THE Blade_Template SHALL يدعم Pagination أو Infinite Scroll.

---

### Requirement 7: صفحة تفاصيل الجامعة (University Show)

**User Story:** بصفتي طالباً يريد معرفة تفاصيل جامعة معينة، أريد صفحة شاملة تعطيني كل المعلومات عن الجامعة من ترتيبات وبرامج ومنح وتكاليف.

#### معايير القبول

1. THE Blade_Template SHALL يعرض Hero Section يتضمن: صورة الغلاف كاملة العرض مع overlay gradient، شعار الجامعة floating، اسم الجامعة، الموقع (المدينة + الدولة)، badges: ترتيب QS، نوع الجامعة، حالة التحقق، ورابط الموقع الرسمي.
2. THE Blade_Template SHALL يعرض قسم "إحصائيات سريعة" كـ info cards: عدد الطلاب، نسبة القبول، نطاق الرسوم، سنة التأسيس.
3. THE Blade_Template SHALL يعرض قسم "وصف الجامعة" كنص منسق يدعم اللغتين.
4. THE Blade_Template SHALL يعرض قسم "المنح المتاحة" بـ Scholarship_Cards صغيرة (compact) مع رابط "عرض الكل".
5. THE Blade_Template SHALL يعرض قسم "البرامج الدراسية" (Programs) مصنفة حسب الدرجة العلمية.
6. THE Blade_Template SHALL يعرض قسم "الترتيبات العالمية" (Rankings) من مصادر متعددة (QS، THE) في جدول مرتب.
7. THE Blade_Template SHALL يعرض قسم "آراء الطلاب" (Reviews) مع تقييم نجوم وتعليقات. تُعرض جميع الأقسام بصرف النظر عن توفر محتوى، مع عرض empty state أو نص placeholder عند انعدام البيانات.
8. THE Blade_Template SHALL يتضمن sticky sidebar يحتوي: معلومات الاتصال، زر "احفظ الجامعة"، زر "قارن"، وروابط سريعة للأقسام.
9. WHEN تحتوي الجامعة على صور متعددة، THE Blade_Template SHALL يعرض gallery أو slider بـ lightbox. IF فشل تحميل الـ gallery component، THEN THE Blade_Template SHALL يعرض رسالة خطأ أو placeholder بدلاً من العودة لعرض صورة مفردة.

---

### Requirement 8: صفحة قائمة الدول (Countries Index)

**User Story:** بصفتي طالباً يستكشف وجهات الدراسة، أريد صفحة دول جذابة بصرياً تعطيني نظرة سريعة عن كل وجهة دراسية.

#### معايير القبول

1. THE Blade_Template SHALL يعرض Country_Cards في grid بصري يعتمد صورة خلفية للدولة مع overlay gradient، ويشمل: علم الدولة، اسم الدولة، المنطقة الجغرافية، عدد الجامعات، عدد المنح.
2. THE Blade_Template SHALL تدعم التصفية بالمنطقة الجغرافية (أوروبا، آسيا، أمريكا الشمالية، إلخ) كـ tab bar أفقي.
3. THE Country_Card SHALL تعرض مؤشراً بصرياً لمستوى "الفرص المتاحة" (عدد المنح كـ progress indicator) لجميع الدول بما فيها ذات الصفر منح، مع عرض zero/empty state ورسالة مناسبة.
4. THE Blade_Template SHALL يعرض قسم "أكثر الدول طلباً" كـ featured section في أعلى الصفحة.

---

### Requirement 9: صفحة تفاصيل الدولة (Country Show)

**User Story:** بصفتي طالباً مهتماً بالدراسة في دولة معينة، أريد دليل دراسة شاملاً عن تلك الدولة يغطي كل ما أحتاج لمعرفته.

#### معايير القبول

1. THE Blade_Template SHALL يعرض Hero Section يتضمن: صورة غلاف الدولة، علم الدولة، اسم الدولة، المنطقة، ووصف مختصر.
2. THE Blade_Template SHALL يعرض قسم "إحصائيات الدراسة" يشمل: متوسط الرسوم الدراسية، تكلفة المعيشة التقديرية، عدد الجامعات، عدد المنح المتاحة.
3. THE Blade_Template SHALL يعرض قسم "أفضل الجامعات" في هذه الدولة بـ University_Cards مختصرة، ويُعرض القسم حتى عند عدم وجود جامعات مع empty state مناسب.
4. THE Blade_Template SHALL يعرض قسم "المنح المتاحة" من وفي هذه الدولة.
5. THE Blade_Template SHALL يعرض قسم "دليل الدراسة" كنص منسق يغطي: نظام التعليم، اللغات المستخدمة، متطلبات التأشيرة العامة، تكاليف المعيشة.
6. WHEN تكون اللغة عربية، THE Blade_Template SHALL يعرض جميع المحتوى باللغة العربية (name_ar، description_ar).

---

### Requirement 10: صفحة البحث المتقدم (Search Page)

**User Story:** بصفتي طالباً يريد إيجاد فرصة دراسية محددة، أريد محرك بحث متقدم يجمع المنح والجامعات والدول في مكان واحد مع نتائج فورية.

#### معايير القبول

1. THE Blade_Template SHALL يعرض شريط بحث مركزي كبير (Spotlight Search) يكون focus تلقائياً عند فتح الصفحة.
2. WHEN يكتب المستخدم في حقل البحث، THE Blade_Template SHALL يعرض نتائج فورية مقسمة بـ tabs: "المنح" (Scholarships)، "الجامعات" (Universities)، "الدول" (Countries) — باستخدام Alpine.js و API `/api/v1/search`.
3. THE Blade_Template SHALL يعرض "البحث الحديث" (Recent Searches) من localStorage عند فتح الصفحة وحقل البحث فارغ.
4. THE Filter_Panel SHALL تتضمن فلاتر متقدمة لكل نوع من النتائج مع تطبيق ديناميكي. تعمل الفلاتر بدون حاجة لإدخال كلمة بحث، مما يتيح للمستخدم تصفح المحتوى المفلتر مباشرةً.
5. WHEN لا توجد نتائج، THE Blade_Template SHALL يعرض اقتراحات بديلة ورسالة "لا توجد نتائج" بصرف النظر عن طول كلمة البحث أو محتواها.
6. THE Blade_Template SHALL يعرض عداد زمني لمدة البحث (مثل "وجدنا 47 نتيجة في 0.23 ثانية").

---

### Requirement 11: صفحة المقارنة (Compare Page)

**User Story:** بصفتي طالباً يتردد بين جامعتين أو منحتين، أريد أداة مقارنة واضحة تضع الخيارات جنباً إلى جنب لاتخاذ قرار مدروس.

#### معايير القبول

1. THE Compare_Tool SHALL يدعم مقارنة 2 إلى 4 عناصر (جامعات أو منح) جنباً إلى جنب في جدول responsive.
2. THE Blade_Template SHALL يعرض صف رأس (header row) لكل عنصر يتضمن: صورة، اسم، وزر إزالة (×).
3. THE Blade_Template SHALL يعرض صفوف المقارنة التالية للجامعات: ترتيب QS، نوع الجامعة، الموقع، نطاق الرسوم، نسبة القبول، عدد الطلاب، عدد المنح المتاحة.
4. THE Blade_Template SHALL يعرض صفوف المقارنة التالية للمنح: نوع التمويل، القيمة الإجمالية، التغطية، الموعد النهائي، متطلبات GPA، شروط اللغة.
5. THE Blade_Template SHALL يُبرز القيمة "الأفضل" في كل صف بلون أخضر والأسوأ بلون أحمر.
6. WHEN تكون قائمة المقارنة فارغة، THE Blade_Template SHALL يعرض واجهة empty state تدعو المستخدم لاختيار عناصر للمقارنة من خلال بحث مدمج، بالتزامن مع بقية عناصر الواجهة.
7. THE Blade_Template SHALL يوفر زر "تصدير PDF" للمقارنة وزر "مشاركة الرابط" — يكون الزران متاحَين دائماً بصرف النظر عن حالة قائمة المقارنة.

---

### Requirement 12: لوحة تحكم الطالب (Student Dashboard)

**User Story:** بصفتي طالباً مسجلاً، أريد لوحة تحكم شخصية تعطيني نظرة شاملة على نشاطاتي وتتبع تطبيقاتي وتذكّرني بالمواعيد النهائية.

#### معايير القبول

1. THE Dashboard SHALL يعرض Welcome Section يتضمن: اسم الطالب، صورته، رسالة ترحيب مخصصة، واقتراح "أكمل ملفك الشخصي" إذا كانت نسبة الاكتمال أقل من 80%.
2. THE Dashboard SHALL يعرض Quick Stats cards تشمل: عدد المنح المحفوظة، عدد الطلبات، المواعيد القادمة (خلال 30 يوماً)، الإشعارات غير المقروءة.
3. THE Dashboard SHALL يعرض قسم "المواعيد النهائية القادمة" (Upcoming Deadlines) كـ timeline مرتبة زمنياً مع ألوان حسب الأولوية: أحمر (أقل من 7 أيام)، برتقالي (7-30 يوم)، أخضر (أكثر من 30 يوم). يُعرض القسم دائماً حتى عند عدم وجود مواعيد.
4. THE Dashboard SHALL يعرض قسم "طلباتي" (My Applications) بـ Kanban-style أو قائمة مرحلية تشمل: جديد، قيد المراجعة، قُبل، رُفض.
5. THE Dashboard SHALL يعرض قسم "المنح المحفوظة" (Saved Scholarships) بـ 4-6 Scholarship_Cards مختصرة مع رابط "عرض الكل".
6. THE Dashboard SHALL يعرض قسم "الإشعارات الأخيرة" (Recent Notifications) بآخر 5 إشعارات مع زر "تحديد الكل كمقروء".
7. THE Dashboard SHALL يعرض قسم "المنح المقترحة لك" (Recommended) بناءً على بيانات الملف الشخصي (الجنسية، المجال، المرحلة الدراسية).
8. WHEN يحدّث المستخدم حالة طلب، THE Dashboard SHALL يتحدث قسم "طلباتي" فورياً دون تحديث الصفحة. IF فشل التحديث بسبب مشكلة في الشبكة أو الخادم، THEN THE Dashboard SHALL يعرض رسالة خطأ واضحة ويعيد الواجهة لحالتها السابقة (rollback).
9. THE Dashboard SHALL يعرض Progress Bar لاكتمال الملف الشخصي مع قائمة "أكمل بياناتك" (complete profile checklist).

---

### Requirement 13: صفحة الملف الشخصي (Student Profile)

**User Story:** بصفتي طالباً، أريد ملفاً شخصياً كاملاً يعكس مؤهلاتي ويساعد المنصة في اقتراح المنح المناسبة لي.

#### معايير القبول

1. THE Blade_Template SHALL يعرض قسم "المعلومات الشخصية" يتضمن: صورة الحساب (قابلة للتحديث)، الاسم الكامل، البريد الإلكتروني، الجنسية، البلد الحالي، تاريخ الميلاد، السيرة الذاتية القصيرة.
2. THE Blade_Template SHALL يعرض قسم "المؤهلات الأكاديمية" يتضمن: آخر درجة علمية، المعدل التراكمي (GPA)، التخصص، المجالات المفضلة للدراسة، المستوى المطلوب (بكالوريوس/ماجستير/دكتوراه).
3. THE Blade_Template SHALL يعرض قسم "مهارات اللغة" يتضمن: مستوى اللغة الإنجليزية، نتائج الاختبارات (IELTS/TOEFL/Duolingo) مع تاريخ الصلاحية.
4. THE Blade_Template SHALL يعرض قسم "تفضيلات الدراسة" يتضمن: الدول المفضلة (multi-select)، الميزانية المقدرة (range)، تفضيلات التمويل.
5. WHEN يحفظ المستخدم بيانات الملف الشخصي (أي عملية حفظ بصرف النظر عن نجاحها أو تغيير الحقول فعلياً)، THE Blade_Template SHALL يعرض رسالة نجاح Toast notification وتتحدث نسبة اكتمال الملف بمقدار موحد لكل عملية حفظ بغض النظر عن كمية البيانات المحدَّثة.
6. THE Blade_Template SHALL يعرض Progress Bar لاكتمال الملف مع قائمة مرئية للعناصر المكتملة والمتبقية.

---

### Requirement 14: صفحات المصادقة (Auth Pages)

**User Story:** بصفتي زائراً جديداً، أريد صفحات تسجيل دخول وإنشاء حساب جذابة وسريعة توحي بالثقة والاحترافية.

#### معايير القبول

1. THE Blade_Template لصفحة تسجيل الدخول SHALL تعرض: شعار المنصة، حقل البريد الإلكتروني، حقل كلمة المرور مع toggle إظهار/إخفاء، زر "تذكرني"، رابط "نسيت كلمة المرور؟"، وزر تسجيل الدخول.
2. THE Blade_Template لصفحة إنشاء الحساب SHALL تعرض: حقل الاسم الكامل، البريد الإلكتروني، كلمة المرور مع مؤشر قوة Password Strength Indicator، تأكيد كلمة المرور، موافقة الشروط (checkbox).
3. THE Blade_Template SHALL يعرض Split Screen Layout: النصف الأيسر (أو الأيمن عند RTL) يحتوي الـ form، والنصف الآخر يحتوي صورة خلفية جميلة مع شهادة طالب تحفيزية.
4. IF حدث خطأ في التحقق من البيانات (validation error)، THEN THE Blade_Template SHALL يعرض رسائل خطأ inline (تحت كل حقل مباشرة) بلون أحمر وأيقونة خطأ.
5. WHEN ينجح تسجيل الدخول، THE Blade_Template SHALL يعيد توجيه المستخدم للـ Dashboard مع Toast notification "أهلاً بعودتك [الاسم]!".
6. THE Blade_Template SHALL تعرض رابط "لديك حساب؟ سجّل دخولك" في صفحة التسجيل والعكس، مع transition سلس.

---

### Requirement 15: صفحة الاشتراك والأسعار (Pricing Page)

**User Story:** بصفتي مستخدماً مهتماً بترقية حسابي، أريد صفحة أسعار واضحة وجذابة توضح الفرق بين الخطط وتقنعني بالاشتراك.

#### معايير القبول

1. THE Blade_Template SHALL يعرض Pricing_Cards لكل خطة اشتراك (Free، Pro، Elite) في نفس المستوى البصري مع إبراز الخطة "الأشهر" (Pro) بـ "الأكثر شعبية" badge.
2. THE Pricing_Card SHALL تعرض: اسم الخطة، السعر الشهري والسنوي مع توفير %, قائمة المميزات (checkmarks) والقيود (X)، وزر CTA.
3. THE Blade_Template SHALL يعرض مفتاح تبديل (toggle) بين الأسعار الشهرية والسنوية مع حساب التوفير ديناميكياً.
4. THE Blade_Template SHALL يعرض قسم "مقارنة الخطط" كجدول تفصيلي أسفل الـ cards.
5. THE Blade_Template SHALL يعرض قسم "الأسئلة الشائعة" (FAQ) accordion بإجابات عن الدفع والإلغاء.
6. WHEN يضغط المستخدم على زر الاشتراك وهو غير مسجل، THEN THE Blade_Template SHALL يعيد توجيهه لصفحة التسجيل. IF فشل تخزين الخطة المختارة في session، THEN THE Blade_Template SHALL يكمل عملية التوجيه للتسجيل دون تخزين الخطة.
7. WHERE كان المستخدم مشتركاً بالفعل، THE Pricing_Card للخطة الحالية SHALL تعرض "خطتك الحالية" بدلاً من زر الاشتراك. WHERE كان الزائر غير مسجل، THE Pricing_Card SHALL تعرض أزرار CTA تدعوه للاشتراك على جميع الخطط.

---

### Requirement 16: صفحتا عن المنصة والتواصل (About & Contact)

**User Story:** بصفتي زائراً يريد معرفة المزيد عن المنصة، أريد صفحات About وContact احترافية تعكس مصداقية المنصة.

#### معايير القبول

1. THE Blade_Template لصفحة About SHALL تعرض: رسالة المنصة (Mission)، قصة التأسيس، الإحصائيات الرئيسية، وصور الفريق (إذا توفرت).
2. THE Blade_Template لصفحة Contact SHALL تعرض: نموذج تواصل (الاسم، البريد، الموضوع، الرسالة)، معلومات التواصل (بريد، وسائل اجتماعية).
3. WHEN يرسل المستخدم نموذج التواصل بنجاح (بعد submission فعلي)، THE Blade_Template SHALL يعرض رسالة شكر مع Toast notification معاً وتفريغ الحقول.
4. IF حدث خطأ في الإرسال، THEN THE Blade_Template SHALL يعرض رسالة خطأ واضحة مع الاحتفاظ ببيانات الحقول.

---

### Requirement 17: الاستجابة للجوال (Mobile Responsiveness)

**User Story:** بصفتي مستخدماً للجوال، أريد تجربة كاملة على شاشتي الصغيرة تُماثل تجربة سطح المكتب في الوظائف والجمال.

#### معايير القبول

1. THE Design_System SHALL يعتمد نهج Mobile-First: جميع الأنماط الأساسية مكتوبة لشاشات الجوال، والـ breakpoints تضيف تعديلات للشاشات الأكبر (`sm:640px`، `md:768px`، `lg:1024px`، `xl:1280px`، `2xl:1536px`).
2. THE Navbar SHALL يتحول لقائمة Hamburger على شاشات أقل من 768px مع Drawer animation.
3. THE Filter_Panel SHALL تظهر كـ Bottom Sheet على الجوال (تنزلق من أسفل الشاشة) بدلاً من Sidebar، مع زر toggle ثابت في أسفل الشاشة.
4. THE Scholarship_Card في صفحة القائمة SHALL تكون عمود واحد على الجوال (max-width: 640px).
5. THE Compare_Tool SHALL يتحول لـ horizontal scroll على الجوال مع إمكانية swipe بين العناصر.
6. THE Dashboard SHALL يعرض عمود واحد على الجوال مع cards قابلة للطي/التوسع (accordion).
7. جميع الأزرار والروابط التفاعلية SHALL تكون بارتفاع لا يقل عن 44px وعرض لا يقل عن 44px (WCAG touch target).
8. THE Blade_Template لجميع الصفحات SHALL تجتاز اختبار Google Lighthouse Mobile مع Performance Score لا يقل عن 80.

---

### Requirement 18: الأنيميشن والتفاعلات الدقيقة (Animations & Micro-interactions)

**User Story:** بصفتي مستخدماً للمنصة، أريد تجربة بصرية سلسة وممتعة مع تفاعلات دقيقة تعطيني إحساساً باستجابة الواجهة.

#### معايير القبول

1. THE Component_Library SHALL تتضمن animations معرّفة في `tailwind.config.js`: `fadeInUp`، `fadeIn`، `slideInRight`، `slideInLeft`، `scaleIn`، `pulse`، `bounce`.
2. WHEN تدخل Cards في الـ viewport لأول مرة، THE Blade_Template SHALL يطبّق `fadeInUp` animation مع staggered delay لكل عنصر (0ms, 100ms, 200ms, ...).
3. THE Scholarship_Card والـ University_Card SHALL تعرض `hover:-translate-y-2 shadow-2xl transition-all duration-300` عند hover.
4. THE Component_Library SHALL تتضمن Page Transition animation: `opacity-0 → opacity-100` مع `translate-y-4 → translate-y-0` عند تحميل الصفحة.
5. جميع الأزرار SHALL تعرض `active:scale-95 transition-transform` عند الضغط.
6. THE Notification_Bell SHALL تعرض `animate-bounce` عند وجود إشعارات غير مقروءة.
7. THE Skeleton_Loader SHALL يستخدم `animate-pulse` مع ألوان `bg-slate-200` تمثل شكل المحتوى المتوقع.
8. WHEN ينجح حفظ العنصر (bookmark)، THE Component_Library SHALL يعرض heart/bookmark animation (scale: 1 → 1.5 → 1) مع تغيير اللون.
9. THE CountUp_Animation للإحصائيات SHALL تُشغَّل مرة واحدة فقط عند دخول القسم في الـ viewport باستخدام Intersection Observer — نفس مبدأ المتطلب 3.3.
10. WHILE تتم عملية تحميل البيانات (API call)، THE Component_Library SHALL تعرض loading spinner في الأزرار مع تعطيل النقر (disabled state).

---

### Requirement 19: إمكانية الوصول (Accessibility — WCAG 2.1 AA)

**User Story:** بصفتي مستخدماً يعتمد على تقنيات المساعدة، أريد أن تكون المنصة قابلة للاستخدام الكامل عبر قارئات الشاشة ولوحة المفاتيح.

#### معايير القبول

1. جميع الصور SHALL تحتوي `alt` attribute وصفي ودقيق، والصور الزخرفية البحتة SHALL تستخدم `alt=""` و`role="presentation"`.
2. THE Component_Library لجميع عناصر النماذج (inputs, selects, checkboxes) SHALL تتضمن `<label>` مرتبطاً صريحاً عبر `for`/`id` أو `aria-label`.
3. نسبة تباين الألوان بين النص والخلفية SHALL تكون لا تقل عن 4.5:1 للنصوص العادية و3:1 للنصوص الكبيرة (WCAG AA).
4. جميع العناصر التفاعلية (buttons, links, inputs) SHALL تكون قابلة للوصول بلوحة المفاتيح مع focus indicator واضح (`focus:ring-2 focus:ring-orange-500 focus:ring-offset-2`).
5. THE Navbar SHALL يتضمن "Skip to Main Content" link كأول عنصر في الـ DOM، مخفي بصرياً لكن يظهر عند focus لوحة المفاتيح.
6. THE Component_Library للـ Modals والـ Dropdowns SHALL تُطبّق Focus Trap: التنقل بـ Tab يبقى داخل العنصر المفتوح، وضغط Escape يغلقه.
7. THE Component_Library للـ Modals SHALL تتضمن `role="dialog"` و`aria-modal="true"` و`aria-labelledby` مرتبطاً بعنوان الـ Modal.
8. جميع الروابط والأزرار SHALL تحتوي نصاً وصفياً واضحاً (ليس "اضغط هنا" أو "اقرأ المزيد" بدون سياق)، أو `aria-label` وصفياً.
9. THE Blade_Template لجميع الصفحات SHALL تستخدم HTML Semantic Landmarks: `<header>`، `<nav>`، `<main>`، `<section>`، `<aside>`، `<footer>` بشكل صحيح.
10. WHERE كانت الصفحة تحتوي محتوى عربياً وإنجليزياً مختلطاً، THE Blade_Template SHALL يضع `dir="rtl"` و`lang="ar"` على المقاطع العربية بمستوى `<section>` أو أدنى بدلاً من `<html>` للحفاظ على دقة عرض المحتوى المختلط.

---

### Requirement 20: الأداء والتحسينات التقنية (Performance)

**User Story:** بصفتي مستخدماً للمنصة، أريد صفحات تُحمّل بسرعة لا تقاطع تجربتي، حتى على شبكات الإنترنت البطيئة.

#### معايير القبول

1. جميع الصور SHALL تستخدم `loading="lazy"` و`decoding="async"` للصور خارج الـ viewport الأولي (below the fold).
2. THE Skeleton_Loader SHALL يُعرض فورياً (دون انتظار) كبديل مرئي لكل قسم يتحمل بيانات من API.
3. THE Blade_Template لصفحة الجامعات والمنح SHALL تستخدم Pagination أو Infinite Scroll بدلاً من تحميل كل البيانات دفعة واحدة (max 20 عنصر لكل صفحة).
4. THE Design_System SHALL تُحدَّد الخطوط (Inter، Cairo) بـ `font-display: swap` في CSS لتفادي FOUT.
5. جميع ملفات CSS وJavaScript SHALL تُبنى عبر Vite بـ minification وcode splitting لكل صفحة.
6. THE Component_Library للصور SHALL تستخدم `srcset` و`sizes` لتقديم أحجام مختلفة حسب كثافة الشاشة (`1x`، `2x`).
7. WHEN يُرسَل نموذج أو يُحفظ عنصر، THE Component_Library SHALL تُطبّق Optimistic UI: تحديث الواجهة فوراً قبل تأكيد الـ server، مع rollback عند الخطأ.
8. THE Blade_Template لصفحة Dashboard SHALL تستخدم Alpine.js `x-init` لتحميل البيانات الثانوية (الإشعارات، التوصيات) بعد عرض المحتوى الرئيسي (deferred loading).

---

### Requirement 21: دعم الوضع الداكن (Dark Mode — اختياري / مرحلة مستقبلية)

**User Story:** بصفتي مستخدماً يفضل الوضع الداكن، أريد خياراً لتغيير واجهة المنصة للألوان الداكنة لتقليل إجهاد العينين.

#### معايير القبول

1. THE Design_System SHALL يُعرِّف متغيرات CSS لكل لون يدعم Dark Mode تلقائياً باستخدام Tailwind CSS v4 `dark:` variant.
2. THE Navbar SHALL يتضمن مبدّل Dark Mode (أيقونة شمس/قمر) يخزن التفضيل في localStorage.
3. WHERE كان وضع الجهاز على Dark Mode (`prefers-color-scheme: dark`) في التحميل الأول ولم يكن هناك تفضيل محفوظ في localStorage، THE Design_System SHALL يطبّق الوضع الداكن فورياً أثناء عرض الصفحة الأولي لتجنب الوميض. في التحميلات اللاحقة بدون تفضيل محفوظ، يُعاد تطبيق الوضع الداكن مجدداً إذا كان تفضيل الجهاز لا يزال كذلك.
4. جميع المكونات في Component_Library SHALL تحتوي `dark:` variants للألوان الرئيسية: خلفيات، نصوص، حدود، ظلال.

---

### Requirement 22: دعم اللغتين العربية والإنجليزية (i18n & RTL)

**User Story:** بصفتي مستخدماً عربياً أو إنجليزياً، أريد تجربة كاملة بلغتي مع layout صحيح يناسب اتجاه الكتابة.

#### معايير القبول

1. THE Navbar SHALL يعرض زر تغيير اللغة يبدّل بين `ar` و`en` ويُعيد تحميل الصفحة بـ locale الجديد عبر route `/lang/{locale}`.
2. WHEN تكون اللغة عربية، THE Blade_Template لجميع الصفحات SHALL يضع `dir="rtl"` على عنصر `<html>` ويعكس جميع الـ layouts (flex-row-reverse، text-right، padding/margin RTL equivalents).
3. THE Design_System SHALL يُحدِّد خط `Cairo` كخط افتراضي لجميع النصوص العربية و`Inter` للإنجليزية، مع تطبيق تلقائي حسب `lang` attribute.
4. جميع نصوص الواجهة SHALL تُقرأ من ملفات الترجمة (`lang/ar.json`، `lang/en.json`) عبر `TranslationHelper::translate()` دون نصوص مُشفَّرة (hardcoded) في الـ Blade templates.
5. THE Blade_Template لصفحات العرض (show pages) SHALL تعرض `name_ar`، `description_ar` عند اختيار اللغة العربية، وتفاليها للحقول الإنجليزية عند غيابها.
6. IF غابت الترجمة العربية لأي حقل، THEN THE Blade_Template SHALL يعرض القيمة الإنجليزية كـ fallback بدلاً من قيمة فارغة.

---
