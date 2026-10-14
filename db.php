<?php
$host = "localhost";
$dbname = "prevencion_bullying";
$user = "root";
$password = ""; // Configuración local común de XAMPP; no usar así en producción.

try { //Intenta hacer la conexión creando un nuevo objeto y especificando la informacion que se requiere 
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION] //Indica a PHP que si ocurre algún error 
        //en la BD lo informe
    );
} catch (PDOException $e) { //Si algo falla o escribiste algo mal, atrapa el error y manda un msj
    // No mostrar detalles internos de la base de datos al visitante.
    exit("No fue posible conectar con la base de datos.");
}
?>
