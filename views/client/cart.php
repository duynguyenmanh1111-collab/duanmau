<?php
function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapeHtml($title) ?> | MạnhDuy Fashion</title>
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
        nav {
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

        .panel {
            overflow-x: auto;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            white-space: nowrap;
        }

        input[type="number"] {
            width: 84px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .button {
            padding: 8px 11px;
            border: 0;
            border-radius: 5px;
            color: #fff;
            background: #176b48;
            cursor: pointer;
            font: inherit;
        }

        .button.danger {
            background: #b42318;
        }

        .inline-form {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
        }

        .message {
            padding: 12px;
            border-radius: 5px;
            color: #176b48;
            background: #e8f5ed;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: 700;
        }

        .muted {
            color: #666;
        }

        @media (max-width: 650px) {
            nav {
                gap: 12px;
            }

            th,
            td {
                padding: 9px 6px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container header-inner">
            <a class="brand" href="index.php?act=%2F">MạnhDuy Fashion</a>
            <nav aria-label="Điều hướng">
                <a href="index.php?act=%2F">Tiếp tục mua sắm</a>
                <a href="index.php?act=cart">Giỏ hàng (<?= $cartCount ?>)</a>
                <?php if ((int) ($_SESSION['user']['role'] ?? 0) === 1): ?>
                    <a href="index.php?act=admin">Quản trị</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <h1>Giỏ hàng của bạn</h1>
        <p class="muted">Giỏ hàng được lưu theo tài khoản. Chức năng thanh toán chưa được tích hợp.</p>
        <?php if ($message !== ''): ?>
            <p class="message" role="status"><?= escapeHtml($message) ?></p>
        <?php endif; ?>
        <section class="panel">
            <?php if ($items === []): ?>
                <p>Giỏ hàng đang trống. <a href="index.php?act=%2F">Xem sản phẩm</a></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <a href="index.php?act=product&amp;id=<?= (int) $item['product_id'] ?>">
                                        <?= escapeHtml($item['name']) ?>
                                    </a>
                                    <div class="muted">Còn <?= (int) $item['stock'] ?> sản phẩm</div>
                                </td>
                                <td><?= number_format((float) $item['price'], 0, ',', '.') ?> ₫</td>
                                <td>
                                    <form class="inline-form" method="post" action="index.php?act=cart-update">
                                        <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                        <input type="number" name="quantity" min="1" max="<?= (int) $item['stock'] ?>"
                                            value="<?= (int) $item['cart_quantity'] ?>" required>
                                        <button class="button" type="submit">Cập nhật</button>
                                    </form>
                                </td>
                                <td><?= number_format((float) $item['price'] * (int) $item['cart_quantity'], 0, ',', '.') ?> ₫
                                </td>
                                <td>
                                    <form method="post" action="index.php?act=cart-remove">
                                        <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                        <button class="button danger" type="submit">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="total">Tổng cộng: <?= number_format($total, 0, ',', '.') ?> ₫</p>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>