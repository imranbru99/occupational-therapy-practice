@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gripwise provides OT evaluations, hand therapy, ADL training, workplace adaptations, splinting, and caregiver coaching across Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['ot-evaluation','OT Evaluation','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['hand-therapy','Hand Therapy','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['adl-training','ADL Training','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['workplace-adapt','Workplace Adaptation','https://images.unsplash.com/photo-1581595220892-b24562b8b30b?auto=format&fit=crop&w=1600&q=80'],
                ['custom-splinting','Custom Splinting','https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80'],
                ['caregiver-coach','Caregiver Coaching','https://images.unsplash.com/photo-1606092195730-5d7b9af1efc5?auto=format&fit=crop&w=1600&q=80'],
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
