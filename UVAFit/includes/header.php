<?php
if (!isset($pageTitle)) {
    $pageTitle = 'UVA Fit';
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a href="index.php" class="brand">UVA Fit</a>
            <nav class="main-nav" aria-label="Menu principal">
                <ul>
                    <li><a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Início</a></li>
                    <li><a href="sobre.php" class="<?php echo $currentPage === 'sobre.php' ? 'active' : ''; ?>">Sobre</a></li>
                    <li><a href="servicos.php" class="<?php echo $currentPage === 'servicos.php' ? 'active' : ''; ?>">Serviços</a></li>
                    <li><a href="novidades.php" class="<?php echo $currentPage === 'novidades.php' ? 'active' : ''; ?>">Novidades</a></li>
                    <li><a href="contato.php" class="<?php echo $currentPage === 'contato.php' ? 'active' : ''; ?>">Contato</a></li>
                </ul>
            </nav>
        </div>
    </header>
