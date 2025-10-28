<?php
require_once(__DIR__ . '/../config.php');

class TodoModel
{
    private $conn;

    public function __construct()
    {
        // 🔹 Inisialisasi koneksi ke PostgreSQL
        $this->conn = pg_connect(
            'host=' . DB_HOST .
            ' port=' . DB_PORT .
            ' dbname=' . DB_NAME .
            ' user=' . DB_USER .
            ' password=' . DB_PASSWORD
        );

        if (!$this->conn) {
            die('❌ Koneksi ke database gagal');
        }
    }

    /**
     * 🔹 Ambil semua todo dengan opsi filter:
     * $filter bisa bernilai: 'done', 'not_done', atau null (semua)
     */
    public function getAllTodos($filter = null, $search = null)
    {
        $query = 'SELECT * FROM todo';
        $conditions = [];
        $params = [];
        $paramIndex = 1;

        // Filter berdasarkan status
        if ($filter === 'done') {
            $conditions[] = "is_finished = TRUE";
        } elseif ($filter === 'not_done') {
            $conditions[] = "is_finished = FALSE";
        }

        // Filter berdasarkan pencarian judul/deskripsi
        if (!empty($search)) {
            $conditions[] = "(title ILIKE $" . $paramIndex . " OR description ILIKE $" . $paramIndex . ")";
            $params[] = "%$search%";
            $paramIndex++;
        }

        // Gabungkan kondisi WHERE jika ada
        if (!empty($conditions)) {
            $query .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $query .= ' ORDER BY id ASC, id DESC';

        $result = pg_query_params($this->conn, $query, $params);
        $todos = [];

        if ($result && pg_num_rows($result) > 0) {
            while ($row = pg_fetch_assoc($result)) {
                $todos[] = $row;
            }
        }

        return $todos;
    }

    /** 🔹 Tambahkan todo baru (selalu Belum Selesai saat dibuat) */
    public function createTodo($title, $description)
    {
        // Cek apakah judul sudah ada (case-insensitive)
        $checkQuery = 'SELECT COUNT(*) FROM todo WHERE LOWER(title) = LOWER($1)';
        $checkResult = pg_query_params($this->conn, $checkQuery, [$title]);
        $count = pg_fetch_result($checkResult, 0, 0);

        if ($count > 0) {
            return 'duplicate'; // Sudah ada todo dengan judul sama
        }

        // Tambahkan todo baru
        $query = 'INSERT INTO todo (title, description, is_finished)
                  VALUES ($1, $2, FALSE)';
        $result = pg_query_params($this->conn, $query, [$title, $description]);

        return $result !== false ? 'success' : 'failed';
    }

    /** 🔹 Update todo (judul, deskripsi, dan status selesai) */
    public function updateTodo($id, $title, $description, $is_finished)
    {
        $query = 'UPDATE todo
                  SET title=$1, description=$2, is_finished=$3, updated_at=CURRENT_TIMESTAMP
                  WHERE id=$4';
        $result = pg_query_params($this->conn, $query, [
            $title,
            $description,
            $is_finished,
            $id
        ]);
        return $result !== false;
    }

    /** 🔹 Ubah status selesai (toggle TRUE/FALSE) */
    public function toggleStatus($id, $is_finished)
    {
        $query = 'UPDATE todo
                  SET is_finished=$1, updated_at=CURRENT_TIMESTAMP
                  WHERE id=$2';
        $result = pg_query_params($this->conn, $query, [$is_finished, $id]);
        return $result !== false;
    }

    /** 🔹 Hapus todo berdasarkan ID */
    public function deleteTodo($id)
    {
        $query = 'DELETE FROM todo WHERE id=$1';
        $result = pg_query_params($this->conn, $query, [$id]);
        return $result !== false;
    }

    /** 🔹 Ambil semua todo terurut berdasarkan posisi (untuk drag-drop) */
    public function getAllTodosWithOrder()
    {
        $query = 'SELECT * FROM todo ORDER BY position ASC';
        $result = pg_query($this->conn, $query);
        $todos = [];

        if ($result && pg_num_rows($result) > 0) {
            while ($row = pg_fetch_assoc($result)) {
                $todos[] = $row;
            }
        }

        return $todos;
    }

    /** 🔹 Perbarui urutan todo berdasarkan posisi baru */
    public function updateTodoPosition($id, $position)
{
    $stmt = $this->db->prepare("UPDATE todos SET position = :position WHERE id = :id");
    $stmt->bindParam(':position', $position);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
}


    /** 🔹 Ambil 1 todo berdasarkan ID */
    public function getTodoById($id)
    {
        $query = 'SELECT * FROM todo WHERE id = $1';
        $result = pg_query_params($this->conn, $query, [$id]);
        return pg_fetch_assoc($result);
    }
}
?>
