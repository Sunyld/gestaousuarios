<?php
require __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?msg=' . urlencode('Requisição inválida.') . '&type=error');
    exit;
}

$id = $_POST['id'] ?? '';
if (!$id || !ctype_digit($id)) {
    header('Location: index.php?msg=' . urlencode('ID inválido.') . '&type=error');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
try {
    $stmt->execute([$id]);
    header('Location: index.php?msg=' . urlencode('Usuário excluído com sucesso!') . '&type=success');
} catch (PDOException $e) {
    header('Location: index.php?msg=' . urlencode('Erro ao excluir: ' . $e->getMessage()) . '&type=error');
}
exit;


