<?php
class ProductController extends Controller {
    const SECTION='products', LABEL='Product';
    function __construct(PDO $db) {
        $this->model = new ProductModel($db);
        $this->categories = new CategoryModel($db);
    }
    protected function listing(): array {
        $q = field($_GET,'q');
        $cat = (int)field($_GET,'cat');
        return compact('q','cat') + $this->model->browse($q,$cat,(int)field($_GET,'page'));
    }
    protected function save(int $id,array $item,string $name,string $description): void {
        $price = field($_POST,'price');
        $cat = filter_var(field($_POST,'category_id'),FILTER_VALIDATE_INT);
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D',$price))
            throw new DomainException('Enter a price from 0 to 99999999.99 with up to two decimal places.');
        if (!$cat || !$this->categories->find($cat)) throw new DomainException('Select an existing category.');
        $new = Upload::save($_FILES['image'] ?? []);
        $old = $item['image'] ?? null;
        try {
            $this->model->save($id,[$name,$description,$price,$cat,$new ?? $old]);
        } catch (PDOException $e) {
            Upload::remove($new);
            throw $e;
        }
        if ($new) Upload::remove($old);
    }
}
