@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Arabwell offers Arabic Literacy Diagnostic, Math Coaching, Quran & Reading Fluency, Homework Lab, Small-Group Cohort, and Parent Progress Review across Dubai, Jumeirah, Business Bay, Marina & UAE Emirates.</p>
        <div class="grid-3">
            @foreach([
                ['arabic-literacy-diagnostic','Arabic Literacy Diagnostic','https://images.unsplash.com/photo-1560868782122-28d2b8a9f1e1?auto=format&fit=crop&w=1600&q=80'],
                ['math-coaching','Math Coaching','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['quran-reading-fluency','Quran & Reading Fluency','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['homework-lab','Homework Lab','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['small-group-cohort','Small-Group Cohort','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['parent-progress-review','Parent Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
