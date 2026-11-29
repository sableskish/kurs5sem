<?php
class Controller
{
    protected function render($view, $data = [])
    {
        $data += ['message' => null];
        extract($data);
        $cartCount = array_sum($_SESSION['cart'] ?? []);
        $currentUser = $this->currentUser();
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
            $this->redirect('login');
        }
    }
}
