@props(['platform', 'icon', 'username', 'link', 'color' => 'primary'])

@php
    $colorClasses = [
        'instagram' => 'instagram-gradient',
        'facebook' => 'facebook-blue',
        'primary' => 'social-primary'
    ];
    
    $colorClass = $colorClasses[$color] ?? 'social-primary';
@endphp

<a href="{{ $link }}" target="_blank" class="social-media-item {{ $colorClass }}">
    <div class="social-icon">
        <i class="{{ $icon }}"></i>
    </div>
    <div class="social-info">
        <span class="social-platform">{{ $platform }}</span>
        <span class="social-username">{{ $username }}</span>
    </div>
    <i class="fas fa-external-link-alt social-external"></i>
</a>