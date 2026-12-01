<?php
include_once "model/conexion.php";
$sentencia = $bd->query("SELECT * FROM persona ORDER BY codigo ASC");
$personas = $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Imprimir QR de Alumnos</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f1f5f9; }
        .no-print { text-align: center; margin-bottom: 20px; }
        .no-print button, .no-print a {
            display: inline-block; padding: 10px 20px; margin: 0 5px;
            background: #0a2540; color: white; border: none;
            border-radius: 6px; cursor: pointer; text-decoration: none;
            font-size: 14px;
        }
        .no-print a { background: #64748b; }
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            max-width: 900px;
            margin: 0 auto;
        }
        .qr-card {
            background: white;
            border: 2px dashed #94a3b8;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            page-break-inside: avoid;
        }
        .qr-card img { width: 150px; height: 150px; display: block; margin: 0 auto 8px; }
        .qr-card .nombre { font-size: 12px; font-weight: bold; color: #0a2540; margin: 4px 0; }
        .qr-card .codigo { font-size: 11px; color: #64748b; }
        @media print {
            body { background: white; padding: 0; }
            .no-print { display: none; }
            .grid { gap: 8px; }
            .qr-card { border: 1px solid #cbd5e1; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Imprimir Todos los QR</button>
        <a href="index.php">← Volver al CRUD</a>
    </div>

    <?php if (count($personas) === 0) { ?>
        <p style="text-align:center; color:#64748b;">No hay alumnos registrados.</p>
    <?php } else { ?>
        <div class="grid">
            <?php foreach ($personas as $p) { ?>
                <div class="qr-card">
                    <img src="generar_qr.php?codigo=<?php echo urlencode($p->codigo); ?>" alt="QR">
                    <div class="nombre"><?php echo htmlspecialchars($p->nombre); ?></div>
                    <div class="codigo">Código: <?php echo htmlspecialchars($p->codigo); ?></div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</body>
</html>