<?php
abstract class Controller {
    protected Model $model;
    protected CategoryModel $categories;
    abstract protected function save(int $id,array $item,string $name,string $description): void;
    abstract protected function listing(): array;

    public function dispatch(string $action,int $id,bool $post): void {
        $section = static::SECTION;
        $label = static::LABEL;
        $home = '?s='.$section;
        $item = [];
        if (in_array($action,['edit','delete','detail'],true)) {
            $item = $this->model->find($id);
            if (!$item) redirectTo($home,"$label not found.",true);
        } else $id = 0;
        if ($post) {
            if ($action==='delete') {
                if (!$this->model->delete($id)) redirectTo($home,"$label not found.",true);
                Upload::remove($item['image'] ?? null);
                redirectTo($home,"$label deleted successfully.");
            }
            $name = field($_POST,'name');
            $description = field($_POST,'description');
            try {
                $max = $section==='categories' ? 100 : 200;
                if ($name==='' || mb_strlen($name)>$max) throw new DomainException("Enter a name of 1 to $max characters.");
                if (mb_strlen($description)>3000) throw new DomainException('Limit description to 3000 characters.');
                $this->save($id,$item,$name,$description);
            } catch (DomainException $e) {
                $old = compact('name','description') + ['price'=>field($_POST,'price'),'category_id'=>field($_POST,'category_id')];
                redirectTo("$home&a=$action&id=$id",$e->getMessage(),true,$old);
            }
            redirectTo($home,$label.($id?' updated':' created').' successfully.');
        }
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $item = ($flash['old'] ?? []) + $item;
        $categories = $this->categories->all();
        if ($action==='index') extract($this->listing(),EXTR_SKIP);
        $token = $_SESSION['token'];
        require APP.'/views/layout.php';
    }
}
