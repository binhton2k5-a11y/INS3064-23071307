<?php
declare(strict_types=1);

/**
 * INS3064 Homework 14 - Router with Dedicated Csrf::validate() Enforcement
 * Author: Hoang Hoa Binh (Student ID: 23071307)
 */
final class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler, string $access = 'protected'): void
    {
        $this->routes[] = [$method, '~^' . $path . '$~D', $handler, $access];
    }

    public function dispatch(string $method, string $path): void
    {
        $allowed = [];
        foreach ($this->routes as [$verb, $pattern, $handler, $access]) {
            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }
            if ($method !== $verb && !($method === 'HEAD' && $verb === 'GET')) {
                $allowed[] = $verb;
                continue;
            }
            if ($access === 'protected' && !Auth::check()) {
                redirect('/login');
            }
            if ($access === 'guest' && Auth::check()) {
                redirect('/products');
            }
            if ($method === 'POST' && !Csrf::validate(input($_POST, 'csrf'))) {
                render('error', '403 Forbidden — Invalid CSRF Token', [
                    'message' => 'Your security token is missing or expired. Reload the form and try again.',
                ], 403);
                return;
            }
            $handler(...array_slice($matches, 1));
            return;
        }
        if ($allowed) {
            header('Allow: ' . implode(', ', array_unique($allowed)));
            render('error', 'Method not allowed', ['message' => 'This action requires a form submission.'], 405);
            return;
        }
        render('error', 'Page not found', ['message' => 'The requested page could not be found.'], 404);
    }
}
