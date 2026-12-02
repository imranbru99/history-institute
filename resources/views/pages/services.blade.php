@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Histinstcrest offers Historical Skills Diagnostic, Historiography Data Coaching, Primary Source Literacy Block, New Hampshire Archives Lab, History Scholar Cohort, and Department Chair Progress Review across Washington, Capitol Hill, Georgetown, Adams Morgan & Greater DC.</p>
        <div class="grid-3">
            @foreach([
                ['historical-skills-diagnostic','Historical Skills Diagnostic','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['historiography-data-coaching','Historiography Data Coaching','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['primary-source-literacy-block','Primary Source Literacy Block','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['new-hampshire-archives-lab','New Hampshire Archives Lab','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['history-scholar-cohort','History Scholar Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['department-chair-progress-review','Department Chair Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
