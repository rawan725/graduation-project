<body>

@include('layouts.navbar')
@include('layouts.sidebar')

<h1 style="color: black; font-size: 30px;">تم تسجيل الدخول بنجاح</h1>
<p style="color: black; font-size: 20px;">أهلاً {{ auth()->user()->name }}</p>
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



