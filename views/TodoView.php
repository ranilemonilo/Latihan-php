<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PHP - Aplikasi Todo List</title>
    <link href="/assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Tambahkan SortableJS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg border-0">
        <div class="card-body">
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 m-0">📋 Daftar Todo</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTodo">
                    + Tambah Data
                </button>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <?php if ($_GET['error'] === 'empty_fields'): ?>
                        ⚠️ Judul dan deskripsi tidak boleh kosong.
                    <?php elseif ($_GET['error'] === 'duplicate_title'): ?>
                        ❌ Todo dengan judul yang sama sudah ada.
                    <?php else: ?>
                        ❌ Terjadi kesalahan saat menyimpan data.
                    <?php endif; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- 🔍 FILTER + PENCARIAN -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <?php 
                        $filter = $_GET['filter'] ?? '';
                        $search = $_GET['search'] ?? '';
                        $baseUrl = 'index.php?page=index';
                    ?>
                    <div class="btn-group" role="group">
                        <a href="<?= $baseUrl ?>" 
                           class="btn <?= $filter === '' ? 'btn-primary' : 'btn-outline-primary' ?>">Semua</a>
                        <a href="<?= $baseUrl ?>&filter=done" 
                           class="btn <?= $filter === 'done' ? 'btn-success' : 'btn-outline-success' ?>">Selesai</a>
                        <a href="<?= $baseUrl ?>&filter=not_done" 
                           class="btn <?= $filter === 'not_done' ? 'btn-danger' : 'btn-outline-danger' ?>">Belum Selesai</a>
                    </div>
                </div>

                <!-- Form Pencarian -->
                <form class="d-flex" method="GET" action="index.php">
                    <input type="hidden" name="page" value="index">
                    <?php if ($filter): ?>
                        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                    <?php endif; ?>
                    <input class="form-control me-2" type="search" name="search" placeholder="Cari todo..."
                           value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-outline-primary" type="submit">Cari</button>
                </form>
            </div>

            <hr>

            <!-- 📄 TABEL TODO -->
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody id="todoTableBody">
                    <?php if (!empty($todos)): ?>
                        <?php foreach ($todos as $i => $todo): 
                            $isDone = ($todo['is_finished'] === 't' || $todo['is_finished'] === true);
                        ?>
                        <tr data-id="<?= $todo['id'] ?>">
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($todo['title']) ?></td>
                            <td><?= htmlspecialchars($todo['description']) ?></td>
                            <td>
                                <?php if ($isDone): ?>
                                    <span class="badge bg-success">✅ Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">⏳ Belum Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d F Y - H:i', strtotime($todo['created_at'])) ?></td>
                            <td>
                                <form action="?page=update" method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                                    <input type="hidden" name="title" value="<?= htmlspecialchars($todo['title']) ?>">
                                    <input type="hidden" name="description" value="<?= htmlspecialchars($todo['description']) ?>">
                                    <input type="hidden" name="is_finished" value="<?= $isDone ? 0 : 1 ?>">
                                    <button type="submit" class="btn btn-sm <?= $isDone ? 'btn-outline-secondary' : 'btn-success' ?>">
                                        <?= $isDone ? 'Tandai Belum Selesai' : 'Tandai Selesai' ?>
                                    </button>
                                </form>

                                <button class="btn btn-sm btn-warning"
                                    onclick="showModalEditTodo(
                                        <?= $todo['id'] ?>,
                                        '<?= htmlspecialchars(addslashes($todo['title'])) ?>',
                                        '<?= htmlspecialchars(addslashes($todo['description'])) ?>',
                                        <?= $isDone ? 'true' : 'false' ?>
                                    )">
                                    ✏️ Ubah
                                </button>

                                <button class="btn btn-sm btn-danger"
                                    onclick="showModalDeleteTodo(<?= $todo['id'] ?>, '<?= htmlspecialchars(addslashes($todo['title'])) ?>')">
                                    🗑️ Hapus
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Belum ada data tersedia.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="addTodo" tabindex="-1" aria-labelledby="addTodoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addTodoLabel">Tambah Todo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="?page=create" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="inputTitle" class="form-label">Judul</label>
                        <input type="text" name="title" id="inputTitle" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="inputDescription" class="form-label">Deskripsi</label>
                        <textarea name="description" id="inputDescription" rows="3" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="editTodo" tabindex="-1" aria-labelledby="editTodoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="editTodoLabel">Ubah Todo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="?page=update" method="POST">
                <input type="hidden" name="id" id="inputEditTodoId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="inputEditTitle" class="form-label">Judul</label>
                        <input type="text" name="title" id="inputEditTitle" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="inputEditDescription" class="form-label">Deskripsi</label>
                        <textarea name="description" id="inputEditDescription" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" id="inputEditFinished" name="is_finished" class="form-check-input">
                        <label for="inputEditFinished" class="form-check-label">Tandai selesai</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL DELETE -->
<div class="modal fade" id="deleteTodo" tabindex="-1" aria-labelledby="deleteTodoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Hapus Todo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah kamu yakin ingin menghapus <strong id="deleteTodoTitle" class="text-danger"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a id="btnDeleteTodo" class="btn btn-danger">Ya, Hapus</a>
            </div>
        </div>
    </div>
</div>

<script src="/assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
<script>
function showModalEditTodo(id, title, description, isFinished) {
    document.getElementById('inputEditTodoId').value = id;
    document.getElementById('inputEditTitle').value = title;
    document.getElementById('inputEditDescription').value = description;
    document.getElementById('inputEditFinished').checked = isFinished;
    new bootstrap.Modal(document.getElementById('editTodo')).show();
}

function showModalDeleteTodo(id, title) {
    document.getElementById('deleteTodoTitle').innerText = title;
    document.getElementById('btnDeleteTodo').setAttribute('href', `?page=delete&id=${id}`);
    new bootstrap.Modal(document.getElementById('deleteTodo')).show();
}

// === 🔄 DRAG & DROP SORTING DENGAN LOCALSTORAGE ===
document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('todoTableBody');
    const savedOrder = JSON.parse(localStorage.getItem('todoOrder')) || [];

    // 🔹 Susun ulang urutan sesuai data tersimpan
    if (savedOrder.length > 0) {
        savedOrder.forEach(id => {
            const row = tableBody.querySelector(`tr[data-id='${id}']`);
            if (row) tableBody.appendChild(row);
        });
    }

    // 🔹 Aktifkan SortableJS
    Sortable.create(tableBody, {
        animation: 150,
        onEnd: () => {
            const order = Array.from(tableBody.querySelectorAll('tr'))
                .map(row => row.getAttribute('data-id'));
            localStorage.setItem('todoOrder', JSON.stringify(order));
        }
    });
});
</script>
</body>
</html>
