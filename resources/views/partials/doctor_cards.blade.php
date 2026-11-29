
@if($doctors && count($doctors) > 0)
    @foreach ($doctors as $doctor)
        @php
            $categories = $doctor->categories;
            if (is_string($categories)) {
                $categories = json_decode($categories, true) ?? [$categories];
            }
            $category = data_get($categories, '0.name', data_get($categories, '0'));
            $firstCategory = is_string($category) ? trim($category) : '';
            $price = $doctor->price ?? 100;
            $experience = $doctor->experience ?? 0;
        @endphp
        
        <div class="doctor-card"
            data-name="{{ strtolower($doctor->name ?? '') }}"
            data-specialty="{{ strtolower($firstCategory) }}"
            data-price="{{ $price }}"
            data-gender="{{ strtolower($doctor->gender ?? 'male') }}"
            data-experience="{{ $experience }}"
            data-latitude="{{ $doctor->latitude ?? 0 }}"
            data-longitude="{{ $doctor->longitude ?? 0 }}"
            data-availability='{{ json_encode($doctor->availability ?? []) }}'>
            
            @include('partials.doctor_profile_card', ['doctor' => $doctor, 'fallbackSpecialty' => $firstCategory])
        </div>
    @endforeach
@else
    <div class="col-12">
        <div class="no-results-message text-center">
            <div class="no-results-icon">
                <i class="fas fa-search"></i>
            </div>
            <h4>No doctors found</h4>
            <p>Try adjusting your search criteria or filters to find more doctors</p>
        </div>
    </div>
@endif
