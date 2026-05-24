(function () {
    const featuredState = document.getElementById('home-featured-state');
    const featuredList = document.getElementById('home-featured-list');
    const featuredMeta = document.getElementById('home-featured-meta');
    const totalStat = document.getElementById('home-stat-total');

    function renderFeaturedCard(product, index) {
        return `
            <article class="featured-card fade-in-up delay-${Math.min(index + 1, 4)}">
                <div class="featured-card__visual"></div>
                <div class="featured-card__body">
                    <div class="featured-card__category">${KemsFlower.escapeHtml(product.category?.name ?? 'Featured')}</div>
                    <h3 class="featured-card__title">${KemsFlower.escapeHtml(product.name)}</h3>
                    <p class="featured-card__copy">${KemsFlower.escapeHtml(product.short_description ?? 'Một thiết kế mềm mại, cân bằng giữa sự thanh lịch và cảm xúc.')}</p>
                    <div class="featured-card__footer">
                        <div class="price-tag">${KemsFlower.formatPrice(product.display_price)}</div>
                        <a class="button button--ghost" href="${KemsFlower.productUrl(product.slug)}">Mở chi tiết</a>
                    </div>
                </div>
            </article>
        `;
    }

    async function loadHomeData() {
        try {
            const [featuredResponse, catalogResponse] = await Promise.all([
                axios.get('/api/products/featured'),
                axios.get('/api/products'),
            ]);

            const featuredProducts = featuredResponse.data.data;
            const catalogMeta = catalogResponse.data.meta;

            totalStat.textContent = catalogMeta.total;
            featuredMeta.textContent = `Hiện storefront có ${catalogMeta.total} sản phẩm public và ${featuredProducts.length} thiết kế đang được đẩy lên khu vực spotlight.`;

            if (featuredProducts.length === 0) {
                featuredState.textContent = 'Chưa có sản phẩm nổi bật.';
                return;
            }

            featuredList.innerHTML = featuredProducts.map((product, index) => renderFeaturedCard(product, index)).join('');
            featuredState.hidden = true;
            featuredList.hidden = false;
        } catch (error) {
            featuredState.textContent = 'Không thể tải dữ liệu homepage từ API.';
        }
    }

    loadHomeData();
})();
