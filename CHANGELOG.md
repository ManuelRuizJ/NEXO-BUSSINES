# CHANGELOG — Nexo Business

Formato basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/).
Versionado basado en [SemVer](https://semver.org/lang/es/).

## [Unreleased]

### Added
- Bootstrap inicial del repositorio: documentación base, ADR 0001 y LEARNING_LOG.
- Documentación inicial del proyecto, roadmap, arquitectura, modelo de datos y 7 ADRs.
- Proyecto Laravel 13 inicializado con PHP 8.5 y PostgreSQL 17.
- Entorno Dockerizado completo: `app` (PHP-FPM), `web` (Nginx), `db` (PostgreSQL).
- Configuración de formato con Laravel Pint (PHP) y Prettier (JS/CSS).
- Pipeline de CI con GitHub Actions: Pint, Prettier, build de assets y tests contra PostgreSQL.
- Pruebas base en verde ejecutadas dentro de Docker.
- Autenticación completa con Laravel Breeze (React + TypeScript + Inertia).
- Dashboard y Onboarding como páginas Inertia reales.
- Props compartidas `currentBusiness` y `businesses` en `HandleInertiaRequests`.

### Fixed
- Alineación de UID/GID del contenedor PHP con el host para evitar errores `tempnam()` por permisos en `storage/`.
- `CurrentBusiness` registrado como singleton para compartir instancia entre middleware, controladores y `BusinessScope`.
- Rutas multi-tenant restauradas tras la instalación de Breeze.
