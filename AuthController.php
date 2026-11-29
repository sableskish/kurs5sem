<?php
class AuthController extends Controller
{
    public function login()
    {
        $error = '';
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $user = User::findByEmail($email);
            if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $this->redirect('catalog');
            }
            $error = 'Неверная почта или пароль';
        }
        $this->render('login', ['title' => 'Вход', 'error' => $error, 'email' => $email]);
    }

    public function register()
    {
        $error = '';
        $name = '';
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($name === '' || $email === '') {
                $error = 'Заполните имя и почту';
            } elseif (strlen($password) < 6) {
                $error = 'Пароль должен быть не короче 6 символов';
            } else {
                $id = User::create($name, $email, $password);
                $_SESSION['user_id'] = $id;
                $this->redirect('catalog');
            }
        }
        $this->render('register', ['title' => 'Регистрация', 'error' => $error, 'name' => $name, 'email' => $email]);
    }

    public function logout()
    {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
