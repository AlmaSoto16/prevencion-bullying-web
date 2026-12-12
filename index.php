<?php
require_once "db.php";

$seccion = isset($_GET['seccion']) ? (string) $_GET['seccion'] : 'inicio';
$seccionesPermitidas = ['inicio', 'formulario'];
if (!in_array($seccion, $seccionesPermitidas, true)) {
    $seccion = 'inicio';
}

$encuestaEnviada = false;
$errorEncuesta = "";

$opcionesP14 = ['Nunca', 'Rara vez', 'Algunas Veces', 'Frecuentemente'];
$opcionesP15 = ['Verbal', 'Físico', 'Exclusión Social', 'Cibernético'];
$opcionesP16 = ['Salón de Clases', 'Patio o áreas comunes', 'Redes Sociales', 'Fuera de la Escuela'];
$opcionesP17 = ['Querer sentirse superior', 'Presión de amigos', 'Problemas personales', 'Buscar llamar la atención'];
$opcionesP18 = ['Nada grave', 'Poco grave', 'Grave', 'Muy grave'];
$opcionesP19 = ['Un amigo', 'Un familiar', 'Un profesor', 'Autoridades escolares'];
$opcionesP20 = ['Campañas de concientización', 'Mayor vigilancia', 'Sanciones más estrictas', 'Talleres para estudiantes'];

if ($seccion === 'formulario' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreRaw = filter_input(INPUT_POST, 'campo_nombre', FILTER_UNSAFE_RAW);
    $nombre = is_string($nombreRaw) ? trim($nombreRaw) : "";

    if ($nombre === "" || mb_strlen($nombre, "UTF-8") < 2 || mb_strlen($nombre, "UTF-8") > 50) {
        $errorEncuesta = "Escribe tu nombre o alias (entre 2 y 50 caracteres).";
    }

    $respuestasSiNo = [];
    if ($errorEncuesta === "") {
        for ($i = 1; $i <= 13; $i++) {
            $valor = filter_input(INPUT_POST, "pregunta" . $i, FILTER_VALIDATE_INT, [
                "options" => ["min_range" => 0, "max_range" => 1]
            ]);
            if ($valor === null || $valor === false) {
                $errorEncuesta = "Responde la pregunta " . $i . " seleccionando Sí o No.";
                break;
            }
            $respuestasSiNo[$i] = (int) $valor;
        }
    }

    $listasOpciones = [
        14 => $opcionesP14,
        15 => $opcionesP15,
        16 => $opcionesP16,
        17 => $opcionesP17,
        18 => $opcionesP18,
        19 => $opcionesP19,
        20 => $opcionesP20,
    ];

    $respuestasTexto = [];
    if ($errorEncuesta === "") {
        foreach ($listasOpciones as $numPreg => $permitidas) {
            $valRaw = filter_input(INPUT_POST, "pregunta" . $numPreg, FILTER_UNSAFE_RAW);
            $val = is_string($valRaw) ? trim($valRaw) : "";
            if (!in_array($val, $permitidas, true)) {
                $errorEncuesta = "Selecciona una opción válida en la pregunta " . $numPreg . ".";
                break;
            }
            $respuestasTexto[$numPreg] = $val;
        }
    }

    if ($errorEncuesta === "") {
        $sql = "INSERT INTO `formulario` (
            `Nombre Completo`,
            `Pregunta 1`, `Pregunta 2`, `Pregunta 3`, `Pregunta 4`, `Pregunta 5`,
            `Pregunta 6`, `Pregunta 7`, `Pregunta 8`, `Pregunta 9`, `Pregunta 10`,
            `Pregunta 11`, `Pregunta 12`, `Pregunta 13`,
            `Pregunta 14`, `Pregunta 15`, `Pregunta 16`, `Pregunta 17`, `Pregunta 18`, `Pregunta 19`, `Pregunta 20`
        ) VALUES (
            :nombre_completo,
            :p1, :p2, :p3, :p4, :p5,
            :p6, :p7, :p8, :p9, :p10,
            :p11, :p12, :p13,
            :p14, :p15, :p16, :p17, :p18, :p19, :p20
        )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "nombre_completo" => $nombre,
            "p1"  => $respuestasSiNo[1],
            "p2"  => $respuestasSiNo[2],
            "p3"  => $respuestasSiNo[3],
            "p4"  => $respuestasSiNo[4],
            "p5"  => $respuestasSiNo[5],
            "p6"  => $respuestasSiNo[6],
            "p7"  => $respuestasSiNo[7],
            "p8"  => $respuestasSiNo[8],
            "p9"  => $respuestasSiNo[9],
            "p10" => $respuestasSiNo[10],
            "p11" => $respuestasSiNo[11],
            "p12" => $respuestasSiNo[12],
            "p13" => $respuestasSiNo[13],
            "p14" => $respuestasTexto[14],
            "p15" => $respuestasTexto[15],
            "p16" => $respuestasTexto[16],
            "p17" => $respuestasTexto[17],
            "p18" => $respuestasTexto[18],
            "p19" => $respuestasTexto[19],
            "p20" => $respuestasTexto[20],
        ]);

        $encuestaEnviada = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALTO AL BULLYING</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <header> <!-- ENCABEZADO DE LA PAGINA -->
        <h1><strong>"Mi Peor Enemigo"</strong> El Bullying</h1>
        <div class="logo">
            <img src="Imagenes/logo-pagina.webp" alt="Logo de Página">
        </div>
        <p>¡Bienvenido a un lugar seguro!</p>
        <nav class="menu-navegacion">
            <a href="index.php?seccion=inicio">Inicio</a>
            <a href="registro.php">Registro</a>
            <a href="index.php?seccion=formulario">Formulario</a>
            <a href="contacto.php">Reportar un caso</a>
            <a href="#recursos-externos">Recursos de Informacion</a>
        </nav>
    </header>

    <!--SECCION DE INICIO-->
    <?php if ($seccion === 'inicio'): ?>
        <main> <!-- ESTRUCTURA FUNDAMENTAL QUE VERA EL USUARIO EN LA PAGINA -->
            <div class="slogan-motivador">
                <p>"El Bullying te asecha y nos asecha..." ¡Acabemos con él!</p>
                <img src="Imagenes/alto-bullying.webp" alt="Alto al Bullying">
                <img src="Imagenes/niña-sufre.webp" alt="Niña sufriendo bullying">
            </div>

            <aside class="objetivo">
                <h3>¿Qué busca esta página?</h3>
                <p>El objetivo de la creación de este espacio, es impactar en los jóvenes
                    sobre el concepto del bullying, sus consecuencias y daños, ya sea físicos
                    o psicológicos, para que así se den cuenta que esto que se practica día
                    a día no es nada bueno y hay que cambiarlo.
                </p>
            </aside>

            <section class="concepto"> <!-- SECCION PRINCIPAL DE INTRODUCCION -->
                <h2>¿Qué es el bullying?</h2>
                <p class="centro">Es una conducta agresiva que se repite y en la que existe un desequilibrio de poder.
                    Puede ser física, verbal, social o digital.</p>
            </section>

            <section class="listas-daños"> <!-- SECCION SE DAÑOS CON LISTA UL -->
                <h2>Daños Principales</h2>
                <ul class="daño-victima">
                    <h2>¿Cómo daña el bullying a las víctimas?</h2>
                    <li>Depresión y Ansiedad.</li>
                    <li>Baja Autoestima.</li>
                    <li>Pensamientos autolesivos o suicidas.</li>
                    <li>Bajo rendimiento Escolar.</li>
                    <li>Absentismo y Deserción.</li>
                    <li>Somatización del estrés.</li>
                    <li>Transtornos del sueño y alimentación.</li>
                    <li>Dificultad para entablar relaciones.</li>
                    <li>Aislamiento voluntario.</li>
                </ul>
                <ul class="daño-agresor">
                    <h2>¿Cómo daña el bullying a los agresores?</h2>
                    <p>Aunque solo suele prestarse atención a los afectados,
                        los agresores sufren algo al mismo tiempo:
                    </p>
                    <li>Aprendizaje de patrones dañinos.</li>
                    <li>Progresión hacia delitos o violencia adulta.</li>
                    <li>Falta de empatía y desconexión afectiva.</li>
                    <li>Relaciones interpersonales frágiles.</li>
                    <li>Dificultades en el control de impulsos.</li>
                    <li>Malestar emocional oculto.</li>
                    <li>Fracaso y rechazo escolar.</li>
                    <li>Conflictos en el entorno laboral.</li>
                </ul>
            </section>

            <section class="info-acoso"> <!-- SECCION SOBRE POR QUE HABLAR DEL BULLYING -->
                <h2>¿Por qué debemos hablar del acoso escolar?</h2>
                <p>El acoso escolar o bullying es cualquier maltrato físico, verbal o 
                    psicológico que se repite entre compañeros con el tiempo. 
                    No es un simple juego ni una broma pasajera, ya que lastima el bienestar 
                    emocional, el rendimiento académico y la sana convivencia.</p>
            </section>

            <section class="tipos-acoso"> <!-- SECCION DE TIPOS DE BULLYING CON LISTA UL -->
                <h2>Tipos de Acoso Escolar</h2>
                <p>Estas son algunas formas de bullying que pueden ocurrir dentro o fuera del plantel:</p>
                <ul class="lista-tipos-acoso">
                    <li><strong>Acoso Verbal:</strong> Apodos ofensivos, burlas, amenazas o 
                    comentarios despectivos por el físico o la economía.</li>
                    <li><strong>Acoso Físico:</strong> Golpes, empujones, zancadillas o romper 
                    y esconder cosas de otra persona.</li>
                    <li><strong>Acoso Social:</strong> Dejar a alguien fuera de propósito, inventar 
                    chismes o hacer que los demás lo ignoren.</li>
                    <li><strong>Ciberbullying:</strong> Molestar o humillar por redes sociales, 
                    chats o juegos en línea mediante mensajes, fotos o cuentas falsas.</li>
                </ul>
            </section>

            <section id="recursos-externos" class="recursos-externos tarjeta-seccion">
                <h2>Enlaces y recursos externos de apoyo</h2>
                <p>Consulta información confiable y páginas oficiales para aprender más
                    o pedir orientación:
                </p>

                <div class="tarjetas-enlaces">
                    <a class="enlace-recurso" href="https://www.unicef.org/mexico/historias/hablando-con-ni%C3%B1as-ni%C3%B1os-y-adolescentes-sobre-acoso" target="_blank" rel="noopener noreferrer">
                        <strong>UNICEF México — Acoso escolar</strong>
                        <span>Guía informativa sobre cómo identificar y prevenir el bullying.</span>
                    </a>
                    <a class="enlace-recurso" href="https://www.gob.mx/sep" target="_blank" rel="noopener noreferrer">
                        <strong>Secretaría de Educación Pública (SEP)</strong>
                        <span>Portal oficial educativo con programas de convivencia escolar.</span>
                    </a>
                    <a class="enlace-recurso" href="https://difjalisco.gob.mx/" target="_blank" rel="noopener noreferrer">
                        <strong>Sistema DIF Jalisco</strong>
                        <span>Sitio institucional de asistencia y protección integral en Jalisco.</span>
                    </a>
                </div>
            </section>

            <aside class="ayuda">
                <h4>¿Quién te puede ayudar?</h4>
                <p>Puedes llamar o acudir a estas instituciones:</p>
                <p><strong>1-Instituto Jalisciense de Salud Mental (SALME)</strong>3338333838</p>
                <p><strong>2-DIF Jalisco</strong>3336244154 / 3336247935</p>
                <p><em>¡No te quedes callado! Dilo a tus profesores</em></p>
            </aside>

            <div class="imagenes-cierre">
                <img src="Imagenes/daño-bullying.webp" alt="Daños del Bullying">
                <img src="Imagenes/niños-unidos.webp" alt="Niños unidos contra el bullying">
            </div>

            <section> <!-- SECCION DE CONCLUSION DEL TEMA -->
                <h2>Mensaje para promover el respeto</h2>
                <p class="centro">Las diferencias no justifican la violencia. Escuchar, acompañar y pedir ayuda
                    puede marcar la diferencia.</p>
                <div class="imagen-paz">
                    <img src="Imagenes/mundo-feliz.webp" alt="Paz y Amor en el Mundo">
                </div>
            </section>
        </main>
    <?php endif; ?>

    <!--SECCION DE FORMULARIO-->
    <?php if ($seccion == 'formulario'): ?>
        <h2>Encuesta De Bullying</h2>
        <p><em>Ayúdanos a contestar este formulario con honestidad,
                el objetivo es orientar y prevenir.</em>
        </p>

        <?php if ($encuestaEnviada): ?>
            <div class="alerta-exito">
                <strong>¡Registro exitoso!</strong> Tus respuestas se enviaron correctamente. Gracias por participar.
            </div>
        <?php elseif ($errorEncuesta !== ""): ?>
            <div class="alerta-aviso">
                <? htmlspecialchars($errorEncuesta, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form action="index.php?seccion=formulario" method="post">
            <div class="tarjeta-pregunta">
                <label for="nombre">Nombre Completo o Alias</label><br>
                <input type="text" id="nombre" name="campo_nombre" minlength="2" maxlength="50" placeholder="Escribe tu nombre o alias" required>
            </div>

            <?php
            $preguntasSiNo = [
                1  => "¿Sabes identificar qué situaciones se consideran bullying?",
                2  => "¿Has presenciado bullying dentro de tu escuela?",
                3  => "¿Alguna vez has sido tú, víctima de bullying?",
                4  => "¿Has presenciado bullying respecto a la situación económica de alguien?",
                5  => "¿Te ha tocado observar que utilicen redes sociales para molestar o humillar a alguien?",
                6  => "¿Consideras que tanto el bullying digital como el bullying presencial son igual de dañinos para las víctimas?",
                7  => "¿Crees que una simple broma puede convertirse en bullying cuando ya es repetitiva?",
                8  => "¿Consideras que víctimas de bullying suelen tener dificultades para contar lo que sienten?",
                9  => "¿Tienes a alguien de confianza (ya sea en tu escuela o en tu entorno familiar) a quién pudieras acudir si sufrieras de bullying?",
                10 => "¿Crees que las autoridades escolares si toman en serio las denuncias de bullying?",
                11 => "¿Te sentirías cómodo/a y seguro si denunciaras un caso de bullying?",
                12 => "¿Has permanecido callado/a al presenciar bullying para evitar problemas?",
                13 => "¿Crees que hablar sobre el bullying en la escuela ayuda a prevenirlo?",
            ];

            foreach ($preguntasSiNo as $num => $textoPreg):
            ?>
                <div class="tarjeta-pregunta">
                    <p><strong><?= $num ?>. <?= htmlspecialchars($textoPreg, ENT_QUOTES, "UTF-8") ?></strong></p><br>
                    <input type="radio" id="p<?= $num ?>_si" name="pregunta<?= $num ?>" value="1" required>
                    <label for="p<?= $num ?>_si">Sí</label><br>
                    <input type="radio" id="p<?= $num ?>_no" name="pregunta<?= $num ?>" value="0" required>
                    <label for="p<?= $num ?>_no">No</label>
                </div>
            <?php endforeach; ?>

            <div class="tarjeta-pregunta">
                <p><strong>14. ¿Con qué frecuencia has visto bullying en tu escuela?</strong></p><br>
                <?php foreach ($opcionesP14 as $idx => $op): ?>
                    <input type="radio" id="p14_<?= $idx ?>" name="pregunta14" value="<?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?>" required>
                    <label for="p14_<?= $idx ?>"><?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?></label><br>
                <?php endforeach; ?>
            </div>

            <div class="tarjeta-pregunta">
                <p><strong>15. ¿Qué tipo de bullying has visto con mayor frecuencia?</strong></p><br>
                <?php foreach ($opcionesP15 as $idx => $op): ?>
                    <input type="radio" id="p15_<?= $idx ?>" name="pregunta15" value="<?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?>" required>
                    <label for="p15_<?= $idx ?>"><?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?></label><br>
                <?php endforeach; ?>
            </div>

            <div class="tarjeta-pregunta">
                <p><strong>16. ¿Dónde consideras que ocurre más frecuentemente el bullying?</strong></p><br>
                <?php foreach ($opcionesP16 as $idx => $op): ?>
                    <input type="radio" id="p16_<?= $idx ?>" name="pregunta16" value="<?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?>" required>
                    <label for="p16_<?= $idx ?>"><?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?></label><br>
                <?php endforeach; ?>
            </div>

            <div class="tarjeta-pregunta">
                <p><strong>17. ¿Cuál crees que es una de las principales razones por las que alguien hace bullying?</strong></p><br>
                <?php foreach ($opcionesP17 as $idx => $op): ?>
                    <input type="radio" id="p17_<?= $idx ?>" name="pregunta17" value="<?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?>" required>
                    <label for="p17_<?= $idx ?>"><?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?></label><br>
                <?php endforeach; ?>
            </div>

            <div class="tarjeta-pregunta">
                <p><strong>18. ¿Qué tan grave consideras el bullying?</strong></p><br>
                <?php foreach ($opcionesP18 as $idx => $op): ?>
                    <input type="radio" id="p18_<?= $idx ?>" name="pregunta18" value="<?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?>" required>
                    <label for="p18_<?= $idx ?>"><?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?></label><br>
                <?php endforeach; ?>
            </div>

            <div class="tarjeta-pregunta">
                <p><strong>19. ¿A quién acudirías primero si fueras víctima de bullying?</strong></p><br>
                <?php foreach ($opcionesP19 as $idx => $op): ?>
                    <input type="radio" id="p19_<?= $idx ?>" name="pregunta19" value="<?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?>" required>
                    <label for="p19_<?= $idx ?>"><?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?></label><br>
                <?php endforeach; ?>
            </div>

            <div class="tarjeta-pregunta">
                <p><strong>20. ¿Qué medida crees que ayudaría más a prevenir el bullying?</strong></p><br>
                <?php foreach ($opcionesP20 as $idx => $op): ?>
                    <input type="radio" id="p20_<?= $idx ?>" name="pregunta20" value="<?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?>" required>
                    <label for="p20_<?= $idx ?>"><?= htmlspecialchars($op, ENT_QUOTES, "UTF-8") ?></label><br>
                <?php endforeach; ?>
            </div>

            <button type="submit">Enviar Formulario</button>
            <p><a href="index.php?seccion=inicio">Volver al inicio</a></p>
        </form>
    <?php endif; ?>

    <footer> <!-- PIE DE LA PAGINA -->
        <p>Proyecto escolar de prevención y convivencia.</p>
    </footer>
</body>

</html>