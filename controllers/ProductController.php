<?php
// có class chứa các function thực thi xử lý logic 
class ProductController
{
    public $modelProduct;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
    }

    public function Home()
    {
        $title = 'Thời trang đẹp, giá tốt';
        $products = $this->modelProduct->getAllProduct();
        $categories = $this->modelProduct->getAllCategories();
        $userId = $this->currentUserId();
        $cartCount = $userId === null ? 0 : $this->modelProduct->getCartCount($userId);
        require_once __DIR__ . '/../views/client/trangchu.php';
    }

    public function detail(): void
    {
        $productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($productId === false || $productId === null || $productId < 1) {
            http_response_code(400);
            echo 'Mã sản phẩm không hợp lệ.';
            return;
        }

        $product = $this->modelProduct->findProductDetails($productId);
        if ($product === false) {
            http_response_code(404);
            echo 'Không tìm thấy sản phẩm.';
            return;
        }

        $title = $product['name'];
        $comments = $this->modelProduct->getProductComments($productId);
        $message = (string) ($_SESSION['store_message'] ?? '');
        unset($_SESSION['store_message']);
        $userId = $this->currentUserId();
        $cartCount = $userId === null ? 0 : $this->modelProduct->getCartCount($userId);
        require __DIR__ . '/../views/client/product.php';
    }

    public function addToCart(): void
    {
        if (!isset($_SESSION['user']['id'])) {
            $_SESSION['store_message'] = 'Vui lòng đăng nhập để sử dụng giỏ hàng.';
            header('Location: index.php?act=login');
            exit;
        }
        if (!$this->checkCartPost()) {
            return;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        if ($productId < 1 || $quantity < 1) {
            http_response_code(400);
            echo 'Thông tin sản phẩm hoặc số lượng không hợp lệ.';
            return;
        }

        if (!$this->modelProduct->addCartItem((int) $this->currentUserId(), $productId, $quantity)) {
            $_SESSION['store_message'] = 'Sản phẩm không còn đủ hàng hoặc đã bị xóa.';
            header('Location: index.php?act=product&id=' . $productId);
            exit;
        }

        $_SESSION['store_message'] = 'Đã thêm sản phẩm vào giỏ hàng.';
        header('Location: index.php?act=cart');
        exit;
    }

    public function cart(): void
    {
        if (!isset($_SESSION['user']['id'])) {
            $_SESSION['store_message'] = 'Vui lòng đăng nhập để sử dụng giỏ hàng.';
            header('Location: index.php?act=login');
            exit;
        }

        $userId = (int) $_SESSION['user']['id'];
        $items = $this->modelProduct->getCartItems($userId);
        $cartCount = $this->modelProduct->getCartCount($userId);
        $total = 0;
        foreach ($items as $item) {
            $total += (float) $item['price'] * (int) $item['cart_quantity'];
        }
        $title = 'Giỏ hàng';
        $message = (string) ($_SESSION['store_message'] ?? '');
        unset($_SESSION['store_message']);
        require __DIR__ . '/../views/client/cart.php';
    }

    public function updateCart(): void
    {
        if (!isset($_SESSION['user']['id'])) {
            $_SESSION['store_message'] = 'Vui lòng đăng nhập để sử dụng giỏ hàng.';
            header('Location: index.php?act=login');
            exit;
        }
        if (!$this->checkCartPost()) {
            return;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        if ($productId < 1 || $quantity < 1) {
            http_response_code(400);
            echo 'Thông tin sản phẩm hoặc số lượng không hợp lệ.';
            return;
        }

        $updated = $this->modelProduct->updateCartItem((int) $this->currentUserId(), $productId, $quantity);
        $_SESSION['store_message'] = $updated
            ? 'Đã cập nhật giỏ hàng.'
            : 'Số lượng vượt quá hàng tồn kho hoặc sản phẩm không còn trong giỏ.';
        header('Location: index.php?act=cart');
        exit;
    }

    public function removeFromCart(): void
    {
        if (!isset($_SESSION['user']['id'])) {
            $_SESSION['store_message'] = 'Vui lòng đăng nhập để sử dụng giỏ hàng.';
            header('Location: index.php?act=login');
            exit;
        }
        if (!$this->checkCartPost()) {
            return;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        if ($productId < 1) {
            http_response_code(400);
            echo 'Mã sản phẩm không hợp lệ.';
            return;
        }

        $this->modelProduct->removeCartItem((int) $this->currentUserId(), $productId);
        $_SESSION['store_message'] = 'Đã xóa sản phẩm khỏi giỏ hàng.';
        header('Location: index.php?act=cart');
        exit;
    }

    public function comment(): void
    {
        if (!$this->requireSignedIn()) {
            return;
        }
        if (!$this->requirePostAndCsrf()) {
            return;
        }

        $productId = $this->postInt('product_id');
        $content = trim($this->postValue('content'));
        if ($productId === false || $productId < 1) {
            http_response_code(400);
            echo 'Mã sản phẩm không hợp lệ.';
            return;
        }

        if ($content === '' || strlen($content) > 4000 || preg_match('//u', $content) !== 1) {
            $_SESSION['store_message'] = 'Bình luận không được để trống và tối đa 1.000 ký tự.';
        } elseif ($this->modelProduct->findProductDetails($productId) === false) {
            http_response_code(404);
            echo 'Không tìm thấy sản phẩm.';
            return;
        } else {
            $this->modelProduct->createProductComment($productId, (int) $this->currentUserId(), $content);
            $_SESSION['store_message'] = 'Đã gửi bình luận.';
        }

        header('Location: index.php?act=product&id=' . $productId . '#comments');
        exit;
    }

    private function currentUserId(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
    }

    private function requireSignedIn(): bool
    {
        if ($this->currentUserId() === null) {
            $_SESSION['store_message'] = 'Vui lòng đăng nhập để sử dụng giỏ hàng và bình luận.';
            header('Location: index.php?act=login');
            return false;
        }

        return true;
    }

    private function requirePostAndCsrf(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            echo 'Phương thức không được hỗ trợ.';
            return false;
        }

        if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            echo 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.';
            return false;
        }

        return true;
    }

    private function checkCartPost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Phương thức không được hỗ trợ.';
            return false;
        }
        if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            echo 'Phiên làm việc không hợp lệ.';
            return false;
        }
        return true;
    }

    private function postInt(string $key): int|false
    {
        $value = $_POST[$key] ?? null;

        return is_string($value) ? filter_var($value, FILTER_VALIDATE_INT) : false;
    }

    private function postValue(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? $value : '';
    }
}
