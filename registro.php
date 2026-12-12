<?php
require_once "db.php";

$mensaje = "";
$tipoAlerta = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alias = trim((string) filter_input(INPUT_POST, "alias", FILTER_UNSAFE_RAW));
    $correo = trim((string) filter_input(INPUT_POST, "correo", FILTER_SANITIZE_EMAIL));
    $password = (string) ($_POST["password"] ?? "");

    if ($alias === "" || mb_strlen($alias, "UTF-8") < 3 || mb_strlen($alias, "UTF-8") > 50) {
        $mensaje = "El alias debe tener entre 3 y 50 caracteres.";
        $tipoAlerta = "aviso";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo, "UTF-8") > 120) {
        $mensaje = "Ingresa un correo electrónico válido.";
        $tipoAlerta = "aviso";
    } elseif (strlen($password) < 8) {
        $mensaje = "La contraseña debe tener al menos 8 caracteres.";
        $tipoAlerta = "aviso";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (alias, correo, password_hash) VALUES (:alias, :correo, :password_hash)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                "alias" => $alias,
                "correo" => $correo,
                "password_hash" => $hash
            ]);

            $mensaje = "¡Registro exitoso! Ya puedes usar tu alias \"" . $alias . "\" en el formulario y en tus reportes.";
            $tipoAlerta = "exito";
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $mensaje = "Ese alias o correo ya está registrado. Intenta con otro.";
            } else {
                $mensaje = "No se pudo completar el registro en este momento.";
            }
            $tipoAlerta = "aviso";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - Alto al Bullying</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <header>
        <h1><strong>"Mi Peor Enemigo"</strong> Registro</h1>
        <p>Crea tu cuenta con un alias para proteger tu identidad</p>
        <nav class="menu-navegacion" aria-label="Navegación principal">
            <a href="index.php?seccion=inicio">Inicio</a>
            <a href="registro.php" class="activo">Registro</a>
            <a href="index.php?seccion=formulario">Formulario</a>
            <a href="contacto.php">Reportar un caso</a>
        </nav>
    </header>

    <main>
        <section class="seccion-reporte">
            <h2>Registro de Usuario</h2>
            <p>Registra un alias, tu correo y una contraseña segura. Después solo usarás tu alias en la encuesta y reportes.</p>

            <?php if ($mensaje !== ""): ?>
                <div class="alerta-<?= htmlspecialchars($tipoAlerta, ENT_QUOTES, "UTF-8") ?>">
                    <?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?>
                </div>
            <?php endif; ?>

            <form method="post" action="registro.php">
                <label for="alias">Alias (3 a 50 caracteres):</label><br>
                <input type="text" id="alias" name="alias" minlength="3" maxlength="50" placeholder="Ej. Valiente26" required><br><br>

                <label for="correo">Correo electrónico:</label><br>
                <input type="email" id="correo" name="correo" maxlength="120" placeholder="ejemplo@correo.com" required><br><br>

                <label for="password">Contraseña (mínimo 8 caracteres):</label><br>
                <input type="password" id="password" name="password" minlength="8" maxlength="72" placeholder="Mínimo 8 caracteres" required><br><br>

                <button type="submit">Registrarme</button>
            </form>
            <p class="centrado"><a href="index.php?seccion=inicio">Volver al inicio</a></p>
        </section>
    </main>

    <footer>
        <p>Proyecto escolar de prevención y convivencia.</p>
    </footer>
</body>
</html>