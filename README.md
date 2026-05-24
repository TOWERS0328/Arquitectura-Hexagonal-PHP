# CRUD de Usuarios con Arquitectura Hexagonal (PHP)

Este proyecto es una aplicación CRUD de usuarios desarrollada siguiendo el patrón de arquitectura hexagonal. Está diseñada para separar la lógica de dominio, los casos de uso, la infraestructura y la entrada/salida en capas bien definidas.

---

## 📌 Resumen del proyecto

- Tipo: Aplicación web PHP
- Arquitectura: Hexagonal / Clean Architecture
- Funcionalidad: Registro, listado, edición, eliminación de usuarios y autenticación básica.
- Persistencia: MySQL
- Autoload: manual mediante `Common/ClassLoader.php`
- Rutas: manejadas por `Public/index.php` con un enrutador interno basado en parámetros `route`

---

## 📁 Estructura del proyecto

La estructura usa cinco capas principales:

### 1. `Application/`
Contiene los casos de uso y los DTOs que definen cómo la aplicación interactúa con el dominio y la infraestructura.

- `Ports/In/`: interfaces de casos de uso dirigidas desde los controladores hacia el dominio.
  - `CreateUserUseCase.php`
  - `UpdateUserUseCase.php`
  - `GetUserByIdUseCase.php`
  - `GetAllUsersUseCase.php`
  - `DeleteUserUseCase.php`
  - `LoginUseCase.php`

- `Ports/Out/`: interfaces de salida que definen cómo la aplicación consulta o persiste datos.
  - `SaveUserPort.php`
  - `UpdateUserPort.php`
  - `GetUserByIdPort.php`
  - `GetUserByEmailPort.php`
  - `GetAllUsersPort.php`
  - `DeleteUserPort.php`

- `Services/`: implementaciones de casos de uso.
  - `CreateUserService.php`
  - `UpdateUserService.php`
  - `GetUserByIdService.php`
  - `GetAllUsersService.php`
  - `DeleteUserService.php`
  - `LoginService.php`

- `Services/Dto/Commands/` y `Services/Dto/Queries/`: objetos de transferencia de datos para los casos de uso.
- `Services/Mappers/`: conversión entre comandos/queries y modelos de dominio.

### 2. `Domain/`
Define el núcleo del negocio: modelos, validaciones, excepciones y enums.

- `Domain/Models/UserModel.php`: modelo de dominio inmutable de usuario.
- `Domain/ValueObjects/`: clases que validan y encapsulan valores.
  - `UserId.php`
  - `UserName.php`
  - `UserEmail.php`
  - `UserPassword.php`
- `Domain/Enums/`: valores permitidos para roles y estados.
  - `UserRoleEnum.php`
  - `UserStatusEnum.php`
- `Domain/Exceptions/`: excepciones del dominio para errores de validación y lógica.

### 3. `Infrastructure/`
Contiene adaptadores, persistencia, entrada web y presentaciones.

- `Adapters/Persistence/MySQL/`: implementación MySQL de los puertos de salida.
  - `Connection.php`: configuración y creación de PDO.
  - `Repository/UserRepositoryMySQL.php`: operaciones CRUD.
  - `Mapper/UserPersistenceMapper.php`: convierte entre `UserModel` y `UserPersistenceDto`.
  - `Dto/UserPersistenceDto.php` y `Entity/UserEntity.php`.

- `Entrypoints/Web/Controllers/`: controlador web y DTOs de entrada/salida.
  - `UserController.php`: receptor de acciones del frontend.
  - `Config/WebRoutes.php`: definición de rutas y métodos HTTP.
  - `Dto/`: requests y responses web.
  - `Mapper/UserWebMapper.php`: traduce entre requests/responses y comandos/queries.

- `Entrypoints/Web/Presentation/`: renderizado de vistas y mensajes flash.
  - `View.php`
  - `Flash.php`
  - `Presentation/Views/`: plantilla HTML.

### 4. `Common/`
Utilidades transversales.

- `ClassLoader.php`: autoload de clases manual, basado en un mapa de nombres.
- `DependencyInjection.php`: inicializa el autoload y crea instancias de servicios, repositorios y casos de uso.

### 5. `Public/`
Entrada pública de la aplicación.

- `Public/index.php`: punto de entrada HTTP, enrutador, validaciones de formularios y lógica de sesión.

---

## 🚀 Flujo principal de la aplicación

1. El navegador solicita `Public/index.php`.
2. `index.php` arranca la aplicación con `DependencyInjection::boot()`.
3. Se determina la ruta mediante el parámetro `route`.
4. Se valida el método HTTP y el estado de sesión.
5. El controlador `UserController` recibe la acción correspondiente.
6. El controlador construye un `Command` o `Query` usando `UserWebMapper`.
7. El caso de uso en `Application/Services/` ejecuta la lógica de negocio.
8. El caso de uso usa puertos de salida (`SaveUserPort`, `GetAllUsersPort`, etc.).
9. `UserRepositoryMySQL` persiste o consulta datos en MySQL.
10. Se devuelve un `UserResponse` o se renderiza una vista con `View::render()`.

---

## 🔧 Rutas disponibles

El enrutador usa `?route=...` y el método HTTP para ejecutar acciones.

| Ruta | Método | Acción | Descripción |
|---|---|---|---|
| `home` | GET | home | Página principal del CRUD.
| `users.create` | GET | create | Formulario de creación de usuario.
| `users.store` | POST | store | Guarda un nuevo usuario.
| `users.index` | GET | index | Lista de usuarios.
| `users.show` | GET | show | Muestra un usuario por ID.
| `users.edit` | GET | edit | Formulario de edición de usuario.
| `users.update` | POST | update | Actualiza un usuario existente.
| `users.delete` | POST | delete | Elimina un usuario.
| `auth.login` | GET | login | Formulario de inicio de sesión.
| `auth.authenticate` | POST | authenticate | Valida credenciales y crea sesión.
| `auth.logout` | GET | logout | Cierra la sesión.
| `auth.forgot` | GET | forgot | Formulario de recuperación de contraseña.
| `auth.forgot.send` | POST | forgot.send | Envía la contraseña temporal por email.

---

## 🧠 Reglas de negocio y validación

### Modelo `UserModel`

- `id`: `UserId` (UUID v4 generado en el frontend al crear).
- `name`: `UserName`.
- `email`: `UserEmail`.
- `password`: `UserPassword`.
- `role`: valores permitidos en `UserRoleEnum`
  - `ADMIN`
  - `MEMBER`
  - `REVIEWER`
- `status`: valores permitidos en `UserStatusEnum`
  - `ACTIVE`
  - `INACTIVE`
  - `PENDING`
  - `BLOCKED`

El modelo es inmutable: los cambios crean nuevas instancias.

### Autenticación y sesiones

- El login crea la sesión `$_SESSION['auth']` con `id`, `name`, `email`, `role`.
- Todas las rutas de usuario requieren sesión activa, excepto:
  - `home`
  - `auth.login`
  - `auth.authenticate`
  - `auth.logout`
  - `auth.forgot`
  - `auth.forgot.send`
  - `users.create`
  - `users.store`

### Recuperación de contraseña

- Si el correo existe y el usuario está activo, se genera una contraseña temporal.
- Se actualiza la contraseña en la DB y se envía el email usando la función `mail()`.
- El mensaje siempre muestra éxito para evitar enumeración de usuarios.

---

## 💾 Base de datos

### Configuración MySQL

Los datos de conexión están en `Common/DependencyInjection.php`:

- Host: `127.0.0.1`
- Puerto: `3306`
- Base de datos: `crud_usuarios`
- Usuario: `root`
- Contraseña: ``
- Charset: `utf8mb4`

> Cambia estos valores si tu entorno MySQL usa credenciales distintas.

### Estructura de la tabla `users`

```sql
CREATE DATABASE IF NOT EXISTS crud_usuarios CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crud_usuarios;

CREATE TABLE IF NOT EXISTS users (
  id VARCHAR(36) NOT NULL PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL,
  status VARCHAR(50) NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Notas de persistencia

- El repositorio `UserRepositoryMySQL` usa PDO.
- Inserta/actualiza los campos `created_at` y `updated_at` con `NOW()`.
- Recupera usuarios por `id`, `email` y lista todos ordenados por `name`.

---

## 🏁 Cómo ejecutar la aplicación

### Requisitos previos

- PHP 8.x o superior
- MySQL
- Extensión `pdo_mysql` habilitada

### Pasos para arrancar

1. Abrir terminal en la raíz del proyecto:
   ```bash
   cd c:\Users\juand\OneDrive\Documentos\HEXAGONAL-ARQUITECTURA-PHP\hexagonal-arquitecture-ddd
   ```

2. Crear y configurar la base de datos MySQL.
3. Iniciar servidor web local desde el directorio `Public`:
   ```bash
   php -S localhost:8000 -t Public
   ```

4. Abrir el navegador en:
   ```text
   http://localhost:8000/
   ```

5. Si necesitas acceder directamente al login:
   ```text
   http://localhost:8000/?route=auth.login
   ```

### Alternativa con Apache/Nginx

- Coloca `Public/` como raíz del documento.
- Si usas `.htaccess`, ajusta la regla para redirigir todas las peticiones a `Public/index.php`.
- Si no tienes rehacer la ruta, usa el parámetro `?route=` como la aplicación ya lo requiere.

---

## 🧪 Comandos útiles

No hay dependencias externas definidas ni `composer.json` en este proyecto. Los comandos válidos son de PHP puro.

- Ejecutar servidor PHP integrado:
  ```bash
  php -S localhost:8000 -t Public
  ```

- Revisar versión de PHP:
  ```bash
  php -v
  ```

- Ejecutar una consulta SQL en MySQL:
  ```bash
  mysql -u root -p
  ```

---

## 🔍 Elementos clave del código

### `Public/index.php`

- Controla la seguridad de acceso directo a archivos.
- Inicializa `ClassLoader` y `DependencyInjection`.
- Gestiona rutas, validación de métodos HTTP y permisos.
- Implementa formularios para crear/editar usuarios, login y recuperación de contraseña.
- Usa `Flash` para mensajes de validación y `View::render()` para vistas.

### `Common/ClassLoader.php`

- Registra un autoload manual.
- Resuelve nombres de clase a archivos PHP mediante un mapa estático.

### `Common/DependencyInjection.php`

- Crea instancias con inyección de dependencias manual.
- Configura el repositorio MySQL, el mapper y los casos de uso.

### `Application/Services/*`

- Define la lógica de negocio.
- Verifica reglas como email único antes de crear un usuario.
- Garantiza que los cambios en el dominio ocurran solo mediante casos de uso.

### `Instances` entre capas

- `UserWebMapper`: traduce requests web a comandos/queries y modelos a respuestas.
- `UserPersistenceMapper`: traduce entre el modelo de dominio y el DTO de persistencia.

---

## 🧭 Cómo usar la aplicación

### Flujo típico

1. Abrir el navegador.
2. Iniciar sesión con un usuario existente.
3. Acceder a la lista de usuarios.
4. Crear un usuario nuevo desde `users.create`.
5. Editar usuario desde `users.edit`.
6. Eliminar usuario con `users.delete`.
7. Recuperar contraseña con `auth.forgot`.

### Campos de usuario

- `id`: UUID generado automáticamente.
- `name`: nombre completo.
- `email`: correo válido.
- `password`: contraseña segura.
- `role`: tipo de usuario (`ADMIN`, `MEMBER`, `REVIEWER`).
- `status`: estado del usuario (`PENDING`, `ACTIVE`, `INACTIVE`, `BLOCKED`).

---

## 📌 Ajustes comunes

### Cambiar conexión MySQL
Modificar `Common/DependencyInjection.php`:

```php
return new Connection(
    host: '127.0.0.1',
    port: 3306,
    database: 'crud_usuarios',
    username: 'root',
    password: '',
    charset: 'utf8mb4'
);
```

### Cambiar plantilla de correo
La plantilla de recuperación de contraseña se encuentra en:

- `Infrastructure/Entrypoints/Web/Presentation/Views/emails/forgot-password.php`

### Cambiar rutas o acciones
Las rutas están en:

- `Infrastructure/Entrypoints/Web/Controllers/Config/WebRoutes.php`

---

## 📎 Notas adicionales

- La aplicación no utiliza un framework externo.
- Todo el autoload se gestiona con `ClassLoader` y `require_once`.
- No hay tests automatizados incluidos.
- La recuperación de contraseña depende de que el servidor tenga habilitado `mail()`.

---

## 🤝 Cómo contribuir

Si deseas extender este proyecto, puedes trabajar en:

- `composer.json` para manejar dependencias.
- `vendor/autoload.php` para usar PSR-4.
- `Application/Services` para añadir nuevas reglas.
- `Infrastructure/Adapters` para apuntar a otros motores de persistencia.
- `Infrastructure/Entrypoints/Web/Presentation/Views` para mejorar la interfaz.

---

## 💡 Resumen rápido

- `Public/index.php`: enrutador y entrada HTTP.
- `Common/DependencyInjection.php`: dependencias y conexión.
- `Domain/Models/UserModel.php`: núcleo del negocio.
- `Infrastructure/Adapters/Persistence/MySQL/Repository/UserRepositoryMySQL.php`: acceso a datos.
- `Application/Services/CreateUserService.php`: lógica de creación de usuario.

¡Listo! Este README documenta desde la estructura hasta el uso real del proyecto.
