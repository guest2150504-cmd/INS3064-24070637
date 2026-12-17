<?php
class CategoryController extends Controller {
    const SECTION='categories', LABEL='Category';
    function __construct(PDO $db) {
        $this->model = $this->categories = new CategoryModel($db);
    }
    protected function listing(): array { return []; }
    protected function save(int $id,array $item,string $name,string $description): void {
        $this->model->save($id,[$name,$description]);
    }
}
