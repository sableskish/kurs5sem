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
        $this->render('product', [
            'title' => $product['name'],
            'product' => $product,
            'message' => $this->message()
        ]);
    }
}
