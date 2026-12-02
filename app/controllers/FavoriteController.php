<?php
class FavoriteController extends Controller
{
    public function index()
    {
        $this->requireLogin();
        $this->render('favorites', [
            'title' => 'Избранное',
            'products' => Favorite::forUser($_SESSION['user_id']),
            'message' => $this->message()
        ]);
    }

    public function toggle()
    {
        $this->checkPost();
        $this->requireLogin();
        $productId = (int)($_POST['product_id'] ?? 0);
        if (!Product::find($productId)) {
            $this->redirect('catalog');
        }
        $added = Favorite::toggle($_SESSION['user_id'], $productId);
        $_SESSION['message'] = $added ? 'Товар добавлен в избранное' : 'Товар убран из избранного';
        $this->redirect('product', ['id' => $productId]);
    }
}
