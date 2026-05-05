# Laravel Filament CMS Demo

CMS bilingüe (ES/EN) construido con **Laravel 11** y **Filament 3**, con frontend en **Blade + Tailwind CSS** y animaciones **GSAP**. Demuestra arquitectura modular: páginas dinámicas con secciones reutilizables, settings globales, navegación gestionable y formulario de contacto con notificaciones por email.

> Proyecto de portafolio — datos de demostración bajo la marca ficticia "Lumen Agency".

---

## Características

- **Panel admin con Filament 3** — gestión completa de páginas, secciones, navegación y settings
- **Sistema de páginas modular** — cada página se compone de secciones tipadas (hero, servicios, CTA, etc.)
- **Bilingüe ES/EN** — middleware de locale + archivos de traducción completos
- **Formulario de contacto** con validación, almacenamiento en BD y notificación por email al admin + auto-respuesta
- **Settings globales** — agrupados (general, contact, social, footer) con tipos (text, textarea, image, json, boolean)
- **Auth de admin** — campo `is_admin` en users + middleware nativo de Filament
- **Tests** — suite de tests Feature para Filament panel, ContactController, ContentService, PageController
- **Path admin configurable** vía `.env` (seguridad por oscuridad opcional)

---

## Stack técnico

| Tecnología | Versión |
|---|---|
| Laravel | 11.x |
| PHP | 8.2+ |
| Filament | 3.x |
| Tailwind CSS | 3.x |
| Vite | 5.x |
| Bun / npm | runtime |
| SQLite (dev) / MySQL / PostgreSQL | BD |

---

## Estructura del proyecto

```
.
├── app/
│   ├── Filament/                    # Resources, Widgets y Pages del admin
│   │   ├── Resources/               # CRUDs de Page, Section, etc.
│   │   └── Widgets/                 # StatsOverview, PreviewLinks
│   ├── Http/
│   │   ├── Controllers/             # HomeController, PageController, ContactController
│   │   └── Middleware/SetLocale.php # Middleware de i18n
│   ├── Mail/                        # ContactReceivedMail, ContactAutoReplyMail
│   ├── Models/                      # Page, Section, SectionItem, NavigationItem, SiteSetting, ContactSubmission, User
│   ├── Providers/Filament/          # AdminPanelProvider
│   └── Services/ContentService.php  # Servicio que carga contenido CMS para las views
├── database/
│   ├── factories/                   # UserFactory
│   ├── migrations/                  # Esquema completo del CMS
│   └── seeders/                     # AdminUserSeeder + CmsSeeder con datos demo
├── lang/                            # es/admin.php, en/admin.php
├── resources/
│   ├── css/, js/                    # Vite entry points
│   └── views/
│       ├── components/sections/     # Componentes Blade reutilizables
│       ├── emails/                  # Templates de mail HTML
│       ├── filament/                # Custom pages y widgets del admin
│       ├── home/                    # Página inicio, nosotros, servicios, contacto
│       ├── layouts/app.blade.php    # Layout master con dark mode + GSAP
│       └── partials/                # Secciones de cada página
├── routes/web.php
└── tests/Feature/                   # AdminPanelTest, ContactControllerTest, etc.
```

---

## Instalación

### Requisitos

- PHP 8.2+
- Composer 2.x
- Node.js 18+ o Bun
- SQLite (default) o MySQL/PostgreSQL

### Pasos

```bash
git clone https://github.com/ShioriManami/laravel-filament-cms-demo.git
cd laravel-filament-cms-demo

# Dependencias backend
composer install

# Dependencias frontend
bun install   # o npm install

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Crear BD SQLite
touch database/database.sqlite

# Migrar y poblar
php artisan migrate --seed
# El AdminUserSeeder generará un password random y lo imprimirá en consola

# Compilar assets
bun run build   # o npm run build

# Servidor local
php artisan serve
```

Abre [http://localhost:8000](http://localhost:8000) (sitio público) y [http://localhost:8000/admin](http://localhost:8000/admin) (panel).

### Credenciales del admin

Por defecto, el seeder **genera una contraseña aleatoria** y la imprime al correrlo. Si querés definir una propia, agregá al `.env` antes del `migrate --seed`:

```env
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=mi-password-fuerte
```

---

## Comandos útiles

| Comando | Acción |
|---|---|
| `php artisan migrate:fresh --seed` | Reset BD + datos demo |
| `php artisan test` | Correr suite de tests |
| `php artisan route:list` | Listar todas las rutas |
| `bun run dev` | Vite en modo watch |
| `bun run build` | Build producción |

---

## Configuración recomendada para producción

```env
APP_ENV=production
APP_DEBUG=false

# Cambiar el path del admin para evitar bots
FILAMENT_ADMIN_PATH=panel-cms-secreto

# Configurar correo real (Mailgun, SES, SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_USERNAME=...
MAIL_PASSWORD=...

# BD producción
DB_CONNECTION=mysql
DB_HOST=...
```

---

## Modelo de datos

```
users ──────────────── (is_admin)
                      │
pages (slug, status) ─┴─→ sections (type, slug, sort_order)
                                  └─→ section_items (content JSON)

site_settings (group, key, value JSON)
navigation_items (label, url, sort_order)
contact_submissions (name, email, phone, message, status, ip)
```

### Tipos de sección soportados

`hero` · `service-cards` · `feature-cards` · `text-block` · `text-blocks` · `cta` · `stat-counters` · `permits` · `default`

Cada tipo tiene su componente Blade en `resources/views/components/sections/`.

---

## Conceptos demostrados

- **CMS headless-ready** — modelo de datos flexible con JSON para contenido variable
- **Filament 3** — arquitectura de Resources, Widgets, Pages personalizadas
- **i18n con middleware** — locale dinámico por sesión + archivos de traducción
- **Mailables tipados** — Mail classes con templates HTML responsivos
- **Service classes** — `ContentService` separa lógica CMS de los Controllers
- **Tests Feature** — cobertura del panel admin, contact form, page rendering
- **Configuración por env** — admin path, credenciales seeder, todo configurable

---

## Licencia

MIT — proyecto de portafolio público. Los datos de demostración son ficticios.

## Autor

[Alan Mendoza](https://github.com/ShioriManami)
