# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** Página de prevención contra el bullying escolar.
* **Institución:** Centro de Bachillerato Tecnologico Industrial y de Servicios No.49 
* **Equipo de Desarrollo / Autores:**
  * Alma Yaretzi Soto García - Rol: Líder de Proyecto / Backend
  * Ximena Saraí López Hernández - Rol: Frontend / UI Designer
* **Grupo y Turno:** 5º Semestre - Grupo F
* **Profesor(a):** Dunia Luna Martínez
* **Enlace al Repositorio en GitHub:** https://github.com/AlmaSoto16/prevencion-bullying-web
* **Enlace al Sitio Web Publicado:** https://soto-alma.infinityfreeapp.com/

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
Es una página web informativa e interactiva diseñada para concientizar a los estudiantes sobre el acoso escolar, los tipos que existen y las consecuencias que generan tanto en víctimas como en agresores, además de difundir mensajes para promover el respeto y también un apartado seguro donde los usuarios puedan registrarse, enviar reportes de situaciones que estén pasando y consultar números de apoyo directos.

### 2.2 Problema que resuelve
* Punto 1 - Espacio virtual seguro y anónimo para reportar situaciones graves o severas de algún acto de bullying.
* Punto 2 - Promoción del respeto y compañerismo en el entorno escolar.
* Punto 3 - Divulgación de recursos y grupos sociales de apoyo con números directos para los estudiantes.
* Punto 4 - Canal informativo para la prevención del bullying.

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:** Para informarse y enviar sus casos.
2. **Docentes y Orientadores:** Para revisar las inquietudes recibidas.
3. **Grupos Sociales Federales:** Para orientación y apoyo a los estudiantes.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

|   Capa / Herramienta     | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :---                     | :---                  | :---                | :---                   |
| **Frontend**             | HTML, CSS             | HTML5, CSS3         | Estructura general de la información y estilos visuales.                                                                   |
| **Backend**              | PHP                   | PHP 8.X             | Procesamiento del formulario, registro de usuarios y reportes con conexión segura a las bases de datos y sanitización.                                                                                     |
| **Base de Datos**        | MySQL                 | MySQL 8.X           | Almacenamiento de tablas de registro de usuarios, reportes de casos y formulario.                                                                                       |
| **Servidor Local**       | XAMPP (Apache, MySQL) | XAMPP 8.X           | Espacio de pruebas locales para el servidor web y la base de datos en la computadora.                                                                                      |
| **Hosting Remoto**       | InfinityFree          | Actual versión      | Alojamiento y publicación del sitio web.                                                                                        |
| **Gestión BD Remota**    | phpMyAdmin            | Actual versión      | Administracion de tablas de la BD y consultas de registro en el servidor.                                                                                         |
| **Transferencia FTP**    | FileZilla             | Actual versión      | Transferencia y actualización de archivos en la carpeta de htdocs.                                                              |
| **Control de Versiones** | Git y GitHub          | Actual versión      | Historial de cambios y de respaldo de los códigos.                                                                          |
| **Editor de Código**     | Visual Studio Code    | Actual versión      | Edición de los códigos fuente del sitio y documentación técnica.                                                                |

---

## 📂 4. Estructura de Directorios del Proyecto

```text
prevencion_bullying          
├── Imagenes                     # Recursos gráficos optimizados (WebP)
├── ├── logo-pagina.webp
│   ├── alto-bullying.webp    
│   ├── daño-bullying.webp    
│   ├── mundo-feliz.webp   
│   ├── niña-sufre.webp    
│   ├── niños-unidos.webp     
├── estilos.css               # Estilos visuales y diseños responsivos de la pagina
├── registro.php              # Seccion de registro y validacion de usuarios
├── db.php                    # Conexión PDO segura a la base de datos MySQL
├── contacto.php              # Reportes y procesador POST de datos
├── index.php                 # Página de inicio / Pantalla principal
├── formulario.sql            # Script de creación de tabla del formulario para phpMyAdmin
├── mensajes.sql              # Script de creación de tabla de reportes para phpMyAdmin
├── usuarios.sql              # Script de creación de tabla del registro de usuarios para phpMyAdmin
├── .gitignore                # Exclusión de archivos sensibles en Git
└── README.md                 # Documentación técnica oficial del proyecto
```

### Descripción de Archivos Clave:
* **`index.php`**: Página principal del sitio donde se muestra toda la información sobre el bullying, sus consecuancias, los tipos de acoso y los contactos de ayuda. 
* **`db.php`**: Código que conecta la pagina web con la base de datos de MySQL para guardar o consultar informacion mediante PDO con manejo seguro de errores.
* **`contacto.php`**: Apartado donde los usuarios pueden llenar el espacio para reportar algun caso de acoso escolar y guardarlo en la base de datos.
* **`registro.php`**: Formulario de registro de usuarios en la base de datos con validacion.  
* **`.sql`**: Scrip SQL con la estructura de tablas para crear o importar las bases de datos en phpMyAdmin.
* **`estilos.css`**: Hoja de estilos y diseños responsivos visuales de la página.
* **`README.md`**: Documentación técnica del proyecto.

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone https://github.com/AlmaSoto16/prevencion-bullying-web
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `formulario.sql`, `mensajes.sql` y `usuarios.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'prevencion_bullying';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/prevencion_bullying/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sql209.infinityfree.com";
   $dbname   = "if0_43409544_proyecto";
   $user     = "if0_43409544";
   $password = "CLAVE_ASIGNADA";
   ```
3. **Subir Archivos desde InfinityFree (File Manager):**
   * Entrar al panel de control de InfinityFree y abrir el `File Manager` (Administrador de archivos).
   * Entrar a la carpeta pública **`htdocs`** y subir los archivos del proyecto junto con la carpeta de Imagenes.
   * Confirmar que el archivo inicial sea `index.php` y abrir `https://soto-alma.infinityfreeapp.com/`
   para verificar que cargue bien.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `mensajes`
|    Campo  |       Tipo     |     Llave                   |           Descripción                 |
| :---      | :---           | :---                        | :---                                  |
| `id`      | `INT`          | Primary Key/Autoincremental | Identificador único de cada reporte   |
| `alias`   | `VARCHAR(50)`  | NOT NULL                    | Alias registrado por el usuario       |
| `mensaje` | `VARCHAR(500)` | NOT NULL                    | Texto ingresado por el usuario        |
| `fecha`   | `TIMESTAMP`    | DEFAULT                     | Fecha y hora de envío, automático     |

### 7.2 Esquema de la Tabla `formulario`
|    Campo     |     Tipo       |         Llave               |           Descripción                   |
| :---         | :---           | :---                        | :---                                    |
| `id`         | `INT`          | Primary Key/Autoincremental | Identificador único de cada formulario  |
| `Nombre`     | `VARCHAR(50)`  | NOT NULL                    | Nombre o Alias registrado por el usuario|
| `Pregunta 1` | `TINYINT`      | NOT NULL                    | Pregunta número 1, true-false (si/no)   |
| `Pregunta 2` | `TINYINT`      | NOT NULL                    | Pregunta número 2, true-false (si/no)   |
| `Pregunta 3` | `TINYINT`      | NOT NULL                    | Pregunta número 3, true-false (si/no)   |
| `Pregunta 4` | `TINYINT`      | NOT NULL                    | Pregunta número 4, true-false (si/no)   |
| `Pregunta 5` | `TINYINT`      | NOT NULL                    | Pregunta número 5, true-false (si/no)   |
| `Pregunta 6` | `TINYINT`      | NOT NULL                    | Pregunta número 6, true-false (si/no)   |
| `Pregunta 7` | `TINYINT`      | NOT NULL                    | Pregunta número 7, true-false (si/no)   |
| `Pregunta 8` | `TINYINT`      | NOT NULL                    | Pregunta número 8, true-false (si/no)   |
| `Pregunta 9` | `TINYINT`      | NOT NULL                    | Pregunta número 9, true-false (si/no)   |
| `Pregunta 10`| `TINYINT`      | NOT NULL                    | Pregunta número 10, true-false (si/no)  |
| `Pregunta 11`| `TINYINT`      | NOT NULL                    | Pregunta número 11, true-false (si/no)  |
| `Pregunta 12`| `TINYINT`      | NOT NULL                    | Pregunta número 12, true-false (si/no)  |
| `Pregunta 13`| `TINYINT`      | NOT NULL                    | Pregunta número 13, true-false (si/no)  |
| `Pregunta 14`| `TEXT`         | NOT NULL                    | Pregunta número 14, opciones tipo radio |
| `Pregunta 15`| `TEXT`         | NOT NULL                    | Pregunta número 15, opciones tipo radio |
| `Pregunta 16`| `TEXT`         | NOT NULL                    | Pregunta número 16, opciones tipo radio |
| `Pregunta 17`| `TEXT`         | NOT NULL                    | Pregunta número 17, opciones tipo radio |
| `Pregunta 18`| `TEXT`         | NOT NULL                    | Pregunta número 18, opciones tipo radio |
| `Pregunta 19`| `TEXT`         | NOT NULL                    | Pregunta número 15, opciones tipo radio |
| `Pregunta 20`| `TEXT`         | NOT NULL                    | Pregunta número 20, opciones tipo radio |

### 7.3 Esquema de la Tabla `usuarios`
|    Campo        |     Tipo       |           Llave             |           Descripción                |
| :---            | :---           | :---                        | :---                                 |
| `id`            | `INT`          | Primary Key/Autoincremental | Identificador único de cada usuario  |
| `alias`         | `VARCHAR(50)`  | NOT NULL                    | Alias para indentificar al usuario   |
| `correo`        | `VARCHAR(120)` | NOT NULL                    | Correo personal para su registro     |
| `password_wash` | `VARCHAR(255)` | NOT NULL                    | Contraseña del correo para su cuenta |
| `fecha_registro`| `TIMESTAMP`    | DEFAULT                     | Fecha y hora de registro, automático |


### 7.4 Medidas de Seguridad
1. **Consultas Preparadas PDO:** Evitan la inyeccion o manipulacion directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto para evitar ejecucion de scrips maliciosos.
3. **Validación Doble Capa:** Validación de campos obligatorios en HTML5 (cliente) y verificacion de datos en PHP (servidor).
4. **Codificación utf8mb4:** Se conecta MySQL usando `new PDO` con `charset=utf8mb4` lo cual ayuda a soportar acentos, eñes y caracteres especiales sin corromper textos.
5. **Consultas Preparadas Nativas `PDO::ATTR_EMULATE_PREPARES => false`:** Se desactiva la emulación de preparaciones, se delegan las consultas preparadas y se envían de forma nativa a MySQL, reforzando la protección de inyecciones SQL.
6. **Modo de Resultados asociativos `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`:** Hace que los resultados obtenidos se manejen en arreglos asociativos por columnas.
7. **Control de Errores `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`:** Si la conexión falla, no expone detalles técnicos `$e->getMessage()` ni rutas o estructuras de código, solo muestra un mensaje génerico.
8. **Verificación Estricta del método `POST`:** Comprueba que `$_SERVER["REQUEST_METHOD]` === `POST`.antes de procesar las respuestas enviadas, evitando que se guarde información al entrar por `GET`.
9. **Lectura de entradas con `filter_input` y `trim()`:** Obtiene el texto enviado desde `POST` y les quita espacios sobrantes `trim()`, además de limpiar y forzar el tipo string.
10. **Validación de longitud multibyte `mb_strlen`:** Revisión de espacios de texto que no esten ni vacíos ni superando el límite de caracteres permitidos.
11. **Consultas preparadas `$pdo->prepare()` y `$stmt->execute`:** Inserción de la información ingresada a la tabla correspondiente sin enlazar variables directamente en SQL.
12. **Seguridad de Contraseñas `password_hash` con `PASSWORD_DEFAULT`:** Evita que la contraseña se guarde en texto plano; se transforma en un `hash` antes de guardarse.
13. **Protección de credenciales:** Uso de variables como `"CLAVE_ASIGNADA"` para no exponer datos reales públicamente.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales:** Verificación de envíos correctos, bloqueo de campos vacíos o invalidos, control de datos duplicados y comprobación de información recibida.
* **Pruebas en Entorno Real:** Revisión de navegación, estilos, conexión con MySQL (`if0_43409544_proyecto`) y carga del sitio en local y en InfinityFree.
* **Auditoría Lighthouse:** Evaluación de la página en `https://soto-alma.infinityfreeapp.com`, obteniendo puntuaciones de **Rendimiento: 96**, **Accesibilidad: 82**, **Prácticas recomendadas: 96** y **SEO: 91** (First Contentful Paint en 0.5s y Speed Index en 1,0s).

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

Este proyecto nos permitió construir una aplicación web enfocada en la prevención y orientación ante el bullying escolar, con el objetivo de impactar en todos los jóvenes respecto al tema y que poco a poco se vaya obteniendo un cambio de eliminación a estos eventos. A lo largo de este proceso, se integró HTML5, CSS3, PHP Y MySQl que fueron la base del desarrollo de la página, tanto como para su funcionamiento, como para la planificación de su estructura y sobre todo para su responsivo diseño visual que es lo que hace a una página interesante. Al final de este proyecto, aprendimos que lo más importante es prioriozar el uso de datos no muy personales para garantizar la identidad y seguridad de los usuarios en un entorno web. Se aprendió el manejo de consultadas preparadas con PDO, validaciones en los textos enviados a la base de datos, conexiones a MySQL, medidas básicas para bloquear inyecciones SQL y el manejo de plataformas como InfinityFree, XAMPP Local, GitHub y GIt para ejecución de nuestra página.