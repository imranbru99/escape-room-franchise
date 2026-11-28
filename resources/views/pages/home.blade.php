@extends('layouts.app')

@section('title', 'Cipherlane Escape Co.')
@section('meta_description', 'Cipherlane Escape Co. runs Denver escape rooms with franchise-ready ops - bookings, room resets, inventory, and AI support for multi-location owners.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cipherlane<br>Escape Co.</h1>
        <p>Immersive rooms, timed resets, and franchise-ready ops - Denver bookings that stay documented from ticket sale to post-game debrief.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an escape</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore rooms & franchise</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cipherlane offers public bookings, private buyouts, corporate team builds, room resets, prop inventory, and franchise discovery across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['public-room-booking','Public Room Booking','Timed slots with fair clue pacing.','https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1600&q=80'],
                ['private-buyout','Private Buyout','Lock a room for birthdays or crews.','https://images.unsplash.com/photo-1470229722913-7c0e2dbb8d9b?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-team-build','Corporate Team Build','Facilitated debriefs after the escape.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why teams escape with Cipherlane</h2>
        <p class="lede">Rooms that reset on time, clues that feel fair, and multi-location ops that franchise owners can actually run.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Reset discipline</h3>
                <p>Every room has a checklist so the next group starts clean.</p>
            </div>
            <div class="panel">
                <h3>Franchise-ready desk</h3>
                <p>Bookings, props, and invoices sync across locations.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floor</h3>
                <p>Jobs, inventory, scheduling, and AI support live in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cipherlane ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Tonight slots</div>
                    <div class="metric"><strong>$27k</strong> Pipeline</div>
                    <div class="metric"><strong>6</strong> Active rooms</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and staff.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection