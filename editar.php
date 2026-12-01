<?php include 'template/header.php' ?>

<?php
    if(!isset($_GET['codigo'])){
        header('Location: index.php?mensaje=error');
        exit();
    }

    include_once 'model/conexion.php';
    $codigo = $_GET['codigo'];

    $sentencia = $bd->prepare("select * from persona where codigo = ?;");
    $sentencia->execute([$codigo]);
    $persona = $sentencia->fetch(PDO::FETCH_OBJ);
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    Editar datos:
                </div>
                <form class="p-4" method="POST" action="editarProceso.php">
                    <div class="mb-3">
                        <label class="form-label">Nombre: </label>
                        <input type="text" class="form-control" name="txtNombre" required 
                        value="<?php echo $persona->nombre; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Edad: </label>
                        <input type="number" class="form-control" name="txtEdad" autofocus required
                        value="<?php echo $persona->edad; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Signo: </label>
                        <input type="text" class="form-control" name="txtSigno" autofocus required
                        value="<?php echo $persona->signo; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificacion 1: </label>
                        <input type="number" class="form-control" name="txtCal1" min="0" max="10" required
                        value="<?php echo $persona->calificacion1; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificacion 2: </label>
                        <input type="number" class="form-control" name="txtCal2" min="0" max="10" required
                        value="<?php echo $persona->calificacion2; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificacion 3: </label>
                        <input type="number" class="form-control" name="txtCal3" min="0" max="10" required
                        value="<?php echo $persona->calificacion3; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificacion 4: </label>
                        <input type="number" class="form-control" name="txtCal4" min="0" max="10" required
                        value="<?php echo $persona->calificacion4; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificacion 5: </label>
                        <input type="number" class="form-control" name="txtCal5" min="0" max="10" required
                        value="<?php echo $persona->calificacion5; ?>">
                    </div>
                    <div class="d-grid">
                        <input type="hidden" name="codigo" value="<?php echo $persona->codigo; ?>">
                        <input type="submit" class="btn btn-primary" value="Editar">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php' ?>