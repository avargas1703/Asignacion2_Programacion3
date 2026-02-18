<?php

$host = "localhost";
$user = "root";
$pass = "123456";
$db   = "Universidad";

$curso = isset($_GET["curso"]) ? trim($_GET["curso"]) : "";

$cn = new mysqli($host, $user, $pass, $db);
if ($cn->connect_error) {
  die("Error de conexión: " . $cn->connect_error);
}
$cn->set_charset("utf8");

$sql = "SELECT id, nombre, curso, nota FROM Estudiantes WHERE curso = ?";
$stmt = $cn->prepare($sql);
$stmt->bind_param("s", $curso);
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Consulta de Estudiantes por Curso</title>

  <style>
    body{
      font-family: Arial, Helvetica, sans-serif;
      margin: 0;
      padding: 20px;
      background: #f6f6f6;
    }
    .contenedor{
      max-width: 900px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
    }
    h1{
      margin-top: 0;
      text-align: center;
    }
    .info{
      text-align: center;
      margin-bottom: 15px;
    }
    table{
      width: 100%;
      border-collapse: collapse;
    }
    table, th, td{
      border: 1px solid #333;
    }
    th{
      background: #e6e6e6;
      padding: 10px;
      text-align: center;
    }
    td{
      padding: 10px;
      text-align: center;
    }
    .aprobado{
      color: #0a7a0a;
      font-weight: bold;
    }
    .reprobado{
      color: #b30000;
      font-weight: bold;
    }
    .mensaje{
      text-align: center;
      padding: 15px;
      background: #fff3cd;
      border: 1px solid #ffeeba;
      border-radius: 6px;
    }
  </style>
</head>
<body>
  <div class="contenedor">
    <h1>Estudiantes por curso</h1>

    <div class="info">
      <strong>Curso buscado:</strong>
      <?php echo ($curso !== "") ? htmlspecialchars($curso) : "(sin curso)"; ?>
    </div>

    <?php if ($curso === ""): ?>
      <div class="mensaje">
        Debe enviar el parámetro <strong>curso</strong> en la URL. Ejemplo:
        <em>?curso=Programacion</em>
      </div>

    <?php elseif ($result->num_rows === 0): ?>
      <div class="mensaje">No se encontraron estudiantes para este curso.</div>

    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Curso</th>
            <th>Nota</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <?php $claseNota = ($row["nota"] >= 70) ? "aprobado" : "reprobado"; ?>
            <tr>
              <td><?php echo $row["id"]; ?></td>
              <td><?php echo htmlspecialchars($row["nombre"]); ?></td>
              <td><?php echo htmlspecialchars($row["curso"]); ?></td>
              <td class="<?php echo $claseNota; ?>">
                <?php echo number_format($row["nota"], 2); ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>

  </div>
</body>
</html>
<?php
$stmt->close();
$cn->close();
?>