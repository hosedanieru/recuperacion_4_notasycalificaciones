<?php
require_once 'functions.php';

$estudiantes = fetchAll("SELECT * FROM estudiantes");
$cursos = fetchAll("SELECT * FROM cursos");

if($_SERVER['REQUEST_METHOD']==='POST'){
  $sql="INSERT INTO notas (estudiante_id, curso_id, nota) VALUES (?,?,?)";
  execStmt($sql, [$_POST['estudiante_id'], $_POST['curso_id'], $_POST['nota']]);
  header("Location: notas_list.php");
  exit;
}
?>
<form method="post">
  Estudiante:
  <select name="estudiante_id">
    <?php foreach($estudiantes as $e): ?>
      <option value="<?= $e['id'] ?>"><?= $e['nombre'] ?></option>
    <?php endforeach; ?>
  </select><br>
  
  Curso:
  <select name="curso_id">
    <?php foreach($cursos as $c): ?>
      <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
    <?php endforeach; ?>
  </select><br>
  
  Nota: <input type="number" step="0.01" name="nota" required><br>
  <button type="submit">Guardar</button>
</form>
