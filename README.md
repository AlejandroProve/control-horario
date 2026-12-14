# Control Horario

Aplicación web de control horario para empleados, desarrollada con Symfony.
Permite fichar la entrada y la salida, asignar un centro de trabajo y consultar
los registros de la jornada.

## Funcionalidades

- Inicio y cierre de sesión de usuarios.
- Fichaje de entrada y salida con la hora actual.
- Selección del centro de trabajo al fichar.
- Prevención de jornadas abiertas duplicadas.
- Consulta de los fichajes del día.
- CRUD de centros de trabajo y registros de jornada para administración.

## Gestión de empleados

La aplicación incluye un CRUD de empleados accesible solo para usuarios con rol `ROLE_ADMIN`.

Desde el menú **Empleados** se puede:

- Crear empleados con correo, contraseña y rol.
- Listar todos los empleados con su rol y estado.
- Editar sus datos y contraseña.
- Eliminar empleados que no tengan fichajes asociados.
- Activar o desactivar cuentas sin borrar su historial.

Los empleados desactivados no pueden iniciar sesión, pero sus registros de jornada se conservan.

### Protección del historial

No se permite eliminar un empleado que tenga registros en `registro_jornada`. En ese caso, la aplicación muestra un aviso y recomienda desactivar la cuenta.

Esto evita dejar fichajes huérfanos y permite conservar el historial necesario para el control horario.

### Roles

- `ROLE_ADMIN`: acceso a Fichar, Registros, Centros y Empleados.
- `ROLE_USER`: acceso únicamente a Fichar.

### Mensajes flash

Las acciones de crear, editar, eliminar, activar y desactivar muestran mensajes de confirmación o error en la parte superior del contenido.

## Tecnologías

- PHP 8.2 o superior
- Symfony
- Doctrine ORM
- PostgreSQL
- Twig
- Bootstrap 5
- Flatpickr

## Requisitos

- PHP 8.2 o superior con las extensiones habituales de Symfony
- Composer
- PostgreSQL
- Git

## Instalación

1. Clona el repositorio:

   ```bash
   git clone https://github.com/TU-USUARIO/control-horario.git
   cd control-horario
   ```

2. Instala las dependencias:

   ```bash
   composer install
   ```

3. Crea el archivo `.env.local` con tu configuración local:

   ```dotenv
   APP_SECRET=una-cadena-larga-y-aleatoria
   DATABASE_URL="postgresql://USUARIO:PASSWORD@127.0.0.1:5432/control_horario?serverVersion=16&charset=utf8"
   ```

4. Crea la base de datos y ejecuta las migraciones:

   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

5. Arranca el servidor de desarrollo:

   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

6. Abre `http://127.0.0.1:8000` en el navegador.

## Uso

- Inicia sesión con un usuario registrado en la base de datos.
- En **Fichar**, selecciona el centro y pulsa **Entrada** para comenzar la jornada.
- Pulsa **Salida** para cerrarla.
- En **Registros** puedes consultar, crear o editar jornadas.

Para crear un usuario de prueba, genera el hash de la contraseña:

```bash
php bin/console security:hash-password
```

Después inserta el usuario en la base de datos con ese hash.

## Estructura del proyecto

- `src/Controller`: controladores de fichajes, registros, centros y seguridad.
- `src/Entity`: entidades `User`, `CentroTrabajo` y `RegistroJornada`.
- `src/Form`: formularios de centros y registros.
- `src/Repository`: consultas personalizadas.
- `templates`: plantillas Twig.
- `migrations`: migraciones de la base de datos.

## Próximos pasos

- Añadir un resumen de horas trabajadas por día o semana.
- Incluir filtros por empleado, centro y rango de fechas.



## Autor

Tu Nombre - [AlejandroProve](https://github.com/AlejandroProve)