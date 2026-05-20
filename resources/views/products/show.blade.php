@extends('layouts.app')

@section('title', "Kem's Flower | Product Detail")

@section('content')
    <a class="back-link fade-in-up" href="{{ route('products.index') }}">Quay lại storefront</a>

    <section class="product-showcase">
        <div class="product-showcase__gallery fade-in-up">
            <div id="product-gallery-main" class="product-showcase__hero-visual"></div>
            <div id="product-gallery" class="product-showcase__thumbs"></div>
        </div>

        <article class="product-showcase__info fade-in-up delay-1">
            <span class="eyebrow">Product detail</span>
            <div id="product-state" class="data-state" style="margin-top: 18px;">Đang tải chi tiết sản phẩm...</div>

            <div id="product-detail" hidden>
                <div class="detail-eyebrow" id="product-category"></div>
                <h1 class="detail-title detail-title--product" id="product-name"></h1>

                <div class="detail-price-row">
                    <div class="price-tag price-tag--large" id="product-price"></div>
                    <div class="status-pill" id="product-stock-status"></div>
                </div>

                <div class="detail-meta">
                    <div class="inline-pill" id="product-sku"></div>
                    <div class="inline-pill" id="product-status"></div>
                </div>

                <p class="detail-copy" id="product-short-description"></p>
                <div class="detail-copy" id="product-description"></div>

                <div class="product-benefits">
                    <div class="product-benefit">
                        <strong>Thiết kế florist curated</strong>
                        <span>Visual và mood được build theo phong cách boutique premium.</span>
                    </div>
                    <div class="product-benefit">
                        <strong>Phù hợp làm quà tặng</strong>
                        <span>Bố cục và copy đang hướng tới trải nghiệm gifting thay vì catalog khô cứng.</span>
                    </div>
                    <div class="product-benefit">
                        <strong>Sẵn sàng nối checkout</strong>
                        <span>Khối thông tin hiện tại đủ sạch để gắn add-to-cart và order flow sau này.</span>
                    </div>
                </div>

                <div class="product-actions">
                    <a class="button button--primary" href="{{ route('products.index') }}">Xem thêm sản phẩm</a>
                    <button class="button button--ghost" type="button">Thêm vào wishlist</button>
                </div>
            </div>
        </article>
    </section>

    <section class="related-band fade-in-up delay-2">
        <div>
            <span class="eyebrow">Storefront note</span>
            <h2 class="section-title">Product detail giờ đã giống một trang bán hàng thật hơn</h2>
            <p class="section-copy">Gallery lớn bên trái, thông tin quyết định mua hàng bên phải, và trust blocks đặt ngay dưới phần mô tả để tăng cảm giác chuyên nghiệp.</p>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const slug = @json($slug);
        const productState = document.getElementById('product-state');
        const productDetail = document.getElementById('product-detail');
        const productCategory = document.getElementById('product-category');
        const productName = document.getElementById('product-name');
        const productPrice = document.getElementById('product-price');
        const productStockStatus = document.getElementById('product-stock-status');
        const productSku = document.getElementById('product-sku');
        const productStatus = document.getElementById('product-status');
        const productShortDescription = document.getElementById('product-short-description');
        const productDescription = document.getElementById('product-description');
        const productGallery = document.getElementById('product-gallery');
        const productGalleryMain = document.getElementById('product-gallery-main');

        const formatPrice = (value) => new Intl.NumberFormat('vi-VN').format(value) + ' VND';

        const renderGallery = (images) => {
            if (!images.length) {
                return `
                    <article class="gallery-thumb fade-in-up delay-2">
                        <div class="gallery-thumb__visual"></div>
                        <div class="gallery-thumb__label">Chưa có ảnh thật</div>
                    </article>
                `;
            }

            return images.map((image, index) => `
                <article class="gallery-thumb fade-in-up delay-${Math.min(index + 1, 4)}">
                    <div class="gallery-thumb__visual"></div>
                    <div class="gallery-thumb__label">${image.is_primary ? 'Ảnh chính' : 'Ảnh phụ'}</div>
                    <div class="gallery-thumb__caption">${image.path}</div>
                </article>
            `).join('');
        };

        async function loadProduct() {
            try {
                const response = await axios.get(`/api/products/${slug}`);
                const product = response.data.data;

                productCategory.textContent = product.category?.name ?? 'Danh mục';
                productName.textContent = product.name;
                productPrice.textContent = formatPrice(product.display_price);
                productStockStatus.textContent = product.is_in_stock ? 'Còn hàng' : 'Tạm hết hàng';
                productStockStatus.className = `status-pill ${product.is_in_stock ? '' : 'status-pill--muted'}`;
                productSku.textContent = `SKU: ${product.sku}`;
                productStatus.textContent = `Status: ${product.status}`;
                productShortDescription.textContent = product.short_description ?? '';
                productDescription.textContent = product.description ?? '';
                productGallery.innerHTML = renderGallery(product.images);
                productGalleryMain.className = 'product-showcase__hero-visual product-showcase__hero-visual--ready';

                productState.hidden = true;
                productDetail.hidden = false;
            } catch (error) {
                productState.textContent = 'Không thể tải chi tiết sản phẩm từ API.';
            }
        }

        loadProduct();
    </script>
@endpush
