<?php include 'template/header.php' ?>

<?php
    include_once "model/conexion.php";
    $sentencia = $bd -> query("select * from persona");
    $persona = $sentencia->fetchAll(PDO::FETCH_OBJ);
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php if(isset($_GET['mensaje']) and $_GET['mensaje'] == 'falta'){ ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Error!</strong> Rellena todos los campos.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php } ?>
            <?php if(isset($_GET['mensaje']) and $_GET['mensaje'] == 'registrado'){ ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Registrado!</strong> Se agregaron los datos.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php } ?>   
            <?php if(isset($_GET['mensaje']) and $_GET['mensaje'] == 'error'){ ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Error!</strong> Vuelve a intentar.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php } ?>   
            <?php if(isset($_GET['mensaje']) and $_GET['mensaje'] == 'editado'){ ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Cambiado!</strong> Los datos fueron actualizados.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php } ?> 
            <?php if(isset($_GET['mensaje']) and $_GET['mensaje'] == 'eliminado'){ ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert"><strong>Eliminado!</strong> Los datos fueron borrados.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php } ?> 

            <div class="card">
                <!-- CABECERA CON LOS BOTONES DE ACCIÓN -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Lista de personas</span>
                    <div>
                        <a href="asistencias.php" class="btn btn-info btn-sm text-white me-2">
                            <i class="bi bi-list-check"></i> Ver Asistencias
                        </a>
                        <a href="buscaqr.php" class="btn btn-dark btn-sm">
                            <i class="bi bi-qr-code-scan"></i> Escanear QR
                        </a>
                    </div>
                </div>
                
                <div class="p-4">
                    <!-- BOTONES DE REPORTES Y XML -->
                    <div class="mb-3 d-flex gap-2 flex-wrap">
                        <a href="reporte_todos.php" target="_blank" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i> PDF Todos</a>
                        <a href="grafica_todos.php" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-bar-chart-fill"></i> Grafica General</a>
                        <a href="exportar_toda_bd.php" target="_blank" class="btn btn-secondary btn-sm"><i class="bi bi-database-fill-down"></i> XML Toda BD</a>
                        <a href="importar_xml.php" class="btn btn-success btn-sm"><i class="bi bi-filetype-xml"></i> Importar XML</a>
                        <a href="validar_xml.php" class="btn btn-warning btn-sm text-dark"><i class="bi bi-shield-check"></i> Validar XML</a>
                    </div>

                    <!-- TABLA DE ALUMNOS -->
                    <!-- Nota: Agregamos la columna de Calificaciones -->
                    <div class="table-responsive">
                        <table class="table align-middle table-hover" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>Edad</th>
                                    <th>Signo</th>
                                    <!-- Columna para las 5 calificaciones -->
                                    <th class="text-center">Calificaciones (1-5)</th>
                                    <th>Promedio</th>
                                    <th class="text-center">Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($persona as $dato){ 
                                    $c1 = $dato->calificacion1;
                                    $c2 = $dato->calificacion2;
                                    $c3 = $dato->calificacion3;
                                    $c4 = $dato->calificacion4;
                                    $c5 = $dato->calificacion5;
                                    $promedio = ($c1 + $c2 + $c3 + $c4 + $c5) / 5;
                                    $clase_badge = ($promedio < 7) ? 'bg-danger' : 'bg-success';
                                ?>
                                <tr>
                                    <td><?php echo $dato->codigo; ?></td>
                                    <td><?php echo $dato->nombre; ?></td>
                                    <td><?php echo $dato->edad; ?></td>
                                    <td><?php echo $dato->signo; ?></td>
                                    
                                    <!-- Aquí mostramos las calificaciones separadas por guiones -->
                                    <td class="text-center" style="color: #475569;">
                                        <?php echo $c1 . " - " . $c2 . " - " . $c3 . " - " . $c4 . " - " . $c5; ?>
                                    </td>
                                    
                                    <td><span class="badge <?php echo $clase_badge; ?>"><?php echo round($promedio,1); ?></span></td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <a class="text-success me-1" href="editar.php?codigo=<?php echo $dato->codigo; ?>" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                        
                                        <a onclick="return confirm('Estas seguro de eliminar?');" class="text-danger me-1" href="eliminar.php?codigo=<?php echo $dato->codigo; ?>" title="Eliminar"><i class="bi bi-trash"></i></a>
                                        
                                        <a class="text-primary me-1" href="pdf.php?codigo=<?php echo $dato->codigo; ?>" target="_blank" title="PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                        
                                        <!-- XML UNO POR UNO -->
                                        <a href="exportar_un_registro.php?tabla=persona&id=<?php echo $dato->codigo; ?>" target="_blank" style="text-decoration: underline;" class="me-2" title="XML">XML</a>

                                        <!-- QR UNO POR UNO -->
                                        <a href="generar_qr.php?id=<?php echo $dato->codigo; ?>" target="_blank" class="text-dark" title="Generar QR">
                                            <i class="bi bi-qr-code"></i> QR
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- FORMULARIO DE REGISTRO -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Ingresar datos:</div>
                <form class="p-4" method="POST" action="registrar.php">
                    <div class="mb-3">
                        <label class="form-label">Nombre: </label>
                        <input type="text" class="form-control" name="txtNombre" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Edad: </label>
                        <input type="number" class="form-control" name="txtEdad" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Signo: </label>
                        <input type="text" class="form-control" name="txtSigno" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificación 1: </label>
                        <input type="number" class="form-control" name="txtCal1" min="0" max="10" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificación 2: </label>
                        <input type="number" class="form-control" name="txtCal2" min="0" max="10" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificación 3: </label>
                        <input type="number" class="form-control" name="txtCal3" min="0" max="10" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificación 4: </label>
                        <input type="number" class="form-control" name="txtCal4" min="0" max="10" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificación 5: </label>
                        <input type="number" class="form-control" name="txtCal5" min="0" max="10" step="0.1" required>
                    </div>
                    <div class="d-grid">
                        <input type="hidden" name="oculto" value="1">
                        <input type="submit" class="btn btn-primary" value="Registrar">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php' ?>