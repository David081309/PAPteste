<?php
$titulo = 'Contactos';
require "header.php";
$enviado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($nome !== '' && $email !== '' && $mensagem !== '') {
        $stmt = $pdo->prepare("INSERT INTO contactos (nome, email, assunto, mensagem, data_envio) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$nome, $email, $assunto, $mensagem]);

        $email_arg = escapeshellarg($email);
        $assunto_arg = escapeshellarg($assunto !== '' ? $assunto : 'Contacto ElectroLuz');
        $mensagem_arg = escapeshellarg($mensagem);
        $comando = "python Email.py $email_arg $assunto_arg $mensagem_arg 2>&1";
        $output = shell_exec($comando);
        $enviado = true;
    }
}
?>
<body class="contact-page">
<div class="contact-container">
    <?php if (isset($_SESSION['user'])): ?>
        <div class="contact-user"><span class="user-badge">Olá, <?= e($_SESSION['user']['username']) ?></span></div>
    <?php endif; ?>
    <h2 class="section-title">Envie-nos uma mensagem</h2>
    <?php if ($enviado): ?><div class="alert-success">Mensagem enviada com sucesso.</div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Nome</label><input type="text" name="nome" required class="form-control"></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required class="form-control"></div>
        <div class="form-group"><label>Assunto</label><input type="text" name="assunto" class="form-control"></div>
        <div class="form-group"><label>Mensagem</label><textarea name="mensagem" rows="5" class="form-control"></textarea></div>
        <button type="submit" class="btn-primary">Enviar Mensagem</button>
    </form>
</div>
<?php require "footer.php"; ?>