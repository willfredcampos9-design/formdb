<html>

<head>
    <title>Problema</title>
</head>

<body>

<?php

$conexion = mysqli_connect("localhost","root","","base1") or die("Problemas con la conexion");

mysqli_query($conexion , "insert into alumnos(nombre,mail,codigocurso) values ('$_REQUEST[nombre]','$_REQUEST[mail]','$_REQUEST[codigocurso]')") or die("Problemas con el select" . mysqli_error($conexion));

mysqli_query($conexion , "insert into datos(direccion,telefono,ciudad) values ('$_REQUEST[direccion]','$_REQUEST[telefono]','$_REQUEST[ciudad]')") or die("Problemas con el select" . mysqli_error($conexion));

mysqli_close($conexion);

echo "El alumno fue dado de alta.";

?>

</body>
</html>