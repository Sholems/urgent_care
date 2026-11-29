@php
    $specialty = data_get($doctor->specialities, '0.name', data_get($doctor->specialities, '0'));
    $specialization = $doctor->specialization ?: (is_string($specialty) && filled($specialty) ? $specialty : ($fallbackSpecialty ?? null));
    $doctorName = $doctor->name ?? 'Dr. Unknown';
@endphp
<article class="doctor-profile-card">
    <img src="{{ $doctor->photo ?: asset('img/800x800.png') }}" alt="{{ $doctorName }}"
        width="400" height="400" loading="lazy" decoding="async">
    <div class="doctor-profile-card-copy">
        <h3>{{ $doctorName }}</h3>
        @if (filled($specialization))
            <p class="doctor-profile-specialization">{{ $specialization }}</p>
        @endif
        @if ($doctor->experience > 0)
            <p>{{ trans_choice(':count year of experience|:count years of experience', $doctor->experience) }}</p>
        @endif
        <a href="{{ route('doctor', $doctor->id) }}" class="doctor-profile-link"
            aria-label="View profile for {{ $doctorName }}">
            View Profile <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</article>
