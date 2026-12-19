<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>

<body>
    <header>
        <h1>Aplikasi Modular PHP</h1>
        <p>Data Barang dengan OOP, Template, dan Routing</p>
    </header>
    <div class="layout">
        <?php include __DIR__ . "/sidebar.php"; ?>
        <main>
            <?php if (!empty($_SESSION["flash"])): ?>
                <div class="flash <?= e($_SESSION["flash"]["tipe"]) ?>">
                    <?= e($_SESSION["flash"]["pesan"]) ?>
                </div>
                <?php unset($_SESSION["flash"]); ?>
            <?php endif; ?>