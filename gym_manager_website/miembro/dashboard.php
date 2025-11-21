<?php
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../config/database.php';
require_once '../models/Usuario.php';
require_once '../models/Membresia.php';
require_once '../models/Asistencia.php';
require_once '../models/Clase.php';
require_once '../models/Reserva.php';

// Solo miembros pueden acceder a esta página
requireAuth(['miembro']);

$database = new Database();
$db = $database->getConnection();

$usuario = new Usuario($db);
$membresia = new Membresia($db);
$asistencia = new Asistencia($db);
$clase = new Clase($db);
$reserva = new Reserva($db);

// Obtener datos del usuario actual CON VALIDACIÓN
$usuario_actual = $usuario->obtenerPorId($_SESSION['id_usuario']);

// VERIFICAR SI SE ENCONTRÓ EL USUARIO
if (!$usuario_actual) {
    // Si no se encuentra el usuario, cerrar sesión y redirigir
    session_destroy();
    header("Location: ../index.php?error=usuario_no_encontrado");
    exit();
}

// Obtener membresía actual (puede ser null si no tiene)
$membresia_actual = $membresia->obtenerPorMiembro($_SESSION['id_usuario']);

// Obtener estadísticas de asistencia (manejar caso null)
$estadisticas_asistencia = $asistencia->obtenerEstadisticas($_SESSION['id_usuario']);
if (!$estadisticas_asistencia) {
    $estadisticas_asistencia = [
        'total_clases' => 0,
        'asistencias' => 0,
        'faltas' => 0,
        'porcentaje_asistencia' => 0
    ];
}

// Obtener asistencias recientes (últimas 5)
$asistencias_recientes = $asistencia->obtenerRecientes($_SESSION['id_usuario'], 5);

// Obtener reservas activas
$reservas_activas = $reserva->obtenerPorUsuario($_SESSION['id_usuario']);

// Obtener clases disponibles hoy
$hoy = date('Y-m-d');
$dia_semana_hoy = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'][date('w')];
$clases_hoy = $clase->leer();

// Contar reservas activas
$total_reservas = $reservas_activas->rowCount();

$page_title = "Dashboard Miembro";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .stat-card {
            border-radius: 10px;
            transition: transform 0.3s;
            border: none;
            color: white;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .profile-sidebar {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-tachometer-alt me-2"></i>Mi Dashboard</h1>
                    <p class="lead mb-0">Bienvenido de vuelta, <?php echo htmlspecialchars($usuario_actual['nombre'] ?? 'Usuario'); ?></p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group">
                        <a href="clases.php" class="btn btn-light">
                            <i class="fas fa-dumbbell me-2"></i>Ver Clases
                        </a>
                        <a href="../logout.php" class="btn btn-outline-light">
                            <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Sidebar de Perfil Rápido -->
            <div class="col-lg-3 mb-4">
                <div class="card profile-sidebar">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-circle fa-4x text-white"></i>
                        </div>
                        <h5><?php echo htmlspecialchars($usuario_actual['nombre'] ?? 'Nombre no disponible'); ?></h5>
                        <p class="mb-1"><?php echo htmlspecialchars($usuario_actual['email'] ?? 'Email no disponible'); ?></p>
                        <small>Miembro desde: 
                            <?php 
                            $fecha_registro = $usuario_actual['fecha_registro'] ?? null;
                            if ($fecha_registro) {
                                echo date('d/m/Y', strtotime($fecha_registro));
                            } else {
                                echo 'Fecha no disponible';
                            }
                            ?>
                        </small>
                        
                        <hr class="my-3" style="border-color: rgba(255,255,255,0.3);">
                        
                        <!-- Estado de Membresía -->
                        <?php if ($membresia_actual): ?>
                            <div class="mb-2">
                                <span class="badge bg-success"><?php echo $membresia_actual['tipo']; ?></span>
                                <small class="d-block">Vence: <?php echo date('d/m/Y', strtotime($membresia_actual['fecha_vencimiento'])); ?></small>
                            </div>
                        <?php else: ?>
                            <div class="mb-2">
                                <span class="badge bg-warning">Sin membresía</span>
                            </div>
                        <?php endif; ?>
                        
                        <a href="perfil.php" class="btn btn-outline-light btn-sm w-100">
                            <i class="fas fa-user-edit me-1"></i>Ver Perfil Completo
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contenido Principal -->
            <div class="col-lg-9">
                <!-- Tarjetas de Estadísticas -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card bg-primary stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Asistencias</h6>
                                        <h3 class="mb-0"><?php echo $estadisticas_asistencia['asistencias'] ?? 0; ?></h3>
                                        <small>Total</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-check-circle fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Resto del código del dashboard... -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>