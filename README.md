# Sistema de Gestión de Pacientes - Prueba Técnica SIHOS

Desarrollo integral de un sistema web (Backend + Frontend) para el listado y administración de pacientes, cumpliendo la totalidad de los requerimientos técnicos y desafíos opcionales solicitados en la prueba técnica para el cargo de Desarrollador EST-SEM.

---

## Tecnologías y Arquitectura Utilizada

* **Backend:** PHP 8+ con Laravel 11 (Arquitectura MVC estricta: Modelos, Vistas y Controladores).
* **Base de Datos:** MySQL / MariaDB relacional con capa de abstracción Eloquent ORM y PDO (Protección nativa contra inyecciones SQL).
* **Frontend:** HTML5, CSS3, Bootstrap 5 y JavaScript puro (Vanilla JS) utilizando Fetch API (AJAX) para un manejo asíncrono sin recargas de página.
* **Testing:** Pruebas unitarias automatizadas con PHPUnit.
* **Autenticación y Seguridad:** Infraestructura mediante Laravel Sanctum (Token-based authentication y gestión de sesiones protegidas).

---

## Requerimientos y Desafíos Cumplidos

### 1. Base de Datos y Estructura Relacional (Migraciones y Seeders)
* Migraciones completas con llaves foráneas para las tablas: `departamentos`, `municipios`, `tipos_documento`, `generos`, `pacientes` y `users`.
* **Seeders poblados:** 
  * 5 Departamentos y 10 Municipios (2 por cada departamento).
  * 2 Tipos de Documento (Cédula de Ciudadanía y Tarjeta de Identidad) y 3 Géneros.
  * 1 Usuario Administrador predeterminado.
  * 5 Registros de prueba completos para la tabla `pacientes`.

### 2. Backend (API RESTful)
* Controlador `UserController.php` (`apiResource`) implementando los métodos CRUD: `index`, `store`, `show`, `update` y `destroy`.
* Validaciones estrictas de datos en el servidor (formato de correo electrónico, campos obligatorios y verificación de documentos únicos).
* Pruebas unitarias en `tests/Feature/PacienteApiTest.php` validando los endpoints y códigos de respuesta HTTP (200 OK, 201 Created).

### 3. Frontend e Integración
* Interfaz gráfica limpia, responsiva e intuitiva desarrollada con Bootstrap 5.
* Operaciones CRUD completamente asíncronas con JavaScript y Fetch API.
* Modales dinámicos para la creación y edición de registros en pantalla.
* **Alertas dinámicas:** Notificaciones visuales en tiempo real ("paciente creado correctamente", "Paciente eliminado correctamente" y manejo de errores de validación).

### 4. Desafíos Extras Implementados (Sección 3.4)
* **Búsqueda en tiempo real:** Filtro integrado para buscar pacientes por nombre, apellido o correo electrónico.
* **Validación del lado del cliente:** Validación mediante JavaScript que previene el envío de formularios incompletos antes de realizar la petición a la API.

---

## Guía de Instalación y Despliegue

Siga estos pasos para ejecutar el proyecto en su entorno local:

### 1. Clonar el repositorio y entrar al directorio
```bash
git clone [https://github.com/arleyjesus/gestion-pacientes-sihos.git](https://github.com/arleyjesus/gestion-pacientes-sihos.git)
cd gestion-pacientes-sihos

2. Instalar dependencias de Composer
composer install

3. Configurar variables de entorno
Copie el archivo de ejemplo y genere la clave de la aplicación:
cp .env.example .env
php artisan key:generate

Abra el archivo .env y configure las credenciales de su base de datos MySQL local:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_db
DB_USERNAME=root
DB_PASSWORD=

4. Ejecutar Migraciones y Poblar Base de Datos (Seeders)
Este comando creará la estructura de la base de datos y cargará todos los datos maestros y de prueba requeridos:
php artisan migrate:fresh --seed

5. Iniciar el Servidor Local
php artisan serve

Abra su navegador web e ingrese a la dirección: http://127.0.0.1:8000 para acceder al sistema.

Ejecutar las Pruebas Unitarias (PHPUnit)
Para verificar el correcto funcionamiento del API REST y la integridad de los métodos, ejecute en la terminal:

php artisan test --filter PacienteApiTest

Credenciales del Usuario Administrador (Seeder)
Correo / Usuario: admin@mail.com

Contraseña: 1234567890

Desarrollado para la prueba técnica de SIHOS.