<?php
require __DIR__ . '/config/db.php';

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
        $stmt = $pdo->prepare('INSERT INTO users (name, email, phone) VALUES (?, ?, ?)');
        try {
            $stmt->execute([$name, $email, $phone]);
            header('Location: index.php?msg=' . urlencode('Usuário criado com sucesso!') . '&type=success');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Erro ao salvar usuário: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Usuário</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Novo Usuário</h1>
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
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>
        <div class="field">
            <label for="phone">Telefone</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
        </div>
        <button type="submit">Salvar</button>
    </form>
</div>
</body>
</html>


