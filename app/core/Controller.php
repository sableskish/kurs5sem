<?php
class Controller
{
    protected function render($view, $data = [])
    {
        extract($data);
        $cartCount = array_sum($_SESSION['cart'] ?? []);
        $currentUser = $this->currentUser();
        $token = $this->token();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function redirect($page, $params = [])
    {
        $params['page'] = $page;
        header('Location: index.php?' . http_build_query($params));
        exit;
    }

    protected function currentUser()
    {
        if (isset($_SESSION['user_id'])) {
            return User::find($_SESSION['user_id']);
        }
        return null;
    }

    protected function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['message'] = 'Войдите в аккаунт, чтобы продолжить';
            $this->redirect('login');
        }
    }

    protected function token()
    {
        if (!isset($_SESSION['token'])) {
            $_SESSION['token'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['token'];
    }

    protected function checkPost()
    {
        $sent = $_POST['token'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($this->token(), $sent)) {
            http_response_code(400);
            exit('Неверный запрос');
        }
    }

    protected function message()
    {
        $text = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);
        return $text;
    }
}
