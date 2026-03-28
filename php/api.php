<?php

include __DIR__ . "/../vendor/autoload.php";

// Importa las clases necesarias desde sus namespaces
use DotEnv\Environment;
use Handler\Repository;

// Carga las variables de entorno desde el archivo .env ubicado en el directorio raíz del proyecto
if (!Environment::load(realpath(__DIR__ . "/../"))) {
    // Si no se encuentra el archivo .env, muestra un mensaje de error y detiene la ejecución
    echo "No se ha encontrado el archivo de variables de entorno (.env)";
    exit;
}

// Crea una instancia de la clase Repository para conectarse a la base de datos
$repository = Repository::create(
    "127.0.0.1",                  // Dirección del servidor de base de datos
    "peticiones_api",            // Nombre de la base de datos
    Environment::get("DBUSER"),  // Usuario (desde el .env)
    Environment::get("PASS")     // Contraseña (desde el .env)
);

// Obtiene los parámetros desde la URL (GET). Si no están definidos, se asigna un valor vacío.
$dni   = $_GET["dni"]   ?? "";
$iban  = $_GET["iban"]  ?? "";
$token = $_GET["token"] ?? "";

// Verifica que todos los parámetros requeridos estén presentes
if (!isset($dni) || !isset($iban) || !isset($token)) {
    // Si falta alguno, responde con error 404 y un mensaje en JSON
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "Hay datos incompletos"]);
    exit;
}

// Verifica que el token recibido coincida con el hash SHA-256 de la clave secreta del .env
if ($token !== hash("sha256", Environment::get("SECRET_KEY"))) {
    // Si el token es inválido, responde con error 404 y un mensaje
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "El token no coincide"]);
    exit;
}

// Limpia el IBAN quitando espacios en blanco
$iban = preg_replace("/\s/", "", $iban);

// Consulta en la base de datos si existe una coincidencia de DNI e IBAN en la tabla 'datos_banco'
$data = $repository->get("datos_banco", ["dni" => $dni, "iban" => $iban]);

// Devuelve un JSON indicando si se encontró información (success = true) o no
echo json_encode(["success" => count($data) > 0]);
