<nav class="w-full h-16 bg-surface-container-lowest shadow-sm flex items-center">
    <div class="max-w-screen-2xl mx-auto w-full px-8 flex justify-between items-center">

        <!-- Left: Login/Register -->
        <div class="flex items-center gap-4 text-primary font-semibold">
            <a href="/login" class="hover:text-primary-container transition">تسجيل الدخول</a>
            <a href="/register" class="hover:text-primary-container transition">إنشاء حساب</a>
        </div>

        <!-- Center: Logo + Hamburger -->
        <div class="flex items-center gap-3">
            <a href="/" class="text-2xl font-bold text-primary tracking-tight brand-font">
                Kindred Paws
            </a>

            <!-- Hamburger Button -->
            <button onclick="toggleSidebar()" id="menuBtn" class="flex flex-col gap-1 cursor-pointer">
                <span class="w-6 h-0.5 bg-primary transition"></span>
                <span class="w-6 h-0.5 bg-primary transition"></span>
                <span class="w-6 h-0.5 bg-primary transition"></span>
            </button>
        </div>

    </div>
</nav>



