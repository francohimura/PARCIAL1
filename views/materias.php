<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administración de Materias</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .navbar { background-color: #2c3e50; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar h1 { margin: 0; font-size: 20px; }
        .navbar .btn-volver { color: white; text-decoration: none; background: #7f8c8d; padding: 8px 15px; border-radius: 4px; font-weight: bold; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; display: flex; gap: 30px; }
        
        .form-box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); width: 350px; height: fit-content; }
        .form-box h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #9b59b6; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; font-size: 13px; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 10px; background-color: #9b59b6; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 14px; }
        .btn-submit:hover { background-color: #8e44ad; }
        .btn-cancelar { display: block; text-align: center; margin-top: 10px; color: #e74c3c; text-decoration: none; font-size: 13px; }

        .table-box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); flex: 1; }
        .table-box h3 { margin-top: 0; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #f2f2f2; color: #333; }
        .btn-accion { padding: 5px 10px; border-radius: 3px; text-decoration: none; font-size: 12px; font-weight: bold; margin-right: 5px; }
        .btn-editar { background-color: #f1c40f; color: #333; }
        .btn-eliminar { background-color: #e74c3c; color: white; }
    </style>
</head>
<body>

<div class="navbar">
    <h1>📚 Administración de Materias</h1>
    <a href="index.php?controlador=home&accion=index" class="btn-volver">⬅ Volver al Menú</a>
</div>

<div class="container">
    
    <div class="form-box">
        <h3><?php echo $materiaEditar ? '📝 Editar Materia' : '➕ Nueva Materia'; ?></h3>
        
        <form action="index.php?controlador=materias&accion=guardar" method="POST">
            <input type="hidden" name="id" value="<?php echo $materiaEditar ? $materiaEditar['id'] : ''; ?>">

            <div class="form-group">
                <label>Nombre de la Materia:</label>
                <input type="text" name="nombre_materia" value="<?php echo $materiaEditar ? htmlspecialchars($materiaEditar['nombre_materia']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Código de Materia:</label>
                <input type="text" name="codigo" value="<?php echo $materiaEditar ? htmlspecialchars($materiaEditar['codigo']) : ''; ?>" placeholder="Ej: PROG-1" required>
            </div>
            <div class="form-group">
                <label>Docente a Cargo:</label>
                <select name="id_docente">
                    <option value="">-- Seleccionar Docente (Opcional) --</option>
                    <?php foreach ($docentes as $doc): ?>
                        <?php 
                            $selected = ($materiaEditar && $materiaEditar['id_docente'] == $doc['id']) ? 'selected' : ''; 
                        ?>
                        <option value="<?php echo $doc['id']; ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($doc['apellido'] . ', ' . $doc['nombre'] . ' [' . $doc['legajo'] . ']'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">
                <?php echo $materiaEditar ? 'Guardar Cambios' : 'Registrar Materia'; ?>
            </button>

            <?php if ($materiaEditar): ?>
                <a href="index.php?controlador=materias&accion=listar" class="btn-cancelar">❌ Cancelar Edición</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-box">
        <h3>Lista de Asignaturas</h3>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Materia</th>
                    <th>Docente Asignado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($materias) > 0): ?>
                    <?php foreach ($materias as $mat): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($mat['codigo']); ?></strong></td>
                            <td><?php echo htmlspecialchars($mat['nombre_materia']); ?></td>
                            <td>
                                <?php 
                                    echo $mat['id_docente'] 
                                        ? htmlspecialchars($mat['doc_apellido'] . ', ' . $mat['doc_nombre']) 
                                        : '<span style="color:#95a5a6; font-style:italic;">Sin asignar</span>'; 
                                ?>
                            </td>
                            <td>
                                <a href="index.php?controlador=materias&accion=listar&id_editar=<?php echo $mat['id']; ?>" class="btn-accion btn-editar">✏ Editar</a>
                                <a href="index.php?controlador=materias&accion=eliminar&id=<?php echo $mat['id']; ?>" onclick="return confirm('¿Seguro de eliminar esta materia?');" class="btn-accion btn-eliminar">🗑 Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #7f8c8d;">No hay materias cargadas en el sistema.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>