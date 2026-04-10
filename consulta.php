<?php
$conn = new mysqli("localhost", "root", "", "base4");

if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

$parametro = $_REQUEST['parametro'];
$valor = $_REQUEST['valor'];
$operador = $_REQUEST['operador'];

// Operador
switch ($operador) {
  case 1: $op = "="; break;
  case 2: $op = ">"; break;
  case 3: $op = "<"; break;
  default: die("Operador inválido");
}

// Campo según parámetro
switch ($parametro) {
  case 1: $campo = "e.cedula"; break;
  case 2: $campo = "i.estrato"; break;
  case 3: $campo = "e.correo"; break;
  case 4: $campo = "e.matricula"; break;
  default: die("Parámetro inválido");
}

// JOIN
$sql = "SELECT e.cedula, e.nombre, e.matricula, e.edad, e.telefono, e.correo,
               i.direccion, i.estrato, i.eps, i.ciudad
        FROM estudiantes e
        INNER JOIN informacion i ON e.cedula = i.cedula
        WHERE $campo $op ?";

$stmt = $conn->prepare($sql);

// Tipo de dato
if (is_numeric($valor)) {
  $stmt->bind_param("i", $valor);
} else {
  $stmt->bind_param("s", $valor);
}

$stmt->execute();
$result = $stmt->get_result();

// Mostrar resultados
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "Cedula: " . $row["cedula"] .
         " - Nombre: " . $row["nombre"] .
         " - Matricula: " . $row["matricula"] .
         " - Edad: " . $row["edad"] .
         " - Telefono: " . $row["telefono"] .
         " - Correo: " . $row["correo"] .
         " - Dirección: " . $row["direccion"] .
         " - Estrato: " . $row["estrato"] .
         " - EPS: " . $row["eps"] .
         " - Ciudad: " . $row["ciudad"] . "<br>";
  }
} else {
  echo "0 resultados";
}

$stmt->close();
$conn->close();
?>