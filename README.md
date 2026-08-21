# Sistema de Gestión de Usuarios

Sistema completo de login, CRUD de usuarios y roles de acceso, construido en PHP con Programación Orientada a Objetos, sin frameworks. Incluye paginación, buscador en tiempo real (del lado del servidor), filtro por rol y ordenamiento de columnas.

---

## Características principales

- ✅ **Inicio de sesión** con contraseñas cifradas (password_hash)
- ✅ **CRUD completo** de usuarios (Crear, Leer, Actualizar, Eliminar)
- ✅ **Roles de acceso**: Administrador (todo) / Usuario normal (solo su perfil)
- ✅ **Paginación** en la tabla de usuarios (5 por página)
- ✅ **Buscador** por nombre o correo (del lado del servidor)
- ✅ **Filtro por rol** (Administradores / Usuarios normales)
- ✅ **Ordenamiento de columnas** (ID, Nombre, Correo, Rol) con indicadores ▲▼
- ✅ **Validaciones** en frontend (JavaScript) y backend (PHP)
- ✅ **Interfaz responsiva** con Bootstrap 5
- ✅ **Código orientado a objetos** (Database, Usuario, Auth)

---

## Requisitos previos

- PHP 8.0 o superior (extensión `pdo_mysql` habilitada)
- MySQL o MariaDB
- XAMPP, WAMP, Laragon o servidor embebido de PHP

---

## Instalación y ejecución

### 1. Clonar o copiar el proyecto
Coloca la carpeta del proyecto en el directorio público de tu servidor:
- XAMPP: `C:\xampp\htdocs\sistema-usuarios`
- WAMP: `C:\wamp64\www\sistema-usuarios`

### 2. Crear la base de datos
Ejecuta el script `database/schema.sql` en phpMyAdmin o por terminal:
```bash
mysql -u root -p < database/schema.sql
3. Configurar la conexión
Edita config/config.php con tus datos de MySQL:

php
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_usuarios');
define('DB_USER', 'root');
define('DB_PASS', '');
4. Levantar el servidor
XAMPP/WAMP: Inicia Apache y MySQL, visita http://localhost/sistema_usuarios/

PHP embebido: php -S localhost:8000, visita http://localhost:8000/

Credenciales de prueba
Rol	Correo	Contraseña
Administrador	admin@admin.com	123456
Usuario normal	usuario@demo.com	123456
Estructura de carpetas
text
sistema-usuarios/
├── index.php                  # Front controller (único punto de entrada)
├── config/
│   └── config.php             # Configuración de la BD
├── classes/                   # POO del sistema
│   ├── Database.php           # Conexión PDO (Singleton)
│   ├── Usuario.php            # Modelo + CRUD + filtros/orden/paginación
│   └── Auth.php               # Autenticación y control de roles
├── controllers/               # Lógica de cada pantalla
│   ├── login_controller.php
│   ├── logout_controller.php
│   ├── dashboard_controller.php
│   ├── usuarios_controller.php
│   └── perfil_controller.php
├── views/                     # Vistas (HTML + Bootstrap)
│   ├── login.php
│   ├── dashboard.php
│   ├── perfil.php
│   ├── usuarios/
│   │   ├── listar.php         # Tabla con filtros, orden y paginación
│   │   └── form.php
│   └── partials/
│       ├── header.php
│       ├── navbar.php
│       └── footer.php
├── assets/
│   ├── css/estilos.css
│   └── js/validaciones.js
└── database/
    └── schema.sql
Lógica de roles y flujo
El usuario inicia sesión con correo/contraseña.

Se guarda el rol en $_SESSION y se redirige al dashboard.

El administrador puede gestionar todos los usuarios (CRUD + filtros).

El usuario normal solo puede ver y editar su propio perfil.

index.php aplica los "guardias" de seguridad (requerirLogin() y requerirAdmin()) antes de cargar cada controlador.

Decisiones técnicas
Decisión	Motivo
PDO con consultas preparadas	Prevención de inyección SQL
Sesiones ($_SESSION)	Aplicación tradicional renderizada en servidor
Singleton en Database	Evita múltiples conexiones por petición
Bootstrap por CDN	Instalación sencilla, ideal para prueba técnica
Filtros/orden en servidor	Paginación consistente y precisa con los resultados
password_hash() / password_verify()	Estándar de PHP para cifrado de contraseñas
Seguridad implementada
Contraseñas cifradas con password_hash()

Consultas preparadas (bindParam) en toda interacción con la BD

htmlspecialchars() en toda salida al navegador (protección XSS)

El usuario normal no puede editar su rol ni el de otros

El administrador no puede eliminar su propia cuenta activa

Validaciones de negocio en el servidor (no solo en el cliente)