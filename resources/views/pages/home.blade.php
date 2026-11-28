@extends('layouts.app')

@section('title', 'Ashgrove Yoga')
@section('meta_description', 'Austin studio classes, memberships, and workshops with clear schedules, teacher coverage, and packages that live in one ops stack — not a whiteboard and a group text.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ashgrove<br>Yoga</h1>
        <p>Austin studio classes, memberships, and workshops with clear schedules, teacher coverage, and packages that live in one ops stack — not a whiteboard and a group text.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a class intro</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse class offerings</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ashgrove offers drop-in vinyasa, restorative evenings, prenatal series, private sessions, workshops, and membership packages across south-central Austin.</p>
        <div class="grid-3">
            @foreach([
                ['vinyasa-drop-in','Vinyasa Drop-In & Packs','Flow classes with honest capacity caps.','https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80'],
                ['prenatal-series','Prenatal Series','Trimester-aware sequencing with intake notes.','https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80'],
                ['studio-membership','Studio Membership','Unlimited or capped plans with freeze rules.','https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin practices at Ashgrove</h2>
        <p class="lede">Teachers who publish class intentions and capacity before the first chime — so drop-ins and members know what they are walking into.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Schedule honesty</h3>
                <p>Class capacity, teacher coverage, and waitlists sit on the calendar — not a sticky note.</p>
            </div>
            <div class="panel">
                <h3>Membership clarity</h3>
                <p>Unlimited, class packs, and workshops renew with written rules before the last visit.</p>
            </div>
            <div class="panel">
                <h3>ERP-run studio</h3>
                <p>Clients, packages, inventory, and invoices share one Filament record for front desk and teachers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ashgrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Active members</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Open slots</div>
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
