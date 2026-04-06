# 🚀 Changarrito OS | Sistema de Gestión y Portal de Clientes

![Estado: En Desarrollo](https://img.shields.io/badge/Estado-En_Desarrollo-orange)
![Laravel](https://img.shields.io/badge/Laravel-10%2B-FF2D20?logo=laravel&logoColor=white)
![TALL Stack](https://img.shields.io/badge/Stack-TALL-38B2AC)
![Filament](https://img.shields.io/badge/Panel-FilamentPHP-F59E0B)

[cite_start]Un sistema ERP ligero y plataforma web centralizada ("Single Source of Truth") diseñado a la medida para **Changarrito Estudio Creativo**[cite: 3, 21, 214]. 

[cite_start]Changarrito OS resuelve la fragmentación en la gestión de clientes al actuar como repositorio único de expedientes, gestor de aprobaciones legales y validador de pagos[cite: 19, 215].

---

## ✨ Características Principales ("Killer Features")

* [cite_start]🗂️ **Expediente Digital Único:** Centralización de contratos, cotizaciones y avances multimedia por cliente[cite: 23, 226, 228].
* [cite_start]🔒 **Información Sellada:** Sistema de aprobación legal con *timestamp* inmutable[cite: 113, 114]. [cite_start]Una vez que el cliente aprueba un documento, este se bloquea (Solo Lectura) para evitar modificaciones y mantener un historial confiable[cite: 60, 61, 115].
* [cite_start]👁️ **Portal de Cliente y Visor Integrado:** Acceso seguro donde los clientes pueden revisar PDFs, imágenes y videos directamente en el navegador sin descargas obligatorias[cite: 123, 232, 234].
* [cite_start]💸 **Cobranza Integrada (CoDi):** Generación de códigos QR dinámicos para facilitar la recepción de pagos de forma rápida y sin captura manual de datos[cite: 141, 146, 238].
* [cite_start]🤖 **Automatización y Notificaciones:** *Cron jobs* encargados de enviar recordatorios por correo sobre avances, aprobaciones pendientes y fechas de vencimiento[cite: 157, 164, 240].

---

## 🛠️ Stack Tecnológico

[cite_start]La plataforma está construida utilizando el **TALL Stack** para garantizar seguridad, escalabilidad e interactividad dinámica[cite: 35, 46, 47].

* [cite_start]**Backend / Core:** Laravel 10 u 11 (Framework PHP) [cite: 217]
* [cite_start]**Panel Administrativo (Backoffice):** FilamentPHP [cite: 218]
* [cite_start]**Base de Datos:** MySQL o MariaDB [cite: 219]
* [cite_start]**Frontend Cliente:** Blade + TailwindCSS / Livewire [cite: 220]
* [cite_start]**Almacenamiento:** Amazon S3, DigitalOcean Spaces o Local [cite: 221]
* [cite_start]**Roles y Permisos:** Spatie Permission [cite: 241]

---

## 🗺️ Roadmap del Proyecto

[cite_start]El desarrollo está estructurado en 5 fases lógicas para asegurar la integridad de los datos antes de abrir el portal al cliente final[cite: 188]:

1. [cite_start]**Fase 1: Core** ⚙️ - Configuración de Laravel, Base de Datos y Autenticación[cite: 179].
2. [cite_start]**Fase 2: Gestión** 📁 - CRUD de Expedientes y lógica de carga de archivos (AWS S3)[cite: 172, 181].
3. [cite_start]**Fase 3: Portal & Visor** 💻 - Interfaz del cliente, *Dashboards* y visualizadores nativos[cite: 183].
4. [cite_start]**Fase 4: Lógica de Negocio** ⚖️ - Sistema de aprobaciones, sellado de documentos y envío de notificaciones automáticas[cite: 185].
5. [cite_start]**Fase 5: Finanzas** 💰 - Integración de pagos y generación de QR CoDi[cite: 187].

---

## 🛡️ Seguridad y Aislamiento de Datos

La seguridad de los activos de Changarrito Estudio Creativo es prioridad:
* [cite_start]**Tenant Isolation Lógico:** Uso de *Laravel Policies* para asegurar que un cliente jamás pueda ver la información de otro[cite: 168, 169].
* [cite_start]**URLs Firmadas:** Los archivos sensibles se sirven únicamente mediante enlaces temporales firmados[cite: 173].
* [cite_start]**Protecciones Nativas:** Defensas activas contra CSRF y XSS[cite: 241].

---

## 🚀 Instalación Local (Desarrollo)

*(Instrucciones estándar para el equipo de desarrollo)*

```bash
# 1. Clonar el repositorio
git clone [https://github.com/tu-usuario/changarrito-os.git](https://github.com/tu-usuario/changarrito-os.git)

# 2. Instalar dependencias de PHP
composer install

# 3. Instalar dependencias de Node
npm install && npm run build

# 4. Configurar el entorno
cp .env.example .env
php artisan key:generate

# 5. Ejecutar migraciones y seeders
php artisan migrate --seed

# 6. Levantar el servidor
php artisan serve
