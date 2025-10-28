<?php
require_once(__DIR__ . '/../models/TodoModel.php');

class TodoController
{
    /** 🔹 Menampilkan semua todo (dengan filter opsional) */
    public function index()
    {
        $filter = $_GET['filter'] ?? null;
        $search = $_GET['search'] ?? null;

        $todoModel = new TodoModel();
        $todos = $todoModel->getAllTodos($filter, $search);

        include(__DIR__ . '/../views/TodoView.php');
    }

    /** 🔹 Menambahkan todo baru */
    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if ($title === '' || $description === '') {
                header('Location: index.php?error=empty_fields');
                exit;
            }

            $todoModel = new TodoModel();
            $result = $todoModel->createTodo($title, $description);

            if ($result === 'duplicate') {
                header('Location: index.php?error=duplicate_title');
                exit;
            }

            $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
            header("Location: $redirect");
            exit;
        }
    }

    /** 🔹 Mengubah todo */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $is_finished = ($_POST['is_finished'] ?? '0') == '1';

            if ($id === '' || $title === '' || $description === '') {
                header('Location: index.php?error=invalid_update');
                exit;
            }

            $todoModel = new TodoModel();
            $todoModel->updateTodo($id, $title, $description, $is_finished);

            $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
            header("Location: $redirect");
            exit;
        }
    }

    /** 🔹 Menghapus todo */
    public function delete()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $todoModel = new TodoModel();
            $todoModel->deleteTodo($id);
        }

        $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: $redirect");
        exit;
    }

    /** 🔹 Menyimpan urutan todo setelah drag & drop */
    public function updateOrder()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order'])) {
            $order = $_POST['order']; // array ID todo (urutan baru)
            $todoModel = new TodoModel();

            foreach ($order as $position => $id) {
                $todoModel->updateTodoPosition($id, $position);
            }

            header('Content-Type: application/json');
            echo json_encode(['status' => 'success']);
            exit;
        }
    }
}
?>
