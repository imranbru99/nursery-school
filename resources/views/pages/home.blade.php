@extends('layouts.app')

@section('title', 'Nestwell Nursery')
@section('meta_description', 'Seattle infant and toddler nursery with licensed rooms, daily care logs, and extended day on one ERP - families and teachers share one child timeline.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nestwell<br>Nursery</h1>
        <p>Seattle infant and toddler nursery with licensed rooms, daily care logs, and extended day on one ERP - families and teachers share one child timeline.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a nursery tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore nursery rooms</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nestwell offers nursery tours, infant-toddler enrollment, infant room care, toddler studios, parent lounge briefings, and extended day across King County.</p>
        <div class="grid-3">
            @foreach([
                ['nursery-tour','Nursery Tour','Room tours with ratio context.','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['infant-toddler-enrollment','Infant-Toddler Enrollment','Feeding and pickup capture.','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['toddler-studio','Toddler Studio','Motor and language play blocks.','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why King County families choose Nestwell</h2>
        <p class="lede">A nursery school that logs feeds, naps, and pickups on one child record - not scattered app threads.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Daily logs parents read</h3>
                <p>Infant care notes and toddler highlights post to the portal before pickup.</p>
            </div>
            <div class="panel">
                <h3>Ratios you can verify</h3>
                <p>Room counts and teacher assignments sync to ERP summaries each morning.</p>
            </div>
            <div class="panel">
                <h3>Tuition without guesswork</h3>
                <p>Extended day and supply fees itemize on statements families can download.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nestwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>84</strong> Enrolled children</div>
                    <div class="metric"><strong>$198k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>7</strong> Room seats open</div>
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
