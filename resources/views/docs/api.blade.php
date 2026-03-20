@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <div class="hero-card rounded-4 p-5 shadow-lg">
        <span class="badge text-bg-info mb-3">Step 10</span>
        <h1 class="display-6 fw-bold mb-3">توثيق API لمنصة AdzAir</h1>
        <p class="lead text-light-emphasis">
            تم تجهيز نقطة دخول بسيطة لتوثيق الـ API مع ملف OpenAPI وملف Postman Collection لتسهيل التكامل مع الواجهات والتطبيقات الخارجية.
        </p>
        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="feature-card rounded-4 p-4 h-100">
                    <h2 class="h4">OpenAPI / Swagger</h2>
                    <p class="text-light-emphasis small">ملف YAML يوثّق أهم المسارات والمخططات الأساسية.</p>
                    <code>{{ $openapiPath }}</code>
                </div>
            </div>
            <div class="col-md-6">
                <div class="feature-card rounded-4 p-4 h-100">
                    <h2 class="h4">Postman Collection</h2>
                    <p class="text-light-emphasis small">مجموعة جاهزة للاستيراد من أجل التجربة اليدوية والتكامل.</p>
                    <code>{{ $postmanPath }}</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
