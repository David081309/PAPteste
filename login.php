<?php require_once "db.php"; ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo) ? e($titulo) : 'ElectroLuz' ?></title>
    <link rel="stylesheet" href="assets/CSS.css">
</head>
<body>
<header class="site-topbar">
    <div class="site-wrap topbar-inner">
        <a href="index.php" class="brand-logo">ElectroLuz</a>
        <nav class="main-nav">
            <a href="index.php">Início</a>
            <a href="sobre.php">Sobre</a>
            <a href="servicos.php">Serviços</a>
            <a href="produtos.php">Produtos</a>
            <a href="orcamento.php">Orçamento</a>
            <a href="marcacao.php">Marcação</a>
            <a href="avaliacoes.php">Avaliações</a>
            <a href="contactos.php">Contactos</a>
            <?php if (is_logged_in()): ?>
                <?php if (is_admin()): ?><a href="admin/painel_admin.php">Admin</a><?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="registo.php">Registo</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="site-wrap">