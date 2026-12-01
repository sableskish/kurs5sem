<?php
class AuthController extends Controller
{
    public function login()
    {
        $error = '';
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkPost();
            $email = trim($_POST['email'] ?? '');
            $user = User::findByEmail($email);
            if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $this->redirect('catalog');
            }
            $error = 'Неверная почта или пароль';
        }
        $this->render('login', [
            'title' => 'Вход',
            'error' => $error,
            'email' => $email,
            'message' => $this->message()
        ]);
    }

    public function register()
    {
        $error = '';
        $name = '';
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkPost();
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($name === '' || strlen($name) > 100) {
                $error = 'Введите имя (до 50 символов)';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Введите корректную почту';
            } elseif (strlen($password) < 6) {
                $error = 'Пароль должен быть не короче 6 символов';
            } elseif (User::findByEmail($email)) {
                $error = 'Пользователь с такой почтой уже есть';
            } else {
                $id = User::create($name, $email, $password);
                session_regenerate_id(true);
                $_SESSION['user_id'] = $id;
                $this->redirect('catalog');
            }
        }
        $this->render('register', [
            'title' => 'Регистрация',
            'error' => $error,
            'name' => $name,
            'email' => $email
        ]);
    }

    public function logout()
    {
        $this->checkPost();
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
