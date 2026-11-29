@extends('layouts.app')

@section('title', 'Care for Families Abroad | Lizelsundria Urgent Care')
@section('description', 'Living abroad? Ask Lizelsundria about arranging homecare for a relative in Sierra Leone and learn how enquiries, assessments and quotes work.')

@push('styles')
    <style>
        .families-hero {
            padding-block: clamp(3rem, 7vw, 6rem);
            background: #fff;
        }

        .families-hero-grid {
            display: grid;
            align-items: center;
            gap: clamp(2rem, 5vw, 4rem);
        }

        .families-hero-copy {
            min-width: 0;
        }

        .families-hero-copy h1 {
            margin: 0 0 1.25rem;
            color: #123047;
            font-size: clamp(2.125rem, 4.5vw, 3.625rem);
            font-weight: 700;
            letter-spacing: -.045em;
            line-height: 1.08;
            text-wrap: balance;
        }

        .families-hero-copy p {
            max-width: 34rem;
            margin: 0;
            color: #3f5667;
            line-height: 1.75;
        }

        .families-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .75rem 1.25rem;
            margin-top: 1.5rem;
        }

        .families-hero-secondary {
            display: inline-flex;
            min-height: 2.875rem;
            align-items: center;
            color: #12586c;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: .2em;
        }

        .families-hero-photo {
            margin: 0;
            padding: .625rem;
            border: 1px solid #d6e6ec;
            border-radius: 1.125rem;
            background: #f2f8fa;
            box-shadow: 0 12px 32px rgba(18, 48, 71, .1);
        }

        .families-hero-photo img {
            display: block;
            width: 100%;
            height: auto;
            border-radius: .75rem;
        }

        @media (min-width: 992px) {
            .families-hero-grid {
                grid-template-columns: minmax(0, .93fr) minmax(0, 1.07fr);
            }
        }

        .families-care-guide {
            padding-block: clamp(3rem, 7vw, 6rem);
            background: #f2f8fa;
        }

        .families-care-grid {
            display: grid;
            align-items: start;
            gap: clamp(1.75rem, 4vw, 4rem);
        }

        .families-care-intro h2 {
            margin: 0 0 1.25rem;
            color: #123047;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            letter-spacing: -.035em;
            line-height: 1.12;
            scroll-margin-top: 5rem;
        }

        .families-hero-primary,
        .families-care-intro a {
            display: inline-flex;
            min-height: 2.875rem;
            align-items: center;
            gap: .625rem;
            padding: .625rem 1rem;
            border-radius: .5rem;
            background: #12586c;
            color: #fff;
            font-weight: 700;
        }

        .families-hero-primary:hover,
        .families-care-intro a:hover {
            background: #0d4253;
            color: #fff;
        }

        .families-hero-actions a:focus-visible,
        .families-care-intro a:focus-visible {
            outline: 2px solid #176477;
            outline-offset: 3px;
        }

        .families-care-steps {
            margin: 0;
            padding: .25rem clamp(1rem, 3vw, 1.75rem);
            border: 1px solid #d6e6ec;
            border-radius: .875rem;
            background: #fff;
            list-style: none;
        }

        .families-care-steps li {
            display: grid;
            grid-template-columns: 2.5rem minmax(0, 1fr);
            align-items: start;
            gap: .875rem;
            padding-block: 1.25rem;
        }

        .families-care-steps li + li {
            border-top: 1px solid #dce9ee;
        }

        .families-care-step-number {
            display: grid;
            width: 2.5rem;
            height: 2.5rem;
            place-items: center;
            border-radius: 50%;
            background: #e1f0f3;
            color: #12586c;
            font-weight: 700;
        }

        .families-care-steps h3 {
            margin: 0 0 .375rem;
            color: #123047;
            font-size: 1.15rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .families-care-steps p {
            margin: 0;
            color: #3f5667;
            line-height: 1.65;
        }

        @media (min-width: 992px) {
            .families-care-grid {
                grid-template-columns: minmax(0, .72fr) minmax(0, 1.28fr);
                align-items: center;
            }
        }
    </style>
@endpush

@section('content')
<section class="families-hero" aria-labelledby="families-hero-title">
    <div class="container families-hero-grid">
        <div class="families-hero-copy">
            <h1 id="families-hero-title">Arrange care in Sierra Leone from abroad</h1>
            <p>If you live abroad and your loved one needs care at home in Sierra Leone, tell us where they live and what support they need. We’ll check what’s available in their area, explain whether an assessment is needed, and discuss costs before you decide how to proceed.</p>
            <div class="families-hero-actions">
                <a class="families-hero-primary" href="{{ route('homecare.enquiry') }}">
                    Start a Homecare Enquiry <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="families-hero-secondary" href="#how-to-arrange-care">How to arrange care</a>
            </div>
        </div>
        <div class="families-hero-photo">
            <img src="{{ asset('img/families-abroad-video-call.webp') }}"
                alt="A nurse and an older woman smile as they video call a family member"
                width="1536" height="1024" fetchpriority="high">
        </div>
    </div>
</section>
<section class="families-care-guide" aria-labelledby="how-to-arrange-care">
    <div class="container families-care-grid">
        <div class="families-care-intro">
            <h2 id="how-to-arrange-care">How to arrange care</h2>
            <a href="{{ route('homecare.enquiry') }}">
                Start a Homecare Enquiry <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
        <ol class="families-care-steps" role="list">
            <li>
                <span class="families-care-step-number" aria-hidden="true">1</span>
                <div>
                    <h3>Tell us what you need</h3>
                    <p>Share your relative’s town or neighbourhood, the type of support you’re looking for and when you’d like it to start.</p>
                </div>
            </li>
            <li>
                <span class="families-care-step-number" aria-hidden="true">2</span>
                <div>
                    <h3>Discuss an assessment</h3>
                    <p>Ask about coverage, staffing and whether an assessment is needed. Any proposed care will depend on availability and your relative’s needs.</p>
                </div>
            </li>
            <li>
                <span class="families-care-step-number" aria-hidden="true">3</span>
                <div>
                    <h3>Review the quote</h3>
                    <p>Ask for the proposed schedule and costs before confirming care. Discuss who can receive updates, subject to your relative’s consent or appropriate authorisation.</p>
                </div>
            </li>
        </ol>
    </div>
</section>
@endsection
