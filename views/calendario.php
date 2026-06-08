<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calendario de Eventos Escolares</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .navbar { background-color: #2c3e50; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar h1 { margin: 0; font-size: 20px; }
        .navbar .btn-volver { color: white; text-decoration: none; background: #7f8c8d; padding: 8px 15px; border-radius: 4px; font-weight: bold; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; display: flex; gap: 30px; }
        
        .form-box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); width: 350px; height: fit-content; }
        .form-box h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #e67e22; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; font-size: 13px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: sans-serif; }
        .btn-submit { width: 100%; padding: 10px; background-color: #e67e22; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 14px; }
        .btn-submit:hover { background-color: #d35400; }
        .btn-cancelar { display: block; text-align: center; margin-top: 10px; color: #e74c3c; text-decoration: none; font-size: 13px; }

        .table-box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); flex: 1; }
        .table-box h3 { margin-top: 0; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #f2f2f2; color: #333; }
        
        .badge-tipo { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: bold; color: white; }
        .badge-examen { background-color: #e74c3c; }
        .badge-reunion { background-color: #3498db; }
        .badge-acto { background-color: #9b59b6; }
        .badge-feriado { background-color: #2ecc71; }
        .badge-otro { background-color: #7f8c8d; }

        .btn-accion { padding: 5px 10px; border-radius: 3px; text-decoration: none; font-size: 12px; font-weight: bold; margin-right: 5px; }
        .btn-editar { background-color: #f1c40f; color: #333; }
        .btn-eliminar { background-color: #e74c3c; color: white; }
    </style>
</head>
<body>

<div class="navbar">
    <h1>📅 Calendario de Eventos Escolares</h1>
    <a href="index.php?controlador=home&accion=index" class="btn-volver">⬅ Volver al Menú</a>
</div>

<div class="container">
    
    <div class="form-box">
        <h3><?php echo $eventoEditar ? '📝 Editar Evento' : '➕ Nuevo Evento'; ?></h3>
        
        <form action="index.php?controlador=calendario&accion=guardar" method="POST">
            <input type="hidden" name="id" value="<?php echo $eventoEditar ? $eventoEditar['id'] : ''; ?>">

            <div class="form-group">
                <label>Título del Evento:</label>
                <input type="text" name="titulo" value="<?php echo $eventoEditar ? htmlspecialchars($eventoEditar['titulo']) : ''; ?>" placeholder="Ej: Entrega de parciales" required>
            </div>
            
            <div class="form-group">
                <label>Tipo de Evento:</label>
                <select name="tipo_evento" required>
                    <?php
                    $tipos = ['Examen', 'Reunion', 'Acto', 'Feriado', 'Otro'];
                    foreach ($tipos as $t) {
                        $selected = ($eventoEditar && $eventoEditar['tipo_evento'] == $t) ? 'selected' : '';
                        echo "<option value='$t' $selected>$t</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Fecha:</label>
                <input type="date" name="fecha_evento" value="<?php echo $eventoEditar ? $eventoEditar['fecha_evento'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Hora (Opcional):</label>
                <input type="time" name="hora_evento" value="<?php echo $eventoEditar ? $eventoEditar['hora_evento'] : ''; ?>">
            </div>

            <div class="form-group">
                <label>Descripción / Notas:</label>
                <textarea name="descripcion" rows="3" placeholder="Detalles importantes..."><?php echo $eventoEditar ? htmlspecialchars($eventoEditar['descripcion']) : ''; ?></textarea>
            </div>

            <button type="submit" class="btn-submit">
                <?php echo $eventoEditar ? 'Guardar Cambios' : 'Agendar Evento'; ?>
            </button>

            <?php if ($eventoEditar): ?>
                <a href="index.php?controlador=calendario&accion=listar" class="btn-cancelar">❌ Cancelar Edición</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-box">
        <h3>Cronograma Escolar</h3>
        <table>
            <thead>
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Tipo</th>
                    <th>Evento / Detalles</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($eventos) > 0): ?>
                    <?php foreach ($eventos as $ev): ?>
                        <?php 
                            
                            $fechaFormateada = date('d/m/Y', strtotime($ev['fecha_evento']));
                            $horaFormateada = $ev['hora_evento'] ? date('H:i', strtotime($ev['hora_evento'])) . ' hs' : 'Sin definir';
                            
                            
                            $claseBadge = 'badge-' . strtolower($ev['tipo_evento']);
                        ?>
                        <tr>
                            <td>
                                📅 <strong><?php echo $fechaFormateada; ?></strong><br>
                                <span style="font-size: 12px; color:#7f8c8d;">⏰ <?php echo $horaFormateada; ?></span>
                            </td>
                            <td>
                                <span class="badge-tipo <?php echo $claseBadge; ?>"><?php echo $ev['tipo_evento']; ?></span>
                            </td>
                            <td>
                                <strong style="color: #2c3e50;"><?php echo htmlspecialchars($ev['titulo']); ?></strong>
                                <?php if(!empty($ev['descripcion'])): ?>
                                    <p style="margin: 3px 0 0 0; font-size: 12px; color: #7f8c8d;"><?php echo htmlspecialchars($ev['descripcion']); ?></p>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?controlador=calendario&accion=listar&id_editar=<?php echo $ev['id']; ?>" class="btn-accion btn-editar">✏ Editar</a>
                                <a href="index.php?controlador=calendario&accion=eliminar&id=<?php echo $ev['id']; ?>" onclick="return confirm('¿Eliminar este evento del calendario?');" class="btn-accion btn-eliminar">🗑 Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #7f8c8d;">No hay eventos agendados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>