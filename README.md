<p align="center">
  <img src="public/logo.svg" width="120" alt="HARPIX Logo">
</p>

<h1 align="center">HARPIX — Librería Web de Partituras Musicales</h1>

<p align="center">
  Aplicación web full-stack para gestionar, organizar, asignar y compartir partituras musicales para bandas, agrupaciones y escuelas de música.
</p>

<p align="center">
  <a href="https://music.walkiriaapps.com"><img src="https://img.shields.io/badge/Demo-music.walkiriaapps.com-2563eb?style=flat-square" alt="Demo"></a>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/Livewire-3%20%2B%20Volt-FB70A9?style=flat-square&logo=livewire&logoColor=white" alt="Livewire 3">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/License-MIT-10b981?style=flat-square" alt="MIT License">
  <img src="https://img.shields.io/badge/PRs-Bienvenidos-16a34a?style=flat-square" alt="PRs Bienvenidos">
</p>

---

## Funcionalidades principales

- **Biblioteca de partituras (`/biblioteca`):** listado paginado, búsqueda, filtrado por tipo de partitura, creación, edición y borrado con modales de confirmación en tiempo real mediante **Livewire 3**.
- **Gestión de usuarios y roles (`/users`):** panel de administración para crear/editar usuarios y gestionar permisos de administrador (`is_admin`).
- **Notificaciones por correo:** verificación de email personalizada y aviso automático por correo cuando se asigna una partitura a un músico.
- **Autenticación y perfil:** registro, login, recuperación de contraseña y gestión de perfil con **Laravel Breeze + Livewire Volt** (interfaz en español).
- **API REST protegida con Sanctum (`/api`):** endpoints autenticados mediante token Bearer para integrar apps móviles o clientes externos.
- **Suite de tests automatizados:** tests de características y API con **Pest 3** y pipeline de integración continua en **GitHub Actions**, además de script de pruebas de carga con **k6** (`k6-partituras.js`).

---

## Stack tecnológico

| Capa | Tecnología |
| :--- | :--- |
| **Backend** | PHP 8.2+, Laravel 12, Laravel Sanctum 4 |
| **Frontend reactivo** | Livewire 3, Livewire Volt, Blade |
| **Estilos & Build** | Tailwind CSS, Vite 7 |
| **Base de datos** | SQLite (por defecto en local) / MySQL / MariaDB |
| **Testing & CI** | Pest 3, PHPUnit, GitHub Actions, k6 |

---

## Instalación en local

### Requisitos previos
- PHP `>= 8.2` con extensiones estándar de Laravel (`pdo_sqlite` o `pdo_mysql`, `mbstring`, `xml`, `fileinfo`)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) `>= 18` y `npm`

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/vicksWalkiria/APPWEB-LIBRERIA.git
cd APPWEB-LIBRERIA

# 2. Instalar dependencias PHP y JS
composer install
npm install

# 3. Configurar el entorno
cp .env.example .env
php artisan key:generate

# 4. Crear la base de datos SQLite y ejecutar migraciones
touch database/database.sqlite
php artisan migrate
php artisan storage:link

# 5. Compilar assets y arrancar el servidor
npm run build
php artisan serve
```

Para desarrollo con recarga en vivo (servidor PHP, colas, logs y Vite simultáneos):

```bash
composer run dev
```

---

## Ejecutar tests

```bash
# Asegúrate de haber compilado los assets antes si es la primera vez
npm run build

# Ejecutar toda la suite con Pest
php artisan test
```

---

## Endpoints principales de la API REST

Todas las rutas bajo `/api` (excepto `/api/login`) requieren cabecera `Authorization: Bearer <token>` generada con Laravel Sanctum:

| Método | Ruta | Descripción |
| :--- | :--- | :--- |
| `POST` | `/api/login` | Iniciar sesión y obtener token Sanctum |
| `GET` | `/api/user` | Obtener datos del usuario autenticado |
| `POST` | `/api/logout` | Revocar token actual |
| `GET` | `/api/partituras` | Listar partituras |
| `POST` | `/api/partituras` | Crear partitura |
| `GET` | `/api/partituras/{id}` | Ver detalle de una partitura |
| `PUT/PATCH` | `/api/partituras/{id}` | Actualizar partitura |
| `DELETE` | `/api/partituras/{id}` | Eliminar partitura |

---

## Colaboraciones y contribuciones

**¡Aceptamos colaboraciones!** Cualquier mejora, corrección de bugs, nueva funcionalidad, mejora de diseño, traducción o test es más que bienvenida.

Si quieres contribuir:
1. Haz un **fork** del repositorio.
2. Crea una rama descriptiva desde `main`:
   ```bash
   git checkout -b feature/mi-mejora
   ```
3. Realiza tus cambios y asegúrate de que los tests pasan (`php artisan test`).
4. Haz commit y abre un **Pull Request** explicando qué aporta el cambio.

También puedes abrir un **Issue** para reportar fallos o proponer ideas antes de empezar a programar.

---

## Licencia

Este proyecto se distribuye bajo la licencia [MIT](LICENSE).
