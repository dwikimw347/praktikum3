<?php
require 'connection.php';

$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riveria Ljos Alf | Data Mahasiswa</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="brand">
            <h1>🌊 Riveria Ljos Alf</h1>
            <p>Sistem Data Mahasiswa — luminous river archive</p>
        </div>

        <div class="actions">
            <a class="btn btn-primary" href="tambah.php">
                <span class="icon"></span> Tambah Data
            </a>
        </div>
    </div>

    <!-- CARD -->
    <div class="card">

        <!-- TOOLBAR -->
        <div class="toolbar">
            <div class="search">
                <span class="icon"></span>
                <input data-search type="text" placeholder="Cari npm / nama / jurusan...">
            </div>

            <div class="badge" data-count>0 tampil</div>
        </div>

        <!-- TABLE -->
        <div class="table-wrap">
            <table data-table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NPM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($mahasiswa) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($mahasiswa as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['npm']); ?></td>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['jurusan']); ?></td>
                                <td>
                                    <div class="pills">
                                        <a class="pill pill-edit link" 
                                           href="edit.php?id=<?= $row['id']; ?>">
                                            ✏ Edit
                                        </a>

                                        <a class="pill pill-del link" 
                                           data-delete 
                                           data-nama="<?= htmlspecialchars($row['nama']); ?>"
                                           href="hapus.php?id=<?= $row['id']; ?>">
                                            🗑 Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Belum ada data mahasiswa</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <div class="hint">
        ✨ Riveria Ljos Alf Theme — Glow of the Elven River
    </div>

</div>

<!-- TOAST -->
<div class="toast" data-toast>
    <div class="t-dot icon"></div>
    <div>
        <p class="t-title" data-toast-title>Info</p>
        <p class="t-msg" data-toast-msg>...</p>
    </div>
</div>

<!-- MODAL DELETE -->
<div class="modal-backdrop" data-modal-backdrop>
    <div class="modal">
        <header>
            <h3>Konfirmasi Riveria</h3>
            <button class="btn btn-ghost" data-modal-cancel>Tutup</button>
        </header>
        <div class="content" data-modal-msg>
            Yakin ingin menghapus data ini?
        </div>
        <div class="footer">
            <button class="btn" data-modal-cancel>Batal</button>
            <button class="btn btn-primary" data-modal-ok>Hapus</button>
        </div>
    </div>
</div>

</body>
</html>