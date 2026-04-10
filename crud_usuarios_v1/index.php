<?php
// 1. CONEXIÓN A LA BASE DE DATOS
$host = 'localhost';
$db   = 'crud_usuarios';
$user = 'root'; // Cambia si tienes otro usuario
$pass = '';     // Cambia si tienes contraseña
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Inicializar variables para edición
$id_editar = '';
$tipo_documento = ''; $documento = ''; $nombres = ''; $apellidos = ''; $correo = ''; $telefono = ''; $contrasena = '';
$editando = false;

// 2. LÓGICA DE PROCESAMIENTO (C-U-D)

// --- CREAR O ACTUALIZAR ---
if (isset($_POST['guardar'])) {
    $id = $_POST['id'];
    $tipo_doc = $_POST['tipo_documento'];
    $doc = $_POST['documento'];
    $nom = $_POST['nombres'];
    $ape = $_POST['apellidos'];
    $cor = $_POST['correo'];
    $tel = $_POST['telefono'];
    $contra = $_POST['contrasena']; // Sin cifrar por ahora

    if (empty($id)) {
        // Crear
        $sql = "INSERT INTO usuarios (tipo_documento, documento, nombres, apellidos, correo, telefono, contrasena) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$tipo_doc, $doc, $nom, $ape, $cor, $tel, $contra]);
    } else {
        // Actualizar
        $sql = "UPDATE usuarios SET tipo_documento=?, documento=?, nombres=?, apellidos=?, correo=?, telefono=?, contrasena=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$tipo_doc, $doc, $nom, $ape, $cor, $tel, $contra, $id]);
    }
    header("Location: index.php");
    exit();
}

// --- PREPARAR EDICIÓN (Cargar datos en el formulario) ---
if (isset($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$id_editar]);
    $usuario = $stmt->fetch();

    if ($usuario) {
        $editando = true;
        $tipo_documento = $usuario['tipo_documento'];
        $documento = $usuario['documento'];
        $nombres = $usuario['nombres'];
        $apellidos = $usuario['apellidos'];
        $correo = $usuario['correo'];
        $telefono = $usuario['telefono'];
        $contrasena = $usuario['contrasena'];
    }
}

// --- ELIMINAR ---
if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$id_eliminar]);
    header("Location: index.php");
    exit();
}

// 3. LEER (Consultar todos los usuarios para la tabla)
$stmt = $pdo->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Usuarios - PDO</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h2>Gestionar Usuarios</h2>

<div class="container">
    <div class="form-section">
        <h3><?php echo $editando ? "Editar Usuario" : "Nuevo Usuario"; ?></h3>
        <form action="index.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id_editar; ?>">

            <label>Tipo de Documento:</label>
            <select name="tipo_documento" required>
                <option value="CC" <?php echo ($tipo_documento == 'CC') ? 'selected' : ''; ?>>Cédula de Ciudadanía</option>
                <option value="CE" <?php echo ($tipo_documento == 'CE') ? 'selected' : ''; ?>>Cédula de Extranjería</option>
                <option value="TI" <?php echo ($tipo_documento == 'TI') ? 'selected' : ''; ?>>Tarjeta de Identidad</option>
            </select>

            <label>Documento:</label>
            <input type="text" name="documento" value="<?php echo $documento; ?>" required>

            <label>Nombres:</label>
            <input type="text" name="nombres" value="<?php echo $nombres; ?>" required>

            <label>Apellidos:</label>
            <input type="text" name="apellidos" value="<?php echo $apellidos; ?>" required>

            <label>Correo Electrónico:</label>
            <input type="email" name="correo" value="<?php echo $correo; ?>" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?php echo $telefono; ?>">

            <label>Contraseña:</label>
            <input type="text" name="contrasena" value="<?php echo $contrasena; ?>" required>

            <button type="submit" name="guardar"><?php echo $editando ? "Actualizar" : "Guardar"; ?></button>
            <?php if ($editando): ?>
                <a href="index.php" style="display:block; text-align:center; margin-top:10px; color: #666;">Cancelar edición</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-section">
        <h3>Lista de Usuarios</h3>
        <table>
            <thead>
                <tr>
                    <th>Tipo Doc.</th>
                    <th>Documento</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Contraseña</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?php echo $u['tipo_documento']; ?></td>
                        <td><?php echo $u['documento']; ?></td>
                        <td><?php echo $u['nombres']; ?></td>
                        <td><?php echo $u['apellidos']; ?></td>
                        <td><?php echo $u['correo']; ?></td>
                        <td><?php echo $u['telefono']; ?></td>
                        <td><?php echo $u['contrasena']; ?></td>
                        <td>
                            <a href="index.php?editar=<?php echo $u['id']; ?>" class="btn-edit">Editar</a>
                            <a href="index.php?eliminar=<?php echo $u['id']; ?>" class="btn-delete" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>