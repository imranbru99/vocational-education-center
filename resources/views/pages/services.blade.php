@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vocedforge offers Vocational Skills Diagnostic, Career Math Coaching, Workforce Literacy Block, Monument Circle Study Lab, Vocational Education Cohort, and Center Director Progress Review across Indianapolis, Broad Ripple, Carmel, Fishers & Central Indiana.</p>
        <div class="grid-3">
            @foreach([
                ['vocational-skills-diagnostic','Vocational Skills Diagnostic','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
                ['career-math-coaching','Career Math Coaching','https://images.unsplash.com/photo-1517076153301-b8edb1433088?auto=format&fit=crop&w=1600&q=80'],
                ['workforce-literacy-block','Workforce Literacy Block','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['monument-circle-study-lab','Monument Circle Study Lab','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
                ['vocational-education-cohort','Vocational Education Cohort','https://images.unsplash.com/photo-1567427017940-514a48278001?auto=format&fit=crop&w=1600&q=80'],
                ['center-director-progress-review','Center Director Progress Review','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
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
