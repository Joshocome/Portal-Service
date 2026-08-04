console.log("Desde login.js:", keycloak);

function iniciarSesion() {
  console.log("Login:", keycloak.login);
  keycloak.login({
    redirectUri: "http://192.168.100.87/dashboard.php",
  });
}
