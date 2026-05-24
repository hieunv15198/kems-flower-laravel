(function () {
    const slug = KemsFlower.getQueryParam('slug');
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
    const relatedProductsState = document.getElementById('related-products-state');
    const relatedProductsList = document.getElementById('related-products-list');

    function renderGallery(images) {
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
                <div class="gallery-thumb__caption">${KemsFlower.escapeHtml(image.path)}</div>
            </article>
        `).join('');
    }

    function renderRelatedCard(product, index) {
        return `
            <article class="catalog-card catalog-card--luxury fade-in-up delay-${Math.min(index + 1, 4)}">
                <div class="catalog-card__visual catalog-card__visual--tall"></div>
                <div class="catalog-card__body">
                    <div class="catalog-card__category">${KemsFlower.escapeHtml(product.category?.name ?? 'Danh mục hoa')}</div>
                    <h3 class="catalog-card__title">${KemsFlower.escapeHtml(product.name)}</h3>
                    <p class="catalog-card__copy">${KemsFlower.escapeHtml(product.short_description ?? 'Thiết kế hoa được tuyển chọn cho các dịp cần sự tinh tế và cảm xúc.')}</p>
                    <div class="catalog-card__footer">
                        <div>
                            <div class="price-tag">${KemsFlower.formatPrice(product.display_price)}</div>
                            <div class="status-pill ${product.is_in_stock ? '' : 'status-pill--muted'}">
                                ${product.is_in_stock ? 'Còn hàng' : 'Tạm hết hàng'}
                            </div>
                        </div>
                        <a class="button button--ghost" href="${KemsFlower.productUrl(product.slug)}">Xem chi tiết</a>
                    </div>
                </div>
            </article>
        `;
    }

    async function loadRelatedProducts(currentSlug) {
        try {
            const response = await axios.get('/api/products');
            const products = response.data.data.filter((product) => product.slug !== currentSlug).slice(0, 4);

            if (products.length === 0) {
                relatedProductsState.textContent = 'Chưa có sản phẩm gợi ý khác.';
                return;
            }

            relatedProductsList.innerHTML = products.map((product, index) => renderRelatedCard(product, index)).join('');
            relatedProductsState.hidden = true;
            relatedProductsList.hidden = false;
        } catch (error) {
            relatedProductsState.textContent = 'Không thể tải sản phẩm gợi ý.';
        }
    }

    async function loadProduct() {
        if (!slug) {
            productState.textContent = 'Thiếu slug sản phẩm trên URL.';
            return;
        }

        try {
            const response = await axios.get(`/api/products/${encodeURIComponent(slug)}`);
            const product = response.data.data;

            productCategory.textContent = product.category?.name ?? 'Danh mục';
            productName.textContent = product.name;
            productPrice.textContent = KemsFlower.formatPrice(product.display_price);
            productStockStatus.textContent = product.is_in_stock ? 'Còn hàng' : 'Tạm hết hàng';
            productStockStatus.className = `status-pill ${product.is_in_stock ? '' : 'status-pill--muted'}`;
            productSku.textContent = `SKU: ${product.sku}`;
            productStatus.textContent = `Status: ${product.status}`;
            productShortDescription.textContent = product.short_description ?? '';
            productDescription.textContent = product.description ?? '';
            productGallery.innerHTML = renderGallery(product.images);
            productGalleryMain.className = 'product-showcase__hero-visual product-showcase__hero-visual--ready';

            document.title = `${product.name} | Kem's Flower`;
            productState.hidden = true;
            productDetail.hidden = false;

            loadRelatedProducts(product.slug);
        } catch (error) {
            productState.textContent = 'Không thể tải chi tiết sản phẩm từ API.';
        }
    }

    loadProduct();
})();
