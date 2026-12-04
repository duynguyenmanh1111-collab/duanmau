<?php
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class ProductModel
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết truy vấn danh sách sản phẩm 
    public function getAllProduct()
    {
        $sql = 'SELECT p.id, p.name, p.price, p.quantity, p.category_id, p.image, p.description, c.name AS category_name
                FROM products AS p
                LEFT JOIN categories AS c ON c.id = p.category_id
                ORDER BY p.id DESC';

        return $this->conn->query($sql)->fetchAll();
    }

    public function findProductDetails(int $id): array|false
    {
        $statement = $this->conn->prepare(
            'SELECT p.id, p.name, p.price, p.quantity, p.category_id, p.image, p.description,
                    c.name AS category_name
            FROM products AS p
            LEFT JOIN categories AS c ON c.id = p.category_id
            WHERE p.id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch();
    }

    public function getProductComments(int $productId): array
    {
        $statement = $this->conn->prepare(
            'SELECT c.id, c.content, c.created_at, u.name AS user_name
            FROM product_comments AS c
            INNER JOIN users AS u ON u.id = c.user_id
            WHERE c.product_id = :product_id
            ORDER BY c.id DESC'
        );
        $statement->execute(['product_id' => $productId]);

        return $statement->fetchAll();
    }

    public function createProductComment(int $productId, int $userId, string $content): void
    {
        $statement = $this->conn->prepare(
            'INSERT INTO product_comments (product_id, user_id, content)
            VALUES (:product_id, :user_id, :content)'
        );
        $statement->execute([
            'product_id' => $productId,
            'user_id' => $userId,
            'content' => $content,
        ]);
    }

    public function getCartItems(int $userId): array
    {
        $statement = $this->conn->prepare(
            'SELECT ci.product_id, ci.quantity AS cart_quantity, p.name, p.price, p.quantity AS stock,
                    p.image, c.name AS category_name
            FROM cart_items AS ci
            INNER JOIN products AS p ON p.id = ci.product_id
            LEFT JOIN categories AS c ON c.id = p.category_id
            WHERE ci.user_id = :user_id
            ORDER BY ci.product_id DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function getCartCount(int $userId): int
    {
        $statement = $this->conn->prepare(
            'SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);

        return (int) $statement->fetchColumn();
    }

    public function addCartItem(int $userId, int $productId, int $quantity): bool
    {
        $this->conn->beginTransaction();
        try {
            $productStatement = $this->conn->prepare(
                'SELECT quantity FROM products WHERE id = :id FOR UPDATE'
            );
            $productStatement->execute(['id' => $productId]);
            $stock = $productStatement->fetchColumn();
            if ($stock === false || $quantity < 1) {
                $this->conn->rollBack();
                return false;
            }

            $cartStatement = $this->conn->prepare(
                'SELECT quantity FROM cart_items WHERE user_id = :user_id AND product_id = :product_id'
            );
            $cartStatement->execute(['user_id' => $userId, 'product_id' => $productId]);
            $currentQuantity = (int) ($cartStatement->fetchColumn() ?: 0);
            $newQuantity = $currentQuantity + $quantity;
            if ($newQuantity > (int) $stock) {
                $this->conn->rollBack();
                return false;
            }

            $saveStatement = $this->conn->prepare(
                'INSERT INTO cart_items (user_id, product_id, quantity)
                VALUES (:user_id, :product_id, :quantity)
                ON DUPLICATE KEY UPDATE quantity = VALUES(quantity)'
            );
            $saveStatement->execute([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $newQuantity,
            ]);
            $this->conn->commit();

            return true;
        } catch (Throwable $exception) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $exception;
        }
    }

    public function updateCartItem(int $userId, int $productId, int $quantity): bool
    {
        if ($quantity < 1) {
            return false;
        }

        $statement = $this->conn->prepare(
            'SELECT p.quantity AS stock
            FROM cart_items AS ci
            INNER JOIN products AS p ON p.id = ci.product_id
            WHERE ci.user_id = :user_id AND ci.product_id = :product_id
            FOR UPDATE'
        );
        $statement->execute(['user_id' => $userId, 'product_id' => $productId]);
        $stock = $statement->fetchColumn();
        if ($stock === false || $quantity > (int) $stock) {
            return false;
        }

        $updateStatement = $this->conn->prepare(
            'UPDATE cart_items SET quantity = :quantity
            WHERE user_id = :user_id AND product_id = :product_id'
        );
        $updateStatement->execute([
            'quantity' => $quantity,
            'user_id' => $userId,
            'product_id' => $productId,
        ]);

        return true;
    }

    public function removeCartItem(int $userId, int $productId): void
    {
        $statement = $this->conn->prepare(
            'DELETE FROM cart_items WHERE user_id = :user_id AND product_id = :product_id'
        );
        $statement->execute(['user_id' => $userId, 'product_id' => $productId]);
    }

    public function getAllCategories()
    {
        $sql = 'SELECT id, name FROM categories ORDER BY name';

        return $this->conn->query($sql)->fetchAll();
    }

    public function categoryExists(string $name): bool
    {
        $statement = $this->conn->prepare(
            'SELECT 1 FROM categories WHERE name = :name LIMIT 1'
        );
        $statement->execute(['name' => $name]);

        return $statement->fetchColumn() !== false;
    }

    public function categoryExistsExcept(string $name, int $excludeId): bool
    {
        $statement = $this->conn->prepare(
            'SELECT 1 FROM categories WHERE name = :name AND id != :id LIMIT 1'
        );
        $statement->execute(['name' => $name, 'id' => $excludeId]);

        return $statement->fetchColumn() !== false;
    }

    public function findCategory(int $id): array|false
    {
        $statement = $this->conn->prepare(
            'SELECT id, name FROM categories WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch();
    }

    public function updateCategory(int $id, string $name): void
    {
        $statement = $this->conn->prepare(
            'UPDATE categories SET name = :name WHERE id = :id'
        );
        $statement->execute(['id' => $id, 'name' => $name]);
    }

    public function countCategoryProducts(int $id): int
    {
        $statement = $this->conn->prepare(
            'SELECT COUNT(*) FROM products WHERE category_id = :id'
        );
        $statement->execute(['id' => $id]);

        return (int) $statement->fetchColumn();
    }

    public function deleteCategory(int $id): void
    {
        $statement = $this->conn->prepare('DELETE FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    public function createCategory(string $name): void
    {
        $statement = $this->conn->prepare(
            'INSERT INTO categories (name) VALUES (:name)'
        );
        $statement->execute(['name' => $name]);
    }

    public function updateProduct(
        int $id,
        string $name,
        float $price,
        int $quantity,
        int $categoryId,
        string $image,
        string $description
    ): void {
        $statement = $this->conn->prepare(
            'UPDATE products
            SET name = :name, price = :price, quantity = :quantity,
                category_id = :category_id, image = :image, description = :description
            WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
            'category_id' => $categoryId,
            'image' => $image,
            'description' => $description,
        ]);
    }

    public function deleteProduct(int $id): void
    {
        $this->conn->beginTransaction();
        try {
            $cartStatement = $this->conn->prepare('DELETE FROM cart_items WHERE product_id = :id');
            $cartStatement->execute(['id' => $id]);

            $commentStatement = $this->conn->prepare('DELETE FROM product_comments WHERE product_id = :id');
            $commentStatement->execute(['id' => $id]);

            $statement = $this->conn->prepare('DELETE FROM products WHERE id = :id');
            $statement->execute(['id' => $id]);
            $this->conn->commit();
        } catch (Throwable $exception) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $exception;
        }
    }

    public function findProduct(int $id): array|false
    {
        $statement = $this->conn->prepare(
            'SELECT id, name, price, quantity, category_id, image, description
            FROM products WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch();
    }
}
