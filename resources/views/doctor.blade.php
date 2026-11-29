@extends('layouts.app')

@section('title', 'Lizelsundria Urgent Care - ' . $doctor->name)

@section('content')
@php
    $category = data_get($doctor->categories, '0.name', data_get($doctor->categories, '0'));
    $specialty = data_get($doctor->specialities, '0.name', data_get($doctor->specialities, '0'));
    $biography = trim((string) $doctor->biography);
    $location = implode(', ', array_filter([$doctor->address, $doctor->city, $doctor->country]));
    $professionalDetails = array_filter([
        'Experience' => $doctor->experience > 0
            ? trans_choice(':count year|:count years', $doctor->experience)
            : null,
        'Specialty' => is_string($specialty) ? trim($specialty) : null,
        'Gender' => filled($doctor->gender) ? ucfirst($doctor->gender) : null,
        'Languages' => $doctor->language,
        'Location' => $location,
    ]);
@endphp
<style>
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(4px);
        z-index: 9999;
        overflow: auto;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .modal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
        opacity: 1;
    }
    .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        width: 90%;
        max-width: 700px;
        transform: translateY(20px);
        transition: transform 0.3s ease, opacity 0.3s ease;
        opacity: 0;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .modal.show .modal-content {
        transform: translateY(0);
        opacity: 1;
    }
    .modal-header {
        border-radius: 16px 16px 0 0;
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
        padding: 1.2rem 1.5rem;
        border: none;
    }
    .modal-title {
        font-size: 1.4rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .modal-body {
        padding: 1.5rem;
        background-color: #fff;
        border-radius: 0 0 16px 16px;
    }
    .review-item {
        padding: 1.25rem;
        margin-bottom: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .review-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    .reviewer-name {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.25rem;
    }
    .review-date {
        font-size: 0.85rem;
        color: #6c757d;
    }
    .review-comment {
        margin-top: 0.75rem;
        color: #495057;
        line-height: 1.6;
    }
    .btn-close {
        opacity: 0.8;
        transition: opacity 0.2s ease;
        background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
    }
    .btn-close:hover {
        opacity: 1;
    }
    .no-reviews {
        text-align: center;
        padding: 2.5rem 1rem;
        color: #6c757d;
    }
    .no-reviews i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.7;
    }
</style>

<script>
function closeModal() {
    const modal = document.getElementById('reviewsModal');
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
}

window.onclick = function(event) {
    const modal = document.getElementById('reviewsModal');
    if (event.target === modal) {
        closeModal();
    }
}

document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('reviewsModal');
    if (event.key === 'Escape' && modal.classList.contains('show')) {
        closeModal();
    }
});
</script>
    <!-- Hero Section with Gradient Background -->
    <div class="breadcrumb-area bg-gradient text-center">
        <!-- Fixed BG -->
        <div class="fixed-bg" style="background-image: url({{ asset('img/shape/9.png') }});"></div>
        <!-- Fixed BG -->
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <h1>Doctor Details</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="row g-4">
            <!-- Doctor Image & Quick Info -->
            <div class="col-lg-4">
                <div class="card shadow-lg border-0 sticky-top" style="top: 100px;">
                    <div class="card-body text-center p-4">
                        <div class="position-relative d-inline-block mb-3">
                            <img src="{{ $doctor->photo ?: asset('img/800x800.png') }}" alt="{{ $doctor->name }}"
                                class="rounded-circle img-fluid shadow-sm"
                                style="width: 180px; height: 180px; object-fit: cover;">
                        </div>

                        <h3 class="fw-bold text-dark mb-1">{{ $doctor->name }}</h3>
                        @if (is_string($category) && trim($category) !== '')
                            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-2">{{ $category }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Doctor Details -->
            <div class="col-lg-8">
                <div class="row g-4">
                    @if ($biography !== '' && !preg_match('/\A(?:lorem ipsum\b|placeholder\b|coming soon\b|tbd\b|n\/a\z)/i', $biography))
                    <div class="col-12">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-white border-0 pb-0">
                                <h4 class="card-title mb-0 d-flex align-items-center">
                                    <i class="fas fa-user-circle text-primary" style="margin-right: 8px;"></i>About
                                    {{ $doctor->name }}
                                </h4>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-0 lh-lg">
                                    {{ $biography }}
                                </p>
                            </div>
                        </div>
                    </div>

                    @endif

                    @if ($professionalDetails)
                        <div class="col-12">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white border-0 pb-0">
                                    <h4 class="card-title mb-0">Professional Details</h4>
                                </div>
                                <div class="card-body">
                                    <dl class="row g-3 mb-0">
                                        @foreach ($professionalDetails as $label => $value)
                                            <div class="col-md-6">
                                                <dt>{{ $label }}</dt>
                                                <dd>{{ $value }}</dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
