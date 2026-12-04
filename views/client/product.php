<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$imagePath = str_replace('\\', '/', trim((string) ($product['image'] ?? '')));
$hasImage = $imagePath !== '' && !str_contains($imagePath, '..')
    && is_file(PATH_ROOT . ltrim($imagePath, '/'));
$imageUrl = $hasImage
    ? implode('/', array_map('rawurlencode', explode('/', ltrim($imagePath, '/'))))
    : '';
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
            color: #176b48;
            text-decoration: none;
        }

        .container {
            width: min(1000px, calc(100% - 32px));
            margin: 0 auto;
        }

        header {
            padding: 18px 0;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }

        .header-inner,
        nav,
        .account-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .header-inner {
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
        }

        main {
            padding: 32px 0 52px;
        }

        .product,
        .panel {
            padding: 22px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #fff;
        }

        .product {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 28px;
        }

        .product-image {
            min-height: 320px;
            background: #eef1ef;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            max-height: 520px;
            object-fit: contain;
        }

        h1 {
            margin: 8px 0 12px;
        }

        .category {
            color: #176b48;
        }

        .price {
            color: #176b48;
            font-size: 24px;
            font-weight: 700;
        }

        .stock,
        .muted {
            color: #666;
        }

        .button {
            display: inline-block;
            padding: 10px 14px;
            border: 0;
            border-radius: 5px;
            color: #fff;
            background: #176b48;
            cursor: pointer;
            font: inherit;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font: inherit;
        }

        input[type="number"] {
            max-width: 100px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .panel {
            margin-top: 20px;
        }

        .comment {
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .comment:last-child {
            border-bottom: 0;
        }

        .comment-meta {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .message {
            padding: 12px;
            border-radius: 5px;
            color: #176b48;
            background: #e8f5ed;
        }

        @media (max-width: 650px) {
            .product {
                grid-template-columns: 1fr;
            }

            .product-image {
                min-height: 220px;
            }

            nav {
                flex-wrap: wrap;
                gap: 12px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container header-inner">
            <a class="brand" href="index.php?act=%2F">MạnhDuy Fashion</a>
            <nav aria-label="Điều hướng">
                <a href="index.php?act=%2F">Trang chủ</a>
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
                <?php else: ?>
                    <a href="index.php?act=login">Đăng nhập</a>
                    <a href="index.php?act=register">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container">
        <p><a href="index.php?act=%2F">← Quay lại danh sách sản phẩm</a></p>
        <?php if ($message !== ''): ?>
            <p class="message" role="status"><?= $escape($message) ?></p>
        <?php endif; ?>
        <article class="product">
            <div class="product-image">
                <?php if ($hasImage): ?>
                    <img src="<?= $escape($imageUrl) ?>" alt="<?= $escape($product['name']) ?>">
                <?php else: ?>
                    <p class="muted">Sản phẩm chưa có hình ảnh.</p>
                <?php endif; ?>
            </div>
            <div>
                <span class="category"><?= $escape($product['category_name'] ?? 'Khác') ?></span>
                <h1><?= $escape($product['name']) ?></h1>
                <p class="price"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</p>
                <p class="stock">
                    <?= (int) $product['quantity'] > 0
                        ? 'Còn ' . (int) $product['quantity'] . ' sản phẩm'
                        : 'Tạm hết hàng' ?>
                </p>
                <p><?= nl2br($escape(trim((string) ($product['description'] ?? '')) ?: 'Chưa có mô tả.')) ?></p>
            </div>
        </article>

        <section class="panel" id="comments">
            <h2>Bình luận sản phẩm</h2>
            <?php if (isset($_SESSION['user']['id'])): ?>
                <form method="post" action="index.php?act=comment">
                    <input type="hidden" name="csrf_token" value="<?= $escape(csrfToken()) ?>">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <label for="comment-content">Viết bình luận (tối đa 1.000 ký tự)</label>
                    <p><textarea id="comment-content" name="content" maxlength="1000" required></textarea></p>
                    <button class="button" type="submit">Gửi bình luận</button>
                </form>
            <?php else: ?>
                <p><a href="index.php?act=login">Đăng nhập</a> để viết bình luận.</p>
            <?php endif; ?>

            <?php if ($comments === []): ?>
                <p class="muted">Chưa có bình luận nào.</p>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <article class="comment">
                        <div class="comment-meta">
                            <strong><?= $escape($comment['user_name']) ?></strong>
                            <time class="muted" datetime="<?= $escape($comment['created_at']) ?>">
                                <?= $escape(date('d/m/Y H:i', strtotime($comment['created_at']))) ?>
                            </time>
                        </div>
                        <p><?= nl2br($escape($comment['content'])) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>