<div class="sc-deals-banner mb-3">
    <div class="sc-deals-banner-left">
        <span class="sc-deals-badge"><i class="{{ $badgeIcon ?? 'fa-solid fa-fire' }}"></i> {{ $badgeText ?? 'Limited Time' }}</span>
        <div>
            <h1 class="sc-deals-title">{{ $title }}</h1>
            <p class="sc-deals-subtitle">{{ $subtitle }}</p>
        </div>
    </div>
    <div class="sc-deals-banner-right">
        <span class="sc-deals-ends-label">{{ gh_t('Offer Ends In') }}</span>
        <div class="timer_inner sc-deals-timer">
            <div class="offer_timer" id="simple_timer"></div>
        </div>
    </div>
</div>
