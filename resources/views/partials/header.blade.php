<header class="site-header">
    <div class="site-container site-header__inner">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand__mark">K</span>
            <span>
                <strong class="brand__title">Kem's Flower</strong>
                <span class="brand__subtitle">Floral storefront built for elegant gifting</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="Primary navigation">
            <a href="{{ route('home') }}">Trang chủ</a>
            <a href="{{ route('products.index') }}">Bộ sưu tập</a>
            <a href="{{ route('home') }}#featured-products">Nổi bật</a>
            <a href="{{ route('home') }}#home-trust">Cam kết</a>
        </nav>
    </div>
</header>
