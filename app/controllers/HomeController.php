<?php
class HomeController extends Controller
{
    public function index()
    {
        $this->render('home', [
            'title' => 'Главная',
            'categories' => Product::categories(),
            'products' => Product::latest(4),
            'message' => $this->message()
        ]);
    }

    public function notFound()
    {
        http_response_code(404);
        $this->render('not_found', ['title' => 'Страница не найдена']);
    }
}
