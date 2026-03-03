<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prácticas PHP</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">

    <nav class="menu">
        <h1>Práctica PHP</h1>
        <a href="index.php?pagina=practica1" class="menu-link <?= (($_GET['pagina'] ?? '') === 'practica1') ? 'activo' : '' ?>">
            Práctica 1 - Reloj
        </a>
    </nav>
    <div class="contenido">
        <?php
        $pagina = $_GET['pagina'] ?? '';
        if ($pagina === 'practica1') {
            include 'practica1.php';
        } else {
            echo "<p class='bienvenida'>Selecciona una práctica del menú.</p>";
        }
        ?>
    </div>

</div>
</body>
</html>
