<?php
$titulo = 'Avaliações';
require "header.php";
$sucesso = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO avaliacoes (nome, email, estrelas, comentario, aprovado, data_criacao) VALUES (?, ?, ?, ?, 0, NOW())");
    $stmt->execute([
        trim($_POST['nome'] ?? ''),
        trim($_POST['email'] ?? ''),
        (int)($_POST['estrelas'] ?? 5),
        trim($_POST['comentario'] ?? '')
    ]);
    $sucesso = 'Avaliação enviada. Ficará visível após aprovação.';
}
$lista = $pdo->query("SELECT * FROM avaliacoes WHERE aprovado = 1 ORDER BY id_avaliacao DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="section-card">
    <h1 class="section-title">Avaliações dos clientes</h1>
    <?php if ($sucesso): ?><div class="alert-success"><?= e($sucesso) ?></div><?php endif; ?>
    <form method="post" class="form-shell" style="margin:0 0 24px 0;">
        <div class="form-group"><label>Nome</label><input type="text" name="nome" required class="form-control"></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required class="form-control"></div>
        <div class="form-group"><label>Estrelas</label><select name="estrelas" class="form-select"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select></div>
        <div class="form-group"><label>Comentário</label><textarea name="comentario" required class="form-control"></textarea></div>
        <button type="submit" class="btn-primary">Enviar avaliação</button>
    </form>
    <div class="reviews-grid">
        <?php foreach ($lista as $a): ?>
            <article class="review-card">
                <h3><?= e($a['nome']) ?></h3>
                <div class="rating"><?= str_repeat('★', (int)$a['estrelas']) ?></div>
                <p><?= e($a['comentario']) ?></p>
                <p class="small-text"><?= e($a['email']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require "footer.php"; ?>