<svg class="sc-dual-arc-svg" viewBox="0 0 64 64" width="{{ $size ?? 54 }}" height="{{ $size ?? 54 }}" fill="none" aria-hidden="true">
    <circle cx="32" cy="32" r="25" stroke="{{ $trackColor ?? 'rgba(15, 23, 42, 0.08)' }}" stroke-width="4.5" />
    <circle class="sc-arc-outer" cx="32" cy="32" r="25" stroke="{{ $outerColor ?? 'var(--brand-primary, #fe5200)' }}" stroke-width="4.5" stroke-linecap="round" stroke-dasharray="94 160" />
    <circle class="sc-arc-inner" cx="32" cy="32" r="15.5" stroke="{{ $innerColor ?? '#0f172a' }}" stroke-width="4.5" stroke-linecap="round" stroke-dasharray="56 100" />
</svg>
