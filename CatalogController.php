<?php
class CatalogController extends Controller
{
    public function index()
    {
        $this->render('catalog', ['title' => 'Каталог', 'products' => Product::all()]);
    }
}
