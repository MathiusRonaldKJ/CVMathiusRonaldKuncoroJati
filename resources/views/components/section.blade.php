@props(['title', 'icon', 'id' => ''])

<div class="cv-section" @if($id) id="{{ $id }}" @endif>
    <div class="section-header">
        <div class="section-icon">
            <i class="{{ $icon }}"></i>
        </div>
        <h2 class="section-title">{{ $title }}</h2>
    </div>
    
    <div class="section-content">
        {{ $slot }}
    </div>
</div>