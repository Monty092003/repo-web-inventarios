<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Sistema de Inventario CAYEJERO' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- CSS específico de la página -->
    <?php if (isset($cssFile) && !in_array($cssFile, ['bootstrap.min.css', 'all.min.css'])): ?>
        <link href="<?= asset('css/' . $cssFile) ?>" rel="stylesheet">
    <?php elseif (!isset($cssFile)): ?>
        <link href="<?= asset('css/dashboard.css') ?>" rel="stylesheet">
    <?php endif; ?>
    
    <!-- CSS adicionales opcionales -->
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ((array)$additionalCSS as $css): ?>
            <?php if (!in_array($css, ['bootstrap.min.css', 'all.min.css'])): ?>
                <link href="<?= asset('css/' . $css) ?>" rel="stylesheet">
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Estilos inline personalizados -->
    <?php if (isset($inlineStyles)): ?>
        <style><?= $inlineStyles ?></style>
    <?php endif; ?>
    
    <!-- Estilos de respaldo para asegurar layout básico -->
    <style>
        body {
            background-color: #f5f5f5;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .container-fluid {
            max-width: 100%;
            padding: 1rem;
        }
        .card {
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        .card-body {
            padding: 1.5rem;
        }
        .metric-card {
            transition: transform 0.2s;
        }
        .metric-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
