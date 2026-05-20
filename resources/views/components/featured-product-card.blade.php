@props([
    'product',
])

<article class="featured-card fade-in-up">
    <div class="featured-card__visual"></div>

    <div class="featured-card__body">
        <div class="featured-card__category">{{ $product['category']['name'] ?? 'Featured' }}</div>
        <h3 class="featured-card__title">{{ $product['name'] }}</h3>
        <p class="featured-card__copy">{{ $product['short_description'] ?? 'Một thiết kế mềm mại, cân bằng giữa sự thanh lịch và cảm xúc.' }}</p>

        <div class="featured-card__footer">
            <div class="price-tag">{{ number_format($product['display_price'] ?? 0, 0, ',', '.') }} VND</div>
            <a class="button button--ghost" href="{{ route('products.show', $product['slug']) }}">Mở chi tiết</a>
        </div>
    </div>
</article>
