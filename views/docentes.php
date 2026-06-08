<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administración de Docentes</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .navbar { background-color: #2c3e50; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar h1 { margin: 0; font-size: 20px; }
        .navbar .btn-volver { color: white; text-decoration: none; background: #7f8c8d; padding: 8px 15px; border-radius: 4px; font-weight: bold; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; display: flex; gap: 30px; }
        
        /* Formulario */
        .form-box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); width: 350px; height: fit-content; }
        .form-box h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; font-size: 13px; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 10px; background-color: #2ecc71; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 14px; }
        .btn-submit:hover { background-color: #27ae60; }
        .btn-cancelar { display: block; text-align: center; margin-top: 10px; color: #e74c3c; text-decoration: none; font-size: 13px; }

        /* Tabla */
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
    <h1>👨‍🏫 Administración de Docentes</h1>
    <a href="index.php?controlador=home&accion=index" class="btn-volver">⬅ Volver al Menú</a>
</div>

<div class="container">
    
    <div class="form-box">
        <h3><?php echo $docenteEditar ? '📝 Editar Docente' : '➕ Nuevo Docente'; ?></h3>
        
        <form action="index.php?controlador=docentes&accion=guardar" method="POST">
            <input type="hidden" name="id" value="<?php echo $docenteEditar ? $docenteEditar['id'] : ''; ?>">

            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?php echo $docenteEditar ? htmlspecialchars($docenteEditar['nombre']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Apellido:</label>
                <input type="text" name="apellido" value="<?php echo $docenteEditar ? htmlspecialchars($docenteEditar['apellido']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Legajo:</label>
                <input type="text" name="legajo" value="<?php echo $docenteEditar ? htmlspecialchars($docenteEditar['legajo']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo $docenteEditar ? htmlspecialchars($docenteEditar['email']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Teléfono:</label>
                <input type="text" name="telefono" value="<?php echo $docenteEditar ? htmlspecialchars($docenteEditar['telefono']) : ''; ?>">
            </div>

            <button type="submit" class="btn-submit">
                <?php echo $docenteEditar ? 'Guardar Cambios' : 'Registrar Docente'; ?>
            </button>

            <?php if ($docenteEditar): ?>
                <a href="index.php?controlador=docentes&accion=listar" class="btn-cancelar">❌ Cancelar Edición</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-box">
        <h3>Lista de Profesores Registrados</h3>
        <table>
            <thead>
                <tr>
                    <th>Legajo</th>
                    <th>Nombre Completo</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($docentes) > 0): ?>
                    <?php foreach ($docentes as $doc): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($doc['legajo']); ?></strong></td>
                            <td><?php echo htmlspecialchars($doc['apellido'] . ', ' . $doc['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($doc['email']); ?></td>
                            <td><?php echo htmlspecialchars($doc['telefono'] ? $doc['telefono'] : '---'); ?></td>
                            <td>
                                <a href="index.php?controlador=docentes&accion=listar&id_editar=<?php echo $doc['id']; ?>" class="btn-accion btn-editar">✏ Editar</a>
                                <a href="index.php?controlador=docentes&accion=eliminar&id=<?php echo $doc['id']; ?>" onclick="return confirm('¿Seguro que querés eliminar a este docente?');" class="btn-accion btn-eliminar">🗑 Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #7f8c8d;">No hay docentes cargados en el sistema.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>