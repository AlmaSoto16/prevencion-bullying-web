<?php
require_once "db.php"; //Carga la conexion del archivo anterior para poder trabajar en la BD
$confirmacion = "";
$tipoAlerta = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") { //Revisa si el usuario envio el mensaje presionando el boton, si es asi, lo guarda en "mensaje
    $alias = trim((string) filter_input(INPUT_POST, "alias", FILTER_UNSAFE_RAW));
    $mensaje = trim((string) filter_input(INPUT_POST, "mensaje", FILTER_UNSAFE_RAW));
    //trim: le quita al mensaje los espacios sobrantes
    
    if ($alias === "" || mb_strlen($alias, "UTF-8") <3 || mb_strlen($alias, "UTF-8") >50) {
        $confirmacion = "Escribe tu alias (de 3 a 50 caracteres).";
        $tipoAlerta = "aviso";
    } else if ($mensaje === "") { //Comprueba que el mensaje no este vacío
        $confirmacion = "Escribe tu reporte, no tengas miedo.";
        $tipoAlerta = "aviso";
    } else if (mb_strlen($mensaje, "UTF-8") > 500) {
        $confirmacion = "Tu reporte supera el límite de 500 caracteres.";
        $tipoAlerta = "aviso";
    } else {
        $sql = "INSERT INTO mensajes (alias, mensaje) VALUES (:alias, :mensaje)";
        $stmt = $pdo->prepare($sql); //toma la consulta y la ejecuta enviando los datos reales
        $stmt->execute(["alias" => $alias, "mensaje" => $mensaje]);
        $confirmacion = "Gracias por tu valentía, " . $alias . ". Tu reporte se guardó.";
        $tipoAlerta = "exito";
        //Si todo sale bien guarda un texto de exito
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Bullying</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <header>
        <h1><strong>"Mi Peor Enemigo"</strong> Casos de Bullying</h1>
        <p>Espacio confidencial de apoyo y orientación</p>
        <nav class="menu-navegacion" aria-label="Navegación principal">
            <a href="index.php?seccion=inicio">Inicio</a>
            <a href="index.php?seccion=formulario">Formulario</a>
            <a href="contacto.php" class="activo">Reportar un caso</a>
        </nav>
    </header>

    <main>
        <section class="seccion-reporte">
            <h2>Reportar una situación</h2>
            <p>Escribe tu reporte si sufres o presencias bullying. Procura no compartir datos personales 
                sensibles como nombres o domicilios exactos. "Cuidado con lo que envias"</p>

            <?php if ($confirmacion !== ""): ?> <!--Revisa si la variable de confirmacion tiene
                                                    texto o si hubo algun error-->
                <div class="alerta-<?= htmlspecialchars($tipoAlerta, ENT_QUOTES, "UTF-8") ?>">
                    <?= htmlspecialchars($confirmacion, ENT_QUOTES, "UTF-8") ?>
                </div>
                <!--Si hay un mensaje, lo imprime de forma segura para evitar ataques de codigo-->
            <?php endif; ?>

            <form method="post" action="contacto.php"> <!--metodo post para enviar datos de forma oculta-->
                <label for="alias">Tu Alias:</label><br>
                <input type="text" id="alias" name="alias" minlength="3" maxlength="50" placeholder="Escribe tu alias" required><br><br>

                <label for="mensaje">Tu caso (máximo 500 caracteres):</label><br>
                <textarea id="mensaje" name="mensaje" minlength="5" maxlength="500" placeholder="Describe brevemente
                qué ocurrió..." rows="5" required></textarea><br><br> <!--area de texto con limite de 500 
                                                                   caracteres y evita que quede vacio-->
                <button type="submit">Guardar reporte</button>
            </form>
            <p class="centrado"><a href="index.php?seccion=inicio">Volver al inicio</a></p>
        </section>
    </main>
    <footer> <!-- PIE DE LA PAGINA -->
        <p>Proyecto escolar de prevención y convivencia.</p>
    </footer>
</body>
</html>