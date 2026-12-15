# MigraineDiary

An independently maintained Laravel module for tracking migraine attacks, symptoms, triggers, medication, statistics, and reports. The current frontend is a React module registered with the host application's Vite build.

## Features

- User dashboard, attack calendar, attack CRUD, and active-attack tracking.
- Translated symptom, trigger, and medication dictionaries.
- PDF and Excel reports and email delivery.
- Admin API and React page for managing dictionaries.
- Role-based module permissions through `MigraineDiaryPermissions`.

## API

User endpoints use the `/api/v1/migraine-diary` prefix and `auth:sanctum`. Admin dictionary endpoints use `/api/v1/admin/migraine-diary` and require `auth:sanctum` plus `is_admin`.

| Method | Endpoint | Purpose |
| --- | --- | --- |
| `GET` | `/api/v1/migraine-diary/dashboard` | Dashboard data |
| `GET` | `/api/v1/migraine-diary/attacks/active` | Active attack |
| `GET`, `POST` | `/api/v1/migraine-diary/attacks` | List or create attacks |
| `GET`, `PUT/PATCH`, `DELETE` | `/api/v1/migraine-diary/attacks/{attack}` | Read, update, or delete an attack |
| `POST` | `/api/v1/migraine-diary/attacks/{attack}/end` | End an attack |
| `GET` | `/api/v1/migraine-diary/calendar` | Calendar data |
| `GET` | `/api/v1/migraine-diary/dictionaries` | User dictionary data |
| `GET` | `/api/v1/migraine-diary/statistics` | Statistics |
| `POST` | `/api/v1/migraine-diary/reports/email` | Email a report |
| `POST` | `/api/v1/migraine-diary/reports/excel` | Download an Excel report |
| `POST` | `/api/v1/migraine-diary/reports/pdf` | Download a PDF report |
| `GET` | `/api/v1/migraine-diary/translations` | Frontend translations |
| `GET` | `/api/v1/admin/migraine-diary/dictionaries` | List dictionary types |
| `GET`, `POST` | `/api/v1/admin/migraine-diary/dictionaries/{type}` | List or create entries |
| `GET`, `PATCH`, `DELETE` | `/api/v1/admin/migraine-diary/dictionaries/{type}/{id}` | Read, update, or delete an entry |

Supported dictionary types are `symptoms`, `triggers`, and `meds`. Confirm the effective registered routes with `php artisan route:list` in the host application.

## Install in a host

Clone this repository into `Modules/MigraineDiary`. The host must use Laravel 13, PHP 8.4, and `nwidart/laravel-modules` 12, and provide this module's Composer dependencies. This module's Composer manifest is merged by the host's `wikimedia/composer-merge-plugin`; install dependencies from the host root.

```sh
git clone https://github.com/mikitosina1/migraine_diary.git Modules/MigraineDiary
ddev composer install
ddev artisan module:enable MigraineDiary
ddev artisan migrate
ddev npm install
ddev npm run build
```

The host build discovers the module's `resources/ts/index.ts` when the module is enabled. Its service provider loads views, translations, and migrations. If Composer dependencies or the module tree change, refresh the host autoloader with `ddev composer dump-autoload`.

## Development

Feature tests are under `Tests/Feature`. Run them from the host application so they use the host bootstrap, database, and authentication configuration. Check this repository's `composer.json` and `module.json` for dependency and provider metadata.
