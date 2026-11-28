@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gilded Oak handles curated furniture, estate liquidation, silver & china, restoration referrals, local delivery, and private sourcing across western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['curated-furniture','Curated Furniture','https://images.unsplash.com/photo-1513519245088-0e12902e35a6?auto=format&fit=crop&w=1600&q=80'],
                ['estate-buyouts','Estate Buyouts','https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80'],
                ['silver-china','Silver & China','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
                ['restoration-referrals','Restoration Referrals','https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1600&q=80'],
                ['local-delivery','Local Delivery','https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1600&q=80'],
                ['private-sourcing','Private Sourcing','https://images.unsplash.com/photo-1567016436184-4679d4a589f2?auto=format&fit=crop&w=1600&q=80'],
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
