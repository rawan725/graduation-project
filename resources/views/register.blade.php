<!DOCTYPE html>

<html dir="rtl" lang="ar"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>إنشاء حساب | Kindred Paws</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400&amp;family=Cairo:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Cairo', 'Be Vietnam Pro', sans-serif;
        }
        h1, h2, h3, .brand-font {
            font-family: 'Plus Jakarta Sans', 'Cairo', sans-serif;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "surface-dim": "#d7dbd2",
                      "secondary": "#865300",
                      "on-error": "#ffffff",
                      "on-tertiary-container": "#b3fff6",
                      "secondary-container": "#fda625",
                      "on-surface-variant": "#40493d",
                      "tertiary": "#006059",
                      "surface-container-high": "#e5eadf",
                      "secondary-fixed-dim": "#ffb961",
                      "surface-container-highest": "#e0e4da",
                      "surface": "#f7fbf0",
                      "error-container": "#ffdad6",
                      "on-tertiary-fixed": "#00201d",
                      "outline-variant": "#bfcaba",
                      "on-secondary": "#ffffff",
                      "primary-fixed-dim": "#88d982",
                      "surface-container": "#ebefe5",
                      "surface-bright": "#f7fbf0",
                      "primary-fixed": "#a3f69c",
                      "on-secondary-container": "#694000",
                      "tertiary-container": "#007b73",
                      "outline": "#707a6c",
                      "surface-variant": "#e0e4da",
                      "on-tertiary": "#ffffff",
                      "surface-container-lowest": "#ffffff",
                      "on-primary-fixed": "#002204",
                      "on-primary-fixed-variant": "#005312",
                      "tertiary-fixed-dim": "#71d7cd",
                      "background": "#f7fbf0",
                      "tertiary-fixed": "#8ef4e9",
                      "inverse-surface": "#2d322b",
                      "on-background": "#181d17",
                      "on-secondary-fixed-variant": "#663e00",
                      "error": "#ba1a1a",
                      "surface-tint": "#1b6d24",
                      "surface-container-low": "#f1f5eb",
                      "on-surface": "#181d17",
                      "inverse-primary": "#88d982",
                      "on-primary": "#ffffff",
                      "primary": "#0d631b",
                      "on-secondary-fixed": "#2b1700",
                      "primary-container": "#2e7d32",
                      "on-error-container": "#93000a",
                      "secondary-fixed": "#ffddb9",
                      "on-primary-container": "#cbffc2",
                      "inverse-on-surface": "#eef2e8",
                      "on-tertiary-fixed-variant": "#00504a"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              }
            },
          }
        }
      </script>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col">
    @include('layouts.navbar')
@include('layouts.sidebar')

</header>
<main class="flex-grow flex items-center justify-center px-4 py-12">
<div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-0 overflow-hidden bg-surface-container-lowest rounded-[2rem] shadow-[0px_20px_40px_rgba(24,29,23,0.06)]">
<!-- Registration Form Side -->
<div class="p-8 md:p-12 lg:p-16 flex flex-col justify-center">
<div class="mb-10">
<h1 class="text-4xl font-extrabold text-on-surface mb-3 tracking-tight">إنشاء حساب جديد</h1>
<p class="text-on-surface-variant leading-relaxed">انضم إلى عائلتنا واحصل على أفضل رعاية نباتية لحيوانك الأليف.</p>
</div>
     <form method="POST" action="{{ route('register') }}" class="space-y-6">

    @csrf
<div class="space-y-2">
<label class="block text-sm font-bold text-primary tracking-wide uppercase opacity-80" for="name">الاسم الكامل</label>
<div class="relative">
<span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-outline">person</span>
<input class="w-full pr-12 pl-4 py-4 bg-surface-container-high border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all duration-300" id="name" placeholder="أدخل اسمك الكامل" type="text" name="name" />
</div>
</div>
<div class="space-y-2">
<label class="block text-sm font-bold text-primary tracking-wide uppercase opacity-80" for="email">البريد الإلكتروني</label>
<div class="relative">
<span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-outline">mail</span>
<input class="w-full pr-12 pl-4 py-4 bg-surface-container-high border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all duration-300" id="email" placeholder="example@domain.com" type="email" name="email"/>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="space-y-2">
<label class="block text-sm font-bold text-primary tracking-wide uppercase opacity-80" for="password">كلمة المرور</label>
<div class="relative">
<span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-outline">lock</span>
<input class="w-full pr-12 pl-4 py-4 bg-surface-container-high border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all duration-300" id="password" placeholder="••••••••" type="password" name="password"/>
</div>
</div>
<div class="space-y-2">
<label class="block text-sm font-bold text-primary tracking-wide uppercase opacity-80" for="confirm-password">تأكيد كلمة المرور</label>
<div class="relative">
<span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-outline">shield_lock</span>
<input class="w-full pr-12 pl-4 py-4 bg-surface-container-high border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all duration-300" id="confirm-password" placeholder="••••••••" type="password" name="password_confirmation"/>
</div>
</div>
</div>
<div class="flex items-start gap-3 py-2">
<div class="flex items-center h-6">
<input class="w-5 h-5 rounded border-outline-variant text-primary focus:ring-primary/30" id="newsletter" type="checkbox"/>
</div>
<label class="text-sm text-on-surface-variant cursor-pointer leading-relaxed" for="newsletter">
                            اشترك في النشرة الإخبارية للحصول على نصائح حصرية للعناية بالحيوانات الأليفة وعروض خاصة.
                        </label>
</div>
<button class="w-full py-4 bg-primary text-on-primary font-bold text-lg rounded-full shadow-lg hover:bg-primary-container active:scale-[0.98] transition-all duration-300 relative overflow-hidden group" type="submit">
<span class="relative z-10">إنشاء حساب</span>
<div class="absolute inset-0 bg-gradient-to-b from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
</button>
</form>
<div class="mt-12 pt-8 border-t border-surface-container-high">
<p class="text-center text-xs text-outline leading-loose">
                        بالنقر على "إنشاء حساب"، فإنك توافق على <a class="underline hover:text-primary" href="#">شروط الخدمة</a> و <a class="underline hover:text-primary" href="#">سياسة الخصوصية</a> الخاصة بنا.
                    </p>
</div>
</div>
<!-- Visual/Illustration Side -->
<div class="hidden lg:block relative overflow-hidden bg-primary-container">
<div class="absolute inset-0 bg-gradient-to-br from-primary/40 to-primary-container mix-blend-multiply z-10"></div>
<img alt="Welcoming pet owner" class="absolute inset-0 w-full h-full object-cover transform scale-110 hover:scale-100 transition-transform duration-[2000ms]" data-alt="Heartwarming photo of a young woman hugging a golden retriever dog in a sun-drenched living room with lush green indoor plants, warm botanical aesthetic" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7IsxDXRMUZTC2-xB2RBU0ukxSFpyRnd0Mfa9ZFjk6ImYmIilzK-doQBNPHg9NpF4fXZze279DSRCoooDt5l9W3Qz2MBwrvnfJGlmedCGhHAA01Bd95kwiokSuvhcgVt3uGRDj-Hf-OSTsmZMRW2kNKIuchnmW-N-DfAcp2_2lv8V1PqoN2pXO2_c3wRkI9xaA-fSCnjWBxDxzMLzuaeAYWeyHvLnXRqyfx4Z3OPnd7p2AjAgxbJX0kjW2xwR0kS-tWQGmeLRdWUQ"/>
<div class="absolute bottom-0 left-0 right-0 p-16 z-20 text-on-primary-container bg-gradient-to-t from-primary-container via-primary-container/60 to-transparent">
<div class="flex items-center gap-2 mb-4">
<span class="material-symbols-outlined text-primary-fixed fill-current" style="font-variation-settings: 'FILL' 1;">pets</span>
<span class="font-bold tracking-widest uppercase text-xs opacity-90 brand-font">Kindred Spirit</span>
</div>
<h2 class="text-4xl font-bold mb-6 leading-tight">بيتٌ يسكنه الحب، وعنايةٌ يملؤها الوفاء.</h2>
<p class="text-lg opacity-80 max-w-md leading-relaxed">
                        نحن لا نبيع المنتجات فحسب، بل نبني جسراً من الثقة بينك وبين رفيقك المخلص باستخدام أفضل ما تقدمه الطبيعة.
                    </p>
<div class="mt-10 flex gap-4">
<div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl flex items-center gap-4">
<div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center">
<span class="material-symbols-outlined text-on-secondary-container">spa</span>
</div>
<div>
<div class="text-sm font-bold">طبيعي 100%</div>
<div class="text-xs opacity-70">منتجات عشبية آمنة</div>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
<!-- Footer Component Integration -->
<footer class="w-full py-12 mt-auto bg-[#ebefe5] dark:bg-stone-900">
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 px-8 max-w-7xl mx-auto items-center">
<div class="flex flex-col gap-2">
<div class="text-lg font-bold text-green-800 dark:text-green-300 uppercase tracking-[0.05em]">Kindred Paws</div>
<p class="text-stone-600 dark:text-stone-400 text-sm leading-relaxed">© 2024 Kindred Paws Botanical Apothecary. Nurturing every paw.</p>
</div>
<div class="flex flex-wrap justify-center gap-6">
<a class="text-stone-600 dark:text-stone-400 hover:text-green-600 dark:hover:text-green-300 transition-colors text-sm" href="#">Contact Us</a>
<a class="text-stone-600 dark:text-stone-400 hover:text-green-600 dark:hover:text-green-300 transition-colors text-sm" href="#">Pharmacy Policy</a>
<a class="text-stone-600 dark:text-stone-400 hover:text-green-600 dark:hover:text-green-300 transition-colors text-sm" href="#">Shipping</a>
<a class="text-stone-600 dark:text-stone-400 hover:text-green-600 dark:hover:text-green-300 transition-colors text-sm" href="#">Privacy Care</a>
</div>
<div class="flex justify-center md:justify-end gap-4">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-primary cursor-pointer hover:bg-primary hover:text-on-primary transition-all duration-300">
<span class="material-symbols-outlined">share</span>
</div>
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-primary cursor-pointer hover:bg-primary hover:text-on-primary transition-all duration-300">
<span class="material-symbols-outlined">chat_bubble</span>
</div>
</div>
</div>
</footer>

    <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuBtn = document.getElementById('menuBtn');

        sidebar.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
        menuBtn.classList.toggle('open');
    }
</script>

<style>
    #menuBtn.open span:nth-child(1) {
        transform: rotate(45deg) translateY(6px);
    }
    #menuBtn.open span:nth-child(2) {
        opacity: 0;
    }
    #menuBtn.open span:nth-child(3) {
        transform: rotate(-45deg) translateY(-6px);
    }
</style>



</body>

</body></html>