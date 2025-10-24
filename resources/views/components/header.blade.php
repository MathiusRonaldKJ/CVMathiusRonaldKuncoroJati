@props(['title', 'subtitle' => '', 'icon' => ''])

<div class="cv-header text-center">
    @if($icon)
        <div class="header-icon">
            <i class="{{ $icon }}"></i>
        </div>
    @endif
    <h1 class="display-5 text-gradient mb-3">{{ $title }}</h1>
    @if($subtitle)
        <p class="lead">{{ $subtitle }}</p>
    @endif
    <div class="header-divider">
        <div class="divider-line"></div>
        <div class="divider-dot"></div>
        <div class="divider-line"></div>
    </div>
</div>

<style>
    .header-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 2rem auto 0;
        max-width: 200px;
    }
    
    .divider-line {
        flex: 1;
        height: 2px;
        background: var(--gradient-primary);
    }
    
    .divider-dot {
        width: 8px;
        height: 8px;
        background: var(--accent);
        border-radius: 50%;
        margin: 0 1rem;
    }
</style>