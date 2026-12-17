<?php
namespace App\Controllers;

use App\Models\ContactModel;
use PDOException;

final class ContactController
{
    public const GROUPS = ['Family','Friends','Work','Other','General'];
    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    private function render(string $view, string $title, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require dirname(__DIR__) . '/views/layout.php';
    }

    private function redirect(string $message): void
    {
        $_SESSION['flash'] = $message;
        header('Location: ?route=/', true, 303);
        exit;
    }

    private function requestedContact(): array
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $contact = $id ? $this->model->find($id) : null;
        if (!$contact) {
            http_response_code(404);
            $this->render('missing', 'Contact not found');
            exit;
        }
        return $contact;
    }

    public function index(): void
    {
        $term = input($_GET, 'q');
        $sort = input($_GET, 'sort', 'name');
        $direction = input($_GET, 'dir', 'asc');
        $contacts = $this->model->search($term, $sort, $direction);
        $total = $this->model->countAll();
        $this->render('index', 'Contacts', compact('contacts','total','term','sort','direction'));
    }

    public function create(): void
    {
        $this->form(['group_name' => 'General']);
    }

    public function edit(): void
    {
        $this->form($this->requestedContact());
    }

    private function form(array $contact, array $errors = []): void
    {
        $editing = isset($contact['id']);
        $this->render($editing ? 'edit' : 'create', $editing ? 'Edit contact' : 'Add new contact',
            compact('contact','errors'));
    }

    public function store(): void
    {
        $this->save(0);
    }

    public function update(): void
    {
        $this->save((int)$this->requestedContact()['id']);
    }

    private function save(int $id): void
    {
        $contact = [];
        foreach (['name','email','phone','group_name','notes'] as $key) {
            $contact[$key] = input($_POST, $key);
        }
        $errors = [];
        if ($contact['name'] === '' || mb_strlen($contact['name']) > 100) {
            $errors['name'] = 'Enter a name between 1 and 100 characters.';
        }
        if (!filter_var($contact['email'], FILTER_VALIDATE_EMAIL) || strlen($contact['email']) > 150) {
            $errors['email'] = 'Enter a valid email address of up to 150 characters.';
        } elseif ($this->model->emailTaken($contact['email'], $id)) {
            $errors['email'] = 'This email is already in use.';
        }
        if (mb_strlen($contact['phone']) > 20) $errors['phone'] = 'Use up to 20 characters.';
        if (!in_array($contact['group_name'], self::GROUPS, true)) $errors['group_name'] = 'Choose a listed group.';
        if (strlen($contact['notes']) > 65535) $errors['notes'] = 'Shorten the notes.';
        if (!$errors) {
            try {
                if ($id) $this->model->update($id, $contact);
                else $this->model->insert($contact);
                $this->redirect($id ? 'Contact updated successfully.' : 'Contact added successfully.');
            } catch (PDOException $error) {
                if (($error->errorInfo[1] ?? null) !== 1062) throw $error;
                $errors['email'] = 'This email is already in use.';
            }
        }
        http_response_code(422);
        if ($id) $contact['id'] = $id;
        $this->form($contact, $errors);
    }

    public function delete(): void
    {
        $contact = $this->requestedContact();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->delete((int)$contact['id']);
            $this->redirect('Contact deleted successfully.');
        }
        $this->render('delete', 'Delete contact', compact('contact'));
    }
}
