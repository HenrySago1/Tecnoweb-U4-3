<?php
include 'logica.php';
$listaAmigos = obtenerAmigos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Amigos - Lista</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Agenda de Amigos</h2>
        
        <div class="card">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Foto</th>
                            <th>Nombre</th>
                            <th>Celular</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listaAmigos as $amigo): ?>
                        <tr>
                            <td>
                                <!-- Lógica de visualización de foto -->
                                <?php 
                                    $fotoUrl = ($amigo['foto'] == 'default.png') 
                                        ? 'https://via.placeholder.com/50' 
                                        : 'fotos/' . $amigo['foto'];
                                ?>
                                <img src="<?php echo $fotoUrl; ?>" alt="Foto" width="50" height="50" class="rounded-circle" style="object-fit: cover;">
                            </td>
                            <td><?php echo $amigo['nombre']; ?></td>
                            <td><?php echo $amigo['celular']; ?></td>
                            <td><?php echo $amigo['email']; ?></td>
                            <td>
                                <!-- Enlace al Caso de Uso "Modificar" -->
                                <a href="editar.php?id=<?php echo $amigo['id']; ?>" class="btn btn-primary btn-sm">
                                    Modificar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>