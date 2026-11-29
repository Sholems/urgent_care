@extends('layouts.app')

@section('title', 'Homecare Enquiries in Sierra Leone | Lizelsundria Urgent Care')

@section('description', 'Ask Lizelsundria about care at home in Sierra Leone, including elderly support, nursing and doctor home visits. Families abroad can enquire online.')

@push('styles')
    <style>
        body {
            --home-font-scale: 1.125;
            font-size: 17px;
        }

        nav.navbar.bootsnav ul.nav > li > a {
            font-size: 15px;
        }

        .doctor-listing-header h2 {
            font-size: calc(clamp(2rem, 4vw, 3rem) * var(--home-font-scale));
        }

        .doctor-profile-card h3 {
            font-size: 1.25rem;
        }

        .doctor-profile-card p,
        .site-footer-address {
            font-size: 1.0625rem;
        }

        .site-footer-contact h2,
        footer .widget-title {
            font-size: 1.375rem;
        }

        .site-footer-row p {
            font-size: .9375rem;
        }

        .modern-quick-info :is(.small, small) {
            font-size: .9375rem;
        }

        .homecare-enquiries {
            background: linear-gradient(165deg, #f7fafc 15%, #eef5fa 100%);
            padding-block: clamp(2.75rem, 6vw, 5.5rem);
        }

        .homecare-enquiries-panel {
            display: grid;
            background: #fff;
            border: 1px solid #d9e5ee;
            border-radius: 1.25rem;
            box-shadow: 0 2px 5px rgba(16, 40, 66, .04), 0 16px 36px rgba(16, 40, 66, .08);
            overflow: hidden;
        }

        .homecare-enquiries-photo {
            padding-block: clamp(1.75rem, 4vw, 3.5rem);
            background: #f4f9fb;
        }

        .homecare-enquiries-photo img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 4 / 5;
            object-fit: cover;
        }

        .homecare-enquiries-content {
            padding: clamp(1.5rem, 4vw, 3.5rem);
            min-width: 0;
            background: linear-gradient(180deg, #f7fbfe 0, #fff 8.5rem);
        }

        .homecare-enquiries .homecare-enquiries-label {
            color: #124d79;
            font-size: calc(.8125rem * var(--home-font-scale));
            font-weight: 700;
            letter-spacing: .105em;
            margin: 0 0 .75rem;
            text-transform: uppercase;
        }

        .homecare-enquiries h2 {
            color: #102c45;
            font-size: calc(clamp(1.875rem, 3.5vw, 2.75rem) * var(--home-font-scale));
            font-weight: 700;
            letter-spacing: -.035em;
            text-wrap: balance;
            line-height: 1.12;
            margin: 0 0 .875rem;
        }

        .homecare-enquiries .homecare-enquiries-intro {
            color: #3d5367;
            margin: 0 0 1.5rem;
        }

        .homecare-enquiries-services {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .homecare-enquiries-services li {
            display: grid;
            grid-template-columns: 2.5rem minmax(0, 1fr);
            align-items: start;
            gap: .875rem;
            padding: .875rem 0;
            border-top: 1px solid #dce7ef;
        }

        .homecare-enquiries-icon {
            display: grid;
            place-items: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: .65rem;
            background: #edf5fb;
            box-shadow: inset 0 0 0 1px #dceaf4;
            color: #124d79;
        }

        .homecare-enquiries-services h3 {
            color: #102c45;
            font-size: calc(1rem * var(--home-font-scale));
            font-weight: 700;
            line-height: 1.4;
            margin: 0 0 .125rem;
        }

        .homecare-enquiries-services p {
            color: #3d5367;
            font-size: calc(.9375rem * var(--home-font-scale));
            line-height: 1.55;
            margin: 0;
        }

        .homecare-enquiries-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .625rem 1.125rem;
            margin-top: 1.25rem;
        }

        .homecare-enquiries-actions a {
            display: inline-flex;
            align-items: center;
            min-height: 2.75rem;
            font-weight: 700;
        }

        .homecare-enquiries-actions .homecare-enquiries-primary {
            padding: .625rem 1rem;
            background: #075485;
            box-shadow: 0 2px 4px rgba(16, 40, 66, .14);
            border-radius: .5rem;
            color: #fff;
        }

        .homecare-enquiries-actions .homecare-enquiries-primary:hover {
            background: #083f63;
        }

        .homecare-enquiries-actions .homecare-enquiries-secondary {
            color: #124d79;
            gap: .5rem;
            text-decoration: underline;
            text-underline-offset: .22em;
            text-decoration-thickness: 1px;
        }

        .homecare-enquiries-actions a:focus-visible {
            outline: 3px solid #085caa;
            outline-offset: 3px;
        }

        @media (min-width: 992px) {
            .homecare-enquiries-panel {
                grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
                align-items: stretch;
                gap: clamp(1.75rem, 4vw, 3.5rem);
                background: transparent;
                border: 0;
                border-radius: 0;
                box-shadow: none;
                overflow: visible;
            }

            .homecare-enquiries-photo,
            .homecare-enquiries-content {
                border: 1px solid #d9e5ee;
                border-radius: 1.25rem;
                box-shadow: 0 2px 5px rgba(16, 40, 66, .04), 0 16px 36px rgba(16, 40, 66, .08);
                overflow: hidden;
            }

        }

        .clinic-section {
            padding-block: clamp(3.5rem, 7vw, 6.75rem);
            background: #fff;
        }

        .clinic-section-panel {
            display: grid;
            gap: clamp(2rem, 5vw, 5rem);
            align-items: center;
        }

        .clinic-section-photo {
            position: relative;
            isolation: isolate;
            margin: 0 .75rem .75rem 0;
        }

        .clinic-section-photo::before {
            position: absolute;
            z-index: -1;
            inset: 1rem -.75rem -.75rem 1rem;
            border: 1px solid #d4e6ee;
            border-radius: .875rem;
            background: #eaf4f7;
            content: "";
        }

        .clinic-section-photo img {
            display: block;
            width: 100%;
            height: auto;
            border-radius: .875rem;
            box-shadow: 0 8px 30px rgba(18, 49, 71, .10);
        }

        .clinic-section-copy {
            min-width: 0;
            max-width: 42rem;
        }

        .clinic-section-copy .clinic-section-label {
            display: flex;
            align-items: center;
            gap: .7rem;
            margin: 0 0 .875rem;
            color: #176477;
            font-size: calc(.8125rem * var(--home-font-scale));
            font-weight: 700;
            letter-spacing: .1em;
            line-height: 1.4;
            text-transform: uppercase;
        }

        .clinic-section-label::before {
            width: 1.625rem;
            height: 2px;
            background: currentColor;
            content: "";
        }

        .clinic-section-copy h2 {
            margin: 0 0 1.25rem;
            color: #123047;
            font-size: calc(clamp(2rem, 3.6vw, 3.125rem) * var(--home-font-scale));
            font-weight: 700;
            letter-spacing: -.045em;
            line-height: 1.09;
        }

        .clinic-section-copy p {
            margin: 0 0 1rem;
            color: #3f5667;
            line-height: 1.7;
        }

        .clinic-section-copy .clinic-section-link {
            display: inline-flex;
            min-height: 2.875rem;
            align-items: center;
            gap: .75rem;
            margin-top: .5rem;
            padding: .625rem 1.125rem;
            border-radius: .5rem;
            background: #12586c;
            color: #fff;
            font-weight: 700;
            line-height: 1.4;
        }

        .clinic-section-copy .clinic-section-link:hover {
            background: #0d4253;
            color: #fff;
        }

        .clinic-section-copy .clinic-section-link:focus-visible {
            outline: 3px solid #176477;
            outline-offset: 4px;
        }

        @media (min-width: 992px) {
            .clinic-section-panel {
                grid-template-columns: minmax(0, .88fr) minmax(0, 1.12fr);
            }

            .clinic-section-photo {
                margin-right: 1rem;
                margin-bottom: 1rem;
            }

            .clinic-section-photo::before {
                inset: 1.125rem -1rem -1rem 1.125rem;
            }
        }


        .experts-section-footer {
            margin-top: 1.75rem;
            text-align: center;
        }

        .experts-section-footer a {
            display: inline-flex;
            align-items: center;
            gap: .625rem;
            padding: .625rem 1rem;
            border: 1px solid #b8d3dc;
            border-radius: .5rem;
            background: #fff;
            color: #12586c;
            font-weight: 700;
        }

        .experts-section a:hover {
            text-decoration: underline;
        }

        .experts-section a:focus-visible {
            outline: 2px solid #176477;
            outline-offset: 3px;
        }

        .departments-section {
            padding-block: clamp(3.25rem, 7vw, 6rem);
            background: #fff;
        }

        .departments-section-header {
            max-width: 47rem;
            margin: 0 auto clamp(1.75rem, 4vw, 3rem);
            text-align: center;
        }

        .departments-section-header .departments-section-label {
            margin: 0 0 .5rem;
            color: #176477;
            font-size: calc(.8125rem * var(--home-font-scale));
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .departments-section-header h2 {
            margin: 0 0 1rem;
            color: #123047;
            font-size: calc(clamp(2rem, 4vw, 3rem) * var(--home-font-scale));
            font-weight: 700;
            letter-spacing: -.035em;
            line-height: 1.1;
        }

        .departments-section-header p,
        .departments-section-card p {
            margin: 0;
            color: #3f5667;
            line-height: 1.65;
        }

        .departments-section-grid {
            display: grid;
            gap: 1rem;
        }

        .departments-section-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            padding: 1.375rem;
            border: 1px solid #dce7ee;
            border-radius: .875rem;
            background: #f6f9fb;
        }

        .departments-section-icon {
            display: grid;
            width: 3.75rem;
            height: 3.75rem;
            place-items: center;
            margin-bottom: 1rem;
            border: 1px solid #dce7ee;
            border-radius: .75rem;
            background: #fff;
            color: #176477;
            font-size: calc(1.5rem * var(--home-font-scale));
        }

        .departments-section-icon img {
            width: 2.375rem;
            height: 2.375rem;
            object-fit: contain;
        }

        .departments-section-card h3 {
            margin: 0 0 .75rem;
            color: #123047;
            font-size: calc(1.2rem * var(--home-font-scale));
            font-weight: 700;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .departments-section-card p {
            margin-bottom: 1rem;
        }

        .departments-section-card .departments-section-link {
            display: flex;
            min-height: 2.75rem;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            border-top: 1px solid #dce7ee;
            color: #12586c;
            font-weight: 700;
        }

        .departments-section-footer {
            margin-top: 1.5rem;
            text-align: center;
        }

        .departments-section-footer a {
            color: #12586c;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: .2em;
        }

        .departments-section a:hover {
            text-decoration: underline;
        }

        .departments-section a:focus-visible {
            outline: 2px solid #176477;
            outline-offset: 3px;
        }

        @media (min-width: 576px) {
            .departments-section-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 992px) {
            .departments-section-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .home-introduction {
            --home-introduction-bold-blue: #0758a3;
            position: relative;
            isolation: isolate;
            padding-block: clamp(2rem, 5vw, 3.5rem);
            background: #fff;
        }

        .home-introduction-watermark {
            position: absolute;
            z-index: -1;
            inset: 0;
            width: min(94vw, 86rem);
            height: 100%;
            object-fit: contain;
            margin-inline: auto;
            opacity: .09;
            pointer-events: none;
        }

        .home-introduction .home-introduction-copy {
            max-width: 56rem;
            margin-inline: auto;
            padding-inline-start: clamp(1rem, 3vw, 1.5rem);
            border-inline-start: 3px solid #176477;
        }

        .home-introduction h2 {
            margin: 0 0 .75rem;
            color: var(--home-introduction-bold-blue);
            font-size: calc(clamp(1.5rem, 3vw, 2.25rem) * var(--home-font-scale));
            font-weight: 700;
            line-height: 1.2;
        }

        @media (min-width: 992px) {
            .home-introduction .home-introduction-copy {
                max-width: none;
            }

            .home-introduction h2 {
                font-size: calc(clamp(1.5rem, 2.5vw, 2rem) * var(--home-font-scale));
                white-space: nowrap;
            }

            .home-introduction p {
                max-width: 56rem;
            }
        }
        .home-introduction p {
            margin: 0;
            color: #3f5667;
            line-height: 1.7;
        }

        .home-introduction strong {
            color: var(--home-introduction-bold-blue);
        }

        .home-introduction.home-overview {
            padding-block: clamp(1.75rem, 4vw, 3rem);
            background: #fff;
        }

        .home-overview .home-introduction-copy {
            max-width: none;
            padding-inline-start: 0;
            border: 0;
        }

        .home-overview h2 {
            letter-spacing: -.025em;
        }

        .home-topic-nav ul {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            margin: 1rem 0 0;
            padding: 0;
            list-style: none;
        }

        .home-topic-nav a {
            display: block;
            padding: .375rem .75rem;
            border: 1px solid #d3e6ed;
            border-radius: .5rem;
            background: #f4f9fb;
            color: #12586c;
            font-size: .9375rem;
            font-weight: 700;
            line-height: 1.4;
        }

        .home-topic-nav a:hover {
            border-color: #12586c;
            text-decoration: underline;
        }

        .home-topic-nav a:focus-visible {
            outline: 2px solid #12586c;
            outline-offset: 3px;
        }

        .home-topic-panel {
            display: none;
            max-width: 56rem;
            margin: 1.25rem auto 0;
            padding: clamp(1.125rem, 3vw, 2rem);
            border: 1px solid #d8e7ef;
            border-radius: 1rem;
            background: rgba(255, 255, 255, .92);
            scroll-margin-top: 5rem;
        }

        .home-topic-panel:target {
            display: block;
        }

        .home-topic-panel h3 {
            margin: 0 0 .75rem;
            color: var(--home-introduction-bold-blue);
            font-size: calc(clamp(1.5rem, 3vw, 2rem) * var(--home-font-scale));
            font-weight: 700;
            line-height: 1.2;
        }

        .home-topic-panel ul {
            display: grid;
            gap: .5rem;
            margin: .75rem 0;
            padding-inline-start: 1.25rem;
            list-style: disc;
            color: #123047;
        }

        .home-topic-panel li::marker {
            color: #176477;
        }

        .home-topic-panel .home-introduction-statement {
            margin-top: .5rem;
        }

        #why-choose-lizelsundria :is(h3, p) {
            text-align: center;
        }

        .home-introduction .home-introduction-closing-tagline {
            color: #527a13;
        }

        .home-topic-close {
            display: inline-block;
            margin-top: .75rem;
            color: #12586c;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: .2em;
        }

    </style>
@endpush

@section('content')
<section class="home-introduction home-overview" aria-labelledby="home-introduction-title">
    <img class="home-introduction-watermark"
        src="{{ ($siteSetting ?? null)?->resolved_header_logo_url ?? \App\Models\SiteSetting::defaultLogoUrl() }}"
        alt="" aria-hidden="true" decoding="async">
    <div class="container">
        <div class="home-introduction-copy">
            <h2 id="home-introduction-title">Lizelsundria Urgent Care - Quality Healthcare When You Need It.</h2>
            <p>
                <strong>Introduction:</strong> Lizelsundria Urgent Care (LUC) is a patient-centered healthcare facility in Freetown, Sierra Leone, providing accessible outpatient medical care, urgent medical assessment, short-term observation, home healthcare and specialist consultations. We are committed to safe, compassionate and evidence-based healthcare with timely referral to higher-level facilities whenever necessary.
            </p>
            <nav class="home-topic-nav" aria-label="About Lizelsundria Urgent Care">
                <ul>
                    <li><a href="#our-mission">Our Mission</a></li>
                    <li><a href="#our-vision">Our Vision</a></li>
                    <li><a href="#our-core-values">Our Core Values</a></li>
                    <li><a href="#our-healthcare-standards">Our Healthcare Standards</a></li>
                    <li><a href="#why-choose-lizelsundria">Why Choose Lizelsundria Urgent Care (LUC)?</a></li>
                    <li><a href="#our-services">Our Services</a></li>
                </ul>
            </nav>
            <section class="home-topic-panel" id="our-mission" aria-labelledby="our-mission-title">
                <h3 id="our-mission-title">Our Mission</h3>
                <p class="home-introduction-statement">To improve access to routine and preventive healthcare for the Sierra Leone population by delivering professional medical services directly to individuals, workplaces and communities</p>
                <a class="home-topic-close" href="#home-introduction-title">Close details</a>
            </section>
            <section class="home-topic-panel" id="our-vision" aria-labelledby="our-vision-title">
                <h3 id="our-vision-title">Our Vision</h3>
                <p class="home-introduction-statement">Lizelsundria Urgent Care (LUC) envisions a future where every person, regardless of location or economic status, has timely access to reliable healthcare services. Through mobile healthcare solutions, preventive education and strategic partnerships, LUC seeks to strengthen public health systems, reducing preventable illnesses, and promote healthier organization staff and communities.</p>
                <a class="home-topic-close" href="#home-introduction-title">Close details</a>
            </section>
            <section class="home-topic-panel" id="our-core-values" aria-labelledby="our-core-values-title">
                <h3 id="our-core-values-title">Our Core Values</h3>
                <ul>
                    <li>Compassion</li>
                    <li>Professionalism</li>
                    <li>Integrity</li>
                    <li>Confidentiality and Ethical care</li>
                    <li>Accessibility and Equity</li>
                    <li>Preventive Health promotion</li>
                    <li>Accountability and transparency</li>
                    <li>Excellence</li>
                </ul>
                <a class="home-topic-close" href="#home-introduction-title">Close details</a>
            </section>
            <section class="home-topic-panel" id="our-healthcare-standards" aria-labelledby="our-healthcare-standards-title">
                <h3 id="our-healthcare-standards-title">Our Healthcare Standards</h3>
                <ul>
                    <li>Patient-Centered Care</li>
                    <li>Clinical Excellence and Evidence-Based Practice</li>
                    <li>Patient Safety</li>
                    <li>Infection Prevention and Control</li>
                    <li>Medication and Treatment Safety</li>
                    <li>Confidentiality and Medical Ethics</li>
                    <li>Qualified and Competent Healthcare Personnel</li>
                </ul>
                <a class="home-topic-close" href="#home-introduction-title">Close details</a>
            </section>
            <section class="home-topic-panel" id="why-choose-lizelsundria" aria-labelledby="why-choose-lizelsundria-title">
                <h3 id="why-choose-lizelsundria-title">Why Choose Lizelsundria Urgent Care (LUC)?</h3>
                <p class="home-introduction-statement">At Lizelsundria Urgent Care (LUC), we believe that everyone deserves access to quality, timely, affordable and compassionate healthcare. We are committed to providing a welcoming environment where every patient feels valued, respected and cared for.</p>
                <ul>
                    <li><strong>Patient-Centered Care</strong> – Your health, comfort, dignity and well-being are at the heart of everything we do.</li>
                    <li><strong>Timely Medical Attention</strong> – We understand the importance of receiving medical care when you need it most.</li>
                    <li><strong>Dedicated Healthcare Professionals</strong> – Our team is committed to delivering professional, compassionate and personalised medical care.</li>
                    <li><strong>Affordable Healthcare</strong> – We strive to make quality healthcare accessible and affordable to individuals, families and organizations.</li>
                    <li><strong>Comprehensive Medical Services</strong> – From general consultations and urgent medical care to chronic disease management, women’s and children’s healthcare, elderly care and preventive health screenings.</li>
                    <li><strong>Mobile Medical Care</strong> – Bringing healthcare closer to individuals who may experience difficulties accessing medical facilities.</li>
                    <li><strong>Clean and Welcoming Environment</strong> – We prioritise hygiene, patient safety, privacy and comfort.</li>
                    <li><strong>Continuity of Care</strong> – We promote appropriate follow-up, patient education and referrals to support better health outcomes.</li>
                    <li><strong>Corporate Healthcare Solutions</strong> – Tailored healthcare arrangements to support the health and well-being of employees and organizations.</li>
                    <li><strong>Integrity and Professionalism</strong> – We are committed to ethical medical practices, confidentiality, transparency and accountability.</li>
                </ul>
                <p class="home-introduction-statement">At Lizelsundria Urgent Care, we do more than treat illnesses. We listen, we care, we educate and we support you on your journey towards better health.</p>
                <p class="home-introduction-statement"><strong>Your Health. Our Priority. Your Well-being. Our Commitment.</strong></p>
                <p class="home-introduction-statement"><strong>LIZELSUNDRIA URGENT CARE (LUC)</strong></p>
                <p class="home-introduction-statement home-introduction-closing-tagline">Urgent Care When You Need It.</p>
                <a class="home-topic-close" href="#home-introduction-title">Close details</a>
            </section>
            <section class="home-topic-panel" id="our-services" aria-labelledby="our-services-title">
                <h3 id="our-services-title">Our Services</h3>
                <ul>
                    <li>Internal Medicine</li>
                    <li>Care for the Aged</li>
                    <li>Women and Child Health</li>
                    <li>Cardiology</li>
                    <li>Consultation &amp; Observation Services</li>
                    <li>Routine Medical Services</li>
                    <li>Vaccinations</li>
                    <li>Mobile &amp; Medical Home Care Services</li>
                    <li>Laboratory Tests</li>
                </ul>
                <a class="home-topic-close" href="#home-introduction-title">Close details</a>
            </section>
        </div>
    </div>
</section>



<div class="banner-area auto-height modern-hero-section">
    <div class="container">
        <div class="row modern-hero-row align-items-center">
            <!-- Left Info Column -->
            <div class="col-lg-6 hero-info-col">
                <div class="hero-pill-badge">
                    <span class="hero-pulse-dot"></span>
                    <i class="fas fa-heartbeat"></i> Compassionate In-Home Care
                </div>

                <h1 class="hero-headline">
                    Arrange care at home in <span class="hero-gradient-text">Sierra Leone</span>
                </h1>

                <p class="hero-description">
                    Tell us what kind of support you or your loved one needs. Ask about elderly care, nursing at home or a doctor home visit. We’ll discuss what is available in your area.
                </p>

                <div class="hero-actions">
                    <a class="btn-hero-primary" href="{{ route('homecare.enquiry') }}">
                        <span>Enquire About Homecare</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a class="btn-hero-secondary" href="{{ route('homecare.families') }}">
                        <i class="fas fa-globe"></i>
                        <span>Care for Families Abroad</span>
                    </a>
                </div>

                <!-- Trust Micro-Highlights (strictly from original copy) -->
                <div class="hero-trust-list">
                    <div class="trust-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Elderly Care</span>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Nursing at Home</span>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Doctor Home Visits</span>
                    </div>
                </div>
            </div>

            <!-- Right Visual Column -->
            <div class="col-lg-6 hero-thumb-col text-center">
                <div class="hero-image-wrapper">
                    <div class="hero-image-backdrop"></div>
                    <img src="{{ asset('img/hero-nurse-luc-coat.webp') }}" alt="Nurse in blue scrubs and a white coat with the Lizelsundria logo centered on her left chest pocket" class="hero-main-img img-fluid" width="736" height="920" fetchpriority="high">
                    
                    <!-- Floating Badge 1: Doctor Visits -->
                    <div class="floating-badge badge-top-right">
                        <div class="floating-icon icon-doctor">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="floating-text">
                            <strong>Doctor On-Call</strong>
                            <span>Home Visits Available</span>
                        </div>
                    </div>

                    <!-- Floating Badge 2: Families & Loved Ones -->
                    <div class="floating-badge badge-bottom-left">
                        <div class="floating-icon icon-care">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="floating-text">
                            <strong>Trusted Homecare</strong>
                            <span>Care for Loved Ones</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Star Feature Entry Area (Modernized Quick Info)
    ============================================= -->
    @php
        $contactPhone = $siteSetting
            ? $siteSetting->resolvedContactPhone()
            : \App\Support\ContactPhoneFormatter::resolve();

        $phoneList = array_values(array_filter(preg_split('#\s*/\s*#', (string) $contactPhone)));
        $primaryPhone = $phoneList[0] ?? '+232 72 735 530';

        $urgentPhones = $phoneList;
        $oldHotlineIndex = array_search('+232 72 735 530', $urgentPhones, true);
        $newHotlineIndex = array_search('+232 78 100 017', $urgentPhones, true);
        if ($oldHotlineIndex !== false && $newHotlineIndex !== false) {
            [$urgentPhones[$oldHotlineIndex], $urgentPhones[$newHotlineIndex]] =
                [$urgentPhones[$newHotlineIndex], $urgentPhones[$oldHotlineIndex]];
        }
        $urgentPhone = $urgentPhones[0] ?? $primaryPhone;
        $urgentTel = preg_replace('/[^0-9+]/', '', $urgentPhone);
    @endphp

    <style>
        /* Modern Hero Section Styles */
        .modern-hero-section {
            position: relative;
            overflow: hidden;
            padding: clamp(3rem, 6vw, 5.5rem) 0;
            background: linear-gradient(120deg, #f2f8fb, #e6f0f7);
            border-bottom: 1px solid #edf2f7;
        }

        .modern-hero-row {
            position: relative;
            z-index: 2;
        }

        .hero-info-col {
            padding-right: 35px;
        }

        .hero-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: #e0f2fe;
            border: 1px solid rgba(2, 132, 199, 0.25);
            border-radius: 50px;
            color: #0284c7;
            font-size: calc(13px * var(--home-font-scale));
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 0.3px;
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.08);
        }

        .hero-pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: heroDotPulse 2s infinite;
        }

        @keyframes heroDotPulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .hero-headline {
            font-size: calc(44px * var(--home-font-scale));
            font-weight: 800;
            line-height: 1.18;
            color: #0f172a;
            letter-spacing: -.035em;
            margin-bottom: 1rem;
            text-wrap: balance;
        }

        .hero-gradient-text {
            background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-description {
            font-size: calc(17px * var(--home-font-scale));
            line-height: 1.7;
            color: #475569;
            margin-bottom: 1.375rem;
            max-width: 530px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .75rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 28px;
            background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%);
            color: #ffffff !important;
            border-radius: 50px;
            font-weight: 700;
            font-size: calc(15px * var(--home-font-scale));
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.28);
            transition: all 0.3s ease;
            text-decoration: none !important;
            border: none;
        }

        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.38);
            color: #ffffff !important;
        }

        .btn-hero-secondary {
            display: inline-flex;
            min-height: 2.75rem;
            align-items: center;
            gap: .5rem;
            color: #12586c;
            font-weight: 700;
            font-size: calc(15px * var(--home-font-scale));
            text-decoration: underline;
            text-underline-offset: .2em;
        }

        .btn-hero-secondary:hover {
            color: #0d4253;
        }

        .hero-actions a:focus-visible {
            outline: 2px solid #12586c;
            outline-offset: 4px;
        }

        .hero-trust-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: start;
            gap: clamp(.5rem, 1.5vw, 1rem);
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
        }

        .trust-item {
            display: flex;
            min-width: 0;
            align-items: baseline;
            gap: .375rem;
            line-height: 1.35;
            text-align: left;
            font-size: calc(clamp(1rem, 1.4vw, 1.1875rem) * var(--home-font-scale));
            font-weight: 600;
            color: #475569;
        }

        .trust-item i {
            color: #10b981;
            font-size: calc(15px * var(--home-font-scale));
        }

        /* Hero Image & Floating Cards */
        .hero-image-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        .hero-image-backdrop {
            position: absolute;
            top: 10%;
            left: 8%;
            width: 84%;
            height: 84%;
            background: linear-gradient(135deg, rgba(224, 242, 254, 0.8) 0%, rgba(219, 234, 254, 0.5) 100%);
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            filter: blur(35px);
            z-index: 1;
            pointer-events: none;
        }

        .hero-main-img {
            position: relative;
            z-index: 2;
            max-height: 460px;
            width: auto;
            filter: drop-shadow(0 15px 30px rgba(15, 23, 42, 0.12));
            transition: transform 0.4s ease;
        }

        .hero-image-wrapper:hover .hero-main-img {
            transform: scale(1.02);
        }

        .floating-badge {
            position: absolute;
            z-index: 3;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 16px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            text-align: left;
            animation: heroCardFloat 5s ease-in-out infinite;
        }

        .badge-top-right {
            top: 8%;
            right: -2%;
        }

        .badge-bottom-left {
            bottom: 6%;
            left: -4%;
            animation-delay: -2.5s;
        }

        @keyframes heroCardFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .floating-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: calc(18px * var(--home-font-scale));
            flex-shrink: 0;
        }

        .icon-doctor {
            background: #e0f2fe;
            color: #0284c7;
        }

        .icon-care {
            background: #fef2f2;
            color: #ef4444;
        }

        .floating-text strong {
            display: block;
            font-size: calc(13px * var(--home-font-scale));
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
            margin-bottom: 2px;
        }

        .floating-text span {
            font-size: calc(11px * var(--home-font-scale));
            color: #64748b;
            font-weight: 500;
        }

        @media (max-width: 991px) {
            .modern-hero-section {
                padding-block: 2.75rem;
            }
            .hero-info-col {
                padding-right: 15px;
                margin-bottom: 40px;
            }
            .hero-headline {
                font-size: calc(32px * var(--home-font-scale));
            }

            .badge-top-right {
                right: 4%;
            }
            .badge-bottom-left {
                left: 2%;
            }
        }

        @media (max-width: 576px) {
            .hero-headline {
                font-size: calc(26px * var(--home-font-scale));
            }
            .floating-badge {
                padding: 8px 12px;
            }
            .floating-icon {
                width: 34px;
                height: 34px;
                font-size: calc(14px * var(--home-font-scale));
            }
            .floating-text strong {
                font-size: calc(11.5px * var(--home-font-scale));
            }
            .floating-text span {
                font-size: calc(10px * var(--home-font-scale));
            }
        }

        /* Modern Quick Info Section */
        .modern-quick-info {
            position: relative;
            padding: 50px 0 20px;
            background: transparent;
        }

        .quick-info-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 34px 28px 30px;
            display: flex;
            flex-direction: column;
            position: relative;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
            transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
            overflow: hidden;
            height: 100%;
        }

        .quick-info-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
        }

        .card-header-badge {
            margin-bottom: 18px;
        }

        .badge-urgent {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fee2e2;
            color: #dc2626;
            font-size: calc(11.5px * var(--home-font-scale));
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-hours {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            font-size: calc(11.5px * var(--home-font-scale));
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 30px;
            letter-spacing: 0.5px;
            backdrop-filter: blur(4px);
        }

        .badge-consultation {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e0f2fe;
            color: #0284c7;
            font-size: calc(11.5px * var(--home-font-scale));
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-icon-wrapper {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: calc(28px * var(--home-font-scale));
            transition: transform 0.3s ease;
        }

        .quick-info-card:hover .card-icon-wrapper {
            transform: scale(1.08);
        }

        .card-icon-wrapper.red-accent {
            background: #fef2f2;
            color: #ef4444;
        }

        .card-icon-wrapper.blue-accent {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .card-icon-wrapper.teal-accent {
            background: #f0fdf4;
            color: #10b981;
        }

        .quick-info-card .card-title {
            font-size: calc(22px * var(--home-font-scale));
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .quick-info-card .card-desc {
            color: #64748b;
            font-size: calc(14.5px * var(--home-font-scale));
            line-height: 1.6;
            margin-bottom: 24px;
        }

        /* Emergency Card Specifics */
        .emergency-card {
            border-top: 4px solid #ef4444;
        }

        .btn-call-emergency {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff !important;
            font-weight: 700;
            font-size: calc(14.5px * var(--home-font-scale));
            padding: 13px 18px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-call-emergency:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.45);
            transform: translateY(-2px);
            color: #ffffff !important;
        }

        .urgent-contact-label {
            font-size: 1.125rem;
            font-weight: 700;
        }
        .alt-phone-pill {
            display: inline-block;
            background: #f1f5f9;
            color: #475569;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .alt-phone-pill:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Hours Card Specifics */
        .hours-card {
            background: linear-gradient(145deg, #0284c7 0%, #0369a1 100%);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        .hours-schedule {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 20px;
            backdrop-filter: blur(8px);
        }

        .schedule-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .5rem;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            font-size: 1rem;
        }

        .schedule-row:last-child {
            border-bottom: none;
        }

        .schedule-day {
            font-weight: 600;
            color: rgba(255, 255, 255, 0.95);
        }

        .schedule-time {
            font-weight: 700;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.22);
            padding: 4px 10px;
            border-radius: 6px;
        }

        .schedule-row-holiday .schedule-day,
        .schedule-row-holiday .schedule-time {
            color: #a9e4ff;
        }

        .schedule-time.closed {
            background: rgba(239, 68, 68, 0.4);
            color: #fee2e2;
        }

        .hours-note {
            line-height: 1.5;
            margin-top: auto;
            color: rgba(255, 255, 255, 0.85);
            font-size: 1rem;
        }

        /* Consultation Card Specifics */
        .consultation-card {
            border-top: 4px solid #0284c7;
        }

        .btn-book-consult {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff !important;
            font-weight: 700;
            font-size: calc(14.5px * var(--home-font-scale));
            padding: 13px 18px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.28);
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-book-consult:hover {
            background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.45);
            transform: translateY(-2px);
            color: #ffffff !important;
        }

        .consultation-phone a {
            color: #0284c7 !important;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-call-emergency,
        .alt-phone-pill,
        .consultation-phone a {
            font-size: 1.0625rem;
        }

        .consultation-phone a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="feature-entry-area modern-quick-info bottom-less">
        <div class="container">
            <div class="row align-items-stretch">
                <!-- Single Item 1: Emergency -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="quick-info-card emergency-card">
                        <div class="card-header-badge">
                            <span class="badge-urgent"><i class="fas fa-ambulance"></i> Urgent Care</span>
                        </div>
                        <div class="card-icon-wrapper red-accent">
                            <i class="flaticon-ambulance-1"></i>
                        </div>
                        <h4 class="card-title">Urgent Care Enquiries</h4>
                        <p class="card-desc">
                            Call the clinic to ask about urgent care availability. In an emergency, seek immediate local help.
                        </p>
                        <div class="mt-auto">
                            <a href="tel:{{ $urgentTel }}" class="btn btn-call-emergency w-100 mb-2">
                                <i class="fas fa-phone-alt me-2"></i> Call: {{ $urgentPhone }}
                            </a>
                            @if(count($urgentPhones) > 1)
                                <div class="text-center mt-2">
                                    <span class="d-block urgent-contact-label text-muted mb-1">Additional Contacts:</span>
                                    <div class="d-flex flex-wrap gap-1 justify-content-center">
                                        @foreach(array_slice($urgentPhones, 1) as $alt)
                                            @php
                                                $alternateTel = preg_replace('/[^0-9+]/', '', $alt);
                                                $alternateDigits = ltrim($alternateTel, '+');
                                                $isWhatsApp = $alternateDigits === config('homecare.whatsapp_number');
                                            @endphp
                                            <a href="{{ $isWhatsApp ? 'https://wa.me/' . $alternateDigits : 'tel:' . $alternateTel }}"
                                                class="alt-phone-pill me-1 mb-1">
                                                @if ($isWhatsApp)
                                                    <i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp
                                                @endif
                                                {{ $alt }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Single Item 2: Opening Hours -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="quick-info-card hours-card">
                        <div class="card-header-badge">
                            <span class="badge-hours"><i class="fas fa-clock"></i> Clinical Hours</span>
                        </div>
                        <div class="card-icon-wrapper blue-accent">
                            <i class="flaticon-time"></i>
                        </div>
                        <h4 class="card-title text-white">Opening Hours</h4>
                        <div class="hours-schedule">
                            @foreach (config('site.website_opening_hours') as $day => $hours)
                                <div @class(['schedule-row', 'schedule-row-holiday' => $day === 'Sundays & Holidays'])>
                                    <span class="schedule-day">{{ $day }}</span>
                                    <span class="schedule-time">{{ $hours }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="hours-note">
                            <i class="fas fa-shield-alt me-1"></i> Call ahead to confirm availability.
                        </div>
                    </div>
                </div>

                <!-- Single Item 3: General Consultation -->
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="quick-info-card consultation-card">
                        <div class="card-header-badge">
                            <span class="badge-consultation"><i class="fas fa-user-md"></i> Home &amp; Clinic</span>
                        </div>
                        <div class="card-icon-wrapper teal-accent">
                            <i class="flaticon-ribbon"></i>
                        </div>
                        <h4 class="card-title">General Consultation</h4>
                        <p class="card-desc">
                            Book a general consultation for routine check-ups, health advice, or home care treatment in Sierra Leone.
                        </p>
                        <div class="mt-auto">
                            <a href="{{ route('homecare.enquiry') }}" class="btn btn-book-consult w-100 mb-2">
                                <i class="fas fa-calendar-check me-2"></i> Book Consultation
                            </a>
                            <div class="consultation-phone text-center small text-muted mt-2">
                                Direct Phone: <a href="tel:+23230439975">+232 30 439 975</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="homecare-enquiries" class="homecare-enquiries" aria-labelledby="homecare-enquiries-title">
        <div class="container">
            <div class="homecare-enquiries-panel">
                <div class="homecare-enquiries-photo">
                    <img src="{{ asset('img/trusted-care-portrait.webp') }}"
                        alt="A nurse speaking with an older patient at home"
                        width="960" height="1200" loading="lazy" decoding="async">
                </div>

                <div class="homecare-enquiries-content">
                    <p class="homecare-enquiries-label">Homecare Enquiries</p>
                    <h2 id="homecare-enquiries-title">Find the right care at home</h2>
                    <p class="homecare-enquiries-intro">Tell us what your loved one needs and where they live. We’ll help you check which services are available in their area.</p>

                    <ul class="homecare-enquiries-services">
                        <li>
                            <span class="homecare-enquiries-icon"><i class="fas fa-hands-helping" aria-hidden="true"></i></span>
                            <div>
                                <h3>Elderly care</h3>
                                <p>Wellbeing checks, companionship and help with daily activities.</p>
                            </div>
                        </li>
                        <li>
                            <span class="homecare-enquiries-icon"><i class="fas fa-heartbeat" aria-hidden="true"></i></span>
                            <div>
                                <h3>Nursing at home</h3>
                                <p>Scheduled nursing visits, shifts and support after discharge.</p>
                            </div>
                        </li>
                        <li>
                            <span class="homecare-enquiries-icon"><i class="fas fa-stethoscope" aria-hidden="true"></i></span>
                            <div>
                                <h3>Doctor home visits</h3>
                                <p>Ask if a doctor can visit and whether a home consultation is appropriate.</p>
                            </div>
                        </li>
                    </ul>

                    <div class="homecare-enquiries-actions">
                        <a class="homecare-enquiries-primary" href="{{ route('homecare.enquiry') }}">Ask About Availability</a>
                        <a class="homecare-enquiries-secondary" href="{{ route('homecare.index') }}">
                            Explore Homecare Services <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="our-departments" class="departments-section" aria-labelledby="departments-section-title">
        <div class="container">
            <div class="departments-section-header">
                <p class="departments-section-label">Services</p>
                <h2 id="departments-section-title">Our Department</h2>
                <p>
                    We provide a wide range of medical specialties to ensure complete healthcare support for you and your family.
                    From <strong>Cardiology</strong> for heart health, <strong>Neurology</strong> for brain and nerves, and
                    <strong>Orthopedics</strong> for bones and joints, to <strong>Pediatrics</strong> for children’s care and
                    <strong>Dermatology</strong> for skin treatments – our platform connects you with trusted doctors across all major fields.
                    Whatever your health need, you’ll find the right specialist here.
                </p>
            </div>

            <div class="departments-section-grid">
                @foreach ($categories as $category)
                    <article class="departments-section-card">
                        <div class="departments-section-icon" aria-hidden="true">
                            @if (filled($category->image))
                                <img src="{{ asset($category->image) }}" alt="" width="38" height="38" loading="lazy">
                            @else
                                <i class="fas fa-stethoscope"></i>
                            @endif
                        </div>
                        <h3>{{ $category->name }}</h3>
                        @if (filled($category->description))
                            <p>{{ $category->description }}</p>
                        @endif
                        <a href="{{ route('doctors.category', $category->name) }}" class="departments-section-link"
                            aria-label="View doctors in {{ $category->name }}">
                            View Doctors <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="departments-section-footer">
                <a href="{{ route('department') }}">See All Departments</a>
            </div>
        </div>
    </section>


    <section id="at-our-clinic" class="clinic-section" aria-labelledby="clinic-section-title">
        <div class="container">
            <div class="clinic-section-panel">
                <div class="clinic-section-copy">
                    <p class="clinic-section-label">At Our Clinic</p>
                    <h2 id="clinic-section-title">Our Doctors <br> Specialize in you.</h2>
                    <p>
                        Our doctors are highly qualified, compassionate, and dedicated to providing personalized care.
                        Each physician brings years of medical expertise and specialized training to ensure accurate diagnosis
                        and effective treatment
                    </p>
                    <p>
                        Whether you need routine check-ups, expert consultation, or advanced procedures,
                        our doctors are committed to supporting your health and well-being every step of the way.
                    </p>
                    <a class="clinic-section-link" href="{{ route('doctors') }}">
                        Doctor Lists <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="clinic-section-photo">
                    <img src="{{ asset('img/clinic-team-pocket-embroidery.webp') }}"
                        alt="A clinic team wearing coats and scrubs with embroidered Lizelsundria pocket logos"
                        width="1536" height="1024" loading="lazy" decoding="async">
                </div>
            </div>
        </div>
    </section>

    <section id="meet-our-experts" class="experts-section doctor-listing-section" aria-labelledby="experts-section-title">
        <div class="container">
            <div class="doctor-listing-header">
                <p class="doctor-listing-label">Doctors</p>
                <h2 id="experts-section-title">Meet our Experts</h2>
                <p>
                    Get to know the doctors who care for you and your family at Lizelsundria. Our team brings experience
                    across medical specialties and can support you with routine check-ups, specialist consultations, and follow-up care.
                </p>
                <p>
                    Open a doctor’s profile to learn about their clinical background, specialty, years of experience, and so on.
                </p>
            </div>
            <div class="doctor-profile-grid">
                @foreach ($doctors as $doctor)
                    @include('partials.doctor_profile_card', ['doctor' => $doctor])
                @endforeach
            </div>
            <div class="experts-section-footer">
                <a href="{{ route('doctors') }}">View All Doctors <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

@endsection
