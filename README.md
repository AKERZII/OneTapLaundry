# OneTapLaundry

Demo en vivo: **https://onetap-laundry.vercel.app**

Para entrar usa el administrador de demostración: usuario `admin` y contraseña `password` (el botón de Google solo funciona si configuras credenciales OAuth propias).

Sistema de gestión web para tintorerías y lavanderías construido con **Laravel 10**, **PHP 8.2**, **MySQL** y **Tailwind CSS 4**. Permite administrar clientes, productos/servicios, categorías, colores, tipos de prenda y cuentas de administrador desde un panel protegido, con acceso mediante usuario/contraseña o mediante **Google OAuth (Laravel Socialite)**.

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green.svg)

> No se incluyen capturas de pantalla en este repositorio. La interfaz se describe en la sección [Interfaz](#interfaz).

---

## Descripción

OneTapLaundry centraliza la operación administrativa de una tintorería:

- Autenticación de administradores con **guard propio** (`admin`) sobre la tabla `administradores`.
- Login tradicional con usuario y contraseña (hash bcrypt) y **login con Google** restringido a correos previamente registrados como administradores.
- CRUD completo de **clientes**, **productos/servicios**, **administradores**, **categorías**, **colores** y **tipos de prenda**.
- Dashboard con indicadores y listados recientes.
- Control de acceso por roles: **MASTER** (rol `master` / `Admin Principal`) y **BASE** (rol `base` / `Administrador`). Solo un MASTER puede eliminar cuentas de administrador.
- Subida de imágenes (avatar de cliente/admin y galería de 3 imágenes por producto) almacenadas en el disco público de Laravel.
- Página de ubicación con mapa integrado.

---

## Interfaz

Todas las vistas usan Blade + Tailwind CSS con soporte de modo claro/oscuro, tarjetas redondeadas, degradados y botones con iconos SVG.

| Pantalla | Descripción |
| --- | --- |
| **Login** (`/`) | Tarjeta centrada con formulario de usuario y contraseña, opción «Recordarme», separador y botón «Iniciar sesión con Google». Muestra errores de validación y mensajes de sesión. |
| **Dashboard** (`/inicio`) | Saludo personalizado con insignia de rol (MASTER/BASE), fecha y hora, botón de cierre de sesión, cuatro tarjetas KPI (clientes, productos, categorías y administradores), tabla de clientes recientes y tarjetas de productos recientes. |
| **Clientes** (`/clientes`) | Listado con foto de perfil, correo, teléfono, badges de estado y acciones para ver, editar o eliminar. Formularios de alta/edición en dos columnas con vista previa de la foto y carga obligatoria en la creación. |
| **Productos** (`/productos`) | Catálogo con imagen principal, precio, descuento, existencia y relaciones (categoría, tipo de prenda y tipo de servicio). Formularios con carga de 3 imágenes y reemplazo opcional en edición. |
| **Administradores** (`/administradores`) | Listado con avatar, usuario, correo, rol y estado. Alta/edición con contraseña y foto; la eliminación solo se muestra y permite a usuarios MASTER. |
| **Categorías / Colores / Tipos de prenda** | Catálogos sencillos con listado, alta, detalle, edición y eliminación. Los colores incluyen código hexadecimal y vista previa. |
| **Ubicación** (`/mapa`) | Vista con mapa para mostrar la ubicación del negocio. |

La barra de navegación superior muestra el acceso a Inicio, Productos, Clientes, Administradores, Categorías, Colores, Tipos de prenda y Ubicación, además del botón para cerrar sesión.

---

## Características

- **Autenticación multi-guard**: `web` (usuarios estándar de Laravel) y `admin` (tabla `administradores`, columna de contraseña `contraseña`).
- **Google OAuth con Socialite**: callback tolerante a errores de estado, validación de cuenta registrada y activa, prevención de cuentas de Google duplicadas, avatar de Google como alternativa y opción para desvincular la cuenta.
- **Roles y permisos**: middleware `rol` (`RolMiddleware`) y métodos `esMaster()`, `esBase()` y `puedeEliminar()` en el modelo `Administrador`.
- **Protección de rutas**: todas las rutas del panel están bajo el middleware `auth:admin`.
- **CRUDs validados** en servidor: correos y usuarios únicos, contraseñas mínimas de 8 caracteres con confirmación, imágenes JPG/PNG de hasta 2 MB, código hexadecimal válido para colores.
- **Gestión de archivos**: eliminación de imágenes anteriores al actualizar o eliminar registros y al reemplazar la galería de un producto.
- **Generación de assets con Vite y Tailwind CSS 4** mediante `@tailwindcss/postcss` y el plugin de Flowbite.
- **Migraciones seguras**: incluyen comprobaciones `hasTable`/`hasColumn` para convivir con bases de datos preexistentes.
- **Seeder de demostración** con administrador, catálogos, clientes y productos de ejemplo.
- **Pruebas automatizadas**: 39 pruebas de feature/unit (232 aserciones) sobre SQLite en memoria.
- **Localización**: textos de interfaz y mensajes en español.

---

## Stack tecnológico

| Capa | Tecnología |
| --- | --- |
| Backend | PHP 8.2+, Laravel 10.50 |
| Autenticación social | Laravel Socialite 5.x |
| Base de datos | MySQL/MariaDB (producción) · SQLite en memoria para pruebas |
| Frontend | Blade, Tailwind CSS 4, Flowbite 4, JavaScript + Vite 4 |
| Pruebas | PHPUnit 10, Mockery |
| Gestor de dependencias | Composer 2, npm |

---

## Arquitectura y estructura

```
OneTapLaundry/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AdminLoginController.php   # Login/logout tradicional
│   │   │   │   └── SocialiteController.php    # Google OAuth
│   │   │   ├── AdministradorController.php
│   │   │   ├── CategoriaController.php
│   │   │   ├── ClienteController.php
│   │   │   ├── ColorController.php
│   │   │   ├── InicioController.php
│   │   │   ├── ProductoController.php
│   │   │   └── TipoPrendaController.php
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php               # Redirige a login
│   │   │   └── RolMiddleware.php              # Restricción por rol
│   │   └── Kernel.php
│   ├── Models/
│   │   ├── Administrador.php                  # Authenticatable + roles + Google
│   │   ├── Categoria.php · Cliente.php · Color.php
│   │   ├── Pedido.php · Producto.php · TipoPrenda.php · TipoServicio.php
│   ├── Traits/ImageUploadTrait.php            # Utilidad de subida/borrado de imágenes
│   └── Providers/
├── config/
│   ├── auth.php                               # Guard admin y provider administradores
│   └── services.php                           # Credenciales Google/Facebook/GitHub
├── database/
│   ├── migrations/                            # Tablas base + columnas de avatar/imagen/Google
│   ├── seeders/DatabaseSeeder.php             # Datos demo
│   └── factories/
├── resources/
│   ├── css/app.css                            # Tailwind 4 + Flowbite
│   ├── js/                                    # Bootstrap de Vite
│   └── views/
│       ├── layouts/app.blade.php              # Layout y navegación
│       ├── login.blade.php · inicio.blade.php · mapa.blade.php
│       ├── administradores/ · clientes/ · productos/
│       └── categorias/ · colores/ · tipo_prendas/
├── routes/web.php                             # Rutas web (públicas y protegidas)
├── public/img/                                # Avatares e imágenes por defecto
├── tests/Feature/                             # Pruebas de autenticación y CRUDs
├── phpunit.xml                                # Configuración SQLite en memoria
├── postcss.config.js                          # Plugin @tailwindcss/postcss
└── LICENSE
```

### Flujo de autenticación

1. **Login manual**: `POST /login` valida usuario/contraseña contra el guard `admin`. El modelo `Administrador` implementa `getAuthPassword()` devolviendo la columna `contraseña`. Se rechazan usuarios inexistentes o con `estado = 0`.
2. **Google OAuth**: `GET /auth/google` redirige a Google y `GET /auth/google/callback` busca al administrador por correo. Solo se permite el acceso si el correo ya existe y la cuenta está activa. Se guardan `google_id`, `google_token` y `google_refresh_token` (ocultos en la serialización).
3. **Sesión**: se regenera la sesión tras autenticar y se invalida el token CSRF al cerrar sesión.
4. **Roles**: el middleware `rol` permite restringir rutas, por ejemplo `->middleware('rol:master')` en la eliminación de administradores.

---

## Requisitos

- PHP **8.2 o superior** con extensiones `openssl`, `pdo`, `pdo_mysql` (o `pdo_sqlite`), `mbstring`, `fileinfo`, `curl` y `tokenizer`.
- **Composer 2**.
- **Node.js 18+** y **npm**.
- MySQL 8 / MariaDB 10.4+ (o SQLite para desarrollo local).
- Una cuenta de Google Cloud con credenciales OAuth 2.0 (solo si se desea habilitar el login con Google).

---

## Instalación paso a paso

```bash
# 1. Clonar el repositorio
git clone https://github.com/AKERZII/OneTapLaundry.git
cd OneTapLaundry

# 2. Instalar dependencias de PHP
composer install

# 3. Crear el archivo de entorno
cp .env.example .env

# 4. Generar la clave de la aplicación
php artisan key:generate
```

Edita `.env` con los datos de tu base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=onetap_laundry
DB_USERNAME=root
DB_PASSWORD=
APP_URL=http://localhost:8000
FILESYSTEM_DISK=public
```

Crea la base de datos (por ejemplo `CREATE DATABASE onetap_laundry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`) y continúa:

```bash
# 5. Ejecutar migraciones y datos de demostración
php artisan migrate --seed

# 6. Enlazar storage público para las imágenes subidas
php artisan storage:link

# 7. Instalar y compilar assets del frontend
npm install
npm run build

# 8. Levantar el servidor
php artisan serve
```

La aplicación quedará disponible en `http://localhost:8000`.

> Para desarrollo frontend con recarga en caliente usa `npm run dev` en lugar de `npm run build`.

---

## Configuración de Google OAuth

1. Entra a [Google Cloud Console](https://console.cloud.google.com/) → **APIs y servicios** → **Credenciales**.
2. Configura la pantalla de consentimiento OAuth (tipo «Externo» o «Interno» para Workspace).
3. Crea un **ID de cliente OAuth 2.0** de tipo «Aplicación web».
4. Añade como **URI de redireccionamiento autorizado**:
   - `http://localhost:8000/auth/google/callback` (desarrollo)
   - `https://tu-dominio.com/auth/google/callback` (producción)
5. Copia las credenciales en `.env`:

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

6. Limpia la caché de configuración si la hubieras generado: `php artisan config:clear`.

**Importante:** el login con Google no crea cuentas nuevas. El correo debe existir previamente en la tabla `administradores` y estar activo. Crea primero el administrador desde el panel o mediante el seeder.

---

## Credenciales de demostración

Al ejecutar `php artisan db:seed` se crea un administrador MASTER de acceso:

| Campo | Valor por defecto |
| --- | --- |
| Usuario | `admin` |
| Correo | `admin@onetap.local` |
| Contraseña | `password` |
| Rol | Admin Principal (MASTER) |

Puedes personalizar estos valores antes de sembrar con las variables opcionales `SEED_ADMIN_USUARIO`, `SEED_ADMIN_EMAIL` y `SEED_ADMIN_PASSWORD` (documentadas como comentarios en `.env.example`).

> Cambia la contraseña del administrador en cuanto configures el proyecto. El seeder también crea 4 categorías, 6 tipos de prenda, 5 tipos de servicio, 5 colores, 2 clientes y 2 productos de ejemplo.

---

## Variables de entorno relevantes

Todas las claves están vacías o con valores de ejemplo en `.env.example`; nunca subas tu `.env` real.

| Variable | Descripción |
| --- | --- |
| `APP_NAME` | Nombre de la aplicación (`OneTapLaundry`). |
| `APP_ENV` / `APP_DEBUG` | Entorno y modo de depuración (`local`/`production`, `true`/`false`). |
| `APP_KEY` | Clave de cifrado generada con `php artisan key:generate`. |
| `APP_URL` | URL base de la aplicación; debe coincidir con el redirect de Google. |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Conexión a la base de datos. |
| `FILESYSTEM_DISK` | Disco para archivos; usar `public` para las imágenes de avatares y productos. |
| `SESSION_DRIVER`, `CACHE_DRIVER`, `QUEUE_CONNECTION` | Controladores de sesión, caché y colas. |
| `GOOGLE_CLIENT_ID` | Client ID de OAuth 2.0. |
| `GOOGLE_CLIENT_SECRET` | Client Secret de OAuth 2.0 (secreto). |
| `GOOGLE_REDIRECT_URI` | URI de callback registrada en Google Cloud (`.../auth/google/callback`). |
| `SEED_ADMIN_USUARIO`, `SEED_ADMIN_EMAIL`, `SEED_ADMIN_PASSWORD` | Opcionales; personalizan el administrador demo del seeder. |

---

## Pruebas

La suite usa **SQLite en memoria** (`phpunit.xml`) por lo que no requiere un servidor MySQL ni modifica tu base local:

```bash
php artisan test
```

Cobertura actual de las pruebas:

- `AuthenticationTest`: login correcto/incorrecto, cuentas inactivas, logout, redirecciones de invitados y protección de rutas.
- `GoogleAuthTest`: callback de Google simulado con Socialite, correos no registrados, cuentas inactivas, conflicto de `google_id` y desvinculación.
- `AdministradorCrudTest`: listado, alta con imagen, validación de contraseña, edición con/sin cambio de contraseña, eliminación y restricción por rol.
- `ClienteCrudTest`: alta/edición/eliminación con gestión de imágenes y validaciones.
- `ProductoCrudTest`: creación con 3 imágenes, validación de galería, reemplazo de imágenes, conservación y borrado en disco.
- `CatalogoCrudTest`: CRUD de categorías, colores (incluida validación hexadecimal) y tipos de prenda.

Resultado esperado: **39 pruebas aprobadas, 232 aserciones**.

---

## Seguridad y consideraciones

- Contraseñas almacenadas con `Hash::make` (bcrypt) y nunca expuestas en serialización (`$hidden`).
- Tokens de Google ocultos en el modelo `Administrador`.
- Protección CSRF en todos los formularios y validación de solicitudes en el servidor.
- Rate limiting básico en el endpoint de login (`throttle:10,1`).
- Imágenes validadas por tipo MIME y tamaño máximo de 2 MB por archivo.
- El login con Google utiliza el flujo `stateless` con reintento ante `InvalidStateException`; para producción se recomienda sesión con estado y verificación adicional del dominio del correo.
- Este proyecto es una base académica/portafolio: antes de llevarlo a producción se recomienda revisar dependencias (`composer audit`, `npm audit`), añadir verificación en dos pasos para MASTER, auditoría de acciones y copias de seguridad.

---

## Licencia

Distribuido bajo la licencia **MIT**. Consulta el archivo [LICENSE](LICENSE).

Copyright (c) 2026 **AKERZII**.
