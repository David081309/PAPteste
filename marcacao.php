<?php
$titulo = 'Login';
require "header.php";
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($username == "" || $email == "" || $password == "" || $role == "") {
        $erro = "Preencha todos os campos";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilizadores WHERE username = ? AND email = ? AND role = ? AND verify = 1");
        $stmt->execute([$username, $email, $role]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            if ($user['role'] === 'admin') {
                header("Location: admin/painel_admin.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $erro = "Credenciais ou perfil inválidos";
        }
    }
}
?>
<body class="auth-page">
<div class="auth-card">
    <h1 class="section-title">Login</h1>
    <?php if ($erro): ?><div class="alert-error"><?= e($erro) ?></div><?php endif; ?>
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
        <button type="submit" class="btn-primary">Entrar</button>
    </form>
</div>
<?php require "footer.php"; ?>