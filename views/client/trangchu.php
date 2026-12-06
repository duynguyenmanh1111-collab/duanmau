<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?> | MạnhDuy Fashion</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #222;
            background: #f6f7f8;
            font: 16px Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1100px, calc(100% - 32px));
            margin: 0 auto;
        }

        header {
            padding: 18px 0;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            color: #176b48;
            font-size: 21px;
            font-weight: 700;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 22px;
            color: #555;
            font-size: 14px;
        }

        .account-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .account-actions form {
            margin: 0;
        }

        .account-button {
            padding: 8px 12px;
            border: 1px solid #176b48;
            border-radius: 5px;
            color: #176b48;
            background: #fff;
            cursor: pointer;
            font-size: 14px;
        }

        .account-button.primary {
            color: #fff;
            background: #176b48;
        }

        .product-actions {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 12px;
        }

        .product-actions>a,
        .product-actions summary,
        .product-actions>button {
            flex: 1;
            text-align: center;
        }

        .product-actions>a {
            display: block;
            text-decoration: none;
        }

        .add-cart {
            flex: 1;
            min-width: 0;
        }

        .add-cart summary {
            display: block;
            list-style: none;
        }

        .add-cart summary::-webkit-details-marker {
            display: none;
        }

        .add-cart-form {
            margin-top: 8px;
            padding: 10px;
            border: 1px solid #e5e7eb;
            border-radius: 5px;
            background: #f8fafc;
        }

        .add-cart-form label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .add-cart-form input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .add-cart-form button {
            width: 100%;
            margin-top: 8px;
        }

        .account-button:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }

        main {
            padding: 42px 0 56px;
        }

        .intro {
            margin-bottom: 28px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 30px;
        }

        .intro p {
            margin: 0;
            color: #666;
        }

        .banner {
            position: relative;
            margin-bottom: 28px;
            overflow: hidden;
            border-radius: 8px;
        }

        .banner-slide[hidden] {
            display: none;
        }

        .banner img {
            display: block;
            width: 100%;
            height: 340px;
            object-fit: contain;
            background: #f3eee8;
        }

        .banner-button {
            position: absolute;
            top: 50%;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            color: #fff;
            background: rgba(0, 0, 0, 0.45);
            cursor: pointer;
            transform: translateY(-50%);
        }

        .banner-previous {
            left: 12px;
        }

        .banner-next {
            right: 12px;
        }

        .banner-dots {
            position: absolute;
            right: 0;
            bottom: 12px;
            left: 0;
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .banner-dot {
            width: 10px;
            height: 10px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: #aaa;
            cursor: pointer;
        }

        .banner-dot.active {
            background: #176b48;
        }

        .tools {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        button,
        input {
            font: inherit;
        }

        .filter {
            padding: 9px 13px;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #444;
            background: #fff;
            cursor: pointer;
        }

        .filter.active,
        .filter:hover {
            border-color: #176b48;
            color: #fff;
            background: #176b48;
        }

        .search {
            width: 230px;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .product {
            overflow: hidden;
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            background: #fff;
            transition: 0.3s;
        }

        .product:hover {
            border-color: #176b48;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-5px);
        }

        .product-image {
            height: 190px;
            background: #eef1ef;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.3s;
        }

        .product:hover .product-image img {
            transform: scale(1.05);
        }

        .no-image {
            display: grid;
            height: 100%;
            place-items: center;
            color: #888;
            font-size: 14px;
        }

        .product-info {
            padding: 15px;
        }

        .category {
            color: #176b48;
            font-size: 12px;
        }

        h2 {
            margin: 7px 0;
            font-size: 18px;
        }

        .description {
            min-height: 36px;
            margin: 0 0 13px;
            color: #666;
            font-size: 14px;
            line-height: 1.4;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding-top: 12px;
            border-top: 1px solid #eee;
        }

        .price {
            color: #176b48;
            font-weight: 700;
        }

        .stock {
            color: #666;
            font-size: 13px;
        }

        .empty {
            display: none;
            padding: 28px;
            color: #666;
            text-align: center;
        }

        .empty.visible {
            display: block;
        }

        footer {
            padding: 18px 0;
            color: #000000;
            background: #ffffff;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 760px) {
            .banner img {
                height: 220px;
            }

            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .tools {
                align-items: stretch;
                flex-direction: column;
            }

            .search {
                width: 100%;
            }
        }

        @media (max-width: 520px) {
            .header-inner {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            nav {
                gap: 16px;
            }

            main {
                padding-top: 30px;
            }

            h1 {
                font-size: 25px;
            }

            .products {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container header-inner">
            <a class="brand" href="#home">MạnhDuy Fashion</a>
            <nav aria-label="Điều hướng">
                <a href="#home">Trang chủ</a>
                <a href="#products">Sản phẩm</a>
                <?php if ((int) ($_SESSION['user']['role'] ?? 0) !== 1): ?>
                    <a href="index.php?act=cart">Giỏ hàng<?= $cartCount > 0 ? ' (' . $cartCount . ')' : '' ?></a>
                <?php endif; ?>
                <?php if ((int) ($_SESSION['user']['role'] ?? 0) === 1): ?>
                    <a href="index.php?act=admin">Quản trị</a>
                <?php endif; ?>
            </nav>
            <div class="account-actions">
                <?php if (isset($_SESSION['user'])): ?>
                    <span>Xin chào, <?= $escape($_SESSION['user']['name'] ?? 'bạn') ?></span>
                    <form method="post" action="index.php?act=logout">
                        <input type="hidden" name="csrf_token" value="<?= $escape(csrfToken()) ?>">
                        <button class="account-button" type="submit">Đăng xuất</button>
                    </form>
                <?php else: ?>
                    <a class="account-button" href="index.php?act=login">Đăng nhập</a>
                    <a class="account-button primary" href="index.php?act=register">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container" id="home">
        <section class="banner" aria-label="Banner cửa hàng">
            <div class="banner-slide">
                <img src="uploads/imgproduct/banner.webp" alt="Bộ sưu tập thời trang nữ">
            </div>
            <div class="banner-slide" hidden>
                <img src="uploads/imgproduct/banner2.webp" alt="Bộ sưu tập thời trang nam">
            </div>
            <button class="banner-button banner-previous" type="button" aria-label="Banner trước">‹</button>
            <button class="banner-button banner-next" type="button" aria-label="Banner tiếp theo">›</button>
            <div class="banner-dots">
                <button class="banner-dot active" type="button" aria-label="Hiện banner 1"></button>
                <button class="banner-dot" type="button" aria-label="Hiện banner 2"></button>
            </div>
        </section>

        <section class="intro">
            <h1>Bộ sưu tập quần áo</h1>
            <p>Chọn sản phẩm thời trang phù hợp với phong cách của bạn.</p>
        </section>

        <section id="products" aria-label="Sản phẩm">
            <div class="tools">
                <div class="filters" aria-label="Lọc theo danh mục">
                    <button class="filter active" type="button" data-category="all" aria-pressed="true">Tất cả</button>
                    <?php foreach ($categories as $category): ?>
                        <button class="filter" type="button" data-category="<?= $escape($category['id']) ?>"
                            aria-pressed="false"><?= $escape($category['name']) ?></button>
                    <?php endforeach; ?>
                </div>
                <input class="search" id="product-search" type="search" placeholder="Tìm tên sản phẩm..."
                    aria-label="Tìm sản phẩm">
            </div>

            <div class="products" id="product-list">
                <?php foreach ($products as $product): ?>
                    <?php
                    $imagePath = str_replace('\\', '/', trim((string) ($product['image'] ?? '')));
                    $hasLocalImage = $imagePath !== ''
                        && !str_contains($imagePath, '..')
                        && is_file(PATH_ROOT . ltrim($imagePath, '/'));
                    $imageUrl = $hasLocalImage
                        ? implode('/', array_map('rawurlencode', explode('/', ltrim($imagePath, '/'))))
                        : '';
                    $description = trim((string) ($product['description'] ?? ''));
                    ?>
                    <article class="product" data-category="<?= $escape($product['category_id']) ?>">
                        <div class="product-image">
                            <?php if ($hasLocalImage): ?>
                                <img src="<?= $escape($imageUrl) ?>" alt="<?= $escape($product['name']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="no-image">Chưa có hình ảnh</div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <span class="category"><?= $escape($product['category_name'] ?? 'Khác') ?></span>
                            <h2><a href="index.php?act=product&amp;id=<?= (int) $product['id'] ?>">
                                    <?= $escape($product['name']) ?>
                                </a></h2>
                            <p class="description">
                                <?= $escape($description !== '' ? $description : 'Liên hệ để biết thêm thông tin.') ?>
                            </p>
                            <div class="product-footer">
                                <span class="price"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</span>
                                <span class="stock">
                                    <?= (int) $product['quantity'] > 0 ? 'Còn hàng' : 'Tạm hết hàng' ?>
                                </span>
                            </div>
                            <div class="product-actions">
                                <a class="account-button"
                                    href="index.php?act=product&amp;id=<?= (int) $product['id'] ?>">Chi tiết</a>
                                <?php if ((int) ($_SESSION['user']['role'] ?? 0) !== 1 && (int) $product['quantity'] > 0): ?>
                                    <details class="add-cart">
                                        <summary class="account-button primary">Thêm vào giỏ hàng</summary>
                                        <form class="add-cart-form" method="post" action="index.php?act=cart-add">
                                            <input type="hidden" name="csrf_token" value="<?= $escape(csrfToken()) ?>">
                                            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                            <label for="quantity-<?= (int) $product['id'] ?>">Chọn số lượng</label>
                                            <input id="quantity-<?= (int) $product['id'] ?>" name="quantity" type="number"
                                                min="1" max="<?= (int) $product['quantity'] ?>" value="1" required>
                                            <button class="account-button primary" type="submit">Xác nhận</button>
                                        </form>
                                    </details>
                                <?php elseif ((int) ($_SESSION['user']['role'] ?? 0) !== 1): ?>
                                    <button class="account-button" type="button" disabled>Hết hàng</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="empty<?= $products === [] ? ' visible' : '' ?>" id="empty-state">
                Không tìm thấy sản phẩm phù hợp.
            </p>
        </section>
    </main>

    <footer>
        <div class="container">© <?= date('Y') ?> MạnhDuy Fashion</div>
        <div class="container">Địa chỉ: Đường Mỹ Đình, phường Từ Liêm, TP Hà Nội</div>
        <div class="container">Hotline: 0367104330</div>
    </footer>

    <script>
        const bannerSlides = [...document.querySelectorAll('.banner-slide')];
        const bannerDots = [...document.querySelectorAll('.banner-dot')];
        let currentBanner = 0;

        function showBanner(index) {
            currentBanner = (index + bannerSlides.length) % bannerSlides.length;
            bannerSlides.forEach((slide, i) => {
                slide.hidden = i !== currentBanner;
                bannerDots[i].classList.toggle('active', i === currentBanner);
            });
        }

        document.querySelector('.banner-previous').addEventListener('click', () => {
            showBanner(currentBanner - 1);
        });
        document.querySelector('.banner-next').addEventListener('click', () => {
            showBanner(currentBanner + 1);
        });
        bannerDots.forEach((dot, i) => {
            dot.addEventListener('click', () => showBanner(i));
        });
        setInterval(() => showBanner(currentBanner + 1), 5000);

        const cards = [...document.querySelectorAll('.product')];
        const buttons = [...document.querySelectorAll('.filter')];
        const search = document.getElementById('product-search');
        const emptyState = document.getElementById('empty-state');
        let selectedCategory = 'all';

        function updateProducts() {
            const query = search.value.trim().toLocaleLowerCase('vi');
            let visibleCount = 0;

            cards.forEach((card) => {
                const matchesCategory = selectedCategory === 'all' || card.dataset.category === selectedCategory;
                const matchesSearch = card.textContent.toLocaleLowerCase('vi').includes(query);
                card.hidden = !matchesCategory || !matchesSearch;
                if (!card.hidden) visibleCount++;
            });

            emptyState.classList.toggle('visible', visibleCount === 0);
        }

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                selectedCategory = button.dataset.category;
                buttons.forEach((item) => {
                    const active = item === button;
                    item.classList.toggle('active', active);
                    item.setAttribute('aria-pressed', String(active));
                });
                updateProducts();
            });
        });
        search.addEventListener('input', updateProducts);
    </script>
</body>

</html>