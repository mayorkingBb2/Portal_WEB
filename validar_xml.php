<?php include 'template/header.php' ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <!-- Alertas de estado -->
            <?php if(isset($_GET['resultado']) && $_GET['resultado'] == 'valido'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>¡XML Válido!</strong> El archivo tiene una estructura correcta y pasó la validación.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['resultado']) && $_GET['resultado'] == 'invalido'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>¡Error de Validación!</strong> El archivo XML está mal formado o no cumple con la estructura esperada: 
                    <br><small><?php echo htmlspecialchars(isset($_GET['msg']) ? $_GET['msg'] : 'Estructura incorrecta'); ?></small>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Validar Archivo XML</span>
                    <a href="index.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver</a>
                </div>
                <form class="p-4" action="procesar_validacion.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="archivoXML" class="form-label">Selecciona tu archivo XML descargado:</label>
                        <input type="file" class="form-control" name="archivoXML" accept=".xml" required>
                        <div class="form-text">Sube un archivo XML generado previamente desde el sistema para verificar su integridad.</div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Validar XML</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<?php include 'template/footer.php' ?>