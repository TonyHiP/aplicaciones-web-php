<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto PHP</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <?php
        $seccion_activa = isset($_GET['seccion']) ? $_GET['seccion'] : 'inicio';
        ?>
        <nav>
            <ul>
                <li><strong>Lorem Ipsum (no se que poner aqui XD)</strong></li>
            </ul>
            <ul>
                <li><a href="index.php?seccion=inicio"
                        style="<?php echo $seccion_activa === 'inicio' ? 'font-weight: bold; text-decoration: underline;' : ''; ?>">Inicio</a>
                </li>
                <li><a href="index.php?seccion=unidades"
                        style="<?php echo $seccion_activa === 'unidades' ? 'font-weight: bold; text-decoration: underline;' : ''; ?>">Unidades</a>
                </li>
                <li><a href="index.php?seccion=contacto"
                        style="<?php echo $seccion_activa === 'contacto' ? 'font-weight: bold; text-decoration: underline;' : ''; ?>">Contacto</a>
                </li>
            </ul>
        </nav>
        <?php if (!empty($nombre) && !empty($correo)): ?>
            <article
                style="border: 1px solid #2e7d32; border-left: 6px solid #2e7d32; padding: 15px; margin-top: 15px; border-radius: 4px; background-color: #e8f5e9;">
                <strong style="color: #2e7d32; display: block; margin-bottom: 5px;">Datos enviados con éxito</strong>
                <p style="margin-bottom: 5px;">Nombre: <?php echo htmlspecialchars($nombre); ?></p>
                <p style="margin-bottom: 0;">Correo: <?php echo htmlspecialchars($correo); ?></p>
            </article>
        <?php endif; ?>
    </header>
    <main>