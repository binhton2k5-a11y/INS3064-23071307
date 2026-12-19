<?php
/**
 * INS3064 - Week 11 - Exercises B & C: ProductController
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once dirname(__DIR__) . '/models/Product.php';
require_once dirname(__DIR__) . '/views/ProductListView.php';
require_once dirname(__DIR__) . '/views/ProductDetailView.php';
require_once dirname(__DIR__) . '/views/ErrorView.php';

class ProductController
{
    private Product $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Product($pdo);
    }

    public function list(): void
    {
        $products = $this->model->getAll();
        $view = new ProductListView();
        echo $view->render(['products' => $products]);
    }

    public function detail(int $id): void
    {
        $product = $this->model->getById($id);
        $view = new ProductDetailView();
        echo $view->render(['product' => $product]);
    }

    public function notFound(): void
    {
        $view = new ErrorView();
        echo $view->render(['code' => 404, 'message' => 'Page not found']);
    }
}
