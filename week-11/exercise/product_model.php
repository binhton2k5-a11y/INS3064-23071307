<?php
/**
 * INS3064 - Week 11 - Exercise A: ProductModel extending Model
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 */

require_once __DIR__ . '/model.php';

class ProductModel extends Model
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->table = 'products';
    }

    public function validate(array $data): array
    {
        $errors = [];
        $name = isset($data['name']) ? trim((string) $data['name']) : '';
        $price = $data['price'] ?? null;
        $stock = $data['stock'] ?? null;

        if ($name === '') {
            $errors[] = 'Product name must not be empty.';
        }
        if (!is_numeric($price) || (float) $price <= 0) {
            $errors[] = 'Product price must be a positive number.';
        }
        if (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
            $errors[] = 'Product stock must be a non-negative integer.';
        }

        return $errors;
    }

    public function create(array $data): string
    {
        $errors = $this->validate($data);
        if ($errors !== []) {
            throw new InvalidArgumentException(implode(' | ', $errors));
        }
        $data['name'] = trim((string) $data['name']);
        return parent::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $errors = $this->validate($data);
        if ($errors !== []) {
            throw new InvalidArgumentException(implode(' | ', $errors));
        }
        $data['name'] = trim((string) $data['name']);
        return parent::update($id, $data);
    }
}
