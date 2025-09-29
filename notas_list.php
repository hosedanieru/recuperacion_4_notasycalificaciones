<?php
require_once 'functions.php';

$notas = fetchAll("SELECT n.id, e.nombre as estudiante, c.nombre as curso, n.nota
                   FROM notas n
                   JOIN estudiantes e ON n.estudiante_id=e.id
                   JOIN cursos c ON n.curso_id=c.id");

$promedios = fetchAll("SELECT c.nombre as curso, AVG(n.nota) as promedio
                       FROM notas n
                       JOIN cursos c ON n.curso_id=c.id
                       GROUP BY c.nombre");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Notas y Calificaciones</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <h1>Notas</h1>
  <a href="notas_add.php">Agregar nota</a> |
  <a href="notas_pdf.php">Generar boletines</a>
  
  <table border="1" cellpadding="6">
    <tr><th>Estudiante</th><th>Curso</th><th>Nota</th></tr>
    <?php foreach($notas as $n): ?>
      <tr>
        <td><?= $n['estudiante'] ?></td>
        <td><?= $n['curso'] ?></td>
        <td><?= $n['nota'] ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  
  <h2>Promedio por curso</h2>
  <canvas id="chart"></canvas>
  <script>
    const data = {
      labels: [<?php foreach($promedios as $p){ echo "'".$p['curso']."',"; } ?>],
      datasets: [{
        label: 'Promedio',
        data: [<?php foreach($promedios as $p){ echo $p['promedio'].","; } ?>],
        backgroundColor: 'orange'
      }]
    };
    new Chart(document.getElementById('chart'), {type:'bar', data:data});
  </script>
</body>
</html>
