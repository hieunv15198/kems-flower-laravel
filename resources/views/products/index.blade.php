@extends('layouts.app')

@section('title', "Kem's Flower | Floral Catalog")

@section('content')
    <section class="catalog-shell">
        <div class="catalog-shell__hero fade-in-up">
            <div>
                <span class="eyebrow">Curated floral catalog</span>
                <h1 class="catalog-shell__title">Bộ sưu tập dành cho những dịp cần một món quà đủ tinh tế.</h1>
                <p class="catalog-shell__copy">
                    Đây là storefront bán hàng trực tiếp. Mọi dữ liệu sản phẩm đều được lấy từ API JSON,
                    còn phần hiển thị được tối ưu để tạo cảm giác boutique premium thay vì grid demo thông thường.
                </p>
            </div>

            <div class="catalog-shell__hero-card">
                <strong id="metric-total-products">--</strong>
                <span>Sản phẩm đang mở bán</span>
            </div>
        </div>

        <section class="catalog-toolbar fade-in-up delay-1">
            <div class="catalog-toolbar__group">
                <span class="catalog-toolbar__label">Storefront mode</span>
                <div class="catalog-toolbar__chips">
                    <span class="inline-pill">Occasion-led shopping</span>
                    <span class="inline-pill">Premium floral mood</span>
                    <span class="inline-pill">API-first rendering</span>
                </div>
            </div>

            <div class="catalog-toolbar__meta">
                <div id="catalog-meta" class="section-copy">Đang tải dữ liệu sản phẩm từ API...</div>
            </div>
        </section>

        <section class="catalog-layout">
            <aside class="catalog-sidebar fade-in-up delay-2">
                <div class="catalog-sidebar__card">
                    <span class="eyebrow">Collections</span>
                    <h2>Shop by occasion</h2>
                    <ul class="catalog-sidebar__list">
                        <li>Hoa sinh nhật</li>
                        <li>Hoa khai trương</li>
                        <li>Hoa cưới</li>
                        <li>Hoa tốt nghiệp</li>
                    </ul>
                </div>

                <div class="catalog-sidebar__card">
                    <span class="eyebrow">Why it feels premium</span>
                    <p>
                        Sidebar này mô phỏng đúng tinh thần storefront thật: collections, message định vị
                        và trust blocks, để page không chỉ là một lưới sản phẩm trống.
                    </p>
                </div>
            </aside>

            <div class="catalog-main fade-in-up delay-3">
                <div id="catalog-state" class="data-state">Đang đồng bộ catalog...</div>
                <div id="catalog-list" class="catalog-grid catalog-grid--luxury" hidden></div>
            </div>
        </section>

        <section class="catalog-featured-band fade-in-up delay-4">
            <div>
                <span class="eyebrow">Editor picks</span>
                <h2 class="section-title">Thiết kế đang được ưu tiên hiển thị</h2>
                <p class="section-copy">Một storefront tốt nên có khu vực spotlight riêng để đẩy những thiết kế bán tốt hoặc phù hợp chiến dịch.</p>
            </div>

            <div id="featured-state" class="data-state">Đang lấy sản phẩm nổi bật...</div>
            <div id="featured-list" class="feature-stack feature-stack--row" hidden></div>
        </section>
    </section>
@endsection

@push('scripts')
    <script>
        const catalogState = document.getElementById('catalog-state');
        const catalogList = document.getElementById('catalog-list');
        const catalogMeta = document.getElementById('catalog-meta');
        const featuredState = document.getElementById('featured-state');
        const featuredList = document.getElementById('featured-list');
        const metricTotalProducts = document.getElementById('metric-total-products');

        const formatPrice = (value) => new Intl.NumberFormat('vi-VN').format(value) + ' VND';

        const renderProductCard = (product, index) => `
            <article class="catalog-card catalog-card--luxury fade-in-up delay-${Math.min(index + 1, 4)}">
                <div class="catalog-card__visual catalog-card__visual--tall"></div>
                <div class="catalog-card__body">
                    <div class="catalog-card__category">${product.category?.name ?? 'Danh mục hoa'}</div>
                    <h3 class="catalog-card__title">${product.name}</h3>
                    <p class="catalog-card__copy">${product.short_description ?? 'Thiết kế hoa được tuyển chọn cho các dịp cần sự tinh tế và cảm xúc.'}</p>
                    <div class="catalog-card__footer">
                        <div>
                            <div class="price-tag">${formatPrice(product.display_price)}</div>
                            <div class="status-pill ${product.is_in_stock ? '' : 'status-pill--muted'}">
                                ${product.is_in_stock ? 'Còn hàng' : 'Tạm hết hàng'}
                            </div>
                        </div>
                        <a class="button button--ghost" href="/products/${product.slug}">Xem chi tiết</a>
                    </div>
                </div>
            </article>
        `;

        const renderFeaturedCard = (product, index) => `
            <article class="featured-card featured-card--stacked fade-in-up delay-${Math.min(index + 1, 4)}">
                <div class="featured-card__visual featured-card__visual--wide"></div>
                <div class="featured-card__body">
                    <div class="featured-card__category">${product.category?.name ?? 'Featured'}</div>
                    <h3 class="featured-card__title">${product.name}</h3>
                    <p class="featured-card__copy">${product.short_description ?? 'Một thiết kế mềm mại, cân bằng giữa sự thanh lịch và cảm xúc.'}</p>
                    <div class="featured-card__footer">
                        <div class="price-tag">${formatPrice(product.display_price)}</div>
                        <a class="button button--ghost" href="/products/${product.slug}">Mở chi tiết</a>
                    </div>
                </div>
            </article>
        `;

        async function loadCatalog() {
            try {
                const response = await axios.get('/api/products');
                const { data, meta } = response.data;

                metricTotalProducts.textContent = meta.total;
                catalogMeta.textContent = `Hiện có ${meta.total} sản phẩm public, đang ở trang ${meta.current_page}/${meta.last_page}.`;

                if (data.length === 0) {
                    catalogState.textContent = 'Chưa có sản phẩm để hiển thị.';
                    return;
                }

                catalogList.innerHTML = data.map((product, index) => renderProductCard(product, index)).join('');
                catalogState.hidden = true;
                catalogList.hidden = false;
            } catch (error) {
                catalogState.textContent = 'Không thể tải catalog từ API. Hãy kiểm tra lại route hoặc dữ liệu seed.';
            }
        }

        async function loadFeaturedProducts() {
            try {
                const response = await axios.get('/api/products/featured');
                const products = response.data.data;

                if (products.length === 0) {
                    featuredState.textContent = 'Chưa có sản phẩm nổi bật.';
                    return;
                }

                featuredList.innerHTML = products.map((product, index) => renderFeaturedCard(product, index)).join('');
                featuredState.hidden = true;
                featuredList.hidden = false;
            } catch (error) {
                featuredState.textContent = 'Không thể tải nhóm sản phẩm nổi bật.';
            }
        }

        loadCatalog();
        loadFeaturedProducts();
    </script>
@endpush
