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
        $this->render('cart', [
            'title' => 'Корзина',
            'items' => $items,
            'total' => $total,
            'message' => $this->message()
        ]);
    }

    public function add()
    {
        $this->checkPost();
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        $product = Product::find($productId);
        if (!$product) {
            $this->redirect('catalog');
        }
        $inCart = $_SESSION['cart'][$productId] ?? 0;
        $newQuantity = $inCart + $quantity;
        if ($newQuantity > $product['stock']) {
            $_SESSION['message'] = 'На складе доступно только ' . $product['stock'] . ' шт.';
            $this->redirect('product', ['id' => $productId]);
        }
        $_SESSION['cart'][$productId] = $newQuantity;
        $_SESSION['message'] = 'Товар добавлен в корзину';
        $this->redirect('product', ['id' => $productId]);
    }

    public function update()
    {
        $this->checkPost();
        foreach ($_POST['quantity'] ?? [] as $productId => $quantity) {
            $productId = (int)$productId;
            $quantity = (int)$quantity;
            $product = Product::find($productId);
            if (!$product || $quantity <= 0) {
                unset($_SESSION['cart'][$productId]);
                continue;
            }
            if ($quantity > $product['stock']) {
                $quantity = $product['stock'];
                $_SESSION['message'] = 'Количество уменьшено до остатка на складе';
            }
            $_SESSION['cart'][$productId] = $quantity;
        }
        $this->redirect('cart');
    }

    public function remove()
    {
        $this->checkPost();
        unset($_SESSION['cart'][(int)($_POST['product_id'] ?? 0)]);
        $this->redirect('cart');
    }
}
