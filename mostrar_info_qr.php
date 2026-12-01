<?php
include_once "model/conexion.php";

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    $sentencia = $bd->prepare("SELECT * FROM persona WHERE codigo = ?");
    $sentencia->execute([$id]);
    $alumno = $sentencia->fetch(PDO::FETCH_OBJ);

    if ($alumno) {
        $c1 = floatval($alumno->calificacion1);
        $c2 = floatval($alumno->calificacion2);
        $c3 = floatval($alumno->calificacion3);
        $c4 = floatval($alumno->calificacion4);
        $c5 = floatval($alumno->calificacion5);
        $promedio = ($c1 + $c2 + $c3 + $c4 + $c5) / 5;
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Información - <?php echo htmlspecialchars($alumno->nombre); ?></title>
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
            <style>
                body { 
                    background: #0a2540; 
                    font-family: 'Inter', sans-serif;
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 20px;
                }
                .card-info { 
                    border: none; 
                    border-radius: 24px; 
                    box-shadow: 0 20px 40px rgba(0,0,0,0.4); 
                    overflow: hidden;
                    max-width: 400px;
                    width: 100%;
                }
                .card-header { 
                    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); 
                    color: white; 
                    padding: 30px 20px;
                    text-align: center;
                    border-bottom: none;
                }
                .avatar-icon {
                    font-size: 3rem;
                    background: rgba(255,255,255,0.2);
                    border-radius: 50%;
                    width: 80px;
                    height: 80px;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    margin-bottom: 15px;
                }
                .card-body { padding: 30px; background: white; }
                .info-item {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 15px 0;
                    border-bottom: 1px solid #e2e8f0;
                    font-size: 1rem;
                }
                .info-item:last-child { border-bottom: none; }
                .info-label { color: #64748b; font-weight: 600; }
                .info-value { color: #0a2540; font-weight: 800; }
                .badge-promedio {
                    background: #dcfce7;
                    color: #166534;
                    padding: 6px 14px;
                    border-radius: 50px;
                    font-weight: 800;
                    font-size: 1.1rem;
                }
            </style>
        </head>
        <body>
            <div class="card card-info">
                <div class="card-header">
                    <div class="avatar-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h3 class="mb-1 fw-bold"><?php echo htmlspecialchars($alumno->nombre); ?></h3>
                    <p class="mb-0 opacity-75">ID: <?php echo htmlspecialchars($alumno->codigo); ?></p>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="info-label"><i class="bi bi-calendar-event me-2"></i>Edad</span>
                        <span class="info-value"><?php echo htmlspecialchars($alumno->edad); ?> años</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><i class="bi bi-star me-2"></i>Signo</span>
                        <span class="info-value"><?php echo htmlspecialchars($alumno->signo); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><i class="bi bi-bar-chart me-2"></i>Promedio</span>
                        <span class="badge-promedio"><?php echo number_format($promedio, 1); ?></span>
                    </div>
                    
                    <div class="alert alert-success mt-4 mb-0 text-center border-0" style="border-radius: 12px;">
                        <i class="bi bi-check-circle-fill me-1"></i> Alumno Registrado
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "<body style='background:#0a2540; color:white; text-align:center; padding-top:50px; font-family:sans-serif;'><h2>Alumno no encontrado</h2></body>";
    }
} else {
    echo "<body style='background:#0a2540; color:white; text-align:center; padding-top:50px; font-family:sans-serif;'><h2>ID no válido</h2></body>";
}
?>