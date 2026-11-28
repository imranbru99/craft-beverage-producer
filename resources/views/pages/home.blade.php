@extends('layouts.app')

@section('title', 'Amberline Craft Works')
@section('meta_description', 'Portland RTD craft beverages with brew calendars, can-line slots, and lot codes tracked in one ERP — so buyers know what ships next week.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Amberline<br>Craft Works</h1>
        <p>Portland RTD craft beverages with brew calendars, can-line slots, and lot codes tracked in one ERP — so buyers know what ships next week.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a wholesale sample</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse production programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Amberline offers small-batch RTDs, private-label canning, keg programs, tasting-room events, and wholesale fulfillment across metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['rtd-can-run','RTD Can Run','Lot-coded small-batch can fills.','https://images.unsplash.com/photo-1608270586620-248524c67de9?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private Label','Recipe lock with art on file.','https://images.unsplash.com/photo-1551538827-9c037cb4f32a?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-fulfill','Wholesale Fulfill','Pallet picks with cold notes.','https://images.unsplash.com/photo-1566633806327-68e152aaf26d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland stocks Amberline</h2>
        <p class="lede">A craft producer that treats ferment windows, can-line capacity, and wholesale invoices as one ops record — not sticky notes on a bright tank.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-true cans</h3>
                <p>Every can run maps batch codes, Brix logs, and ship dates before pallets leave.</p>
            </div>
            <div class="panel">
                <h3>Private-label ready</h3>
                <p>Label art, COA packets, and case packs stay on the job file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floors</h3>
                <p>Appointments, ingredient lots, and invoices share one production record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Amberline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open runs</div>
                    <div class="metric"><strong>$62k</strong> Pipeline</div>
                    <div class="metric"><strong>140</strong> Can pallets</div>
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
