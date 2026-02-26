<?php
require 'connection.php';

// =====================
// Setting
// =====================
$limit = 5;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$page = max($page, 1);

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$offset = ($page - 1) * $limit;

// =====================
// Hitung Total Data
// =====================
if ($search !== '') {
    $totalStmt = $pdo->prepare("
        SELECT COUNT(*) FROM mahasiswa 
        WHERE npm LIKE :search 
        OR nama LIKE :search 
        OR jurusan LIKE :search
    ");
    $totalStmt->execute(['search' => "%$search%"]);
} else {
    $totalStmt = $pdo->query("SELECT COUNT(*) FROM mahasiswa");
}

$totalData = $totalStmt->fetchColumn();
$totalPage = ($totalData > 0) ? ceil($totalData / $limit) : 1;

// Kalau page lebih dari total halaman → reset ke halaman terakhir
if ($page > $totalPage) {
    $page = $totalPage;
    $offset = ($page - 1) * $limit;
}

// =====================
// Ambil Data
// =====================
if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT * FROM mahasiswa
        WHERE npm LIKE :search 
        OR nama LIKE :search 
        OR jurusan LIKE :search
        ORDER BY id DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':search', "%$search%");
} else {
    $stmt = $pdo->prepare("
        SELECT * FROM mahasiswa
        ORDER BY id DESC
        LIMIT :limit OFFSET :offset
    ");
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Info range data
$startData = ($totalData > 0) ? $offset + 1 : 0;
$endData   = min($offset + $limit, $totalData);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="wrapper">

    <h2>Daftar Mahasiswa</h2>

    <div class="top-bar">
        <form method="GET" class="search-form">
            <input type="text" name="search"
                   placeholder="Cari NIM / Nama / Jurusan..."
                   value="<?= htmlspecialchars($search); ?>">
            <button type="submit">Cari</button>
        </form>

        <a href="tambah.php" class="btn btn-add">Tambah Data</a>
    </div>

    <p style="margin-bottom:10px;">
        Menampilkan <strong><?= $startData; ?> - <?= $endData; ?></strong> 
        dari <strong><?= $totalData; ?></strong> data
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($mahasiswa): ?>
                <?php $no = $offset + 1; ?>
                <?php foreach ($mahasiswa as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['npm']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['jurusan']); ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>"
                               class="btn btn-delete"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Data tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <?php if ($totalPage > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?= $page-1; ?>&search=<?= urlencode($search); ?>">
                &laquo; Prev
            </a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPage; $i++): ?>
            <a href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>"
               class="<?= ($i == $page) ? 'active' : ''; ?>">
               <?= $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $totalPage): ?>
            <a href="?page=<?= $page+1; ?>&search=<?= urlencode($search); ?>">
                Next &raquo;
            </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>
</body>
</html>