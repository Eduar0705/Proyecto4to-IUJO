<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada - Error 404</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .error-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }
        
        .error-code {
            font-size: 6rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 0;
            line-height: 1;
        }
        
        .error-icon {
            color: #e74c3c;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .error-title {
            font-size: 1.8rem;
            margin: 1.5rem 0;
            color: #2c3e50;
        }
        
        .error-message {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            color: #6c757d;
        }
        
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            border-radius: 30px;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-container">
            <h1 class="error-code">4<i class="fas fa-ban error-icon"></i>4</h1>
            <h2 class="error-title">Página no encontrada</h2>
            <p class="error-message">Lo sentimos, la página que estás buscando no existe o ha sido movida a otra ubicación.</p>
            
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="./" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i> Volver al Inicio
                </a>
            </div>
            
            <hr class="my-4">
            
            <p class="text-muted small mt-3">
                &copy; <?php echo date('Y'); ?> Mi Sitio Web. Todos los derechos reservados.
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>