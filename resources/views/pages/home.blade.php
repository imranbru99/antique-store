@extends('layouts.app')

@section('title', 'Gilded Oak Antiques')
@section('meta_description', 'Asheville antique furniture, estate silver, and provenance notes that travel with every piece — so collectors know what they are buying before the truck arrives.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Gilded Oak<br>Antiques</h1>
        <p>Asheville antique furniture, estate silver, and provenance notes that travel with every piece — so collectors know what they are buying before the truck arrives.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a sourcing consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse antique services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gilded Oak handles curated furniture, estate liquidation, silver & china, restoration referrals, local delivery, and private sourcing across western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['curated-furniture','Curated Furniture','Case goods with condition photos on every SKU.','https://images.unsplash.com/photo-1513519245088-0e12902e35a6?auto=format&fit=crop&w=1600&q=80'],
                ['estate-buyouts','Estate Buyouts','Written lots before anything leaves the house.','https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80'],
                ['private-sourcing','Private Sourcing','Wish-list hunting with photo approvals.','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why collectors choose Gilded Oak</h2>
        <p class="lede">Dealers who photograph condition, note repairs, and store provenance on the inventory record — not a sticky note behind the counter.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Provenance on file</h3>
                <p>Intake photos, maker marks, and repair notes live on each SKU.</p>
            </div>
            <div class="panel">
                <h3>Estate clarity</h3>
                <p>Walkthroughs produce written lots before anything leaves the house.</p>
            </div>
            <div class="panel">
                <h3>ERP-run showroom</h3>
                <p>Clients, holds, delivery dates, and invoices share one Filament record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Gilded Oak ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>214</strong> Active lots</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Holds</div>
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
