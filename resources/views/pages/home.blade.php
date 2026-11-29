@extends('layouts.app')

@section('title', 'Gaplane Travel Organizer')
@section('meta_description', 'Boston gap-year travel with program boards, safety notes, and deposit pathways on one chart - not a family email chain that loses the next application window.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Gaplane<br>Travel Organizer</h1>
        <p>Boston gap-year travel with program boards, safety notes, and deposit pathways on one chart - not a family email chain that loses the next application window.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a gap year</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse gap-year services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gaplane provides gap-year briefs, program match desks, safety-aware itineraries, volunteer and study add-ons, family check-in plans, and trip-week support across Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['gap-year-brief','Gap-Year Brief','Goals and risk comfort first.','https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1600&q=80'],
                ['program-match-desk','Program Match Desk','Deadlines before deposits.','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['safety-aware-itinerary','Safety-Aware Itinerary','Check-ins with lodging notes.','https://images.unsplash.com/photo-1526779259212-939e6474068a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Greater Boston chooses Gaplane</h2>
        <p class="lede">A gap year travel organizer that treats program matching, safety research, and trip-week support as one continuum families can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Program boards that stick</h3>
                <p>Application windows and visas live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Safety notes that do not drift</h3>
                <p>Check-in calendars sit beside lodging holds.</p>
            </div>
            <div class="panel">
                <h3>ERP-run gap-year ops</h3>
                <p>Itineraries, supplier inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Gaplane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>37</strong> Gap years in pipeline</div>
                    <div class="metric"><strong>$356k</strong> Booking pipeline</div>
                    <div class="metric"><strong>14</strong> Open brief slots</div>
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
