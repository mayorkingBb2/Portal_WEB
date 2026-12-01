<?php include 'template/header.php'; ?>

<?php
    include_once "model/conexion.php";
    $sentencia = $bd->query("SELECT * FROM persona");
    $personas = $sentencia->fetchAll(PDO::FETCH_OBJ);
    $personasJson = json_encode($personas ? $personas : []);
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-camera-video"></i> Escáner QR</h5>
                </div>
                <div class="card-body text-center p-4">
                    <div id="reader" style="width: 100%; border-radius: 8px; overflow: hidden; background: #000;"></div>
                    <div id="scanner-status" class="mt-3 text-muted small">
                        Apunta la cámara hacia el código QR.
                    </div>
                    <div class="mt-3">
                        <button id="btnReiniciar" class="btn btn-outline-secondary btn-sm" style="display: none;">
                            <i class="bi bi-arrow-repeat"></i> Escanear Otro
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-person-badge"></i> Resultado</h5>
                </div>
                <div class="card-body p-4">
                    
                    <div id="resultado-vacio" class="text-center text-muted py-5">
                        <i class="bi bi-qr-code-scan display-4 text-secondary mb-3"></i>
                        <p class="lead mb-0">Esperando escaneo...</p>
                    </div>

                    <div id="resultado-datos" style="display: none;">
                        <div id="alerta-estado" class="alert alert-success d-flex align-items-center mb-4" role="alert">
                            <i class="bi bi-check-circle-fill flex-shrink-0 me-2 fs-4"></i>
                            <div><strong>¡Asistencia Registrada!</strong></div>
                        </div>

                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted fw-bold">Código / ID:</span>
                                <span id="val-codigo" class="badge bg-primary fs-6"></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted fw-bold">Nombre:</span>
                                <span id="val-nombre" class="fw-semibold text-dark"></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted fw-bold">Edad:</span>
                                <span id="val-edad" class="text-dark"></span>
                            </li>
                            
                            <!-- NUEVA SECCIÓN: Calificaciones -->
                            <li class="list-group-item py-3 bg-light">
                                <span class="text-muted fw-bold d-block mb-2">Calificaciones:</span>
                                <div class="d-flex justify-content-between small">
                                    <span>Cal 1: <b id="val-c1">-</b></span>
                                    <span>Cal 2: <b id="val-c2">-</b></span>
                                    <span>Cal 3: <b id="val-c3">-</b></span>
                                    <span>Cal 4: <b id="val-c4">-</b></span>
                                    <span>Cal 5: <b id="val-c5">-</b></span>
                                </div>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted fw-bold">Promedio:</span>
                                <span id="val-promedio" class="text-dark fw-bold"></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 bg-light">
                                <span class="text-success fw-bold"><i class="bi bi-clock-history"></i> Fecha y Hora:</span>
                                <span id="val-fecha" class="text-dark fw-bold">Cargando...</span>
                            </li>
                        </ul>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-house"></i> Volver
                            </a>
                        </div>
                    </div>

                    <div id="resultado-error" style="display: none;" class="text-center py-4">
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle-fill fs-3 mb-2 d-block"></i>
                            <strong>No encontrado:</strong> El QR escaneado no corresponde a ningún registro.
                        </div>
                        <p class="text-muted small" id="codigo-leido-texto"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    const personasDB = JSON.parse('<?php echo addslashes($personasJson); ?>');
    let html5QrcodeScanner = null;

    function onScanSuccess(decodedText, decodedResult) {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear().catch(error => console.error(error));
        }

        document.getElementById('btnReiniciar').style.display = 'inline-block';
        document.getElementById('scanner-status').innerHTML = '<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> ¡QR escaneado!</span>';

        // LÓGICA SALVAVIDAS: Detecta si el QR tiene una URL (nuevo formato) o solo el número (viejo formato)
        let idLeido = decodedText.trim();
        
        // Si el QR tiene la URL de tu sistema (ej. http://.../mostrar_info_qr.php?id=98)
        if (idLeido.includes('id=')) {
            // Extraemos solo el número del final
            let partes = idLeido.split('id=');
            idLeido = partes[1].split('&')[0]; // Por si hay más parámetros después
        } else if (idLeido.startsWith('{')) {
            // Si el QR es un JSON (por si acaso)
            try {
                let json = JSON.parse(idLeido);
                if (json.id) idLeido = String(json.id).trim();
            } catch(e) {}
        }
        
        // Buscamos al alumno en la base de datos local (traída por PHP)
        let alumno = personasDB.find(p => String(p.codigo).trim() === idLeido);

        const divVacio = document.getElementById('resultado-vacio');
        const divDatos = document.getElementById('resultado-datos');
        const divError = document.getElementById('resultado-error');

        divVacio.style.display = 'none';

        if (alumno) {
            divDatos.style.display = 'block';
            divError.style.display = 'none';

            let c1 = parseFloat(alumno.calificacion1) || 0;
            let c2 = parseFloat(alumno.calificacion2) || 0;
            let c3 = parseFloat(alumno.calificacion3) || 0;
            let c4 = parseFloat(alumno.calificacion4) || 0;
            let c5 = parseFloat(alumno.calificacion5) || 0;
            let promedio = (c1 + c2 + c3 + c4 + c5) / 5;

            // Mostramos los datos en pantalla
            document.getElementById('val-codigo').innerText = alumno.codigo;
            document.getElementById('val-nombre').innerText = alumno.nombre;
            document.getElementById('val-edad').innerText = alumno.edad + ' años';
            document.getElementById('val-c1').innerText = c1;
            document.getElementById('val-c2').innerText = c2;
            document.getElementById('val-c3').innerText = c3;
            document.getElementById('val-c4').innerText = c4;
            document.getElementById('val-c5').innerText = c5;
            document.getElementById('val-promedio').innerText = promedio.toFixed(1);

            // Preparamos los datos para enviar al PHP e insertar en la Base de Datos
            let datosParaGuardar = {
                id: String(alumno.codigo).trim(),
                nombre: alumno.nombre,
                edad: alumno.edad,
                c1: c1,
                c2: c2,
                c3: c3,
                c4: c4,
                c5: c5,
                promedio: promedio.toFixed(1)
            };

            fetch('registrar_asistencia.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datosParaGuardar)
            })
            .then(response => response.json())
            .then(data => {
                let alerta = document.getElementById('alerta-estado');
                if (data.status === 'success') {
                    alerta.className = 'alert alert-success d-flex align-items-center mb-4';
                    alerta.innerHTML = '<i class="bi bi-check-circle-fill flex-shrink-0 me-2 fs-4"></i><div><strong>¡Asistencia Registrada!</strong></div>';
                    document.getElementById('val-fecha').innerText = data.fecha;
                } else {
                    alerta.className = 'alert alert-warning d-flex align-items-center mb-4';
                    alerta.innerHTML = '<i class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2 fs-4"></i><div><strong>Atención:</strong> ' + data.mensaje + '</div>';
                    document.getElementById('val-fecha').innerText = 'No guardado';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('val-fecha').innerText = 'Error de conexión';
            });
        } else {
            document.getElementById('codigo-leido-texto').innerText = `Contenido leído: "${decodedText}"`;
            divDatos.style.display = 'none';
            divError.style.display = 'block';
        }
    }

    function iniciarEscaner() {
        document.getElementById('resultado-vacio').style.display = 'block';
        document.getElementById('resultado-datos').style.display = 'none';
        document.getElementById('resultado-error').style.display = 'none';
        document.getElementById('btnReiniciar').style.display = 'none';
        document.getElementById('scanner-status').innerHTML = 'Apunta la cámara hacia el código QR.';

        html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: { width: 250, height: 250 }, aspectRatio: 1.0 }, false);
        html5QrcodeScanner.render(onScanSuccess, () => {});
    }

    document.addEventListener('DOMContentLoaded', function () {
        iniciarEscaner();
        document.getElementById('btnReiniciar').addEventListener('click', iniciarEscaner);
    });
</script>

<?php include 'template/footer.php'; ?>