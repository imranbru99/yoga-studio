@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ashgrove offers drop-in vinyasa, restorative evenings, prenatal series, private sessions, workshops, and membership packages across south-central Austin.</p>
        <div class="grid-3">
            @foreach([
                ['vinyasa-drop-in','Vinyasa Drop-In & Packs','https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80'],
                ['restorative-evenings','Restorative Evenings','https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80'],
                ['prenatal-series','Prenatal Series','https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=1600&q=80'],
                ['private-sessions','Private Sessions','https://images.unsplash.com/photo-1575052814086-f385e572e7e0?auto=format&fit=crop&w=1600&q=80'],
                ['weekend-workshops','Weekend Workshops','https://images.unsplash.com/photo-1588286840104-8957b019727f?auto=format&fit=crop&w=1600&q=80'],
                ['studio-membership','Studio Membership','https://images.unsplash.com/photo-1552196563-55cd4e45efb3?auto=format&fit=crop&w=1600&q=80'],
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
