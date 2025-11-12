<?php
// --- La lógica de PHP no cambia ---
$archivo_eventos = 'data/eventos.json';
$todos_los_eventos = [];
if (file_exists($archivo_eventos)) {
    $json_data = file_get_contents($archivo_eventos);
    $todos_los_eventos = json_decode($json_data, true);
    if (!is_array($todos_los_eventos)) { $todos_los_eventos = []; }
}
$mes = isset($_GET['mes']) ? intval($_GET['mes']) : date('m');
$anio = isset($_GET['anio']) ? intval($_GET['anio']) : date('Y');
$mes = max(1, min(12, $mes));
$mes_anterior = ($mes == 1) ? 12 : $mes - 1;
$anio_anterior = ($mes == 1) ? $anio - 1 : $anio;
$mes_siguiente = ($mes == 12) ? 1 : $mes + 1;
$anio_siguiente = ($mes == 12) ? $anio + 1 : $anio;
$timestamp_inicio = mktime(0, 0, 0, $mes, 1, $anio);
$num_dias = date('t', $timestamp_inicio);
$dia_inicio_semana = date('w', $timestamp_inicio);
$nombres_meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
$nombre_mes_actual = $nombres_meses[$mes - 1];
$fecha_hoy_comparar = date('Y-n-j');
$eventos_por_dia = [];
foreach ($todos_los_eventos as $evento) {
    $timestamp_evento = strtotime($evento['fecha_inicio']);
    if (date('m', $timestamp_evento) == $mes && date('Y', $timestamp_evento) == $anio) {
        $dia = date('j', $timestamp_evento);
        if (!isset($eventos_por_dia[$dia])) { $eventos_por_dia[$dia] = []; }
        $eventos_por_dia[$dia][] = $evento;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <title>Organizador de Horarios</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <!-- Tu nuevo estilo combinado -->
    <link rel="stylesheet" href="css/estilo-layout.css">
</head>
<body>

    <!-- Cabecera -->
    <div class="row cabecera no-gutters">
        <div class="col-md-12">
            <h1>Organizador de Horarios Académicos</h1>
        </div>
    </div>

    <!-- Cuerpo -->
    <div class="row cuerpo no-gutters">
        <!-- Menú Lateral -->
        <div class="col-md-2 menu">
            <button type="button" class="btn btn-primary btn-menu" data-toggle="modal" data-target="#modalAgregarEvento">
                Agregar Evento
            </button>
            <!-- Puedes agregar más botones aquí en el futuro -->
        </div>

        <!-- Contenido Principal (Aquí va el calendario) -->
        <div class="col-md-10 contenido-principal">
            
            <div class="calendar-header">
                <h2><?php echo $nombre_mes_actual . " " . $anio; ?></h2>
                <a href="?mes=<?php echo $mes_anterior; ?>&anio=<?php echo $anio_anterior; ?>" class="btn btn-outline-primary">&lt; Anterior</a>               
                <a href="?mes=<?php echo $mes_siguiente; ?>&anio=<?php echo $anio_siguiente; ?>" class="btn btn-outline-primary">Siguiente &gt;</a>
            </div>
        
            <table class="table table-bordered">
                <thead>
                    <tr><th>Dom</th><th>Lun</th><th>Mar</th><th>Mié</th><th>Jue</th><th>Vie</th><th>Sáb</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <?php
                        $dia_actual_num = 1;
                        for ($i = 0; $i < $dia_inicio_semana; $i++) { echo "<td class='empty-day'></td>"; }
                        while ($dia_actual_num <= $num_dias) {
                            if (($dia_inicio_semana % 7 == 0) && ($dia_inicio_semana != 0)) { echo "</tr><tr>"; }
                            $clase_hoy = ($fecha_hoy_comparar == "$anio-$mes-$dia_actual_num") ? 'today' : '';
                            echo "<td class='calendar-day {$clase_hoy}'>";
                            echo "<div class='day-number'>{$dia_actual_num}</div>";
                            echo "<div class='events-container'>";
                            if (isset($eventos_por_dia[$dia_actual_num])) {
                                foreach ($eventos_por_dia[$dia_actual_num] as $evento) {
                                    $hora = date('H:i', strtotime($evento['fecha_inicio']));
                                    echo "<div class='event' title='" . htmlspecialchars($evento['titulo']) . "'><strong>{$hora}</strong> - " . htmlspecialchars($evento['titulo']) . "</div>";
                                }
                            }
                            echo "</div>";
                            echo "</td>";
                            $dia_actual_num++;
                            $dia_inicio_semana++;
                        }
                        while ($dia_inicio_semana % 7 != 0) { echo "<td class='empty-day'></td>"; $dia_inicio_semana++; }
                        ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pie de página -->
    <div class="row pie no-gutters">
        <div class="col-md-12">
            <p>Derechos Reservados @TuNombre</p>
        </div>
    </div>

    <!-- Modal para Agregar Evento (no necesita cambios) -->
    <div class="modal fade" id="modalAgregarEvento" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form action="procesar_evento.php" method="POST">
            <div class="modal-header"><h5 class="modal-title">Agregar Evento</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
            <div class="modal-body">
              <div class="form-group"><label for="titulo">Título</label><input type="text" class="form-control" name="titulo" required></div>
              <div class="form-group"><label for="fecha_inicio">Fecha y Hora de Inicio</label><input type="datetime-local" class="form-control" name="fecha_inicio" required></div>
              <div class="form-group"><label for="descripcion">Descripción</label><textarea class="form-control" name="descripcion" rows="3"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-primary">Guardar</button></div>
          </form>
        </div>
      </div>
    </div>

    <!-- Scripts de JavaScript -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>