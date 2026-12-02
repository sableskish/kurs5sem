<?php
class OrderController extends Controller
{
    public function checkout()
    {
        $this->requireLogin();
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            $this->redirect('cart');
        }
        $error = '';
        $address = '';
        $phone = '';
        $total = Order::total($cart);
        $balance = $this->currentUser()['bonus'];
        $maxBonus = Order::maxBonus($total, $balance);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkPost();
            $address = trim($_POST['address'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            if ($address === '') {
                $error = 'Введите адрес доставки';
            } elseif (!preg_match('/^[0-9+\-() ]{7,20}$/', $phone)) {
                $error = 'Введите корректный телефон';
            } else {
                try {
                    $orderId = Order::create($_SESSION['user_id'], $address, $phone, $cart, isset($_POST['use_bonus']));
                    $_SESSION['cart'] = [];
                    $_SESSION['message'] = 'Заказ №' . $orderId . ' оформлен';
                    $this->redirect('orders');
                } catch (Exception $e) {
                    $_SESSION['message'] = $e->getMessage();
                    $this->redirect('cart');
                }
            }
        }
        $this->render('checkout', [
            'title' => 'Оформление заказа',
            'error' => $error,
            'address' => $address,
            'phone' => $phone,
            'total' => $total,
            'balance' => $balance,
            'maxBonus' => $maxBonus
        ]);
    }

    public function index()
    {
        $this->requireLogin();
        $orders = Order::forUser($_SESSION['user_id']);
        foreach ($orders as $key => $order) {
            $orders[$key]['items'] = Order::items($order['id']);
        }
        $this->render('orders', [
            'title' => 'Мои заказы',
            'orders' => $orders,
            'message' => $this->message()
        ]);
    }
}
