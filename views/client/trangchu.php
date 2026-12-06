<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?> | MạnhDuy Fashion</title>
    <link rel="stylesheet" href="views/client/trangchu.css">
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