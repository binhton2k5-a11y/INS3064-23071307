<?php
/**
 * INS3064 - Week 11 - Exercise C: ErrorView extending BaseView
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/BaseView.php';

class ErrorView extends BaseView
{
    public function render(array $data): string
    {
        $code = (int) ($data['code'] ?? 404);
        $message = $this->escape((string) ($data['message'] ?? 'Page not found.'));
        http_response_code($code);

        $body = <<<HTML
<div class="card">
    <h1>{$code} &mdash; {$message}</h1>
    <p>The page or action you requested could not be found.</p>
    <a class="btn" href="index.php?action=list">&larr; Return to Product Catalog</a>
</div>
HTML;
        return $this->renderLayout("Error {$code}", $body);
    }
}
