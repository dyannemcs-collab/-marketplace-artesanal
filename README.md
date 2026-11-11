# ArteRaíz

## Marketplace de Productos Artesanales

ArteRaíz es una aplicación web desarrollada para el curso Lenguaje de Programación III.

Su objetivo es conectar compradores con artesanos y emprendedores que ofrecen productos elaborados a mano.

## Tecnologías utilizadas

- PHP 8.3
- Laravel 13
- MySQL
- HTML5
- CSS3
- Blade
- Composer
- Laragon
- Visual Studio Code
- Git y GitHub

## Arquitectura MVC

El proyecto utiliza el patrón Modelo-Vista-Controlador.

- Modelo: representa los datos del sistema.
- Vista: presenta las interfaces mediante Blade.
- Controlador: prepara la información para las vistas.

## Roles

### Comprador

- Dashboard
- Catálogo artesanal
- Solicitud de compra
- Carrito
- Pedidos

### Vendedor

- Dashboard
- Mi tienda
- Productos
- Registro demostrativo de productos
- Pedidos recibidos
- Métricas

### Administrador

- Dashboard
- Gestión de usuarios
- Registro demostrativo de usuarios
- Categorías
- Reportes

## Autenticación

El sistema incluye:

- Registro de usuarios.
- Inicio de sesión.
- Cierre de sesión.
- Protección de rutas.
- Control de acceso mediante roles.

## Instalación

Clonar el repositorio:

git clone https://github.com/dyannemcs-collab/-marketplace-artesanal.git

Ingresar al proyecto:

cd -marketplace-artesanal

Instalar dependencias:

composer install

Crear el archivo de entorno:

copy .env.example .env

Generar la clave:

php artisan key:generate

Configurar la conexión MySQL en el archivo .env.

Crear una base de datos llamada:

marketplace_artesanal

Ejecutar migraciones:

php artisan migrate

Ejecutar el seeder:

php artisan db:seed --class=UsuariosPruebaSeeder

Iniciar el servidor:

php artisan serve

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Comprador | comprador@arteraiz.test | Comprador123! |
| Vendedor | vendedor@arteraiz.test | Vendedor123! |
| Administrador | admin@arteraiz.test | Admin123! |

Estas credenciales son exclusivamente para pruebas locales.

## Seguridad

- Autenticación mediante sesiones.
- Contraseñas almacenadas con hash.
- Middleware auth.
- Middleware de roles.
- Protección CSRF.
- Restricción de acceso entre módulos.

## Estado del proyecto

Hito 1: autenticación, roles, arquitectura MVC, formularios demostrativos, tablas y documentación.

Los módulos de negocio utilizan datos estáticos. Las operaciones completas de compras y administración quedan para futuras etapas.
