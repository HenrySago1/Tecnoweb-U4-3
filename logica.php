<?php
// --- CAPA DE DATOS (Simulada con JSON) ---
$archivoDatos = 'datos/amigos.json';

// Función para obtener todos los amigos
function obtenerAmigos() {
    global $archivoDatos;
    if (!file_exists($archivoDatos)) {
        // Datos iniciales si el archivo no existe
        $datosIniciales = [
            ['id' => 1, 'nombre' => 'Juan Perez', 'telefono' => '33445566', 'celular' => '70012345', 'email' => 'juan@mail.com', 'foto' => 'default.png'],
            ['id' => 2, 'nombre' => 'Maria Lopez', 'telefono' => '33112233', 'celular' => '77788899', 'email' => 'maria@mail.com', 'foto' => 'default.png']
        ];
        file_put_contents($archivoDatos, json_encode($datosIniciales));
    }
    $json = file_get_contents($archivoDatos);
    return json_decode($json, true);
}

// Función para obtener un amigo por ID
function obtenerAmigoPorId($id) {
    $amigos = obtenerAmigos();
    foreach ($amigos as $amigo) {
        if ($amigo['id'] == $id) {
            return $amigo;
        }
    }
    return null;
}

// --- CAPA DE NEGOCIO (Lógica de Actualización) ---

// Función para procesar la actualización
function actualizarAmigo($id, $nombre, $telefono, $celular, $email, $archivoFoto) {
    global $archivoDatos;
    $amigos = obtenerAmigos();
    
    // Recorremos el arreglo para encontrar al amigo
    foreach ($amigos as $key => $amigo) {
        if ($amigo['id'] == $id) {
            
            // Actualizamos datos básicos
            $amigos[$key]['nombre'] = $nombre;
            $amigos[$key]['telefono'] = $telefono;
            $amigos[$key]['celular'] = $celular;
            $amigos[$key]['email'] = $email;

            // Lógica de Subida de Foto (Solo si se subió una nueva)
            if (isset($archivoFoto) && $archivoFoto['error'] === UPLOAD_ERR_OK) {
                $nombreArchivo = 'foto_' . $id . '_' . time() . '.jpg';
                $rutaDestino = 'fotos/' . $nombreArchivo;
                
                // Mover archivo de temporal a carpeta 'fotos'
                if(move_uploaded_file($archivoFoto['tmp_name'], $rutaDestino)){
                    $amigos[$key]['foto'] = $nombreArchivo;
                }
            }

            // Guardamos en la "Base de Datos" (JSON)
            file_put_contents($archivoDatos, json_encode($amigos));
            return true;
        }
    }
    return false;
}
?>