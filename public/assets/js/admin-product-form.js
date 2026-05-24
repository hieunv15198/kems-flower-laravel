(function () {
    const mode = document.body.dataset.mode;
    const productId = KemsFlower.getQueryParam('id');
    const apiEndpoint = mode === 'edit'
        ? `/api/admin/products/${encodeURIComponent(productId ?? '')}`
        : '/api/admin/products';
    const stateEl = document.getElementById('admin-product-form-state');
    const formEl = document.getElementById('admin-product-form');
    const categorySelect = document.getElementById('category_id');
    const currentImageHint = document.getElementById('current-image-hint');

    const fields = {
        category_id: document.getElementById('category_id'),
        sku: document.getElementById('sku'),
        name: document.getElementById('name'),
        slug: document.getElementById('slug'),
        price: document.getElementById('price'),
        sale_price: document.getElementById('sale_price'),
        stock: document.getElementById('stock'),
        status: document.getElementById('status'),
        published_at: document.getElementById('published_at'),
        is_featured: document.getElementById('is_featured'),
        short_description: document.getElementById('short_description'),
        description: document.getElementById('description'),
    };

    function resetErrors() {
        document.querySelectorAll('[data-error]').forEach((el) => {
            el.textContent = '';
        });
    }

    function setErrors(errors) {
        Object.entries(errors).forEach(([field, messages]) => {
            const target = document.querySelector(`[data-error="${field}"]`);

            if (!target) {
                return;
            }

            target.textContent = Array.isArray(messages) ? messages[0] : messages;
        });
    }

    function fillProduct(product) {
        fields.category_id.value = product.category?.id ?? '';
        fields.sku.value = product.sku ?? '';
        fields.name.value = product.name ?? '';
        fields.slug.value = product.slug ?? '';
        fields.price.value = product.price ?? '';
        fields.sale_price.value = product.sale_price ?? '';
        fields.stock.value = product.stock ?? 0;
        fields.status.value = product.status ?? 'draft';
        fields.published_at.value = product.published_at ? product.published_at.slice(0, 16) : '';
        fields.is_featured.checked = Boolean(product.is_featured);
        fields.short_description.value = product.short_description ?? '';
        fields.description.value = product.description ?? '';
        currentImageHint.textContent = product.primary_image?.path
            ? `Ảnh hiện tại: ${product.primary_image.path}`
            : 'Chưa có ảnh chính.';
        document.title = `Admin | ${product.name}`;
    }

    async function loadCategories() {
        const response = await axios.get('/api/admin/categories');
        const categories = response.data.data;

        categorySelect.innerHTML = '<option value="">Chọn danh mục</option>' + categories.map((category) => `
            <option value="${category.id}">${KemsFlower.escapeHtml(category.name)}</option>
        `).join('');
    }

    async function loadEditData() {
        if (mode !== 'edit') {
            return;
        }

        if (!productId) {
            throw new Error('Missing product id.');
        }

        const response = await axios.get(apiEndpoint);
        fillProduct(response.data.data);
    }

    async function bootstrapForm() {
        try {
            await loadCategories();
            await loadEditData();
            stateEl.hidden = true;
            formEl.hidden = false;
        } catch (error) {
            stateEl.textContent = 'Không thể tải dữ liệu form từ API.';
        }
    }

    formEl.addEventListener('submit', async (event) => {
        event.preventDefault();
        resetErrors();

        const formData = new FormData(formEl);

        if (!fields.is_featured.checked) {
            formData.set('is_featured', '0');
        }

        try {
            const config = {
                headers: { 'Content-Type': 'multipart/form-data' },
            };

            let response;

            if (mode === 'edit') {
                formData.append('_method', 'PUT');
                response = await axios.post(apiEndpoint, formData, config);
            } else {
                response = await axios.post(apiEndpoint, formData, config);
            }

            const product = response.data.data;
            window.location.href = KemsFlower.adminEditUrl(product.id);
        } catch (error) {
            if (error.response?.status === 422) {
                setErrors(error.response.data.errors ?? {});
                return;
            }

            window.alert('Không thể lưu sản phẩm qua API.');
        }
    });

    bootstrapForm();
})();
