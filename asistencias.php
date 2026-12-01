<?php include 'template/header.php' ?>

<?php
    include_once "model/conexion.php";
    
    // Hacemos un JOIN por si acaso, pero ahora leemos directo de asistencia
    $sentencia = $bd->query("
        SELECT a.id, a.codigo_persona, a.nombre, a.edad, a.promedio, a.fecha_hora, p.signo 
        FROM asistencia a 
        LEFT JOIN persona p ON a.codigo_persona = p.codigo 
        ORDER BY a.fecha_hora DESC
    ");
    $asistencias = $sentencia->fetchAll(PDO::FETCH_OBJ);
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Historial de Asistencias</h5>
                    <a href="index.php" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-house"></i> Volver al Listado
                    </a>
                </div>
                <div class="p-4">
                    <?php if (count($asistencias) === 0) { ?>
                        <div class="alert alert-info text-center mb-0">
                            Aún no hay asistencias registradas.
                        </div>
                    <?php } else { ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>ID / Código</th>
                                        <th>Nombre</th>
                                        <th>Edad</th>
                                        <th>Promedio</th>
                                        <th>Signo</th>
                                        <th>Fecha y Hora de Entrada</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($asistencias as $a) { ?>
                                    <tr>
                                        <td><?php echo $a->id; ?></td>
                                        <td><span class="badge bg-primary"><?php echo $a->codigo_persona; ?></span></td>
                                        <td class="fw-semibold"><?php echo htmlspecialchars($a->nombre); ?></td>
                                        <td><?php echo $a->edad ? $a->edad . ' años' : '-'; ?></td>
                                        <td>
                                            <?php 
                                                // Pintamos el promedio de verde o rojo según la calificación
                                                $color_promedio = ($a->promedio < 7) ? 'text-danger' : 'text-success';
                                            ?>
                                            <span class="fw-bold <?php echo $color_promedio; ?>">
                                                <?php echo $a->promedio ? $a->promedio : '-'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($a->signo); ?></td>
                                        <td>
                                            <i class="bi bi-calendar-check text-success"></i>
                                            <?php echo date('d/m/Y H:i:s', strtotime($a->fecha_hora)); ?>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php' ?>