<?php
$configPath = __DIR__ . '/../../config/confg.json';
if (!file_exists($configPath)) {
    die("No se encontró archivo de configuración: $configPath");
}
$config = json_decode(file_get_contents($configPath), true);

$url = $config["url"];
$appToken = $config["app_token"];
$userToken = $config["user_token"];


// formulario

$nombre = $_POST["nombre"];
$area = $_POST["area"];
$correo = $_POST["correo"];
$servicio = $_POST["servicio"];
$tipo = $_POST["tipo"];
$prioridad = (int)$_POST["prioridad"];
$descripcion = $_POST["descripcion"];



// inicio de sesión

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $url . "/initSession",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "App-Token: $appToken",
        "Authorization: user_token $userToken"
    ]
]);

$respuesta = curl_exec($curl);
curl_close($curl);

$session = json_decode($respuesta, true);

if (!isset($session["session_token"])) {
    die("Error al iniciar sesión con la API");
}

$sessionToken = $session["session_token"];



// contenido del ticket

$contenido = "

Nombre: $nombre

Área: $area

Correo: $correo
Tipo : $tipo

Servicio solicitado:
$servicio

Descripción:

$descripcion

";



// ticket data

$ticket = [
    "input" => [
        "name" => $servicio,
        "content" => $contenido,
        "priority" => $prioridad
    ]
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $url . "/Ticket",
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => json_encode($ticket),
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "App-Token: $appToken",
        "Session-Token: $sessionToken"
    ]
]);

$resultado = curl_exec($curl);
$http = curl_getinfo($curl, CURLINFO_HTTP_CODE);

curl_close($curl);



// cerrar sesión en GLPI

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $url . "/killSession",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "App-Token: $appToken",
        "Session-Token: $sessionToken"
    ]
]);

curl_exec($curl);
curl_close($curl);



// logs

if ($http == 201) {

    echo "Ticket creado correctamente.";

} else {

    echo "Error al crear el ticket.<br><br>";

    echo $resultado;
}

?>