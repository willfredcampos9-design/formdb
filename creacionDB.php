<?php

$servidor = "localhost";
$usuario = "root";
$password  = "";

// Crear conexion al servidor MySQL
$conn = new mysqli($servidor,$usuario,$password);

// Verificar conexion
if($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}

echo "Conexion exitosa<br>";

// Crear base de datos
$sql  = "CREATE DATABASE IF NOT EXISTS base4";

if($conn->query($sql) === TRUE) {

    echo "Base de datos 'base4' creada o ya existe<br>";

} else {

    echo "Error creando base de datos: " . $conn->connect_error;

}

// Seleccionar la base de datos
$conn->select_db('base4');

// Crear tabla estudiantes
$sql = "CREATE TABLE IF NOT EXISTS estudiantes (cedula INT PRIMARY KEY, nombre VARCHAR(80), matricula INT, edad INT, telefono INT, correo VARCHAR(80))";

if ($conn->query($sql) === TRUE) {

    echo "Tabla 'Estudiantes' creada correctamente<br>";

} else {

    echo "Error creando tabla: " . $conn->connect_error;

}

$sql = "CREATE TABLE IF NOT EXISTS informacion (cedula INT PRIMARY KEY, direccion VARCHAR(80), estrato INT, eps VARCHAR(80), ciudad VARCHAR(80))";

if ($conn->query($sql) === TRUE) {

    echo "Tabla 'Informacion' creada correctamente";

} else {

    echo "Error creando tabla: " . $conn->connect_error;

}

// Cerrar conexion
$conn->close();

?>