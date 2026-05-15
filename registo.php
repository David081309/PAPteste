<?php
$titulo = 'Registo';
require "header.php";
$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($username == "" || $email == "" || $password == "" || $role == "") {
        $erro = "Preencha todos os campos";
    } else {
        $stmt = $pdo->prepare("SELECT id_utilizadores FROM utilizadores WHERE username = :username OR email = :email");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $token = bin2hex(random_bytes(4));

        if ($stmt->rowCount() > 0) {
            $erro = "Este username ou email já existe";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilizadores (username, email, password, role, token, verify) VALUES (:username, :email, :password, :role, :token, 0)");
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password_hash, PDO::PARAM_STR);
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
            $stmt->bindParam(':token', $token, PDO::PARAM_STR);
            $stmt->execute();

            $email_arg = escapeshellarg($email);
            $token_arg = escapeshellarg($token);
            $comando = "python email_token.py $email_arg $token_arg 2>&1";
            $output = shell_exec($comando);

            $sucesso = "Conta criada com sucesso. Verifique o email.";
        }
    }
}
?>
<body class="auth-page">
<div class="auth-card">
    <h1 class="section-title">Criar conta</h1>
    <?php if ($erro): ?><div class="alert-error"><?= e($erro) ?></div><?php endif; ?>
    <?php if ($sucesso): ?><div class="alert-success"><?= e($sucesso) ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
        <div class="form-group"><label>Username</label><input type="text" name="username" required class="form-control"></div>
        <div class="form-group"><label>Email</label><input type="text" name="email" required class="form-control"></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required class="form-control"></div>
        <div class="form-group">
            <label>Perfil</label>
            <select name="role" required class="form-select">
                <option value="" disabled selected>Selecionar perfil</option>
                <option value="cliente">Cliente</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">Registar</button>
    </form>
    <p>Já tem conta? <a href="login.php">Entrar</a></p>
</div>
<?php require "footer.php"; ?>