<?php
include 'logica.php';

$mensaje = "";
$amigo = null;

// 1. Verificar si llega un ID para editar
if (isset($_GET['id'])) {
    $amigo = obtenerAmigoPorId($_GET['id']);
}

// 2. Procesar el formulario cuando se envía (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    // Llamada a la Capa de Negocio
    $resultado = actualizarAmigo(
        $id, 
        $_POST['nombre'], 
        $_POST['telefono'], 
        $_POST['celular'], 
        $_POST['email'], 
        $_FILES['foto']
    );

    if ($resultado) {
        $mensaje = "<div class='alert alert-success'>Amigo actualizado correctamente. <a href='index.php'>Volver a la lista</a></div>";
        $amigo = obtenerAmigoPorId($id); // Recargar datos actualizados
    } else {
        $mensaje = "<div class='alert alert-danger'>Error al actualizar.</div>";
    }
}

if (!$amigo) {
    die("Amigo no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Amigo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php echo $mensaje; ?>
                
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4>Modificar Amigo: <?php echo $amigo['nombre']; ?></h4>
                    </div>
                    <div class="card-body">
                        <!-- IMPORTANTE: enctype es necesario para subir archivos -->
                        <form method="POST" action="editar.php?id=<?php echo $amigo['id']; ?>" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $amigo['id']; ?>">

                            <div class="mb-3">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control" value="<?php echo $amigo['nombre']; ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Teléfono Fijo</label>
                                    <input type="text" name="telefono" class="form-control" value="<?php echo $amigo['telefono']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Celular</label>
                                    <input type="text" name="celular" class="form-control" value="<?php echo $amigo['celular']; ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control" value="<?php echo $amigo['email']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Actualizar Foto (Opcional)</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                                <div class="form-text">Si no seleccionas nada, se mantiene la foto actual.</div>
                            </div>
                            
                            <!-- Previsualización de foto actual -->
                            <?php if($amigo['foto'] != 'default.png'): ?>
                                <div class="mb-3">
                                    <p>Foto Actual:</p>
                                    <img src="fotos/<?php echo $amigo['foto']; ?>" width="100" class="img-thumbnail">
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success">Guardar Cambios</button>
                                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>