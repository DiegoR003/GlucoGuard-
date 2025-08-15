<?php
session_start(); // Inicia la sesión, aunque no se utilice para restringir el acceso.
require_once('php/conexion.php');
// Solo obtenemos el id_usuario de la sesión si está disponible
$usuario_id = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null;
//var_dump($_SESSION['privilegio']);
//var_dump($_SESSION['id_usuario']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Avilon Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS (solo una vez) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <meta http-equiv="refresh" content="30">
</head>


<body class="index-page">

  <!-- Header con el enlace al perfil -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center">
        <h1 class="sitename">GlucoGuard</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Inicio</a></li>
          <li><a href="#Acercade">Acerca De</a></li>


          <!-- Mostrar el botón de Perfil si el usuario está autenticado -->
          <?php if (isset($_SESSION['id_usuario'])): ?>
            <li><a href="#services">Niveles de glucosa</a></li>
            <li><a href="#Recomendaciones">Recomendaciones</a></li>
            <li><a href="#team">Indicaciones</a></li>
            <li><a href="perfil.php" data-bs-toggle="modal" data-bs-target="#profileModal">Perfil</a></li>
            <!-- Mostrar el enlace al panel administrativo solo si el privilegio es 1 (Administrador) -->
            <?php if ($_SESSION['privilegio'] === 2): ?>
              <li><a href="./kaiadmin/index.php">Panel Administrativo</a></li>
            <?php endif; ?>

            <!-- Mostrar mensaje de bienvenida con el nombre del usuario -->
            <li><a>  Bienvenido, &nbsp;  <?php echo htmlspecialchars($_SESSION['nombre']); ?>!</a></li>
          <?php else: ?>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Iniciar Sesión</a></li>
          <?php endif; ?>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>



  </header>

  <!-- Modal del perfil -->
  <?php include('perfil.php'); ?>
  <?php include 'login.php'; ?>

  <!-- Agregar los scripts de Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <main class="main">



    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div id="hero-carousel" data-bs-interval="5000" class="container carousel carousel-fade" data-bs-ride="carousel">

        <!-- Slide 1 -->
        <div class="carousel-item active">
          <div class="carousel-container">
            <h2 class="animate__animated animate__fadeInDown">Bienvenidos a <span>GlucoGuard </span></h2>
            <p class="animate__animated animate__fadeInUp">GlucoGuard es un proyecto dirigido al area de la salud, con el cual se podra llevar una buena gestion sobre nuestros niveles de glucosa en la sangre</p>
            <a href="#Acercade" class="btn-get-started animate__animated animate__fadeInUp scrollto">Leer Mas</a>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <div class="carousel-container">
            <h2 class="animate__animated animate__fadeInDown">¿Qué es la glucosa?</h2>
            <p class="animate__animated animate__fadeInUp">La glucosa es un tipo de azúcar que el cuerpo usa como fuente de energía. Proviene de los alimentos que comemos y llega a las células a través de la sangre. El cuerpo mantiene la cantidad adecuada de glucosa usando una hormona llamada insulina. Si hay muy poca o demasiada glucosa, puede causar problemas como la diabetes.</p>

          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
          <div class="carousel-container">
            <h2 class="animate__animated animate__fadeInDown">¿Porque es importante su monitoreo?</h2>
            <p class="animate__animated animate__fadeInUp">Monitorear los niveles de glucosa es importante porque ayuda a las personas con diabetes a mantener su salud. Les permite saber si su azúcar en sangre está bien y si necesitan ajustar su comida o ejercicio. También ayuda a prevenir problemas en los ojos y riñones y les ayuda a planear mejor sus actividades diarias. En resumen, revisar la glucosa es clave para sentirse bien y estar sanos.</p>

          </div>
        </div>

        <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>

        <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
          <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>

      </div>

      <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28 " preserveAspectRatio="none">
        <defs>
          <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"></path>
        </defs>
        <g class="wave1">
          <use xlink:href="#wave-path" x="50" y="3"></use>
        </g>
        <g class="wave2">
          <use xlink:href="#wave-path" x="50" y="0"></use>
        </g>
        <g class="wave3">
          <use xlink:href="#wave-path" x="50" y="9"></use>
        </g>
      </svg>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="Acercade" class="about section">

      <div class="container">

        <div class="row position-relative">

          <div class="col-lg-7 about-img" data-aos="zoom-out" data-aos-delay="200"><img src="assets/img/glucometro.jpg"></div>

          <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
            <h2 class="inner-title">GlucoGuard</h2>
            <div class="our-story">
              <h3>¿Qué es GlucoGuard?</h3>
              <p>GlucoGuard es un proyecto enfocado en el área de la salud que permite gestionar de manera efectiva nuestros niveles de glucosa en sangre.</p>
              <ul>
                <li><i class="bi bi-check-circle"></i> <span>No es necesario pinchar el dedo.</span></li>
                <li><i class="bi bi-check-circle"></i> <span>Facil de usar.</span></li>
                <li><i class="bi bi-check-circle"></i> <span>No invasivo.</span></li>
              </ul>
              <p>Con el uso de GlucoGuard, que es un dispositivo no invasivo que utiliza sensores para medir la glucosa en la sangre, se evita el uso tradicional de los glucometros, que son invasivos y requieren pincharse el dedo. Esto ayuda a prevenir posibles infecciones en pacientes diabéticos.</p>

              <div class="watch-video d-flex align-items-center position-relative">
                <i class="bi bi-play-circle"></i>
                <a href="https://www.youtube.com/watch?v=NLi4ly1zClU" class="glightbox stretched-link">Mira el video!</a>
              </div>
            </div>
          </div>

        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Clients Section -->

    <section id="services" class="services section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <!-- Solo mostrar la sección de gráficas si el usuario está logueado -->
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <div class="container text-center">
                    <h2 class="mb-4">Niveles de glucosa</h2>
                    <p>En esta sección se puede observar los niveles de glucosa de forma gráfica.</p>
                </div>

                <!-- Contenedor para la gráfica de histórico -->
                <div class="col-md-6 ">
                  <div class="card shadow-sm">
                      <div class="card-body">
                          <h3 class="card-title text-center">Histórico semanal de Niveles de Glucosa</h3>

                          <!-- Selector de fecha para elegir el día -->
                          <div class="d-flex justify-content-center align-items-center mb-3">
                            <label for="fechaSeleccionada" class="mr-1">Selecciona el día:</label>
                            <!-- Ajustando el ancho del input con 'w-25' para hacerlo más pequeño -->
                            <input type="date" id="fechaSeleccionada" class="form-control form-control-sm mr-2 w-25">
                            <button id="btnActualizar" class="btn btn-primary btn-sm ms-2">Actualizar</button>
                        </div>
                            <!-- Gráfica histórica -->
                            <canvas id="graficaHistorico" width="400" height="200"></canvas>
                            <?php include('graficas.php'); ?>
                     </div>
                  </div>
              </div>


                <!-- Contenedor para la gráfica del día -->
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h3 class="card-title text-center">Niveles de Glucosa del Día</h3>
                            <canvas id="graficaDia" width="400" height="200"></canvas>
                            
                        </div>
                    </div>
                </div>

            <?php endif; ?>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Datos históricos
  var fechasHistorico = <?php echo json_encode($fechas_historico); ?>;
  var glucosaHistorico = <?php echo json_encode($glucosa_historico); ?>;

  // Datos del día
  var fechasDia = <?php echo json_encode($fechas_dia); ?>;
  var glucosaDia = <?php echo json_encode($glucosa_dia); ?>;

  // Crear la gráfica histórica
  var ctxHistorico = document.getElementById('graficaHistorico').getContext('2d');
  var graficaHistorico = new Chart(ctxHistorico, {
    type: 'line',
    data: {
      labels: fechasHistorico,
      datasets: [{
        label: 'Histórico de Glucosa',
        data: glucosaHistorico,
        borderColor: 'rgba(54, 162, 235, 1)',
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        fill: true
      }]
    }
  });

  // Crear la gráfica del día
  var ctxDia = document.getElementById('graficaDia').getContext('2d');
  var graficaDia = new Chart(ctxDia, {
    type: 'line',
    data: {
      labels: fechasDia,
      datasets: [{
        label: 'Glucosa del Día',
        data: glucosaDia,
        borderColor: 'rgba(255, 99, 132, 1)',
        backgroundColor: 'rgba(255, 99, 132, 0.2)',
        fill: true
      }]
    }
  });

  // Función para actualizar la gráfica histórica con los datos de un día específico
  // Función para actualizar la gráfica histórica con los datos de un día específico
function actualizarGraficaHistorico(fechaSeleccionada) {
    fetch('Graficas.php?fecha=' + fechaSeleccionada)
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Si la respuesta es exitosa, actualizamos la gráfica
          graficaHistorico.data.labels = data.fechas;
          graficaHistorico.data.datasets[0].data = data.glucosa;
          graficaHistorico.update();
        } else {
          // Si no hay datos, mostrar un mensaje o manejar el error
          alert(data.message); // Usamos un alert para mostrar el mensaje
        }
      })
      .catch(error => console.error('Error al obtener los datos:', error));
}

// Evento de cambio para el selector de fecha
document.getElementById('fechaSeleccionada').addEventListener('change', function() {
  var fechaSeleccionada = this.value;
  if (fechaSeleccionada) {
    // Actualizamos la gráfica cuando se selecciona una fecha
    actualizarGraficaHistorico(fechaSeleccionada);
  }
});

// Evento para el botón de actualización
document.getElementById('btnActualizar').addEventListener('click', function() {
  var fechaSeleccionada = document.getElementById('fechaSeleccionada').value;
  if (fechaSeleccionada) {
    // Actualizamos la gráfica cuando el botón es presionado
    actualizarGraficaHistorico(fechaSeleccionada);
  } else {
    alert('Por favor, seleccione una fecha antes de actualizar.');
  }
});

</script>





    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section dark-background">

      <img src="assets/img/cta-bg.jpg" alt="">

      <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-10">
            <div class="text-center">

            </div>
          </div>
        </div>
      </div>

    </section><!-- /Call To Action Section -->

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Verificar si el usuario está logueado usando PHP
        var usuarioLogueado = <?php echo $usuario_id ? 'true' : 'false'; ?>;

        // Si el usuario está logueado, muestra la sección de recomendaciones
        if (usuarioLogueado) {
          document.getElementById('call-to-action').style.display = 'block';
        } else {
          document.getElementById('call-to-action').style.display = 'none';
        }
      });
    </script>



    <!-- Faq Section -->
    <section id="Recomendaciones2" class="faq section">
      <!-- Sección de recomendaciones -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Recomendaciones Adicionales</h2>
        <p>Consejos para mantener un estilo de vida saludable.</p>
      </div>

      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">
            <div class="faq-container">
              <?php include('recomendaciones.php'); ?> <!-- Incluir el archivo PHP con las recomendaciones -->
            </div>
          </div><!-- End Faq Column-->
        </div>
      </div>
    </section><!-- /Faq Section -->

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Verificar si el usuario está logueado usando PHP
        var usuarioLogueado = <?php echo isset($usuario_id) && $usuario_id ? 'true' : 'false'; ?>;

        // Si el usuario está logueado, muestra la sección de recomendaciones
        if (usuarioLogueado) {
          document.getElementById('Recomendaciones2').style.display = 'block';
        } else {
          document.getElementById('Recomendaciones2').style.display = 'none';
        }
      });
    </script>




    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Verificar si el usuario está logueado usando PHP
        var usuarioLogueado = <?php echo $usuario_id ? 'true' : 'false'; ?>;

        // Si el usuario está logueado, muestra la sección de recomendaciones
        if (usuarioLogueado) {
          document.getElementById('Recomendaciones').style.display = 'block';
        } else {
          document.getElementById('Recomendaciones').style.display = 'none';
        }
      });
    </script>

    <!-- Indicaciones -->
    <section id="team" class="team section">


      <div class="container section-title" data-aos="fade-up">
        <h2>Indicaciones</h2>
        <p>Consulta como utilizar tu glucómetro para un buen manejo diario de tus niveles de glucosa.
        </p>
      </div>

      <div class="container">

        <div class="row">

          <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <img src="assets/img/lavado.png" class="img-fluid" alt="" height="150px">
              <div class="member-content">
                <h4>Limpieza de la zona</h4>
                <span>Paso 1</span>
                <p>
                  Limpia la punta de tu dedo indice con una toallita con alcohol.
                </p>

              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <img src="assets/img/prueba.png" class="img-fluid" alt="" height="150px">
              <div class="member-content">
                <h4>Colocar el dedo.</h4>
                <span>Paso 2</span>
                <p>
                  Coloca tu dedo en el sensor para poder hacer la toma.
                </p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <img src="assets/img/datoss.png" class="img-fluid" alt="" height="150px">
              <div class="member-content">
                <h4>Visualización de datos</h4>
                <span>paso 3</span>
                <p>
                  Por ultimo podremos observar los datos arrojados por el glucometro donde podremos observar nuestros niveles de glucosa.
                </p>
              </div>
            </div>
          </div>

        </div>

      </div>

    </section>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Verificar si el usuario está logueado usando PHP
        var usuarioLogueado = <?php echo $usuario_id ? 'true' : 'false'; ?>;

        // Si el usuario está logueado, muestra la sección de recomendaciones
        if (usuarioLogueado) {
          document.getElementById('team').style.display = 'block';
        } else {
          document.getElementById('team').style.display = 'none';
        }
      });
    </script>





  </main>

  <!--preguntas frecuentes-->

  <section id="footer" class="footer light-background">
    <div class="container">

      <section id="faq" class="faq section">


        <div class="container section-title" data-aos="fade-up">
          <h2>Preguntas Frecuentes</h2>

        </div>

        <div class="container">

          <div class="row justify-content-center">

            <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

              <div class="faq-container">

                <div class="faq-item faq-active">
                  <h3>¿Cuándo realizar la prueba?</h3>
                  <div class="faq-content">
                    <p>Hable con su médico sobre la frecuencia y en qué momentos del día debe realizar las pruebas y qué hacer si sus
                      resultados son bajos o altos. La frecuencia de las pruebas puede depender de su tipo específico de diabetes y de
                      su plan de tratamiento personal.</p>
                  </div>
                  <i class="faq-toggle bi bi-chevron-right"></i>
                </div>

                <div class="faq-item">
                  <h3>¿Por qué se pincha en el dedo anular?</h3>
                  <div class="faq-content">
                    <p>Los dedos pulgar e índice suelen evitarse debido a que son más utilizados en la vida diaria y tienen más sensibilidad, lo que podría resultar incómodo. Preferentemente, hay que escoger las partes laterales de los dedos de las manos ya que tienen una mayor vascularización.</p>
                  </div>
                  <i class="faq-toggle bi bi-chevron-right"></i>
                </div>

                <div class="faq-item">
                  <h3>¿Por qué se recomienda realizar el pinchazo en las áreas laterales de los dedos?</h3>
                  <div class="faq-content">
                    <p>Es recomendado realizar la prueba en estas área debido a que tienen menor sensibilidad al dolor, poseen un mejor flujo sanguineo y tienen una mejor cicatrización.</p>
                  </div>
                  <i class="faq-toggle bi bi-chevron-right"></i>
                </div>

              </div>

            </div>

          </div>

        </div>

      </section>

    </div>
  </section>


  <div id="Redes" class="container">
    <footer class="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
      <div class="col-md-4 d-flex flex-column text-start">

        <span class="mb-3 mb-md-0 text-body-secondary">&copy; 2024 GLUCOGUARD México S.A. de C.V.</span>


        <span class="mt-3">Avalado por:</span>


        <div class="mt-2">
          <a href="https://www.scielo.org.mx/pdf/rmib/v44nspe1/2395-9126-rmib-44-spe1-70.pdf" class="text-body-secondary">Institución 1</a><br>
          <a href="https://repository.uaeh.edu.mx/revistas/index.php/huejutla/article/view/11558" class="text-body-secondary">Institución 2</a><br>
          <a href="https://memoriascnib.mx/index.php/memorias/article/view/763" class="text-body-secondary">Institución 3</a>
        </div>
      </div>


      <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
        <li class="ms-3"><a class="text-body-secondary" href=""
            target="_blank">
            <i class="bi bi-facebook" style="font-size: 1.5rem;"></i>
          </a></li>
        <li class="ms-3"><a class="text-body-secondary"
            href=""
            target="_blank">
            <i class="bi bi-twitter" style="font-size: 1.5rem;"></i>
          </a></li>
        <li class="ms-3"><a class="text-body-secondary" href=""
            target="_blank">
            <i class="bi bi-instagram" style="font-size: 1.5rem;"></i>
          </a></li>
        <li class="ms-3"><a class="text-body-secondary" href=""
            target="_blank">
            <i class="bi bi-tiktok" style="font-size: 1.5rem;"></i>
          </a></li>
        <li class="ms-3"><a class="text-body-secondary" href=""
            target="_blank">
            <i class="bi bi-youtube" style="font-size: 1.5rem;"></i>
          </a></li>
      </ul>
    </footer>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Verificar si el usuario está logueado usando PHP
      var usuarioLogueado = <?php echo $usuario_id ? 'true' : 'false'; ?>;

      // Si el usuario está logueado, muestra la sección de recomendaciones
      if (usuarioLogueado) {
        document.getElementById('footer').style.display = 'block';
      } else {
        document.getElementById('footer').style.display = 'none';
      }
    });
  </script>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>


</body>



<script>
  function toggleProfile() {
    const profileSection = document.getElementById('profileSection');
    if (profileSection.style.display === 'flex') {
      profileSection.style.display = 'none';
    } else {
      profileSection.style.display = 'flex';
    }
  }
</script>

<script>
  const boton = document.querySelector('.boton');

  window.onscroll = function() {
    if (window.scrollY > 3900) {
      boton.classList.add('visible');
    } else {
      boton.classList.remove('visible');
    }
  };
</script>

<script>
  function toggleChat() {
    const chatSection = document.getElementById('chatSection');
    chatSection.style.display = chatSection.style.display === 'none' ? 'block' : 'none';
  }
</script>

<script>
  const sendButton = document.querySelector('.send-button');
  const chatMessages = document.querySelector('.chat-messages');

  sendButton.addEventListener('click', () => {
    const messageInput = document.querySelector('.chat-input');
    const messageText = messageInput.value;

    if (messageText.trim()) {
      const messageDiv = document.createElement('div');
      messageDiv.textContent = messageText;
      messageDiv.className = 'message sent'; // Añadir clase para mensaje enviado

      chatMessages.appendChild(messageDiv);
      messageInput.value = ''; // Limpiar el campo de entrada
      chatMessages.scrollTop = chatMessages.scrollHeight; // Desplazarse hacia abajo
    }
  });
</script>


<!-- Boton WhatsApp -->
<script src="https://static.elfsight.com/platform/platform.js" async></script>
<div class="elfsight-app-de40dcce-f4bc-47b5-ab10-1469d6d27afc" data-elfsight-app-lazy></div>







</html>