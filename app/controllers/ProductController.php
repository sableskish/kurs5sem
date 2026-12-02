<?php
class ProductController extends Controller
{
    public function show()
    {
        $product = Product::find((int)($_GET['id'] ?? 0));
        if (!$product) {
            http_response_code(404);
            $this->render('not_found', ['title' => 'Товар не найден']);
            return;
        }
        $userId = $_SESSION['user_id'] ?? 0;
        $this->render('product', [
            'title' => $product['name'],
            'product' => $product,
            'similar' => Product::similar($product['category_id'], $product['id'], 3),
            'isFavorite' => $userId ? Favorite::has($userId, $product['id']) : false,
            'message' => $this->message()
        ]);
    }
}
