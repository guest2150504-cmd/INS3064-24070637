<?php
final class ApiController
{
    public function __construct(private PDO $db) {}

    public static function send(int $status, string $message, $data = null, array $errors = []): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        $body = ['success'=>$status < 400, 'data'=>$data, 'message'=>$message, 'errors'=>(object)$errors];
        if ($status === 201) $body['product'] = $data;
        echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
        exit;
    }

    public function dispatch(string $route, string $method): void
    {
        $categories = new CategoryModel($this->db);
        $products = new ProductModel($this->db);

        if ($route === 'categories' && $method === 'GET') {
            self::send(200, 'Categories loaded.', $categories->all());
        }
        if ($route === 'products' && $method === 'GET') {
            $category = field($_GET, 'category_id');
            if ($category !== '' && !ctype_digit($category)) {
                self::send(400, 'Invalid filter.', null, ['category_id'=>'Choose a category.']);
            }
            $rows = $products->matching(field($_GET, 'search'), (int)$category);
            self::send(200, 'Products loaded.', $rows);
        }
        if ($route === 'products' && $method === 'POST') {
            $controller = new ProductController($this->db);
            $errors = $controller->validateInput();
            if ($errors) self::send(400, 'Please correct the highlighted fields.', null, $errors);
            try {
                $controller->persist(0, []);
            } catch (DomainException $e) {
                self::send(400, 'Check the image.', null, ['image'=>$e->getMessage()]);
            }
            self::send(201, 'Product created.', $products->find((int)$this->db->lastInsertId()));
        }
        if (preg_match('~^products/([1-9][0-9]{0,9})$~D', $route, $matches)) {
            $id = (int)$matches[1];
            if ($method === 'DELETE' || $method === 'POST') {
                $item = $products->find($id);
                if (!$item) self::send(404, 'Product not found.');
                if ($method === 'DELETE') {
                    if (!$products->delete($id)) self::send(404, 'Product no longer exists.');
                    Upload::remove($item['image']);
                    self::send(200, 'Product deleted.', ['id'=>$id]);
                }
                $controller = new ProductController($this->db);
                $errors = $controller->validateInput();
                if ($errors) self::send(400, 'Please correct the highlighted fields.', null, $errors);
                try {
                    $controller->persist($id, $item);
                } catch (DomainException $e) {
                    self::send(400, 'Check the image.', null, ['image'=>$e->getMessage()]);
                }
                self::send(200, 'Product updated.', $products->find($id));
            }
            header('Allow: POST, DELETE');
        } elseif ($route === 'categories' || $route === 'products') {
            header('Allow: '.($route === 'categories' ? 'GET' : 'GET, POST'));
        } else {
            self::send(404, 'Endpoint not found.');
        }
        self::send(405, 'This method is not supported here.');
    }
}
