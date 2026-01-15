<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="mb-4">
                    <i class="fas fa-exclamation-triangle text-warning" style="font-size: 5rem;"></i>
                </div>
                
                <h1 class="h2 mb-3">Página no encontrada</h1>
                <p class="text-muted mb-4">
                    La página que busca no existe o ha sido movida.
                </p>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i>
                        Ir al Dashboard
                    </a>
                    <a href="<?php echo BASE_URL; ?>/utensilios" class="btn btn-outline-secondary">
                        <i class="fas fa-utensils me-2"></i>
                        Ver Utensilios
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>