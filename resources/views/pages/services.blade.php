@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Amberline offers small-batch RTDs, private-label canning, keg programs, tasting-room events, and wholesale fulfillment across metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['rtd-can-run','RTD Can Run','https://images.unsplash.com/photo-1608270586620-248524c67de9?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private Label','https://images.unsplash.com/photo-1551538827-9c037cb4f32a?auto=format&fit=crop&w=1600&q=80'],
                ['keg-program','Keg Program','https://images.unsplash.com/photo-1566633806327-68e152aaf26d?auto=format&fit=crop&w=1600&q=80'],
                ['tasting-event','Tasting Event','https://images.unsplash.com/photo-1618885472179-5e474019f2a9?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-fulfill','Wholesale Fulfill','https://images.unsplash.com/photo-1584225064785-c62a8b43d148?auto=format&fit=crop&w=1600&q=80'],
                ['co-pack-day','Co-Pack Day','https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?auto=format&fit=crop&w=1600&q=80'],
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
