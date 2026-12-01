<?php
include 'phpqrcode/qrlib.php';
include_once "model/conexion.php";

$id = $_GET['id'] ?? null;
if (!$id) die('ID no especificado');

$stmt = $bd->prepare("SELECT * FROM persona WHERE codigo = ?");
$stmt->execute([$id]);
$alumno = $stmt->fetch(PDO::FETCH_OBJ);

if (!$alumno) die('El alumno no existe');

// Obtenemos las calificaciones
$c1 = $alumno->calificacion1;
$c2 = $alumno->calificacion2;
$c3 = $alumno->calificacion3;
$c4 = $alumno->calificacion4;
$c5 = $alumno->calificacion5;
$promedio = ($c1 + $c2 + $c3 + $c4 + $c5) / 5;

// =========================================================================
// TEXTO QUE IRÁ DENTRO DEL CÓDIGO QR (AL ESCANEARLO CON EL CELULAR)
// =========================================================================
$textoQR = "--- DATOS DEL ALUMNO ---\n";
$textoQR .= "Nombre: " . $alumno->nombre . "\n";
$textoQR .= "ID: " . $alumno->codigo . "\n";
$textoQR .= "Edad: " . $alumno->edad . " años\n";
$textoQR .= "Signo: " . $alumno->signo . "\n";
$textoQR .= "Calificaciones:\n";
$textoQR .= "- Cal 1: " . $c1 . "\n";
$textoQR .= "- Cal 2: " . $c2 . "\n";
$textoQR .= "- Cal 3: " . $c3 . "\n";
$textoQR .= "- Cal 4: " . $c4 . "\n";
$textoQR .= "- Cal 5: " . $c5 . "\n";
$textoQR .= "Promedio: " . round($promedio, 1) . "\n";
$textoQR .= "------------------------";

// Generamos la imagen del QR en memoria (Nivel M para soportar más texto)
ob_start();
QRcode::png($textoQR, null, QR_ECLEVEL_M, 8, 2);
$imagenQR = base64_encode(ob_get_clean());
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credencial QR - <?php echo htmlspecialchars($alumno->nombre); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { 
            background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); 
            font-family: 'Inter', sans-serif; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .btn-imprimir {
            background: #0d6efd; color: white; border: none; padding: 10px 24px;
            border-radius: 50px; font-weight: 600; box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
            transition: all 0.3s ease; margin-bottom: 25px;
        }
        .btn-imprimir:hover { background: #0b5ed7; transform: translateY(-2px); }
        
        .credencial { 
            max-width: 400px; width: 100%; background: white; border-radius: 24px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.08); overflow: hidden; position: relative;
        }
        .credencial-header {
            background: #0a2540; padding: 30px 20px 60px 20px; text-align: center; color: white;
        }
        .credencial-header h4 { margin: 0; font-weight: 800; font-size: 1.3rem; }
        .credencial-header p { margin: 5px 0 0; font-size: 0.85rem; opacity: 0.8; }
        
        .qr-wrapper { margin-top: -45px; display: flex; justify-content: center; }
        .qr-box {
            background: white; padding: 15px; border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); display: inline-block;
        }
        .qr-box img { width: 180px; height: 180px; display: block; }
        
        .datos { padding: 20px 30px 30px; }
        .dato { 
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid #e2e8f0; padding: 10px 0; font-size: 0.95rem; color: #475569;
        }
        .dato:last-child { border-bottom: none; }
        .dato b { color: #0a2540; font-weight: 600; text-align: right; }
        
        /* Estilos para las calificaciones */
        .seccion-califs {
            background: #f8fafc;
            border-radius: 12px;
            padding: 10px 15px;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
        }
        .calif-item {
            display: flex; justify-content: space-between;
            font-size: 0.85rem; color: #475569; padding: 4px 0;
        }
        .calif-item b { color: #0a2540; }
        
        .promedio-badge {
            background: #e0f2fe; color: #0284c7; padding: 4px 10px; border-radius: 8px; font-weight: 800;
        }
        
        @media print {
            body { background: white; padding: 0; display: block; }
            .btn-imprimir { display: none; }
            .credencial { box-shadow: none; border: 2px solid #0a2540; }
            .qr-wrapper { margin-top: 20px; }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-imprimir">
        <i class="bi bi-printer"></i> Imprimir Credencial
    </button>

    <div class="credencial">
        <div class="credencial-header">
            <h4><?php echo htmlspecialchars($alumno->nombre); ?></h4>
            <p>ID: <?php echo htmlspecialchars($alumno->codigo); ?></p>
        </div>
        
        <div class="qr-wrapper">
            <div class="qr-box">
                <img src="data:image/png;base64,<?php echo $imagenQR; ?>" alt="Código QR">
            </div>
        </div>

        <div class="datos">
            <div class="dato">
                <span><i class="bi bi-person-badge"></i> Edad:</span> 
                <b><?php echo htmlspecialchars($alumno->edad); ?> años</b>
            </div>
            <div class="dato">
                <span><i class="bi bi-star"></i> Signo:</span> 
                <b><?php echo htmlspecialchars($alumno->signo); ?></b>
            </div>

            <!-- SECCIÓN DE CALIFICACIONES -->
            <div class="seccion-califs">
                <div class="calif-item"><span>Calificación 1:</span> <b><?php echo $c1; ?></b></div>
                <div class="calif-item"><span>Calificación 2:</span> <b><?php echo $c2; ?></b></div>
                <div class="calif-item"><span>Calificación 3:</span> <b><?php echo $c3; ?></b></div>
                <div class="calif-item"><span>Calificación 4:</span> <b><?php echo $c4; ?></b></div>
                <div class="calif-item"><span>Calificación 5:</span> <b><?php echo $c5; ?></b></div>
            </div>

            <div class="dato" style="border-top: 2px dashed #cbd5e1; margin-top: 5px; padding-top: 15px;">
                <span><i class="bi bi-bar-chart"></i> Promedio Final:</span> 
                <b class="promedio-badge"><?php echo round($promedio, 1); ?></b>
            </div>
        </div>
    </div>
</body>
</html>