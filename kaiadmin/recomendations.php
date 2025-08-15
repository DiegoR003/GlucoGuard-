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

$sqlRecomendaciones = "SELECT id_recomendacion, titulo, recomendacion, fecha_hora_rec FROM recomendacion";
$stmtRecomendaciones = $conn->prepare($sqlRecomendaciones);
$stmtRecomendaciones->execute();
$resultRecomendaciones = $stmtRecomendaciones->get_result();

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
  <title>GlucoGuard Admin: Recomendaciones</title>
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
            <li class="nav-item">
              <a href="./users.php">
                <i class="fas fa-users"></i>
                <p>Usuarios</p>
              </a>
            </li>
            <li class="nav-item active">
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
            <h3 class="fw-bold mb-3">Gestión de Entradas</h3>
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
                <a href="#">Recomendaciones</a>
              </li>
            </ul>
          </div>
          <div class="row">
            <!-- DATA TABLE: USERS -->
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h4 class="card-title">Recomendaciones Publicadas</h4>
                    <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"
                      data-bs-target="#addRowModal">
                      <i class="fa fa-plus"></i>
                      Crear Recomendación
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
                            <span class="fw-mediumbold">Agregar Recomendación</span>
                          </h5>
                          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p class="small">
                            Ingrese los datos correspondientes para agregar una nueva recomendación.
                          <form method="POST" action="addRecomendacion.php">
                            <div class="row">
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label>Título</label>
                                  <input id="addTitle" name="titulo" type="text" class="form-control" placeholder="Título" required />
                                </div>
                              </div>
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label>Recomendación</label>
                                  <textarea id="addText" name="recomendacion" class="form-control" placeholder="Escribe una descripción" rows="3" required></textarea>
                                </div>
                              </div>
                            </div>
                            <div class="row justify-content-center">
                              <div class="col-md-6">
                                <div class="form-group form-group-default">
                                  <label>Fecha de Publicación</label>
                                  <input id="addPubDate" name="fecha_publicacion" type="date" class="form-control w-100" required>
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="button" id="addRowButton" class="btn btn-primary">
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
                          <th style="width: 10%;">Título</th>
                          <th>Recomendación</th>
                          <th>Fecha</th>
                          <th>Acción</th>
                        </tr>
                      </thead>
                      <tfoot>
                        <tr>
                          <th>Título</th>
                          <th>Recomendación</th>
                          <th>Fecha</th>
                          <th>Acción</th>
                        </tr>
                      </tfoot>
                      <tbody>
                        <?php
                        while ($recomendacion = $resultRecomendaciones->fetch_assoc()) {
                          $idRecomendacion = htmlspecialchars($recomendacion['id_recomendacion']);
                          $titulo = htmlspecialchars($recomendacion['titulo']);
                          $recomendacionTexto = htmlspecialchars($recomendacion['recomendacion']);
                          $fechaPublicacion = htmlspecialchars($recomendacion['fecha_hora_rec']);

                        ?>
                          <tr>
                            <td><?php echo $titulo; ?></td>
                            <td><?php echo $recomendacionTexto; ?></td>
                            <td><?php echo $fechaPublicacion; ?></td>
                            <td>
                              <div class="btn-group" role="group">
                                <!-- Editar botón -->
                                <a href="editRecomendation.php?id=<?php echo $idRecomendacion; ?>&titulo=<?php echo urlencode($titulo); ?>&recomendacion=<?php echo urlencode($recomendacionTexto); ?>&fecha=<?php echo urlencode($fechaPublicacion); ?>" class="btn btn-link btn-primary btn-sm" data-bs-toggle="tooltip" title="Editar Recomendación">
                                  <i class="fa fa-edit"></i>
                                </a>

                                <!-- Eliminar botón -->
                                <a role="button" class="btn btn-link btn-danger" data-bs-toggle="tooltip" title="Eliminar Recomendación" href="eliminar_recomendacion.php?id=<?php echo $idRecomendacion; ?>">
                                  <i class="fa fa-times"></i>
                                </a>
                              </div>
                            </td>
                          </tr>
                        <?php
                        }
                        ?>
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

      $("#addRowButton").click(function(e) {
        e.preventDefault(); // Evita que el formulario haga un submit tradicional

        // Envía los datos al servidor mediante AJAX
        $.ajax({
          url: "addRecomendacion.php", // Archivo PHP que procesará los datos
          method: "POST",
          data: {
            titulo: $("#addTitle").val(),
            recomendacion: $("#addText").val(),
            fecha_publicacion: $("#addPubDate").val(),
          },
          success: function(response) {
            console.log("Respuesta del servidor:", response);

            // Si la inserción fue exitosa, agrega la fila a la tabla
            if (response === "success") {
              var action = `
                  <td>
                    <div class="form-button-action">
                      <button type="button" class="btn btn-link btn-primary btn-lg" data-bs-toggle="tooltip" title="Edit Task">
                        <i class="fa fa-edit"></i>
                      </button>
                      <button type="button" class="btn btn-link btn-danger" data-bs-toggle="tooltip" title="Remove">
                        <i class="fa fa-times"></i>
                      </button>
                    </div>
                  </td>`;

              $("#add-row")
                .dataTable()
                .fnAddData([
                  $("#addTitle").val(),
                  $("#addText").val(),
                  $("#addPubDate").val(),
                  action,
                ]);

              // Limpia el formulario y cierra el modal
              $("#addTitle").val("");
              $("#addText").val("");
              $("#addPubDate").val("");
              $("#addRowModal").modal("hide");

              // Redirecciona a 'recommendations.php' después de la inserción exitosa
              window.location.href = "recomendations.php";
            } else {
              window.location.href = "recomendations.php";
            }
          },
          error: function(xhr, status, error) {
            console.error("Error en la solicitud AJAX:", error);
            alert("Ocurrió un error al procesar la solicitud.");
          },
        });
      });



    });

    var SweetAlert2Demo = (function() {
      //== Demos
      var initDemos = function() {

        $("#alert_demo_7").click(function(e) {
          swal({
            title: "¿Estás seguro de eliminar esta recomendación?",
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
                title: "Recomendación Eliminada",
                text: "La recomendación ha sido eliminado correctamente.",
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