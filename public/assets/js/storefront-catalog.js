(function () {
    const catalogState = document.getElementById('catalog-state');
    const catalogList = document.getElementById('catalog-list');
    const catalogMeta = document.getElementById('catalog-meta');
    const featuredState = document.getElementById('featured-state');
    const featuredList = document.getElementById('featured-list');
    const metricTotalProducts = document.getElementById('metric-total-products');
    const searchInput = document.getElementById('catalog-search-input');
    const sortSelect = document.getElementById('catalog-sort-select');
    const categoryChips = document.getElementById('catalog-category-chips');
    const pagination = document.getElementById('catalog-pagination');

    const state = {
        page: 1,
        search: '',
        sort: '',
        category: '',
    };

    function renderProductCard(product, index) {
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

    function renderFeaturedCard(product, index) {
        return `
            <article class="featured-card featured-card--stacked fade-in-up delay-${Math.min(index + 1, 4)}">
                <div class="featured-card__visual featured-card__visual--wide"></div>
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

    function renderCategoryChip(category, activeCategory) {
        return `
            <button class="filter-chip ${activeCategory === category.slug ? 'is-active' : ''}" type="button" data-category="${KemsFlower.escapeHtml(category.slug)}">
                ${KemsFlower.escapeHtml(category.name)}
            </button>
        `;
    }

    function renderPagination(meta) {
        const prevDisabled = meta.current_page <= 1 ? 'disabled' : '';
        const nextDisabled = meta.current_page >= meta.last_page ? 'disabled' : '';

        return `
            <button class="pagination-button" type="button" data-page="${meta.current_page - 1}" ${prevDisabled}>← Trang trước</button>
            <span class="pagination-status">Trang ${meta.current_page} / ${meta.last_page}</span>
            <button class="pagination-button" type="button" data-page="${meta.current_page + 1}" ${nextDisabled}>Trang sau →</button>
        `;
    }

    async function hydrateCategoryChips() {
        try {
            const response = await axios.get('/api/products');
            const products = response.data.data;
            const categories = [];
            const seen = new Set();

            products.forEach((product) => {
                if (!product.category?.slug || seen.has(product.category.slug)) {
                    return;
                }

                seen.add(product.category.slug);
                categories.push(product.category);
            });

            categoryChips.innerHTML = `
                <button class="filter-chip ${state.category === '' ? 'is-active' : ''}" type="button" data-category="">Tất cả</button>
                ${categories.map((category) => renderCategoryChip(category, state.category)).join('')}
            `;
        } catch (error) {
            // Ignore chip hydration errors to avoid blocking catalog rendering.
        }
    }

    async function loadCatalog() {
        try {
            catalogState.hidden = false;
            catalogList.hidden = true;
            pagination.hidden = true;

            const response = await axios.get('/api/products', {
                params: {
                    page: state.page,
                    search: state.search || undefined,
                    sort: state.sort || undefined,
                    category: state.category || undefined,
                },
            });

            const { data, meta } = response.data;

            metricTotalProducts.textContent = meta.total;
            catalogMeta.textContent = `Hiện có ${meta.total} sản phẩm phù hợp với bộ lọc hiện tại.`;

            if (data.length === 0) {
                catalogState.textContent = 'Chưa có sản phẩm để hiển thị.';
                pagination.hidden = true;
                return;
            }

            catalogList.innerHTML = data.map((product, index) => renderProductCard(product, index)).join('');
            pagination.innerHTML = renderPagination(meta);
            catalogState.hidden = true;
            catalogList.hidden = false;
            pagination.hidden = false;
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

    searchInput.addEventListener('change', () => {
        state.search = searchInput.value.trim();
        state.page = 1;
        loadCatalog();
    });

    sortSelect.addEventListener('change', () => {
        state.sort = sortSelect.value;
        state.page = 1;
        loadCatalog();
    });

    categoryChips.addEventListener('click', (event) => {
        const chip = event.target.closest('[data-category]');

        if (!chip) {
            return;
        }

        state.category = chip.dataset.category ?? '';
        state.page = 1;
        categoryChips.querySelectorAll('.filter-chip').forEach((button) => {
            button.classList.toggle('is-active', button === chip);
        });
        loadCatalog();
    });

    pagination.addEventListener('click', (event) => {
        const button = event.target.closest('[data-page]');

        if (!button || button.hasAttribute('disabled')) {
            return;
        }

        state.page = Number(button.dataset.page);
        loadCatalog();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    hydrateCategoryChips();
    loadCatalog();
    loadFeaturedProducts();
})();
