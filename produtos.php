<?php $titulo = 'Produtos'; require "header.php"; $stmt = $pdo->query("SELECT * FROM produtos WHERE ativo = 1 ORDER BY id_produto DESC"); $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC); ?>
<section class="section-card">
    <h1 class="section-title">Produtos</h1>
    <div class="products-grid">
        <?php foreach ($produtos as $p): ?>
            <article class="product-card">
                <h3><?= e($p['nome']) ?></h3>
                <p><?= e($p['descricao']) ?></p>
                <p class="price"><?= e(number_format($p['preco'], 2, ',', '.')) ?>€</p>
                <p class="small-text">Stock: <?= e($p['stock']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require "footer.php"; ?>