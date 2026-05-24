(function () {
    function formatPrice(value) {
        return new Intl.NumberFormat('vi-VN').format(Number(value ?? 0)) + ' VND';
    }

    function getQueryParam(name) {
        const url = new URL(window.location.href);

        return url.searchParams.get(name);
    }

    function productUrl(slug) {
        return `/storefront/product/?slug=${encodeURIComponent(slug)}`;
    }

    function adminEditUrl(id) {
        return `/admin/products/edit/?id=${encodeURIComponent(id)}`;
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    window.KemsFlower = {
        adminEditUrl,
        escapeHtml,
        formatPrice,
        getQueryParam,
        productUrl,
    };
})();
