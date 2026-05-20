@extends('layouts.app')

@section('title', "Kem's Flower | Cửa hàng hoa online")

@section('content')
    <section class="sf-hero">
        <div class="sf-hero__content fade-in-up">
            <span class="eyebrow">Boutique floral storefront</span>
            <h1 class="sf-hero__title">Tặng hoa theo cách khiến món quà trở nên đáng nhớ hơn.</h1>
            <p class="sf-hero__copy">
                Kem's Flower là storefront bán hoa được dựng theo phong cách thương hiệu hiện đại:
                headline mạnh, section có nhịp rõ, trust points rõ ràng, và một luồng dẫn dắt giúp
                khách hàng đi từ cảm xúc đến hành động mua hàng.
            </p>

            <div class="sf-hero__actions">
                <a class="button button--primary" href="{{ route('products.index') }}">Khám phá bộ sưu tập</a>
                <a class="button button--ghost" href="#sf-proof">Xem vì sao layout này thuyết phục</a>
            </div>

            <div class="sf-hero__stats">
                <div class="sf-stat">
                    <strong id="home-stat-total">--</strong>
                    <span>Sản phẩm public</span>
                </div>
                <div class="sf-stat">
                    <strong>Premium</strong>
                    <span>Visual boutique sang trọng</span>
                </div>
                <div class="sf-stat">
                    <strong>API-first</strong>
                    <span>Sẵn sàng nâng cấp frontend</span>
                </div>
            </div>
        </div>

        <aside class="sf-hero__visual fade-in-up delay-1">
            <div class="sf-bouquet-stage">
                <div class="sf-bouquet-stage__card sf-bouquet-stage__card--top">
                    <span>Best seller</span>
                    <strong>Bó hoa signature</strong>
                    <p>Tông kem, hồng trầm và champagne cho các dịp cần sự tinh tế.</p>
                </div>

                <div class="sf-bouquet-stage__card sf-bouquet-stage__card--bottom">
                    <span>Florist curated</span>
                </div>

                <div class="sf-bouquet-stage__visual"></div>
            </div>
        </aside>
    </section>

    <section class="sf-marquee fade-in-up delay-2">
        <div>same-day preparation</div>
        <div>curated gifting</div>
        <div>editorial floral styling</div>
        <div>api-powered catalog</div>
        <div>ready for checkout flow</div>
    </section>

    <section id="sf-proof" class="sf-proof">
        <article class="sf-proof__story fade-in-up">
            <span class="eyebrow">Storefront strategy</span>
            <h2 class="section-title">Trang chủ không chỉ để đẹp, mà để dẫn người dùng đi đúng nhịp.</h2>
            <p class="section-copy">
                Một homepage tốt kiểu Shopify không nói quá nhiều một lúc. Nó mở đầu bằng cảm xúc,
                xây niềm tin bằng các promise rõ ràng, rồi đưa khách sang collection và sản phẩm một cách tự nhiên.
            </p>
        </article>

        <article class="sf-proof__grid fade-in-up delay-1">
            <div class="sf-proof-card">
                <strong>Hero mạnh</strong>
                <span>Headline lớn, spacing rộng và CTA rõ để tạo first impression.</span>
            </div>
            <div class="sf-proof-card">
                <strong>Trust rõ</strong>
                <span>Section cam kết và occasion collections giúp storefront có logic bán hàng.</span>
            </div>
            <div class="sf-proof-card">
                <strong>Flow tốt</strong>
                <span>Homepage dẫn sang catalog thay vì cố bán mọi thứ trên một màn hình.</span>
            </div>
            <div class="sf-proof-card">
                <strong>Scale tốt</strong>
                <span>Dễ gắn thêm reviews, testimonials, combo gifts, cart và checkout.</span>
            </div>
        </article>
    </section>

    <section class="sf-collections">
        <div class="section-heading">
            <span class="eyebrow">Occasion collections</span>
            <h2 class="section-title">Bắt đầu từ dịp mua hàng, không chỉ từ danh sách sản phẩm</h2>
            <p class="section-copy">Khách mua hoa thường nghĩ theo dịp. Trang chủ nên phản ánh đúng hành vi đó.</p>
        </div>

        <div class="sf-collection-grid">
            <article class="sf-collection-card fade-in-up">
                <div class="sf-collection-card__visual sf-collection-card__visual--birthday"></div>
                <h3>Hoa sinh nhật</h3>
                <p>Trẻ trung, rực rỡ, dễ tạo cảm giác vui và cá nhân.</p>
            </article>
            <article class="sf-collection-card fade-in-up delay-1">
                <div class="sf-collection-card__visual sf-collection-card__visual--opening"></div>
                <h3>Hoa khai trương</h3>
                <p>Sáng, sang và có cảm giác chúc mừng đủ nổi bật.</p>
            </article>
            <article class="sf-collection-card fade-in-up delay-2">
                <div class="sf-collection-card__visual sf-collection-card__visual--wedding"></div>
                <h3>Hoa cưới</h3>
                <p>Mềm, tinh tế và giàu chất editorial cho những dịp giàu cảm xúc.</p>
            </article>
        </div>
    </section>

    <section class="sf-split">
        <div class="panel-card fade-in-up">
            <div class="section-heading section-heading--compact">
                <span class="eyebrow">Best sellers</span>
                <h2 class="section-title">Những thiết kế nên được đẩy lên spotlight</h2>
                <p id="home-featured-meta" class="section-copy">Đang tải sản phẩm nổi bật...</p>
            </div>

            <div id="home-featured-state" class="data-state">Đang lấy dữ liệu từ API...</div>
            <div id="home-featured-list" class="feature-stack" hidden></div>
        </div>

        <div class="panel-card fade-in-up delay-1">
            <div class="section-heading section-heading--compact">
                <span class="eyebrow">Service promise</span>
                <h2 class="section-title">Điều khiến một cửa hàng hoa online trông đáng tin hơn</h2>
            </div>

            <div class="sf-service-list">
                <div class="sf-service-item">
                    <strong>Thiết kế có gu</strong>
                    <span>Visual và tone màu thống nhất giúp cửa hàng trông như một thương hiệu thật, không phải demo project.</span>
                </div>
                <div class="sf-service-item">
                    <strong>Thông điệp rõ</strong>
                    <span>Khách hiểu nhanh bạn bán gì, cho ai, và vì sao nên chọn bạn thay vì một shop generic.</span>
                </div>
                <div class="sf-service-item">
                    <strong>Kiến trúc sạch</strong>
                    <span>Backend vẫn giữ lợi thế API-first, không bị khóa cứng vào Blade nếu sau này đổi frontend.</span>
                </div>
            </div>
        </div>
    </section>

    <section class="sf-testimonial fade-in-up delay-2">
        <p>
            “Một storefront đẹp không cần làm quá nhiều thứ. Nó chỉ cần khiến người xem tin rằng sản phẩm
            được tuyển chọn kỹ, thương hiệu có gu, và quy trình mua hàng sẽ mượt.”
        </p>
    </section>

    <section class="sf-cta fade-in-up delay-3">
        <div>
            <span class="eyebrow">Ready to browse</span>
            <h2 class="section-title">Đi tiếp sang catalog để xem storefront bán hàng thật</h2>
            <p class="section-copy">Homepage lo phần cảm xúc và trust. Catalog lo phần chọn sản phẩm và chuẩn bị cho checkout.</p>
        </div>
        <a class="button button--primary" href="{{ route('products.index') }}">Mở catalog</a>
    </section>
@endsection

@push('scripts')
    <script>
        const homeFeaturedState = document.getElementById('home-featured-state');
        const homeFeaturedList = document.getElementById('home-featured-list');
        const homeFeaturedMeta = document.getElementById('home-featured-meta');
        const homeStatTotal = document.getElementById('home-stat-total');

        const formatPrice = (value) => new Intl.NumberFormat('vi-VN').format(value) + ' VND';

        const renderFeaturedCard = (product, index) => `
            <article class="featured-card fade-in-up delay-${Math.min(index + 1, 4)}">
                <div class="featured-card__visual"></div>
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

        async function loadHomeData() {
            try {
                const [featuredResponse, catalogResponse] = await Promise.all([
                    axios.get('/api/products/featured'),
                    axios.get('/api/products')
                ]);

                const featuredProducts = featuredResponse.data.data;
                const catalogMeta = catalogResponse.data.meta;

                homeStatTotal.textContent = catalogMeta.total;
                homeFeaturedMeta.textContent = `Hiện storefront có ${catalogMeta.total} sản phẩm public và ${featuredProducts.length} thiết kế đang được đẩy lên khu vực spotlight.`;

                if (featuredProducts.length === 0) {
                    homeFeaturedState.textContent = 'Chưa có sản phẩm nổi bật.';
                    return;
                }

                homeFeaturedList.innerHTML = featuredProducts.map((product, index) => renderFeaturedCard(product, index)).join('');
                homeFeaturedState.hidden = true;
                homeFeaturedList.hidden = false;
            } catch (error) {
                homeFeaturedState.textContent = 'Không thể tải dữ liệu homepage từ API.';
            }
        }

        loadHomeData();
    </script>
@endpush
