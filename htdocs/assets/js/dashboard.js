keycloak
  .init({
    onLoad: "check-sso",
  })
  .then(function (authenticated) {
    if (!authenticated) {
      location.href = "index.php";

      return;
    }

    console.log(keycloak.token);
  });

function logout() {
  keycloak.logout({
    redirectUri: "http://localhost/",
  });
}
