@extends('layouts.app')

@section('title', 'Boltgrove Hardware')
@section('meta_description', 'Des Moines local hardware for fasteners, paint matching, tool rental, and contractor will-call — bin counts and invoices tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Boltgrove<br>Hardware</h1>
        <p>Des Moines local hardware for fasteners, paint matching, tool rental, and contractor will-call — bin counts and invoices tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Ask about will-call</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View hardware services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Boltgrove handles floor retail, fastener matching, paint tinting, tool rental, contractor will-call, and special-order plumbing/electrical parts across Polk County.</p>
        <div class="grid-3">
            @foreach([
                ['fastener-match','Fastener Match','Correct bins from samples or specs.','https://images.unsplash.com/photo-1581244277943-fe4a9c777189?auto=format&fit=crop&w=1600&q=80'],
                ['tool-rental-day','Tool Rental','Day rates with clear return windows.','https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=1600&q=80'],
                ['contractor-will-call','Will-Call','Staged pulls for named job sites.','https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why trades and homeowners pick Boltgrove</h2>
        <p class="lede">A downtown aisle plan that finds the right fastener and rental tool without a big-box scavenger hunt.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Fastener depth</h3>
                <p>Bins stocked for real job specs — not just the popular three sizes.</p>
            </div>
            <div class="panel">
                <h3>Will-call that works</h3>
                <p>Contractor pulls staged with tickets and pickup windows.</p>
            </div>
            <div class="panel">
                <h3>ERP-run rental</h3>
                <p>Tool days, deposits, and returns live on one customer record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Boltgrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Open tickets</div>
                    <div class="metric"><strong>$92k</strong> Pipeline</div>
                    <div class="metric"><strong>2.4k</strong> SKUs live</div>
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
