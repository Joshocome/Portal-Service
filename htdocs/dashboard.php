<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="../assets/css/index.css" rel="stylesheet" />
    <!-- Carga de la librería Keycloak -->
    <script src="https://cdn.jsdelivr.net/npm/keycloak-js@latest/dist/keycloak.min.js"></script>
    <script src="../assets/js/login.js" defer></script>
    <script src="../assets/js/index.js" defer></script>
    <script src="assets/js/dashboard.js" defer></script>
    <title>CF-Services</title>
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar">
      <div class="logo">
        <ul class="nav-links">
          <li><a href="#" id="service">IT-Service</a></li>
        </ul>
      </div>

      <ul class="nav-links">
        <li><a href="#" id="Manual">Manual</a></li>
        <li><a href="#" id="Reporte">Reportar Problemas</a></li>
      </ul>
    </nav>

 <!-- Formulario de Reportes De Servicis IT -->

    <div id="panelService" class="panel">
      <div class="panel-header">
        <h2>Ticket de servicios</h2>
      </div>

      <form action="../assets/php/ticketS.php" method="POST" id="serviceForm">
        <input name="nombre" id="nombre" type="text" placeholder="Nombre" required />
        <input name="area" id="area" type="text" placeholder="Área de trabajo" required />
        <input name="correo" id="correo" type="email" placeholder="Correo" required />

        <select name="servicio" required>
          <option disabled selected>Seleccionar servicio</option>
          <option>Prestamo o asignacion de equipo de computo </option>
          <option>Mantenimiento a equipo/accesorios de computo</option>
          <option>Instalacion de software</option>
          <option>movimiento de equipo</option>
        </select>

        <select name="prioridad" required>
          <option disabled selected>Prioridad</option>
          <option value="6">Crítica</option>
          <option value="5">Alta</option>
          <option value="3">Normal</option>
          <option value="2">Baja</option>
        </select>

        <textarea name="descripcion" placeholder="Explícanos tu problema :D" required></textarea>

        <button type="submit">Enviar</button>
        <button type="button" id="cerrarService">Cancelar</button>
      </form>
    </div>

    <!-- Formulario de Reportes a glpi -->

    <div id="panelReporte" class="panel">
      <div class="panel-header">
        <h2>Ticket de servicios</h2>
      </div>

      <form id="reportForm" action="../assets/php/ticketR.php" method="POST">
        <input name="nombre" type="text" placeholder="Nombre" required />
        <input name="area" type="text" placeholder="Área de trabajo" required />
        <input name="correo" type="email" placeholder="Correo" required />

        <select name="servicio" required>
          <option value="" disabled selected>¿Problema con algún servicio?</option>
          <option value="Bookstack">Bookstack</option>
          <option value="ERPNEXT">ERPNEXT</option>
          <option value="Nextcloud">Nextcloud</option>
          <option value="No">No</option>
        </select>

        <select name="tipo" required>
          <option value="" disabled selected>Tipo de problema</option>
          <option value="Red">Red</option>
          <option value="Periferico">Periférico</option>
          <option value="CPU">CPU</option>
          <option value="Impresora">Impresora</option>
          <option value="No">No</option>
        </select>

        <select name="prioridad" required>
          <option value="" disabled selected>Prioridad</option>
          <option value="6">Crítica</option>
          <option value="5">Alta</option>
          <option value="3">Normal</option>
          <option value="2">Baja</option>
        </select>

        <textarea name="descripcion" placeholder="Explícanos tu problema :D" required></textarea>

        <button type="submit">Enviar</button>
        <button type="button" id="cerrar">Cancelar</button>
      </form>
    </div>

    <!-- Panel de Manual de Usuario -->
    <div id="panelManual" class="manual-panel">
      <div class="manual-header">
        <h2>Manual de usuario</h2>
        <button id="cerrarManual">&times;</button>
      </div>

      <div class="manual-content">
        <p>
          Bienvenido al manual de usuario. Aquí encontrarás una guía rápida sobre
          cómo entrar a los servicios que el equipo de IT ha puesto a tu
          disposición. En esta pantalla de inicio encontrarás los servicios disponibles
          (ten en cuenta que no todos los servicios están disponibles para todos los usuarios;
          si no puedes acceder a alguno, contacta con soporte técnico).
        </p>
        
        <ul>
          <li>
            <h3>Bookstack</h3>
            <p>
              Bookstack es un servicio de documentación. Aquí podrás encontrar
              toda la información necesaria para saber cómo operar alguna
              herramienta o realizar procesos internos.
            </p>
          </li>
          <li>
            <h3>GLPI</h3>
            <p>
              GLPI es un servicio de tickets para reportar fallas en servicios o equipos de cómputo.
            </p>
          </li>
          <li>
            <h3>ERPNEXT</h3>
            <p>
              Servicio de gestión empresarial para proyectos, tareas, clientes y proveedores.
            </p>
          </li>
          <li>
            <h3>Nextcloud</h3>
            <p>
              Almacenamiento en la nube para gestionar y compartir archivos, fotos y videos.
            </p>
          </li>
        </ul>
      </div>
    </div>

    <!-- Contenedor Principal / Tarjetas de Accesos Directos -->
    <main class="container">
      <div class="block">
        <img class="favicon" src="../assets/img/logo.png" alt="Logo Cactus Feliz" />
      </div>

      <div class="block2">
        <a href="http://bookstack.cf/login" class="card" target="_blank" rel="noopener noreferrer">
          <div class="service-icon">
            <img src="../assets/img/BOOKSTACK.png" alt="Bookstack" />
          </div>
        </a>

        <a href="http://erpnext.cf/#login" class="card" target="_blank" rel="noopener noreferrer">
          <div class="service-icon">
            <img src="../assets/img/ERPNEXT.png" alt="ERPNEXT" />
          </div>
        </a>

        <a href="http://nextcloud.cf" class="card" target="_blank" rel="noopener noreferrer">
          <div class="service-icon">
            <img src="../assets/img/NEXCLOUD.png" alt="Nextcloud" />
          </div>
        </a>
      </div>
    </main>

    <!-- Inicialización Única de Keycloak SSO -->
    <script>
      const keycloak = new Keycloak({
        url: "http://192.168.100.87:8080",
        realm: "Cactus-Feliz",
        clientId: "portal",
      });

      async function initDashboard() {
        try {
          const authenticated = await keycloak.init({
            onLoad: "login-required",
            checkLoginIframe: false,
          });

          if (authenticated) {
            console.log("Autenticado con éxito en Dashboard");
          }
        } catch (error) {
          console.error("Error cargando sesión en el dashboard:", error);
        }
      }

      initDashboard();
    </script>
  </body>
</html>