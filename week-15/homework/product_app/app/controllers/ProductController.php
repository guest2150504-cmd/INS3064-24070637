<?php
final class ProductController extends Controller
{
    const SECTION='products', LABEL='Product';

    public function __construct(PDO $db)
    {
        $this->model = new ProductModel($db);
        $this->categories = new CategoryModel($db);
    }

    protected function listing(): array
    {
        $q = field($_GET,'q');
        $cat = (int)field($_GET,'cat');
        return compact('q','cat') + $this->model->browse($q,$cat,(int)field($_GET,'page'));
    }

    public function validateInput(): array
    {
        $errors = [];
        $name = field($_POST, 'name');
        $cat = filter_var(field($_POST, 'category_id'), FILTER_VALIDATE_INT);
        if ($name === '' || mb_strlen($name) > 200) $errors['name'] = 'Enter a name of 1 to 200 characters.';
        if (mb_strlen(field($_POST, 'description')) > 3000) $errors['description'] = 'Limit the description to 3000 characters.';
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D',field($_POST,'price'))) {
            $errors['price'] = 'Enter a price from 0 to 99999999.99 with up to two decimal places.';
        }
        if (!$cat || !$this->categories->find($cat)) $errors['category_id'] = 'Select an existing category.';
        return $errors;
    }

    protected function save(int $id, array $item, string $name, string $description): void
    {
        $errors = $this->validateInput();
        if ($errors) throw new DomainException(reset($errors));
        $this->persist($id, $item);
    }

    // HTML forms and the JSON API share image handling after validation.
    public function persist(int $id, array $item): void
    {
        $new = Upload::save($_FILES['image'] ?? []);
        $old = $item['image'] ?? null;
        try {
            $this->model->save($id, [
                field($_POST,'name'), field($_POST,'description'), field($_POST,'price'),
                (int)field($_POST,'category_id'), $new ?? $old
            ]);
        } catch (PDOException $e) {
            Upload::remove($new);
            throw $e;
        }
        if ($new) Upload::remove($old);
    }
}
