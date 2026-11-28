@extends('layouts.app')

@section('title', 'Gripwise OT Practice')
@section('meta_description', 'Hand therapy, ADL coaching, and workplace adaptations for Madison adults — home programs that fit real kitchens, desks, and tools.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Gripwise<br>OT Practice</h1>
        <p>Hand therapy, ADL coaching, and workplace adaptations for Madison adults — home programs that fit real kitchens, desks, and tools.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an OT evaluation</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View OT services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gripwise provides OT evaluations, hand therapy, ADL training, workplace adaptations, splinting, and caregiver coaching across Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['ot-evaluation','OT Evaluation','Task-first goals for home and work.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['hand-therapy','Hand Therapy','Graded loading with grip metrics.','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['workplace-adapt','Workplace Adaptation','Desk and tool changes that stick.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Dane County clients choose Gripwise</h2>
        <p class="lede">Occupational therapy that practices the tasks you actually need — not generic exercise sheets alone.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Task-first evaluations</h3>
                <p>We assess the kitchen, desk, or tool task that matters before prescribing gadgets.</p>
            </div>
            <div class="panel">
                <h3>Hand therapy depth</h3>
                <p>Splinting and graded loading live on one plan with measurable grip goals.</p>
            </div>
            <div class="panel">
                <h3>ERP-run supply kits</h3>
                <p>Splint materials and adaptive tools track with invoices for clear costs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Gripwise ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>27</strong> Active clients</div>
                    <div class="metric"><strong>$98k</strong> Pipeline</div>
                    <div class="metric"><strong>36</strong> Splint kits</div>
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
