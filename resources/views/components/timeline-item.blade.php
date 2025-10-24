@props(['title', 'subtitle', 'period', 'company', 'location', 'last' => false])

<div class="timeline-item">
    <div class="timeline-marker"></div>
    <div class="timeline-content">
        <div class="timeline-header">
            <h4 class="timeline-title">{{ $title }}</h4>
            <span class="timeline-period">{{ $period }}</span>
        </div>
        <h5 class="timeline-subtitle">{{ $subtitle }}</h5>
        @if($company)
            <p class="timeline-company">
                <i class="fas fa-building me-2"></i>{{ $company }}
                @if($location)
                    <span class="timeline-location">
                        <i class="fas fa-map-marker-alt ms-3 me-1"></i>{{ $location }}
                    </span>
                @endif
            </p>
        @endif
        <div class="timeline-description">
            {{ $slot }}
        </div>
    </div>
</div>