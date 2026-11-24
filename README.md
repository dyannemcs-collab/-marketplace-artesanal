# 🌿 ArteRaíz - Marketplace de Productos Artesanales

Plataforma web desarrollada en **Laravel** bajo el patrón arquitectónico **MVC (Modelo, Vista, Controlador)** orientada a conectar artesanos y emprendedores locales con compradores interesados en productos hechos a mano.

---

## 🚀 Funcionalidades Implementadas (Avance: 81.25%)

* **Autenticación y Control de Roles:** Registro e inicio de sesión con redirección automática y protección de rutas mediante middleware (`comprador`, `vendedor`, `administrador`).
* **Módulo de Vendedor (Artesano):**
  * Panel principal con accesos directos a la gestión de tienda.
  * Registro de nuevos productos artesanales con validaciones en servidor (`nombre`, `categoría`, `precio`, `stock`, `descripción`).
  * Consulta en tiempo real de inventario con indicador automático de disponibilidad (`Disponible` / `Agotado`).
  * Gestión de pedidos recibidos y actualización de estados (`Pendiente`, `Enviado`, `Entregado`).
* **Módulo de Comprador:**
  * Catálogo dinámico conectado a base de datos MySQL con información de cada artesano.
  * Formulario de solicitud de compra con validación de stock disponible y descuento automático de inventario.
  * Seguimiento en tiempo real del estado de pedidos realizados.
* **Interfaz Unificada:** Diseño consistente basado en plantilla maestra (`layouts/app.blade.php`) y hoja de estilos institucional (`public/css/estilos.css`).

---

## 🛠️ Requisitos Previos

* **PHP** >= 8.2
* **Composer**
* **MySQL / MariaDB** (Laragon o XAMPP)
* **Git**

---

## ⚙️ Instalación y Ejecución Local desde Cero

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com
   cd -marketplace-artesanal
   ```

2. **Instalar dependencias de PHP:**
   ```bash
   composer install
   ```

3. **Configurar el archivo de entorno:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Edita el archivo `.env` con los datos de tu base de datos local:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=marketplace_artesanal
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Ejecutar migraciones y datos de prueba (o importar `database/script.sql`):**
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Alternativamente, puedes importar directamente el archivo `database/script.sql` en tu gestor MySQL/HeidiSQL).*

5. **Levantar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   Abre en tu navegador: **`http://127.0.0.1:8000`**

---

## 📂 Estructura Principal del Proyecto

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/      # AuthController, CatalogoController, ProductoController, UsuarioController
│   │   └── Middleware/       # VerificarRol
│   └── Models/               # User, Producto, Solicitud
├── database/
│   ├── migrations/           # Tablas users, productos, solicituds
│   ├── seeders/              # UsuariosPruebaSeeder, ProductosPruebaSeeder
│   └── script.sql            # Respaldo SQL completo (estructura + datos)
├── docs/                     # Evidencias, capturas e informe del proyecto
├── public/css/estilos.css    # Hoja de estilos principal de ArteRaíz
└── resources/views/          # Plantillas Blade organizadas por rol (auth, comprador, vendedor, admin)
```

---

## 👨‍💻 Autor / Equipo

* **Estudiante:** Dyanne Merry
* **Asignatura:** Lenguaje de Programación III
* **Docente:** Mg. Omar Sulca Correa
