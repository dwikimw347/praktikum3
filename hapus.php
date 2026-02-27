<?php
require 'connection.php';

// Pastikan ada parameter id
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Hapus data berdasarkan id
$stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>