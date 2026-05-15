<?php
require_once "../db.php";

if (!is_admin()) {
    header("Location: ../login.php");
    exit();
}

$lista = $pdo
    ->query("SELECT * FROM contactos ORDER BY id_contacto DESC")
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos</title>
    <link rel="stylesheet" href="../assets/CSS.css">
</head>
<body>
    <main class="site-wrap">
        <section class="section-card">
            <h1 class="section-title">Contactos</h1>

            <div class="table-wrap">
                <table class="simple-table">
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Assunto</th>
                        <th>Mensagem</th>
                    </tr>

                    <?php foreach ($lista as $item): ?>
                        <tr>
                            <td><?= e($item['nome']) ?></td>
                            <td><?= e($item['email']) ?></td>
                            <td><?= e($item['assunto']) ?></td>
                            <td><?= e($item['mensagem']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </section>
    </main>
</body>
</html>