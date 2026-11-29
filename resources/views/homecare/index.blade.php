@extends('layouts.app')

@section('title', 'Homecare in Sierra Leone | Lizelsundria Urgent Care')
@section('description', 'Ask about elderly care, nursing and doctor home visits for your family in Sierra Leone.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/homecare.css') }}">
@endpush

@section('content')
    <section class="homecare-hero" aria-labelledby="homecare-title">
        <div class="container homecare-hero-grid">
            <div class="homecare-hero-copy">
                <h1 id="homecare-title">Arrange care at home in Sierra Leone</h1>
                <p>Tell us what kind of support your loved one needs and where they live. Whether you’re enquiring about elderly care, nursing at home, a doctor’s visit, or support after a hospital stay, our team can help you understand what’s available in their area.</p>
                <p>You can enquire from Sierra Leone or abroad. We’ll discuss your loved one’s needs, explain the next steps and expected costs, and confirm availability before you book.</p>
                <div class="homecare-actions">
                    <a class="homecare-primary-link" href="{{ route('homecare.enquiry') }}">Ask About Availability <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    <a class="homecare-text-link" href="#homecare-services">Explore Homecare Services</a>
                </div>
                <a class="homecare-abroad-link" href="{{ route('homecare.families') }}">Arranging care from abroad?</a>
            </div>
            <div class="homecare-hero-photo">
                <img src="{{ asset('img/trusted-care.jpg') }}" alt="A nurse speaking with an older patient at home"
                    width="1440" height="960" fetchpriority="high">
            </div>
        </div>
    </section>

    <section class="container homecare-section homecare-options" aria-labelledby="homecare-services">
        <h2 id="homecare-services">Care options to discuss</h2>
        <div class="homecare-services">
            <article class="homecare-service-card">
                <span class="homecare-service-icon" aria-hidden="true"><i class="fas fa-hands-helping"></i></span>
                <h3>Elderly care</h3>
                <p>Ask about wellbeing checks, companionship and help with daily activities.</p>
            </article>
            <article class="homecare-service-card">
                <span class="homecare-service-icon" aria-hidden="true"><i class="fas fa-heartbeat"></i></span>
                <h3>Nursing at home</h3>
                <p>Enquire about scheduled visits or nursing shifts.</p>
            </article>
            <article class="homecare-service-card">
                <span class="homecare-service-icon" aria-hidden="true"><i class="fas fa-stethoscope"></i></span>
                <h3>Doctor home visits</h3>
                <p>Ask whether a home consultation is available and suitable for your needs.</p>
            </article>
            <article class="homecare-service-card">
                <span class="homecare-service-icon" aria-hidden="true"><i class="fas fa-hospital"></i></span>
                <h3>Post-hospital support</h3>
                <p>Discuss the support your loved one may need after discharge.</p>
            </article>
        </div>
    </section>

    <section class="homecare-section homecare-next" aria-labelledby="homecare-next">
        <div class="container">
            <div class="homecare-next-panel">
                <h2 id="homecare-next">What happens after you enquire?</h2>
                <ol class="homecare-next-steps" role="list">
                    <li>
                        <span class="homecare-next-number" aria-hidden="true">1</span>
                        <h3>Share your details</h3>
                        <p>Share your contact details, the care location and the service you’re interested in.</p>
                    </li>
                    <li>
                        <span class="homecare-next-number" aria-hidden="true">2</span>
                        <h3>We check availability</h3>
                        <p>Our team checks coverage, availability and whether an assessment is needed.</p>
                    </li>
                    <li>
                        <span class="homecare-next-number" aria-hidden="true">3</span>
                        <h3>Review care and costs</h3>
                        <p>We discuss the proposed care and cost. Then confirm booking.</p>
                    </li>
                </ol>
                <a class="homecare-primary-link" href="{{ route('homecare.enquiry') }}">
                    Ask About Availability <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
