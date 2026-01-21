<?php
require __DIR__ . '/config/db.php';

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit($id)) {
    header('Location: index.php?msg=' . urlencode('ID inválido.') . '&type=error');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: index.php?msg=' . urlencode('Usuário não encontrado.') . '&type=error');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') {
        $errors[] = 'Nome é obrigatório.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'E-mail inválido.';
    }
    if ($phone === '') {
        $errors[] = 'Telefone é obrigatório.';
    }

    if (empty($errors)) {
        $update = $pdo->prepare('UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?');
        try {
            $update->execute([$name, $email, $phone, $id]);
            header('Location: index.php?msg=' . urlencode('Usuário atualizado com sucesso!') . '&type=success');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Erro ao atualizar usuário: ' . $e->getMessage();
        }
    }
} else {
    $name = $user['name'];
    $email = $user['email'];
    $phone = $user['phone'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Editar Usuário</h1>
    <p><a class="btn btn-secondary" href="index.php">Voltar</a></p>

    <?php if ($errors): ?>
        <div class="flash error">
            <?php foreach ($errors as $error): ?>
                <div><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="field">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
        </div>
        <div class="field">
            <label for="phone">Telefone</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required>
        </div>
        <button type="submit">Atualizar</button>
    </form>
</div>
</body>
</html>


