<?php include 'template/header.php' ?>
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-8">
    <div class="card">
        <div class="card-header">Importar Calificaciones desde XML</div>
        <div class="p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Selecciona XML:</label>
                    <input type="file" class="form-control" name="archivo_xml" accept=".xml" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="importar" class="btn btn-success"><i class="bi bi-filetype-xml"></i> Importar</button>
                </div>
            </form>

            <hr>
            <p class="text-muted small">Formato esperado:</p>
            <pre class="bg-light p-2 small">&lt;personas&gt;
  &lt;persona&gt;
    &lt;nombre&gt;Juan&lt;/nombre&gt;
    &lt;edad&gt;20&lt;/edad&gt;
    &lt;signo&gt;Aries&lt;/signo&gt;
    &lt;calificacion1&gt;8&lt;/calificacion1&gt;
    &lt;calificacion2&gt;9&lt;/calificacion2&gt;
    &lt;calificacion3&gt;7&lt;/calificacion3&gt;
    &lt;calificacion4&gt;8&lt;/calificacion4&gt;
    &lt;calificacion5&gt;9&lt;/calificacion5&gt;
  &lt;/persona&gt;
&lt;/personas&gt;</pre>

            <?php
            if(isset($_POST['importar'])){
                include_once "model/conexion.php";
                if($_FILES['archivo_xml']['error'] == 0){
                    $xml = simplexml_load_file($_FILES['archivo_xml']['tmp_name']);
                    $importados = 0;
                    $errores = 0;

                    echo '<table class="table table-sm mt-3"><thead><tr><th>Nombre</th><th>C1</th><th>C2</th><th>C3</th><th>C4</th><th>C5</th><th>Promedio</th><th>Estado</th></tr></thead><tbody>';

                    foreach($xml->persona as $p){
                        $nombre = (string)$p->nombre;
                        $edad = (int)$p->edad;
                        $signo = (string)$p->signo;
                        $c1 = (float)$p->calificacion1;
                        $c2 = (float)$p->calificacion2;
                        $c3 = (float)$p->calificacion3;
                        $c4 = (float)$p->calificacion4;
                        $c5 = (float)$p->calificacion5;

                        // Calcula promedio
                        $promedio = ($c1+$c2+$c3+$c4+$c5)/5;
                        $badge = $promedio < 7 ? 'bg-danger' : 'bg-success';

                        try{
                            $sentencia = $bd->prepare("INSERT INTO persona(nombre,edad,signo,calificacion1,calificacion2,calificacion3,calificacion4,calificacion5) VALUES (?,?,?,?,?,?,?,?)");
                            $sentencia->execute([$nombre,$edad,$signo,$c1,$c2,$c3,$c4,$c5]);
                            $importados++;
                            echo "<tr><td>$nombre</td><td>$c1</td><td>$c2</td><td>$c3</td><td>$c4</td><td>$c5</td><td><span class='badge $badge'>".round($promedio,1)."</span></td><td class='text-success'>OK</td></tr>";
                        } catch(Exception $e){
                            $errores++;
                            echo "<tr><td>$nombre</td><td colspan='6'>Error: ".$e->getMessage()."</td><td class='text-danger'>Error</td></tr>";
                        }
                    }
                    echo '</tbody></table>';
                    echo "<div class='alert alert-info'>Importados: $importados | Errores: $errores</div>";
                }
            }
            ?>
            <a href="index.php" class="btn btn-secondary btn-sm mt-2">Volver al index</a>
        </div>
    </div>
</div>
</div>
</div>
<?php include 'template/footer.php' ?>