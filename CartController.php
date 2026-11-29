<?php
class CartController extends Controller
{
    public function index()
    {
        $items = [];
        $total = 0;
        foreach ($_SESSION['cart'] ?? [] as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $product['quantity'] = $quantity;
                $product['sum'] = $product['price'] * $quantity;
                $total += $product['sum'];
                $items[] = $product;
            }
        }
        $this->render('cart', ['title' => 'Корзина', 'items' => $items, 'total' => $total]);
    }

    public function add()
    {
        $productId = (int)($_GET['id'] ?? 0);
        if (!Product::find($productId)) {
            $this->redirect('catalog');
        }
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + 1;
        $this->redirect('cart');
    }
}
