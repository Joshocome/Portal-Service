<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CF-Services - Login Directo</title>
    <link href="../assets/css/login.css" rel="stylesheet" />
  </head>

  <body>
    <form class="login" id="loginForm">
      <div class="div_log">
        <div class="form__group">
          <input type="text" id="username" class="form__field" placeholder="Usuario" required />
          <label class="form__label">Usuario</label>
        </div>

        <div class="form__group">
          <input type="password" id="password" class="form__field" placeholder="Contraseña" required />
          <label class="form__label">Contraseña</label>
        </div>
      </div>

      <button type="submit">Iniciar Sesión</button>

      <div class="img-input">
        <img src="../assets/img/logo.png" alt="Logo" />
      </div>
    </form>

    <script>
      const form = document.getElementById('loginForm');

      form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;

        // Petición al endpoint OpenID Token de Keycloak
        const tokenEndpoint = "http://192.168.100.87:8080/realms/Cactus-Feliz/protocol/openid-connect/token";

        const params = new URLSearchParams();
        params.append('client_id', 'portal');
        params.append('grant_type', 'password');
        params.append('username', username);
        params.append('password', password);

        try {
          const response = await fetch(tokenEndpoint, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: params
          });

          if (response.ok) {
            const data = await response.json();
            localStorage.setItem('kc_token', data.access_token);
            localStorage.setItem('kc_refreshToken', data.refresh_token);

            window.location.href = "dashboard.php";
          } else {
            alert("Credenciales incorrectas. Por favor, inténtelo de nuevo o contacte al administrador de TI.");
          }
        } catch (error) {
          console.error("Error al autenticar:", error);
          alert("Error al autenticar. Por favor, inténtelo de nuevo o contacte al administrador de IT.");
        }
      });
    </script>
  </body>
</html>