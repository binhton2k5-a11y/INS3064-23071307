<?php
/**
 * INS3064 - Week 11 - Exercise C: ProductDetailView extending BaseView
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/BaseView.php';

class ProductDetailView extends BaseView
{
    public function render(array $data): string
    {
        $product = $data['product'] ?? null;

        if ($product === null) {
            $body = '<div class="card"><h1>Product Not Found</h1><p>The requested product does not exist.</p><a class="btn" href="index.php?action=list">&larr; Back to list</a></div>';
            return $this->renderLayout('Product Not Found', $body);
        }

        $name = $this->escape((string) $product['name']);
        $price = number_format((float) $product['price'], 2);
        $stock = (int) $product['stock'];
        $desc = $this->escape((string) ($product['description'] ?? ''));

        $body = <<<HTML
<div class="card">
    <h1>{$name}</h1>
    <p class="price">\${$price}</p>
    <p><strong>Stock available:</strong> {$stock}</p>
    <p>{$desc}</p>
    <a class="btn" href="index.php?action=list">&larr; Back to list</a>
</div>
HTML;
        return $this->renderLayout($name, $body);
    }
}
