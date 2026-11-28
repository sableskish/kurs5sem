<?php
class ProductController extends Controller
{
    public function show()
    {
        $product = Product::find((int)($_GET['id'] ?? 0));
        $this->render('product', ['title' => $product['name'], 'product' => $product]);
    }
}
