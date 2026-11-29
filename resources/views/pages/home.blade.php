@extends('layouts.app')

@section('title', 'Folioridge Manuscript Retreats')
@section('meta_description', 'Burlington writing retreats with draft boards, mentor windows, and lodging holds on one chart - not a shared doc that loses the next pages slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Folioridge<br>Manuscript Retreats</h1>
        <p>Burlington writing retreats with draft boards, mentor windows, and lodging holds on one chart - not a shared doc that loses the next pages slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a writing retreat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse retreat services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Folioridge provides intake briefs, mentor-match desks, retreat itinerary stacks, kit packet routing, manuscript lodging logistics, and travel-week support across Burlington writing corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Genre and draft stage first.','https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-match-desk','Mentor Match Desk','Protocol notes before tickets.','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['retreat-itinerary','Retreat Itinerary','Days through last pages close.','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Burlington writers choose Folioridge</h2>
        <p class="lede">A writing retreat desk that treats intake briefs, mentor desks, and manuscript logistics as one continuum writers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Draft boards that stick</h3>
                <p>Mentor notes and pages windows live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Mentor windows that do not drift</h3>
                <p>Travel holds sit beside cabin maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run retreat ops</h3>
                <p>Retreats, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Folioridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Retreats in pipeline</div>
                    <div class="metric"><strong>$520k</strong> Booking pipeline</div>
                    <div class="metric"><strong>8</strong> Open intake slots</div>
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
