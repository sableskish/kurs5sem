<?php
class CatalogController extends Controller
{
    public function index()
    {
        $categoryId = (int)($_GET['category'] ?? 0);
        $search = trim($_GET['q'] ?? '');
        $this->render('catalog', [
            'title' => 'Каталог',
            'categories' => Product::categories(),
            'products' => Product::all($categoryId, $search),
            'categoryId' => $categoryId,
            'search' => $search,
            'message' => $this->message()
        ]);
    }
}
