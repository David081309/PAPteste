<?php $titulo = 'Serviços'; require "header.php"; $stmt = $pdo->query("SELECT * FROM servicos WHERE ativo = 1 ORDER BY id_servico DESC"); $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC); ?>
<section class="section-card">
    <h1 class="section-title">Serviços</h1>
    <div class="info-grid">
        <?php foreach ($servicos as $s): ?>
            <article>
                <h3><?= e($s['titulo']) ?></h3>
                <p><?= e($s['descricao']) ?></p>
                <p class="price">Desde <?= e(number_format($s['preco_base'], 2, ',', '.')) ?>€</p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require "footer.php"; ?>