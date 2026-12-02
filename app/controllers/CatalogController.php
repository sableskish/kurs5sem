<?php
class CatalogController extends Controller
{
    public function index()
    {
        $categoryId = (int)($_GET['category'] ?? 0);
        $search = trim($_GET['q'] ?? '');
        $sort = $_GET['sort'] ?? '';
        $priceFrom = max(0, (int)($_GET['price_from'] ?? 0));
        $priceTo = max(0, (int)($_GET['price_to'] ?? 0));
        $this->render('catalog', [
            'title' => 'Каталог',
            'categories' => Product::categories(),
            'products' => Product::all($categoryId, $search, $sort, $priceFrom, $priceTo),
            'categoryId' => $categoryId,
            'search' => $search,
            'sort' => $sort,
            'priceFrom' => $priceFrom,
            'priceTo' => $priceTo,
            'message' => $this->message()
        ]);
    }
}
