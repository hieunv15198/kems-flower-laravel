(function () {
    const adminProductsState = document.getElementById('admin-products-state');
    const adminProductsTable = document.getElementById('admin-products-table');
    const adminProductsTbody = document.getElementById('admin-products-tbody');
    const adminProductsPagination = document.getElementById('admin-products-pagination');

    function renderProductRow(product) {
        return `
            <tr>
                <td>#${product.id}</td>
                <td>
                    <strong>${KemsFlower.escapeHtml(product.name)}</strong>
                    <div class="admin-table__sub">${KemsFlower.escapeHtml(product.slug)}</div>
                </td>
                <td>${KemsFlower.escapeHtml(product.category?.name ?? 'N/A')}</td>
                <td>${KemsFlower.escapeHtml(product.sku)}</td>
                <td>${KemsFlower.formatPrice(product.price)}</td>
                <td>${KemsFlower.escapeHtml(product.status)}</td>
                <td>${product.stock}</td>
                <td>
                    <div class="admin-actions">
                        <a class="button button--ghost" href="${KemsFlower.adminEditUrl(product.id)}">Sửa</a>
                        <button class="button admin-button--danger" type="button" data-delete-id="${product.id}">Xóa</button>
                    </div>
                </td>
            </tr>
        `;
    }

    function renderPagination(meta) {
        return `
            <div class="catalog-pagination">
                <button class="pagination-button" type="button" data-page="${meta.current_page - 1}" ${meta.current_page <= 1 ? 'disabled' : ''}>← Trang trước</button>
                <span class="pagination-status">Trang ${meta.current_page} / ${meta.last_page}</span>
                <button class="pagination-button" type="button" data-page="${meta.current_page + 1}" ${meta.current_page >= meta.last_page ? 'disabled' : ''}>Trang sau →</button>
            </div>
        `;
    }

    async function loadProducts(page = 1) {
        try {
            adminProductsState.hidden = false;
            adminProductsTable.hidden = true;
            adminProductsPagination.hidden = true;

            const response = await axios.get('/api/admin/products', {
                params: { page },
            });

            const { data, meta } = response.data;

            if (data.length === 0) {
                adminProductsState.textContent = 'Chưa có sản phẩm nào. Hãy tạo sản phẩm đầu tiên.';
                return;
            }

            adminProductsTbody.innerHTML = data.map(renderProductRow).join('');
            adminProductsPagination.innerHTML = renderPagination(meta);

            adminProductsState.hidden = true;
            adminProductsTable.hidden = false;
            adminProductsPagination.hidden = false;
        } catch (error) {
            adminProductsState.textContent = 'Không thể tải danh sách sản phẩm từ API.';
        }
    }

    adminProductsTbody.addEventListener('click', async (event) => {
        const deleteButton = event.target.closest('[data-delete-id]');

        if (!deleteButton) {
            return;
        }

        if (!window.confirm('Xóa sản phẩm này?')) {
            return;
        }

        try {
            await axios.delete(`/api/admin/products/${deleteButton.dataset.deleteId}`);
            loadProducts();
        } catch (error) {
            window.alert('Không thể xóa sản phẩm.');
        }
    });

    adminProductsPagination.addEventListener('click', (event) => {
        const button = event.target.closest('[data-page]');

        if (!button || button.hasAttribute('disabled')) {
            return;
        }

        loadProducts(Number(button.dataset.page));
    });

    loadProducts();
})();
