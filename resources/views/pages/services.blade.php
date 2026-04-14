@extends('layouts.app')

@section('content')
<div class="p-10 text-primary">
    <h1 class="text-4xl font-bold mb-6">خدماتنا</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 bg-white rounded-lg shadow text-center">
            <h2 class="font-bold text-xl mb-2">رعاية الحيوانات</h2>
            <p>خدمة ممتازة لحيواناتك الأليفة.</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow text-center">
            <h2 class="font-bold text-xl mb-2">تنظيف وتجميل</h2>
            <p>تنظيف كامل للحيوانات.</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow text-center">
            <h2 class="font-bold text-xl mb-2">منتجات غذائية</h2>
            <p>أفضل أنواع الطعام.</p>
        </div>
    </div>
</div>
@endsection
