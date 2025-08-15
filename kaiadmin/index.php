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

// Usuarios registrados
$sql_usuarios = "SELECT COUNT(*) AS total_usuarios FROM usuario";
$result_usuarios = $conn->query($sql_usuarios);
$usuarios = $result_usuarios->fetch_assoc()['total_usuarios'] ?? 0;

// Recomendaciones publicadas
$sql_recomendaciones = "SELECT COUNT(*) AS total_recomendaciones FROM recomendacion";
$result_recomendaciones = $conn->query($sql_recomendaciones);
$recomendaciones = $result_recomendaciones->fetch_assoc()['total_recomendaciones'] ?? 0;

$sql = "
  SELECT DAYNAME(fecha_hora) AS dia, COUNT(*) AS total 
  FROM medicion_glucosa 
  WHERE WEEK(fecha_hora) = WEEK(CURDATE()) 
  GROUP BY DAYNAME(fecha_hora) 
  ORDER BY FIELD(DAYNAME(fecha_hora), 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";

$result = $conn->query($sql);

// Inicializar arreglo para las mediciones diarias
$data = ['Monday' => 0, 'Tuesday' => 0, 'Wednesday' => 0, 'Thursday' => 0, 'Friday' => 0, 'Saturday' => 0, 'Sunday' => 0];

if ($result) {
  while ($row = $result->fetch_assoc()) {
    $data[$row['dia']] = $row['total'];
  }
}

$sql_count = "SELECT COUNT(*) AS total_mediciones 
FROM medicion_glucosa
WHERE MONTH(fecha_hora) = MONTH(CURDATE())";
$result = $conn->query($sql_count);

$total_mediciones = $result->fetch_assoc()['total_mediciones'] ?? 0;

$rangoBajo = 70; // límite inferior
$rangoAlto = 140; // límite superior

$sql_pieChart = "SELECT 
            SUM(CASE WHEN med_glucosa < $rangoBajo THEN 1 ELSE 0 END) AS bajo,
            SUM(CASE WHEN med_glucosa BETWEEN $rangoBajo AND $rangoAlto THEN 1 ELSE 0 END) AS normal,
            SUM(CASE WHEN med_glucosa > $rangoAlto THEN 1 ELSE 0 END) AS alto
        FROM medicion_glucosa";

$result = $conn->query($sql_pieChart);
$data = $result->fetch_assoc();

// Obtener las cantidades para el gráfico
$bajo = $data['bajo'] ?? 0;
$normal = $data['normal'] ?? 0;
$alto = $data['alto'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>GlucoGuard Admin</title>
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
            <li class="nav-item active">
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

      <!-- MAIN CONTAINER -->

      <div class="container">
        <div class="page-inner">
          <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
              <h3 class="fw-bold mb-3">Panel Administrativo</h3>
            </div>
          </div>

          <!-- CARDS STATISTICS -->
          <div class="row">
            <div class="col-sm-8 col-md-4">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-primary bubble-shadow-small">
                        <i class="fas fa-users"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Visitantes</p>
                        <h4 class="card-title">1,294</h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-8 col-md-4">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-info bubble-shadow-small">
                        <i class="fas fa-user-check"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Usuarios Registrados</p>
                        <h4 class="card-title"><?php echo number_format($usuarios); ?></h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-8 col-md-4">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-success bubble-shadow-small">
                        <i class="fas fa-book-reader"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Recomendaciones Publicadas</p>
                        <h4 class="card-title"><?php echo number_format($recomendaciones); ?></h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- END CARDS STATISTICS -->

          <div class="row">
            <div class="col-md-8">
              <div class="card card-round">
                <div class="card-header">
                  <div class="card-head-row">
                    <div class="card-title"> Visitas </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="chart-container" style="min-height: 300px">
                    <canvas id="visitorsChart" style="height: 350px;"></canvas>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card card-primary">
                <div class="card-header">
                  <div class="card-head-row">
                    <div class="card-title">Mediciones Totales</div>
                  </div>
                  <div class="card-category">02 de Dic - 08 de Dic</div>
                </div>
                <div class="card-body pb-0">
                  <div class="mb-4 mt-2">
                    <h2><?php echo $total_mediciones; ?> mediciones</h2>
                  </div>
                  <div class="pull-in">
                    <div class="chartjs-size-monitor"
                      style="position: absolute; inset: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                      <div class="chartjs-size-monitor-expand"
                        style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                        <div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0"></div>
                      </div>
                      <div class="chartjs-size-monitor-shrink"
                        style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                        <div style="position:absolute;width:200%;height:200%;left:0; top:0"></div>
                      </div>
                    </div>
                    <canvas id="dailyMetrics" style="display: block; height: 150px; width: 379px;" width="473"
                      height="187" class="chartjs-render-monitor"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">Clasificación de Mediciones</div>
                </div>
                <div class="card-body">
                  <div class="chart-container">
                    <div class="chartjs-size-monitor" style="position: absolute; inset: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                      <div class="chartjs-size-monitor-expand" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                        <div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0"></div>
                      </div>
                      <div class="chartjs-size-monitor-shrink" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                        <div style="position:absolute;width:200%;height:200%;left:0; top:0"></div>
                      </div>
                    </div>
                    <canvas id="pieChart" style="width: 548px; height: 300px; display: block;" width="685" height="375" class="chartjs-render-monitor"></canvas>
                  </div>
                </div>
              </div>
            </div>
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
  <script src="assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>

  <!-- jQuery Scrollbar -->
  <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

  <!-- Chart JS -->
  <script src="assets/js/plugin/chart.js/chart.min.js"></script>

  <!-- jQuery Sparkline -->
  <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

  <!-- Chart Circle -->
  <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

  <!-- Datatables -->
  <script src="assets/js/plugin/datatables/datatables.min.js"></script>

  <!-- Bootstrap Notify -->
  <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

  <!-- jQuery Vector Maps -->
  <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
  <script src="assets/js/plugin/jsvectormap/world.js"></script>

  <!-- Sweet Alert -->
  <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

  <!-- Kaiadmin JS -->
  <script src="assets/js/kaiadmin.min.js"></script>

  <script>
    var myLineChart = new Chart(visitorsChart, {
      type: "line",
      data: {
        labels: [
          "Ene",
          "Feb",
          "Mar",
          "Abr",
          "May",
          "Jun",
          "Jul",
          "Agu",
          "Sep",
          "Oct",
          "Nov",
          "Dec",
        ],
        datasets: [{
          label: "Visitas",
          borderColor: "#1d7af3",
          pointBorderColor: "#FFF",
          pointBackgroundColor: "#1d7af3",
          pointBorderWidth: 2,
          pointHoverRadius: 4,
          pointHoverBorderWidth: 1,
          pointRadius: 4,
          backgroundColor: "transparent",
          fill: true,
          borderWidth: 2,
          data: [
            542, 480, 430, 550, 530, 453, 380, 434, 568, 610, 750, 500,
          ],
        }, ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
          position: "bottom",
          labels: {
            padding: 10,
            fontColor: "#1d7af3",
          },
        },
        tooltips: {
          bodySpacing: 4,
          mode: "nearest",
          intersect: 0,
          position: "nearest",
          xPadding: 10,
          yPadding: 10,
          caretPadding: 10,
        },
        layout: {
          padding: {
            left: 15,
            right: 15,
            top: 15,
            bottom: 15
          },
        },
      },
    });

    var dailyMetrics = document.getElementById('dailyMetrics').getContext('2d');

    var myDailySalesChart = new Chart(dailyMetrics, {
      type: 'line',
      data: {
        labels: ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"],
        datasets: [{
          label: "Mediciones",
          fill: true,
          backgroundColor: "rgba(255,255,255,0.2)",
          borderColor: "#fff",
          data: [
            <?php
            // Convierte los datos en un formato adecuado para el gráfico
            echo implode(',', array_values($data));
            ?>
          ],
        }]
      },
      options: {
        maintainAspectRatio: false,
        legend: {
          display: false
        },
        scales: {
          yAxes: [{
            display: false,
            ticks: {
              fontColor: "rgba(0,0,0,0.5)",
              fontStyle: "bold",
              beginAtZero: true
            },
            gridLines: {
              drawTicks: false,
              display: false
            }
          }],
          xAxes: [{
            display: false,
            gridLines: {
              zeroLineColor: "transparent"
            },
            ticks: {
              padding: -20,
              fontColor: "rgba(255,255,255,0.2)",
              fontStyle: "bold"
            }
          }]
        }
      }
    });

    $("#lineChart").sparkline([10, 6, 1, 16, 72, 68, 26], {
      type: "line",
      height: "70",
      width: "100%",
      lineWidth: "2",
      lineColor: "#177dff",
      fillColor: "rgba(23, 125, 255, 0.14)",
    });

    var pieChart = document.getElementById("pieChart").getContext("2d");

    var myPieChart = new Chart(pieChart, {
      type: "pie",
      data: {
        datasets: [{
          data: [<?php echo $bajo; ?>, <?php echo $normal; ?>, <?php echo $alto; ?>],
          backgroundColor: ["#1d7af3", "#31cc36", "#f3545d"],
          borderWidth: 0,
        }, ],
        labels: ["Bajo", "Normal", "Alto"],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
          position: "bottom",
          labels: {
            fontColor: "rgb(154, 154, 154)",
            fontSize: 11,
            usePointStyle: true,
            padding: 20,
          },
        },
        pieceLabel: {
          render: "percentage",
          fontColor: "white",
          fontSize: 14,
        },
        tooltips: false,
        layout: {
          padding: {
            left: 20,
            right: 20,
            top: 20,
            bottom: 20,
          },
        },
      },
    });
  </script>
</body>

</html>