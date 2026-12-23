@php
    $badge = $product->badge_text ?: ($product->is_new_arrival ? 'NEW ARRIVAL' : null);
    $badgeClass = '';
    if ($badge) {
        $upper = strtoupper($badge);
        if (str_contains($upper, 'BEST')) $badgeClass = 'is-blue';
        elseif (str_contains($upper, 'TREND') || str_contains($upper, 'NEW')) $badgeClass = 'is-pink';
        elseif (str_contains($upper, 'PRIORITY') || str_contains($upper, 'SPECIAL')) $badgeClass = 'is-green';
        elseif (str_contains($upper, 'GOLD')) $badgeClass = 'is-gold';
    }
    $useVideo = $showCardVideo ?? true;
@endphp

<a href="{{ route('product.show', $product->slug) }}" class="kisna-product-card">
    @if($badge)
        <span class="kisna-ribbon-badge {{ $badgeClass }}">{{ $badge }}</span>
    @endif

    <div class="kisna-card-media">
        @if($useVideo && $product->video_url)
            <video autoplay muted loop playsinline preload="metadata" poster="{{ $product->main_image_url ?? '' }}">
                <source src="{{ $product->video_url }}" type="video/mp4">
            </video>
        @elseif($product->main_image_url)
            <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                <i class="fa-solid fa-gem fa-2x" style="color: var(--sa-primary);"></i>
            </div>
        @endif
    </div>

    <div class="kisna-card-body">
        <div class="kisna-card-title">{{ $product->name }}</div>
        <div class="kisna-card-code">{{ $product->product_code }}</div>
    </div>
</a>
