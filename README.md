# DevConnect

![Portada de DevConnect](img/portada.png)

Proyecto de la actividad 02 de M0613 Desarrollo web en entorno servidor (DAW2).

## De que va

DevConnect es un foro para programadores parecido a StackOverflow. La idea es que si tienes una duda de programacion la puedas publicar y otros usuarios te respondan. Ademas de preguntar y responder, puedes dar likes a lo que te parece util, buscar a otros usuarios, hacerte amigo de ellos y hablar por un chat privado.

Para que no fuera el tipico foro blanco le hemos dado un estilo de Windows 95: la pagina parece un escritorio antiguo con ventanas grises, la barra de titulo azul, botones con relieve e iconos. Cuando inicias sesion suena el sonido de entrada de Windows.

## Funcionalidades

- Registro con validacion de todos los campos y la contraseña cifrada con BCRYPT
- Login y cerrar sesion
- Crear preguntas con titulo, descripcion y archivos adjuntos (imagenes, pdf, txt o zip)
- Ver tus preguntas en "Mis preguntas" y poder editarlas o borrarlas (solo las tuyas)
- Responder a las preguntas (maximo 500 caracteres) tambien con adjuntos
- Las respuestas salen de la mas nueva a la mas antigua con el nombre y la fecha
- Likes en preguntas y respuestas, sin poder dar mas de uno a la misma
- Buscador de preguntas por titulo
- Buscador de usuarios por username o nombre real
- Perfil de cada usuario con sus preguntas
- Solicitudes de amistad que se pueden aceptar o rechazar
- Chat privado entre amigos

Todas las consultas usan PDO con consultas preparadas para evitar la inyeccion SQL, y los datos que se muestran en pantalla se limpian con htmlspecialchars.

## Como instalarlo

1. Meter la carpeta del proyecto en www de wamp
2. Importar bd/bbdd.sql en phpMyAdmin (crea la base de datos db_devconnect)
3. Mirar que los datos de config/conexion.php estan bien (por defecto root sin contraseña)
4. Que exista la carpeta uploads, ahi se guardan los archivos que se suben
5. Entrar en el navegador, registrarse y ya se puede usar

## Grupo

- Mariano: base de datos, conexion, login y listado y creacion de preguntas
- Oscar: registro, cabecera, ver pregunta, respuestas y eliminar preguntas
- Alexandra: el estilo de la pagina (CSS), perfil de usuario, mis preguntas y editar preguntas
- Nil: funciones comunes, amigos, chat y likes
