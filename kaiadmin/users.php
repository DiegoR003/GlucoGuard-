<?php
session_start(); // Inicia la sesión, aunque no se utilice para restringir el acceso.
require_once('../php/conexion.php');
 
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

// Consulta para obtener los usuarios registrados
$sqlUsers = "SELECT id_usuario, nombre, apellido_p, apellido_m, fecha_nacimiento, correo FROM usuario";
$stmt = $conn->prepare($sqlUsers);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>GlucoGuard Admin: Usuarios</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="./assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

  <!-- FONTS AND ICONS -->
  <script src="./assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: {
        families: ["Public Sans:300,400,500,600,700"]
      },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["./assets/css/fonts.min.css"],
      },
      active: function() {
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
            <li class="nav-item">
              <a href="../../index.php">
                <i class="fas fa-home"></i>
                <p>panel publico</p>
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
            <a href="index.php" class="logo">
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
            </ul>
          </div>
          <div class="row">
            <!-- DATA TABLE: USERS -->
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h4 class="card-title">Usuarios Registrados</h4>
                    <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"
                      data-bs-target="#addRowModal">
                      <i class="fa fa-plus"></i>
                      Agregar Usuario
                    </button>
                  </div>
                </div>
                <div class="card-body">
                  <!-- ADD USER MODAL -->
                  <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                       
                      <div class="modal-header border-0">
                          <h5 class="modal-title">
                            <span class="fw-mediumbold">Agregar Usuario</span>
                          </h5>
                          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                      </div>
                        
                        <div class="modal-body">
                          <p class="small">
                            Ingrese los datos correspondientes para agregar un nuevo usuario. <b>Nota: Los usuarios se
                              crearán sin los privilegios de Administrador.</b>
                          </p>
                          <form action="./insertUser.php" method="POST">
                            <div class="row">
                              <div class="col-md-4 pe-0">
                                <div class="form-group form-group-default">
                                  <label>Nombre</label>
                                  <input id="addName" name="addName" type="text" class="form-control" placeholder="Nombre" />
                                </div>
                              </div>
                              <div class="col-md-4 pe-0">
                                <div class="form-group form-group-default">
                                  <label>Apellido Paterno</label>
                                  <input id="addPaternal" name="addPaternal" type="text" class="form-control"
                                    placeholder="Apellido paterno" />
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group form-group-default">
                                  <label>Apellido Materno</label>
                                  <input id="addMaternal" name="addMaternal" type="text" class="form-control"
                                    placeholder="Apellido materno" />
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6 pe-0">
                                <div class="form-group form-group-default">
                                  <label>Fecha de Nacimiento</label>
                                  <input id="addBirthDate" name="addBirthDate" type="date" class="form-control">
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group form-group-default">
                                  <label>Correo Electrónico</label>
                                  <input id="addEmail" name="addEmail" type="email" class="form-control"
                                    placeholder="ejemplo@dominio.com">
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label>Clave</label>
                                  <input id="addPassword" name="addPassword" type="password" class="form-control"
                                    placeholder="Clave de Acceso">
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="submit" id="addRowButton" class="btn btn-primary">
                            Agregar
                          </button>
                          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                            Cancelar
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- END ADD USER MODAL -->

                  <div class="table-responsive">
                    <table id="add-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Nombre</th>
                          <th>Apellido Paterno</th>
                          <th>Apellido Materno</th>
                          <th>Fecha de Nacimiento</th>
                          <th>Correo Electrónico</th>
                          <th style="width: 10%">Acción</th>
                        </tr>
                      </thead>
                      <tfoot>
                        <tr>
                          <th>Nombre</th>
                          <th>Apellido Paterno</th>
                          <th>Apellido Materno</th>
                          <th>Fecha de Nacimiento</th>
                          <th>Correo Electrónico</th>
                          <th>Acción</th>
                        </tr>
                      </tfoot>
                      <tbody>
                        <?php while ($usuario = $result->fetch_assoc()): ?>
                          <tr>
                            <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['apellido_p']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['apellido_m']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['correo']); ?></td>
                            <td>
                              <div class="form-button-action">
                                <!-- Editar usuario -->
                                <a role="button" data-bs-toggle="tooltip" title="Editar Usuario"
                                  class="btn btn-link btn-primary btn-lg"
                                  href="./editUser.php?id=<?php echo $usuario['id_usuario']; ?>">
                                  <i class="fa fa-edit"></i>
                                </a>
                                <!-- Eliminar usuario -->
                                <a role="button" class="btn btn-link btn-danger" data-bs-toggle="tooltip"
                                  title="Eliminar Usuario" href="./deleteUser.php?id=<?php echo $usuario['id_usuario']; ?>">
                                  <i class="fa fa-times"></i>
                                </a>
                              </div>
                            </td>
                          </tr>
                        <?php endwhile; ?>
                      </tbody>

                    </table>
                  </div>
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

  <!-- SweetAlert JS -->
  <script src="./assets/js/plugin/sweetalert/sweetalert.min.js"></script>
  <!-- jQuery Scrollbar -->
  <script src="./assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
  <!-- Datatables -->
  <script src="./assets/js/plugin/datatables/datatables.min.js"></script>
  <!-- Kaiadmin JS -->
  <script src="./assets/js/kaiadmin.min.js"></script>

  <script>
    $(document).ready(function() {
      $("#basic-datatables").DataTable({});

      $("#multi-filter-select").DataTable({
        pageLength: 5,
        initComplete: function() {
          this.api()
            .columns()
            .every(function() {
              var column = this;
              var select = $(
                  '<select class="form-select"><option value=""></option></select>'
                )
                .appendTo($(column.footer()).empty())
                .on("change", function() {
                  var val = $.fn.dataTable.util.escapeRegex($(this).val());

                  column
                    .search(val ? "^" + val + "$" : "", true, false)
                    .draw();
                });

              column
                .data()
                .unique()
                .sort()
                .each(function(d, j) {
                  select.append(
                    '<option value="' + d + '">' + d + "</option>"
                  );
                });
            });
        },
      });

      // Add Row
      $("#add-row").DataTable({
        pageLength: 5,
      });

      var action =
        '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

      $("#addRowButton").click(function() {
        $("#add-row")
          .dataTable()
          .fnAddData([
            $("#addName").val(),
            $("#addPaternal").val(),
            $("#addMaternal").val(),
            $("#addBirthDate").val(),
            $("#addEmail").val(),
            action,
          ]);
        $("#addRowModal").modal("hide");
      });
    });

    var SweetAlert2Demo = (function() {
      //== Demos
      var initDemos = function() {

        $("#alert_demo_7").click(function(e) {
          swal({
            title: "¿Estás seguro de eliminar a este usuario?",
            text: "Una vez confirmado no será posible revertir la acción.",
            icon: "warning",
            buttons: {
              confirm: {
                text: "Sí, eliminar",
                className: "btn btn-warning",
              },
              cancel: {
                visible: true,
                text: "Cancelar",
                className: "btn btn-danger",
              },
            },
          }).then((Delete) => {
            if (Delete) {
              swal({
                title: "Usuario Eliminado",
                text: "El usuario ha sido eliminado correctamente.",
                icon: "success",
                buttons: {
                  confirm: {
                    text: "Listo",
                    className: "btn btn-success",
                  },
                },
              });
            } else {
              swal.close();
            }
          });
        });
      };

      return {
        //== Init
        init: function() {
          initDemos();
        },
      };
    })();

    //== Class Initialization
    jQuery(document).ready(function() {
      SweetAlert2Demo.init();
    });
  </script>
</body>

</html>