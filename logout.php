<?php
require "header.php";
$stmt = $pdo->query("SELECT COUNT(*) total FROM servicos WHERE ativo = 1");
$total_servicos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$stmt = $pdo->query("SELECT COUNT(*) total FROM produtos WHERE ativo = 1");
$total_produtos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$stmt = $pdo->query("SELECT COUNT(*) total FROM avaliacoes WHERE aprovado = 1");
$total_avaliacoes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>
<section class="hero-panel">
    <div class="hero-copy">
        <span class="mini-badge">⚡ Empresa de eletricista para a tua PAP</span>
        <h1>Instalações, reparações e confiança para casa e negócio.</h1>
        <p>Projeto baseado na lógica do teu Módulo 16, mas adaptado ao tema de eletricista com visual profissional, formulários reais, loja, autenticação, comentários e área de gestão.</p>
        <div class="hero-actions">
            <a href="orcamento.php" class="btn-primary">Pedir orçamento</a>
            <a href="marcacao.php" class="btn-secondary">Marcar serviço</a>
        </div>
        <div class="hero-metrics">
            <div><strong><?= e($total_servicos) ?></strong><span>Serviços</span></div>
            <div><strong><?= e($total_produtos) ?></strong><span>Produtos</span></div>
            <div><strong><?= e($total_avaliacoes) ?></strong><span>Avaliações aprovadas</span></div>
        </div>
    </div>
    <div class="hero-visual"></div>
</section>
<section class="section-card">
    <h2 class="section-title">Destaques</h2>
    <div class="info-grid">
        <article><h3>Atendimento rápido</h3><p>Pedidos e marcações com formulários simples e organizados.</p></article>
        <article><h3>Área de utilizador</h3><p>Registo, verificação por token e login com separação cliente/admin.</p></article>
        <article><h3>Comentários reais</h3><p>Cada cliente pode deixar o seu comentário e a sua avaliação de 1 a 5 estrelas.</p></article>
    </div>
</section>
<?php require "footer.php"; ?>