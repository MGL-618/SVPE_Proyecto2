<?php
require_once 'Generador.php';
$resultados = null;
if ($_POST) {
    $gen = new Generador();
    $resultados = $gen->calcular($_POST['x0'], $_POST['a'], $_POST['c'], $_POST['m'], $_POST['n']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SVPE - Sistema de Validación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light pb-5">
    <div class="container mt-5">
        <h2 class="text-center">SVPE: Validación de Procesos Estocásticos</h2>
        <div class="card shadow-sm p-4 mb-4">
            <form method="POST" class="row g-3">
                <div class="col-md-2"><label>Semilla (X0)</label><input type="number" name="x0" class="form-control" value="27" required></div>
                <div class="col-md-2"><label>Constante (a)</label><input type="number" name="a" class="form-control" value="17" required></div>
                <div class="col-md-2"><label>Constante (c)</label><input type="number" name="c" class="form-control" value="43" required></div>
                <div class="col-md-3"><label>Módulo (m)</label><input type="number" name="m" class="form-control" value="100" required></div>
                <div class="col-md-3"><label>Cantidad (n)</label><input type="number" name="n" class="form-control" value="50" required></div>
                <div class="col-12 text-center mt-3"><button type="submit" class="btn btn-primary w-50">Generar y Validar</button></div>
            </form>
        </div>

        <?php if ($resultados): ?>
            <div class="alert <?php echo $resultados['confiable'] ? 'alert-success' : 'alert-danger'; ?> text-center">
                <h3><?php echo $resultados['confiable'] ? '✅ PROCESO CONFIABLE' : '❌ PROCESO RECHAZADO'; ?></h3>
                <p>Estadístico Ji-Cuadrada: <strong><?php echo $resultados['estadistico']; ?></strong> (Umbral: 9.48)</p>
            </div>

            <div class="row">
                <div class="col-md-7">
                    <div class="card p-3 shadow-sm"><canvas id="grafica"></canvas></div>
                </div>
                <div class="col-md-5">
                    <div class="card p-3 shadow-sm" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm">
                            <thead><tr><th>n</th><th>ri</th></tr></thead>
                            <tbody>
                                <?php foreach ($resultados['series'] as $r): ?>
                                    <tr><td><?php echo $r['n']; ?></td><td><?php echo $r['ri']; ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <script>
                new Chart(document.getElementById('grafica'), {
                    type: 'bar',
                    data: {
                        labels: ['0.0-0.2', '0.2-0.4', '0.4-0.6', '0.6-0.8', '0.8-1.0'],
                        datasets: [{
                            label: 'Frecuencia Observada',
                            data: <?php echo json_encode($resultados['frecuencias']); ?>,
                            backgroundColor: 'rgba(54, 162, 235, 0.6)'
                        }]
                    }
                });
            </script>
        <?php endif; ?>
    </div>
</body>
</html>