<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Definir la ruta del archivo de datos
    $archivo_eventos = 'data/eventos.json';

    // 1. LEER los datos existentes del archivo
    $eventos_actuales = [];
    if (file_exists($archivo_eventos)) {
        $json_data = file_get_contents($archivo_eventos);
        $eventos_actuales = json_decode($json_data, true);
    }
    // Si el archivo está mal formado o vacío, inicializar como array vacío
    if (!is_array($eventos_actuales)) {
        $eventos_actuales = [];
    }

    // 2. MODIFICAR: Crear el nuevo evento y añadirlo al array
    $nuevo_evento = [
        // Creamos un ID único basado en la hora actual para identificar el evento
        'id' => time(), 
        'titulo' => $_POST['titulo'],
        'descripcion' => $_POST['descripcion'],
        'fecha_inicio' => $_POST['fecha_inicio']
    ];

    $eventos_actuales[] = $nuevo_evento; // Añadir el nuevo evento al final del array

    // 3. GUARDAR: Convertir el array de vuelta a JSON y escribirlo en el archivo
    // JSON_PRETTY_PRINT hace que el archivo sea más fácil de leer para un humano
    $json_para_guardar = json_encode($eventos_actuales, JSON_PRETTY_PRINT);
    
    // file_put_contents sobrescribe el archivo con el nuevo contenido
    // LOCK_EX previene que otro usuario escriba en el archivo al mismo tiempo
    if (file_put_contents($archivo_eventos, $json_para_guardar, LOCK_EX)) {
        // Redirigir de vuelta al calendario para ver el cambio
        $mes = date('m', strtotime($_POST['fecha_inicio']));
        $anio = date('Y', strtotime($_POST['fecha_inicio']));
        header("Location: index.php?mes=$mes&anio=$anio&exito=1");
    } else {
        // Si hay un error al escribir el archivo
        header("Location: index.php?error=no_se_pudo_guardar");
    }

} else {
    // Si se accede directamente, redirigir al inicio
    header("Location: index.php");
    exit();
}
?>