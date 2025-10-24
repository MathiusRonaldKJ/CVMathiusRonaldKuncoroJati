@props(['icon', 'label', 'value', 'link' => null])

<div class="contact-item">
    <i class="{{ $icon }} contact-icon"></i>
    <div>
        <span class="contact-label">{{ $label }}</span>
        @if($link)
            <a href="{{ $link }}" class="contact-value">{{ $value }}</a>
        @else
            <span class="contact-value">{{ $value }}</span>
        @endif
    </div>
</div>