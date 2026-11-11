
# Matriz de navegación — ArteRaíz

## Visitante

| Página | Ruta | Acceso |
|---|---|---|
| Inicio | / | Público |
| Registro | /registro | Invitado |
| Inicio de sesión | /login | Invitado |

## Comprador

| Página | Ruta | Acceso |
|---|---|---|
| Dashboard | /comprador/dashboard | Comprador |
| Catálogo | /comprador/catalogo | Comprador |
| Solicitud de compra | /comprador/solicitud | Comprador |
| Carrito | /comprador/carrito | Comprador |
| Pedidos | /comprador/pedidos | Comprador |

## Vendedor

| Página | Ruta | Acceso |
|---|---|---|
| Dashboard | /vendedor/dashboard | Vendedor |
| Tienda | /vendedor/tienda | Vendedor |
| Productos | /vendedor/productos | Vendedor |
| Crear producto | /vendedor/productos/crear | Vendedor |
| Pedidos | /vendedor/pedidos | Vendedor |
| Métricas | /vendedor/metricas | Vendedor |

## Administrador

| Página | Ruta | Acceso |
|---|---|---|
| Dashboard | /admin/dashboard | Administrador |
| Usuarios | /admin/usuarios | Administrador |
| Crear usuario | /admin/usuarios/crear | Administrador |
| Categorías | /admin/categorias | Administrador |
| Reportes | /admin/reportes | Administrador |

## Middleware

| Middleware | Función |
|---|---|
| guest | Acceso para visitantes |
| auth | Acceso para usuarios autenticados |
| rol:comprador | Acceso exclusivo del comprador |
| rol:vendedor | Acceso exclusivo del vendedor |
| rol:administrador | Acceso exclusivo del administrador |

## Control de acceso

| Situación | Resultado |
|---|---|
| Visitante accede a una ruta protegida | Redirección al login |
| Comprador accede a rutas del vendedor | HTTP 403 |
| Vendedor accede a rutas del administrador | HTTP 403 |
| Administrador accede a rutas del comprador | HTTP 403 |
| Usuario autenticado accede a /dashboard | Redirección según su rol |
| Usuario cierra sesión | Finalización de la sesión |
