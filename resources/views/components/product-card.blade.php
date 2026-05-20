@props([
    'product',
    'link' => null,
])

<article class="catalog-card fade-in-up">
    <div class="catalog-card__visual"></div>

    <div class="catalog-card__body">
        <div class="catalog-card__category">{{ $product['category']['name'] ?? 'Danh mục hoa' }}</div>
        <h3 class="catalog-card__title">{{ $product['name'] }}</h3>
        <p class="catalog-card__copy">{{ $product['short_description'] ?? 'Thiết kế hoa được tuyển chọn cho những dịp cần sự tinh tế và cảm xúc.' }}</p>

        <div class="catalog-card__footer">
            <div>
                <div class="price-tag">{{ number_format($product['display_price'] ?? 0, 0, ',', '.') }} VND</div>
                <div class="status-pill {{ ($product['is_in_stock'] ?? false) ? '' : 'status-pill--muted' }}">
                    {{ ($product['is_in_stock'] ?? false) ? 'Còn hàng' : 'Tạm hết hàng' }}
                </div>
            </div>

            @if ($link)
                <a class="button button--ghost" href="{{ $link }}">Xem</a>
            @endif
        </div>
    </div>
</article>
