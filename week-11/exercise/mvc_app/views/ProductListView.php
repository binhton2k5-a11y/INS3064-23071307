<?php
/**
 * INS3064 - Week 11 - Exercise C: ProductListView extending BaseView
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/BaseView.php';

class ProductListView extends BaseView
{
    public function render(array $data): string
    {
        $products = $data['products'] ?? [];
        $cards = '';

        foreach ($products as $p) {
            $id = (int) $p['id'];
            $name = $this->escape((string) $p['name']);
            $price = number_format((float) $p['price'], 2);
            $stock = (int) $p['stock'];
            $cards .= <<<HTML
<div class="card">
    <h3>{$name}</h3>
    <div class="price">\${$price}</div>
    <p>In stock: {$stock}</p>
    <a class="btn" href="index.php?action=detail&amp;id={$id}">View Details</a>
</div>
HTML;
        }

        $body = '<h1>Product Catalog</h1><div class="grid">' . ($cards !== '' ? $cards : '<p>No products available.</p>') . '</div>';
        return $this->renderLayout('Product Catalog', $body);
    }
}
