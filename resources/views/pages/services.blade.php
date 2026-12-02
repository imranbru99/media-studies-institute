@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Mediaspan offers Media Literacy Diagnostic, Analytics and Reach Coaching, Critical Media Block, Cesar Chavez Media Lab, Media Studies Cohort, and Faculty Progress Review across Austin, Downtown, University, East Austin & Travis County.</p>
        <div class="grid-3">
            @foreach([
                ['media-literacy-diagnostic','Media Literacy Diagnostic','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['analytics-and-reach-coaching','Analytics and Reach Coaching','https://images.unsplash.com/photo-1492724441997-5dc864305ff6?auto=format&fit=crop&w=1600&q=80'],
                ['critical-media-block','Critical Media Block','https://images.unsplash.com/photo-1522865531659-1b44b06f7d03?auto=format&fit=crop&w=1600&q=80'],
                ['cesar-chavez-media-lab','Cesar Chavez Media Lab','https://images.unsplash.com/photo-1611162616305-c69b4c94cead?auto=format&fit=crop&w=1600&q=80'],
                ['media-studies-cohort','Media Studies Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1582719478250-f89fa3915fbb?auto=format&fit=crop&w=1600&q=80'],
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
