<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'models/Usuario.php';

$database = new Database();
$db = $database->getConnection();
$usuario = new Usuario($db);

$error = '';

// Procesar login
if ($_POST && isset($_POST['login'])) {
    // Obtener credenciales del formulario
    $credencial = $_POST['credencial'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    
    // Validar que no estén vacíos
    if (empty($credencial) || empty($contrasena)) {
        $error = "Por favor, completa todos los campos.";
    } else {
        // Asignar propiedades para el login
        $usuario->contrasena = $contrasena;
        
        // Intentar login
        if ($usuario->login($credencial)) {
            $_SESSION['id_usuario'] = $usuario->id_usuario;
            $_SESSION['email'] = $usuario->email;
            $_SESSION['tipo_usuario'] = $usuario->tipo_usuario;
            $_SESSION['nombre'] = $usuario->nombre;
            
            // Redirigir según el tipo de usuario
            if ($usuario->tipo_usuario === 'admin') {
                header("Location: admin/dashboard.php");
            } elseif ($usuario->tipo_usuario === 'miembro') {
                header("Location: miembro/dashboard.php");
            } elseif ($usuario->tipo_usuario === 'instructor') {
                header("Location: instructor/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Credenciales incorrectas o usuario inactivo.";
        }
    }
}

// Procesar registro
if ($_POST && isset($_POST['registrar'])) {
    $usuario->id_usuario = $_POST['id_usuario'] ?? '';
    $usuario->email = $_POST['email'] ?? '';
    $usuario->contrasena = $_POST['contrasena'] ?? '';
    $usuario->tipo_usuario = $_POST['tipo_usuario'] ?? 'miembro';
    $usuario->nombre = $_POST['nombre'] ?? '';
    $usuario->telefono = $_POST['telefono'] ?? '';
    
    $resultado = $usuario->registrar();
    
    if ($resultado === "exito") {
        $mensaje_registro = "Registro exitoso. Ahora puedes iniciar sesión.";
    } elseif ($resultado === "documento_existe") {
        $error_registro = "El documento ya está registrado.";
    } elseif ($resultado === "email_existe") {
        $error_registro = "El email ya está registrado.";
    } else {
        $error_registro = "Error en el registro. Intenta nuevamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Manager - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold">Gym Manager</h1>
                    <p class="lead">Sistema de gestión para Gimnasio Energía y Movimiento</p>
                    <p>Controla tus clases, membresías y reservas en un solo lugar.</p>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body p-5">
                            <h3 class="card-title text-center mb-4">
                                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                            </h3>
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Documento o Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" name="credencial" placeholder="Ingresa tu documento o email" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Contraseña</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" name="contrasena" placeholder="Ingresa tu contraseña" required>
                                    </div>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" name="login" class="btn btn-primary btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                                    </button>
                                </div>
                            </form>
                            
                            <div class="text-center mt-4">
                                <p class="mb-0">¿No tienes cuenta? 
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#registroModal">Regístrate aquí</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container py-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-dumbbell fa-3x text-primary mb-3"></i>
                        <h5>Gestión de Clases</h5>
                        <p>Reserva y gestiona tus clases de forma fácil y rápida.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-id-card fa-3x text-success mb-3"></i>
                        <h5>Membresías</h5>
                        <p>Controla el estado de tu membresía y fechas de vencimiento.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-chart-bar fa-3x text-info mb-3"></i>
                        <h5>Seguimiento</h5>
                        <p>Revisa tu historial de asistencias y progreso.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Registro -->
    <div class="modal fade" id="registroModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus me-2"></i>Registro de Usuario
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if (isset($mensaje_registro)): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo $mensaje_registro; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($error_registro)): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $error_registro; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Documento de Identidad *</label>
                                <input type="text" class="form-control" name="id_usuario" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" name="nombre" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="text" class="form-control" name="telefono">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contraseña *</label>
                                <input type="password" class="form-control" name="contrasena" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tipo de Usuario *</label>
                                <select class="form-select" name="tipo_usuario" required>
                                    <option value="miembro">Miembro</option>
                                    <option value="instructor">Instructor</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle me-2"></i>
                                Los administradores deben ser creados directamente en la base de datos.
                            </small>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" name="registrar" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Registrarse
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Gym Manager</h5>
                    <p>Sistema de gestión para gimnasios</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>&copy; 2024 Gym Manager. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mostrar modal de registro si hay errores
        <?php if (isset($error_registro)): ?>
            document.addEventListener('DOMContentLoaded', function() {
                var registroModal = new bootstrap.Modal(document.getElementById('registroModal'));
                registroModal.show();
            });
        <?php endif; ?>
    </script>
</body>
</html>