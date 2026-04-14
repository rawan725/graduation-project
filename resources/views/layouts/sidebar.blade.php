<!-- Overlay -->
<div id="overlay"
     class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden z-40"
     onclick="toggleSidebar()">
</div>

<!-- Sidebar -->
<div id="sidebar"
     class="fixed top-0 right-0 w-64 h-full bg-surface-container-low shadow-lg transform translate-x-full transition-transform duration-300 z-50">

    <div class="p-6 flex flex-col gap-6 text-primary font-semibold">

        <button onclick="toggleSidebar()" class="self-end text-xl font-bold text-primary">
            ✕
        </button>

        <a href="/" class="hover:text-primary-container transition">الرئيسية</a>
<a href="/about" class="hover:text-primary-container transition">عن الموقع</a>
<a href="/services" class="hover:text-primary-container transition">خدماتنا</a>
<a href="/contact" class="hover:text-primary-container transition">اتصل بنا</a>
<a href="/blog" class="hover:text-primary-container transition">المدونة</a>

    </div>
</div>



