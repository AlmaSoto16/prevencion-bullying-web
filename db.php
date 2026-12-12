<?php
$host = "sql209.infinityfree.com";
$dbname = "if0_43409544_proyecto";
$user = "if0_43409544";
$password = "PeD498uVVN"; // Configuración local común de XAMPP; no usar así en producción.

try { //Intenta hacer la conexión creando un nuevo objeto y especificando la informacion que se requiere 
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ] //Indica a PHP que si ocurre algún error en la BD lo informe
        
    );
} catch (PDOException $e) { //Si algo falla o escribiste algo mal, atrapa el error y manda un msj
    // No mostrar detalles internos de la base de datos al visitante.
    exit("No fue posible conectar con la base de datos en este momento.");
}
?>