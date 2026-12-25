<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$id = (int) $_POST['id'];

$presentation = $pdo->query("
    SELECT p.id
    FROM sujets s
    LEFT JOIN presentations p ON s.id = p.sujet_id
    WHERE s.id = $id
")->fetch();

if ($presentation['id'] !== null) {
    header('Location: index.php?error=suppression');
    exit;
}

$pdo->exec("DELETE FROM sujets WHERE id = $id");
header('Location: index.php?message=suppression');
    exit;
}
?>




