# Changarrito OS — Guía de instalación y configuración

## Requisitos previos
- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+
- La plantilla W3Admin descargada (carpeta laravel/)

---

## Paso 1 — Instalar dependencias en la plantilla

Entra a la carpeta de la plantilla Laravel y ejecuta:

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run dev
```

---

## Paso 2 — Configurar .env

Edita el archivo `.env` con tus datos:

```
APP_NAME="Changarrito OS"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=changarrito_os
DB_USERNAME=root
DB_PASSWORD=tu_password

FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="noreply@changarrito.com"
MAIL_FROM_NAME="Changarrito OS"
```

---

## Paso 3 — Crear la base de datos en MySQL

```sql
CREATE DATABASE changarrito_os CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## Paso 4 — Instalar Spatie Laravel Permission

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

---

## Paso 5 — Copiar los archivos de este paquete

Copia cada archivo de este paquete a su ubicación correspondiente en el proyecto:

| Archivo en este paquete              | Destino en tu proyecto Laravel              |
|--------------------------------------|---------------------------------------------|
| migrations/*.php                     | database/migrations/                        |
| models/*.php                         | app/Models/                                 |
| controllers/Admin/*.php              | app/Http/Controllers/Admin/                 |
| controllers/Client/*.php             | app/Http/Controllers/Client/                |
| seeders/*.php                        | database/seeders/                           |
| policies/*.php                       | app/Policies/                               |
| routes/web.php                       | routes/web.php (REEMPLAZA el existente)     |
| config/changarrito.php               | config/changarrito.php                      |
| views/layouts/*.blade.php            | resources/views/layouts/                    |
| views/admin/*.blade.php              | resources/views/admin/                      |
| views/client/*.blade.php             | resources/views/client/                     |

---

## Paso 6 — Ejecutar migraciones y seeders

```bash
php artisan migrate
php artisan db:seed
```

Esto crea:
- Las tablas de la base de datos
- Un usuario **admin** por defecto:
  - Email: `admin@changarrito.com`
  - Password: `Admin1234!`

---

## Paso 7 — Configurar storage para archivos

```bash
php artisan storage:link
```

Esto crea el enlace simbólico para que los archivos subidos sean accesibles públicamente.

---

## Paso 8 — Ejecutar el servidor local

```bash
php artisan serve
```

Visita: http://localhost:8000

---

## Estructura del sistema

```
Changarrito OS
├── Panel Admin (el estudio)
│   ├── Dashboard           → Resumen general
│   ├── Clientes            → Gestión de expedientes
│   ├── Proyectos           → Estado de cada proyecto
│   ├── Documentos          → Contratos, cotizaciones, avances
│   └── Pagos               → Cobros y comprobantes
│
└── Portal Cliente (acceso externo)
    ├── Mi Dashboard        → Proyectos activos y alertas
    ├── Mis Proyectos       → Vista de sus proyectos
    ├── Documentos          → Ver y aprobar entregables
    └── Pagos               → Historial de pagos
```

---

## Roles del sistema

| Rol    | Descripción                              |
|--------|------------------------------------------|
| admin  | El estudio — acceso total al backoffice  |
| client | Cliente final — solo su expediente       |
