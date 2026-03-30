<?php
include 'config.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM atletas WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: index.php');
exit;
?>