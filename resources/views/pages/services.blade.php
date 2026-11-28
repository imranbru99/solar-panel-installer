@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sunrail designs and installs rooftop PV, battery storage tie-ins, EV charger circuits, panel upgrades, monitoring setup, and interconnection paperwork across San Diego County.</p>
        <div class="grid-3">
            @foreach([
                ['rooftop-pv-array','Rooftop PV Array','https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1600&q=80'],
                ['battery-tie-in','Battery Tie-In','https://images.unsplash.com/photo-1508514177221-188b1cf16e9d?auto=format&fit=crop&w=1600&q=80'],
                ['ev-charger-circuit','EV Charger Circuit','https://images.unsplash.com/photo-1559302504-64aae6ca6b6f?auto=format&fit=crop&w=1600&q=80'],
                ['service-panel-upgrade','Service Panel Upgrade','https://images.unsplash.com/photo-1497440001374-f26997328c1b?auto=format&fit=crop&w=1600&q=80'],
                ['monitoring-setup','Monitoring Setup','https://images.unsplash.com/photo-1466611653911-95081537e5b7?auto=format&fit=crop&w=1600&q=80'],
                ['interconnection-support','Interconnection Support','https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1600&q=80'],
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
