<?php

// Carga automática de clases
include __DIR__ . "/../vendor/autoload.php";

// Importa las clases necesarias desde sus respectivos namespaces
use DotEnv\Environment;
use Handler\Repository;

// Intenta cargar las variables de entorno desde el archivo .env
if (!Environment::load(__DIR__ . "/../")) {
    // Si no se encuentra el archivo .env, muestra un mensaje de error y detiene la ejecución
    echo "No se ha encontrado el archivo de variables de entorno (.env)";
    exit;
}

// Obtiene los parámetros 'dni', 'iban' y 'respuesta' desde la URL (GET)
// Si no están definidos, se les asigna un valor por defecto
$dni     = $_GET["dni"] ?? "";
$iban    = $_GET["iban"] ?? "";
$success = $_GET["respuesta"] === "true"; // Se interpreta como booleano

// Verifica que se hayan recibido correctamente todos los parámetros esperados
if (!isset($dni) || !isset($iban) || !isset($success)) {
    // Si falta alguno, responde con un JSON indicando fallo y finaliza el script
    echo json_encode(["success" => false]);
    exit;
}

// Crea una instancia del repositorio (posiblemente una clase para manejo de base de datos)
$repository = Repository::create(
    "127.0.0.1",                 // Dirección del servidor de base de datos
    "peticiones_api",           // Nombre de la base de datos
    Environment::get("DBUSER"), // Usuario de la base de datos (desde .env)
    Environment::get("PASS")    // Contraseña (desde .env)
);

// Elimina los espacios del IBAN para asegurarse de que se almacene en un formato limpio
$iban = preg_replace("/\s/", "", $iban);

// Inserta un nuevo registro en la tabla 'registro_peticiones' con los datos recibidos
$repository->post(
    "registro_peticiones", [
    "dni"       => $dni,
    "iban"      => $iban,
    "respuesta" => $success ? 1 : 0,              // Se guarda como 1 o 0 en lugar de booleano
    "usuario"   => Environment::get("USER")       // Nombre de usuario desde las variables de entorno
]);

// Devuelve una respuesta en formato JSON indicando si la operación fue exitosa
echo json_encode(["success" => $success]);
