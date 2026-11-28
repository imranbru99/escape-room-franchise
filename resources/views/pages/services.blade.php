@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cipherlane offers public bookings, private buyouts, corporate team builds, room resets, prop inventory, and franchise discovery across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['public-room-booking','Public Room Booking','https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1600&q=80'],
                ['private-buyout','Private Buyout','https://images.unsplash.com/photo-1470229722913-7c0e2dbb8d9b?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-team-build','Corporate Team Build','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['room-reset-ops','Room Reset Ops','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['prop-inventory','Prop Inventory','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['franchise-discovery','Franchise Discovery','https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80'],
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