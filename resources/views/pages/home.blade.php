@extends('layouts.app')

@section('title', 'Seatspan Event Furnishings')
@section('meta_description', 'Stage banquet tables, chiavari chairs, and lounge clusters for Atlanta events — floor plans, delivery crews, and ERP inventory that survive last-minute guest count changes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Seatspan<br>Event Furnishings</h1>
        <p>Stage banquet tables, chiavari chairs, and lounge clusters for Atlanta events — floor plans, delivery crews, and ERP inventory that survive last-minute guest count changes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a furniture quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See seating collections</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Seatspan rents banquet tables, chiavari chairs, lounge sets, cocktail tables, and staged delivery crews across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['banquet-tables','Banquet Tables','Rounds and farm tables for dinners.','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
                ['chiavari-chairs','Chiavari Chairs','Finish-matched seating by guest count.','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80'],
                ['lounge-set','Lounge Set','Cocktail-hour clusters ready to stage.','https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why planners choose Seatspan</h2>
        <p class="lede">Furniture houses fail when floor plans and truck capacity disagree. We treat layout, delivery, and inventory as one system.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Layout-ready packs</h3>
                <p>Tables and chairs quote against guest counts and room notes.</p>
            </div>
            <div class="panel">
                <h3>Staged delivery</h3>
                <p>Crews set rounds and lounge clusters before guests arrive.</p>
            </div>
            <div class="panel">
                <h3>ERP visibility</h3>
                <p>SKU holds, damage notes, and invoices stay in one admin.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Seatspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>96</strong> Active events</div>
                    <div class="metric"><strong>$156k</strong> Pipeline</div>
                    <div class="metric"><strong>4.2k</strong> Seats</div>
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
        <p class="lede">Practical notes for customers and crews.</p>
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
