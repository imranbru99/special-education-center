@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inclusivepath offers IEP Skills Diagnostic, Adaptive Math Coaching, Structured Literacy Block, Supported Homework Lab, Small-Group SpecEd Cohort, and Family IEP Progress Review across Madison, Sun Prairie, Middleton, Fitchburg & Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['iep-skills-diagnostic','IEP Skills Diagnostic','https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1600&q=80'],
                ['adaptive-math-coaching','Adaptive Math Coaching','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80'],
                ['structured-literacy-block','Structured Literacy Block','https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1600&q=80'],
                ['supported-homework-lab','Supported Homework Lab','https://images.unsplash.com/photo-1502920917128-1aa500764cbd?auto=format&fit=crop&w=1600&q=80'],
                ['speced-cohort','Small-Group SpecEd Cohort','https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=1600&q=80'],
                ['iep-progress-review','Family IEP Progress Review','https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1600&q=80'],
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
