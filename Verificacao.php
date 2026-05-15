<?php
$titulo = 'Verificação';
require "header.php";
$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $token_input = trim($_POST['token'] ?? '');

    if ($email === "" || $token_input === "") {
        $erro = "Preencha o email e o token.";
    } else {
        $stmt = $pdo->prepare("SELECT id_utilizadores, token FROM utilizadores WHERE email = :email AND verify = 0");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            $erro = "Conta não encontrada ou já verificada.";
        } else {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $token_input = strtolower(trim($token_input));
            $token_db = strtolower(trim($row['token']));

            if (hash_equals($token_db, $token_input)) {
                $upd = $pdo->prepare("UPDATE utilizadores SET verify = 1 WHERE id_utilizadores = :id_utilizadores");
                $upd->bindParam(':id_utilizadores', $row['id_utilizadores'], PDO::PARAM_INT);
                $upd->execute();
                $sucesso = "Conta verificada com sucesso! Já pode fazer login.";
            } else {
                $erro = "Token incorreto.";
            }
        }
    }
}
?>
<body class="auth-page">
<div class="auth-card">
    <h1 class="section-title">Verificação de conta</h1>
    <p class="small-text">Introduza o email e o token que recebeu para ativar a conta.</p>
    <?php if ($erro): ?><div class="alert-error"><?= e($erro) ?></div><?php endif; ?>
    <?php if ($sucesso): ?>
        <div class="alert-success"><?= e($sucesso) ?></div>
        <a href="login.php" class="btn-primary">Ir para login</a>
    <?php else: ?>
        <form method="post" autocomplete="off">
            <div class="form-group"><label>Email</label><input type="email" name="email" required class="form-control" value="<?= e($_POST['email'] ?? '') ?>"></div>
            <div class="form-group"><label>Token</label><input type="text" name="token" required class="form-control" value="<?= e($_POST['token'] ?? '') ?>"></div>
            <button type="submit" class="btn-primary">Verificar conta</button>
        </form>
    <?php endif; ?>
</div>
<?php require "footer.php"; ?>