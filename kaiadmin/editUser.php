<?php
require_once('../php/conexion.php');
session_start();
$conexion = new Conexion();
$conn = $conexion->getConexion();

$usuario_id = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null;

if ($usuario_id) {
  $sql = "SELECT nombre, correo FROM usuario WHERE id_usuario = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $usuario_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $usuario = $result->fetch_assoc();
} else {
  $usuario = [
    'nombre' => 'Invitado',
    'correo' => 'No disponible',
  ];
}

// Asegúrate de que el ID del usuario esté en la URL
if (isset($_GET['id'])) {
  $userId = $_GET['id'];

  // Consulta SQL para obtener los datos del usuario
  $sql = "SELECT * FROM usuario WHERE id_usuario = $userId";
  $result = $conn->query($sql);

  // Verificar si se encontró el usuario
  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $currentPrivilege = $user['privilegio']; // Obtener el privilegio
  } else {
    echo "Usuario no encontrado";
    exit;
  }
} else {
  echo "ID de usuario no especificado";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>GlucoGuard Admin: Editar Usuario</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="./assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

  <!-- FONTS AND ICONS -->
  <script src="./assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: { families: ["Public Sans:300,400,500,600,700"] },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["./assets/css/fonts.min.css"],
      },
      active: function () {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS FILES -->
  <link rel="stylesheet" href="./assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="./assets/css/plugins.min.css" />
  <link rel="stylesheet" href="./assets/css/kaiadmin.min.css" />

</head>

<body>
  <div class="wrapper">
    <!-- SIDEBAR -->
    <div class="sidebar" data-background-color="dark">
      <div class="sidebar-logo">
        <!-- LOGO HEADER -->
        <div class="logo-header" data-background-color="dark" style="display: flex; align-items: center; justify-content: center;">
          <a href="./index.php" class="logo" style="text-align: center; display: flex; align-items: center;">
            <span class="navbar-brand" style="color: white; font-weight: bold; font-size: 20px;">GLUCOGUARD</span>
          </a>
          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="gg-menu-right"></i>
            </button>
            <button class="btn btn-toggle sidenav-toggler">
              <i class="gg-menu-left"></i>
            </button>
          </div>
          <button class="topbar-toggler more">
            <i class="gg-more-vertical-alt"></i>
          </button>
        </div>
        <!-- END LOGO HEADER -->
      </div>
      <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
          <ul class="nav nav-secondary">
            <li class="nav-item">
              <a href="./index.php">
                <i class="fas fa-home"></i>
                <p>Panel Principal</p>
              </a>
            </li>
            <li class="nav-section">
              <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
              </span>
              <h4 class="text-section">Menú</h4>
            </li>
            <li class="nav-item active">
              <a href="./users.php">
                <i class="fas fa-users"></i>
                <p>Usuarios</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./recomendations.php">
                <i class="fas fa-pen"></i>
                <p>Recomendaciones</p>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <!-- END SIDEBAR -->

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <!-- LOGO HEADER -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
              <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- END LOGO HEADER -->
        </div>
        <!-- NAVBAR HEADER -->
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
          <div class="container-fluid">
            <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
              <div class="input-group">
                <div class="input-group-prepend">
                  <button type="submit" class="btn btn-search pe-1">
                    <i class="fa fa-search search-icon"></i>
                  </button>
                </div>
                <input type="text" placeholder="Buscar..." class="form-control" />
              </div>
            </nav>

            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
              <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                  aria-expanded="false" aria-haspopup="true">
                  <i class="fa fa-search"></i>
                </a>
                <ul class="dropdown-menu dropdown-search animated fadeIn">
                  <form class="navbar-left navbar-form nav-search">
                    <div class="input-group">
                      <input type="text" placeholder="Buscar..." class="form-control" />
                    </div>
                  </form>
                </ul>
              </li>
              <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                  <div class="avatar-sm">
                    <img src="assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
                  </div>
                  <span class="profile-username">
                    <span class="op-7">Hola,</span>
                    <span id="nombre" class="fw-bold"><?php echo htmlspecialchars($usuario['nombre']); ?></span>
                  </span>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                  <div class="dropdown-user-scroll scrollbar-outer">
                    <li>
                      <div class="user-box">
                        <div class="avatar-lg">
                          <img src="assets/img/profile.jpg" alt="image profile" class="avatar-img rounded" />
                        </div>
                        <div class="u-text">
                          <h4><?php echo htmlspecialchars($usuario['nombre']); ?></h4>
                          <p class="text-muted"><?php echo htmlspecialchars($usuario['correo']); ?></p>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="../logout.php">Cerrar Sesión</a>
                    </li>
                  </div>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
        <!-- END NAVBAR -->
      </div>

      <div class="container">
        <div class="page-inner">
          <div class="page-header">
            <h3 class="fw-bold mb-3">Gestión de Usuarios</h3>
            <ul class="breadcrumbs mb-3">
              <li class="nav-home">
                <a href="#">
                  <i class="icon-home"></i>
                </a>
              </li>
              <li class="separator">
                <i class="icon-arrow-right"></i>
              </li>
              <li class="nav-item">
                <a href="#">Usuarios</a>
              </li>
              <li class="separator">
                <i class="icon-arrow-right"></i>
              </li>
              <li class="nav-item">
                <a href="#">Editar Usuario</a>
              </li>
            </ul>
          </div>
          <div class="row">
            <!-- DATA TABLE: USERS -->
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">Editar Usuario</div>
                </div>
                <div class="card-body">
                  <form method="POST" action="updateUser.php?id=<?php echo $userId; ?>">
                    <div class="row">
                      <div class="col-md-4 pe-0">
                        <div class="form-group form-group-default">
                          <label>Nombre</label>
                          <input id="editName" name="name" type="text" class="form-control"
                            value="<?php echo $user['nombre']; ?>" placeholder="Nombre" />
                          <input type="hidden" name="userId" value="<?php echo $userId; ?>">
                        </div>
                      </div>
                      <div class="col-md-4 pe-0">
                        <div class="form-group form-group-default">
                          <label>Apellido Paterno</label>
                          <input id="editPaternal" name="paternal" type="text" class="form-control"
                            value="<?php echo $user['apellido_p']; ?>" placeholder="Apellido paterno" />
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group form-group-default">
                          <label>Apellido Materno</label>
                          <input id="editMaternal" name="maternal" type="text" class="form-control"
                            value="<?php echo $user['apellido_m']; ?>" placeholder="Apellido materno" />
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6 pe-0">
                        <div class="form-group form-group-default">
                          <label>Fecha de Nacimiento</label>
                          <input id="editBirthDate" name="birthDate" type="date" class="form-control"
                            value="<?php echo $user['fecha_nacimiento']; ?>" />
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group form-group-default">
                          <label>Privilegio</label>
                          <select id="editPrivilege" name="privilege" class="form-select">
                          <option value="2" <?php echo ($currentPrivilege == 2) ? 'selected' : ''; ?>>Administrador</option>
                          <option value="1" <?php echo ($currentPrivilege == 1) ? 'selected' : ''; ?>>Usuario Normal</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6 pe-0">
                        <div class="form-group form-group-default">
                          <label>Correo Electrónico</label>
                          <input id="editEmail" name="email" type="email" class="form-control"
                            value="<?php echo $user['correo']; ?>" placeholder="ejemplo@dominio.com" />
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group form-group-default">
                          <label>Clave</label>
                          <input id="editPassword" name="password" type="password" class="form-control"
                            placeholder="Clave de Acceso" />
                        </div>
                      </div>
                    </div>
                    <div class="mt-3 text-center">
                      <button type="submit" class="btn btn-primary">Editar</button>
                      <a role="button" href="./users.php" class="btn btn-danger">Cancelar</a>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <!-- END DATA TABLE: USERS -->
          </div>
        </div>
      </div>

      <footer class="footer">
        <div class="container-fluid d-flex justify-content-between">
          <nav class="pull-left">
            <ul class="nav">
              <li class="nav-item">
                <a class="nav-link" href="/index.php">
                  GLUCOGUARD
                </a>
              </li>
            </ul>
          </nav>
          <div class="copyright">
            Copyright © 2024 GlucoGuard, Inc.</a>
          </div>
        </div>
      </footer>
    </div>
  </div>
  <!--   Core JS Files   -->
  <script src="./assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="./assets/js/core/popper.min.js"></script>
  <script src="./assets/js/core/bootstrap.min.js"></script>

  <!-- jQuery Scrollbar -->
  <script src="./assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
  <!-- Datatables -->
  <script src="./assets/js/plugin/datatables/datatables.min.js"></script>
  <!-- Kaiadmin JS -->
  <script src="./assets/js/kaiadmin.min.js"></script>
</body>

</html>