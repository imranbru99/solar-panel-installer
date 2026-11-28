@extends('layouts.app')

@section('title', 'Sunrail Energy Install')
@section('meta_description', 'San Diego solar installs with array layouts, production estimates, and interconnection checklists — panels, batteries, and EV circuits tracked so AHJ delays do not surprise anyone.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sunrail<br>Energy Install</h1>
        <p>San Diego solar installs with array layouts, production estimates, and interconnection checklists — panels, batteries, and EV circuits tracked so AHJ delays do not surprise anyone.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a site survey</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore solar services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sunrail designs and installs rooftop PV, battery storage tie-ins, EV charger circuits, panel upgrades, monitoring setup, and interconnection paperwork across San Diego County.</p>
        <div class="grid-3">
            @foreach([
                ['rooftop-pv-array','Rooftop PV Array','Layouts with production estimates.','https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1600&q=80'],
                ['battery-tie-in','Battery Tie-In','Storage paired to PV systems.','https://images.unsplash.com/photo-1508514177221-188b1cf16e9d?auto=format&fit=crop&w=1600&q=80'],
                ['ev-charger-circuit','EV Charger Circuit','Level 2 circuits with load calcs.','https://images.unsplash.com/photo-1559302504-64aae6ca6b6f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why San Diego powers with Sunrail</h2>
        <p class="lede">Installers who publish roof notes, string plans, and permit status before panels leave the warehouse.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Survey-first</h3>
                <p>Roof type, shade, and service amps land on the design file.</p>
            </div>
            <div class="panel">
                <h3>AHJ tracking</h3>
                <p>Permit and interconnection steps show on the job timeline.</p>
            </div>
            <div class="panel">
                <h3>ERP-run arrays</h3>
                <p>Panel SKUs, inverters, and invoices sit next to the schedule.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sunrail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active arrays</div>
                    <div class="metric"><strong>$312k</strong> Pipeline</div>
                    <div class="metric"><strong>7</strong> Permits open</div>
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
