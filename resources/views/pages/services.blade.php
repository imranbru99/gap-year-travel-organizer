@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gaplane provides gap-year briefs, program match desks, safety-aware itineraries, volunteer and study add-ons, family check-in plans, and trip-week support across Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['gap-year-brief','Gap-Year Brief','https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1600&q=80'],
                ['program-match-desk','Program Match Desk','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['safety-aware-itinerary','Safety-Aware Itinerary','https://images.unsplash.com/photo-1526779259212-939e6474068a?auto=format&fit=crop&w=1600&q=80'],
                ['volunteer-study-add-on','Volunteer & Study Add-On','https://images.unsplash.com/photo-1517760444937-f7492d2d2b1b?auto=format&fit=crop&w=1600&q=80'],
                ['family-check-in-plan','Family Check-In Plan','https://images.unsplash.com/photo-1514565131-fce0801e5785?auto=format&fit=crop&w=1600&q=80'],
                ['trip-week-support','Trip-Week Support','https://images.unsplash.com/photo-1519904981063-b0cf448d479e?auto=format&fit=crop&w=1600&q=80'],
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
