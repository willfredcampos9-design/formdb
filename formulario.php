<html>

<head>
    <title>Problema</title>
</head>

<body>

<?php

$conexion = mysqli_connect("localhost","root","","base4") or die("Problemas con la conexion");

mysqli_query($conexion , "insert into estudiantes(cedula,nombre,matricula,edad,telefono,correo) values ('$_REQUEST[cedula]','$_REQUEST[nombre]','$_REQUEST[matricula]','$_REQUEST[edad]','$_REQUEST[telefono]','$_REQUEST[correo]')") or die("Problemas con el select" . mysqli_error($conexion));

mysqli_query($conexion , "insert into informacion(cedula,direccion,estrato,eps,ciudad) values ('$_REQUEST[cedula]','$_REQUEST[direccion]','$_REQUEST[estrato]','$_REQUEST[eps]','$_REQUEST[ciudad]')") or die("Problemas con el select" . mysqli_error($conexion));

mysqli_close($conexion);

echo "El estudiante ha sido matriculado exitosamente.";

?>

</body>
</html>