<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Sistema Escolar</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .navbar { background-color: #354458; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar h1 { margin: 0; font-size: 20px; }
        .navbar a { color: #ebd4d4; text-decoration: none; font-weight: bold; background: #c0392b; padding: 8px 15px; border-radius: 4px; transition: 0.2s; }
        .navbar a:hover { background: #962d22; color: white; }
        .container { max-width: 1000px; margin: 50px auto; padding: 0 20px; }
        .welcome-box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 40px; }
        .welcome-box h2 { margin: 0 0 10px 0; color: #34495e; }
        .grid-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
        .card { background: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); padding: 30px; text-align: center; border-top: 5px solid #3498db; transition: transform 0.2s, box-shadow 0.2s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
        .card.materias { border-top-color: #9b59b6; }
        .card.calendario { border-top-color: #e67e22; }
        .card h3 { margin: 0 0 15px 0; color: #2c3e50; font-size: 22px; }
        .card p { color: #7f8c8d; font-size: 14px; margin-bottom: 25px; min-height: 40px; }
        .btn-link { display: inline-block; padding: 10px 20px; background-color: #3498db; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.2s; }
        .card.materias .btn-link { background-color: #9b59b6; }
        .card.calendario .btn-link { background-color: #e67e22; }
        .btn-link:hover { opacity: 0.9; }
    </style>
</head>
<body>

<div class="navbar">
    <h1>🏫 Instituto Superior - Panel de Administración</h1>
    <div>
        <span style="margin-right: 20px;">👤 Hola, <strong><?php echo $_SESSION['usuario_nombre']; ?></strong></span>
        <a href="index.php?controlador=auth&accion=logout">❌ Salir</a>
    </div>
</div>

<div class="container">
    <div class="welcome-box">
        <h2>¡Bienvenido al Sistema de Gestión Escolar!</h2>
        <p>Desde aquí podés administrar toda la información académica de la institución.</p>
    </div>

    <div class="grid-menu">
        
        <div class="card">
            <h3>👨‍🏫 Docentes</h3>
            <p>Gestión de Profesores: Altas, bajas, modificaciones y listados de legajos del personal.</p>
            <a href="index.php?controlador=docentes&accion=listar" class="btn-link">Administrar</a>
        </div>

        <div class="card materias">
            <h3>📚 Materias</h3>
            <p>Catálogo de asignaturas de la institución y asignación de profesores a cargo.</p>
            <a href="index.php?controlador=materias&accion=listar" class="btn-link">Administrar</a>
        </div>

        <div class="card calendario">
            <h3>📅 Calendario</h3>
            <p>Cronograma de eventos escolares, mesas de exámenes, feriados y reuniones de personal.</p>
            <a href="index.php?controlador=calendario&accion=listar" class="btn-link">Administrar</a>
        </div>

    </div>
</div>

</body>
</html>