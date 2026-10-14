<?php
require_once "db.php"; //Carga la conexion del archivo anterior para poder trabajar en la BD
$confirmacion = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {  //Revisa si el usuario envio el mensaje presionando 
    $mensaje = trim($_POST["mensaje"] ?? ""); //el boton, si es asi, lo guarda en "menssaje"
               //trim: le quita al mensaje los espacios sobrantes
    if ($mensaje !== "" && mb_strlen($mensaje) <= 500) { //Comprueba que el mensaje no este vacío
    //Si cumplee con eso prepara una consulta SQL segura
        $sql = "INSERT INTO mensajes (mensaje) VALUES (:mensaje)";
        $stmt = $pdo->prepare($sql); //toma la consulta y la ejecuta enviando los datos reales
        $stmt->execute(["mensaje" => $mensaje]);
        $confirmacion = "Gracias. Tu mensaje de convivencia se guardó.";
        //Si todo sale bien guarda un texto de exito
    } else {
        $confirmacion = "Escribe un mensaje de hasta 500 caracteres.";
        //Si no guarad un mensaje pidiendo corrección
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje de convivencia</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header><h1>Mensaje de convivencia</h1></header>
    <main>
        <section>
            <p>Escribe una idea general para promover el respeto. No incluyas nombres
            ni información privada ni describas casos reales.</p>

            <?php if ($confirmacion !== ""): ?> <!--Revisa si la variable de confirmacion tiene
                                                    texto o si hubo algun error-->
                <p><?= htmlspecialchars($confirmacion, ENT_QUOTES, "UTF-8") ?></p>
                <!--Si hay un mensaje, lo imprime de forma segura para evitar ataques de codigo-->
            <?php endif; ?>

            <form method="post"> <!--metodo post para enviar datos de forma oculta-->
                <label for="mensaje">Tu mensaje (máximo 500 caracteres):</label><br>
                <textarea id="mensaje" name="mensaje" maxlength="500"
                    rows="5" required></textarea><br><br> <!--area de texto con limite de 500 
                                                            caracteres y evita que quede vacio-->
                <button type="submit">Guardar mensaje</button>
            </form>
            <p><a href="index.php">Volver al inicio</a></p>
        </section>
    </main>
</body>
</html>