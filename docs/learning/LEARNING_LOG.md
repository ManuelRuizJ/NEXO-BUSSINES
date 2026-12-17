# LEARNING LOG — Nexo Business

Bitácora de conceptos aprendidos, problemas resueltos y temas pendientes.
Se actualiza al final de cada milestone relevante.

## Plantilla de entrada
**YYYY-MM-DD — <Título corto>**

**Etapa/Milestone:** Mx.y
**Contexto:** ¿Qué estábamos haciendo?

**Concepto aprendido:**
- Qué es…
- Por qué lo necesitamos…
- Cómo funciona…

**Dudas abiertas:**
- …

**Qué practicar:**
- …


## Entradas

### 2026-12-08 — Bootstrap del repositorio

**Etapa/Milestone:** M1.1
**Contexto:** Inicio del proyecto Nexo Business.

**Concepto aprendido:**
- El repositorio como fuente de verdad del proyecto (docs versionados junto al código).
- Uso de ADRs para registrar decisiones arquitectónicas.
- Convención de commits en español siguiendo Conventional Commits.

**Dudas abiertas:**
- Multi-tenant: `tenant_id` por tabla vs schema-por-tenant (se discutirá en discovery).
- Elección Pest vs PHPUnit.

**Qué practicar:**
- Escribir commits pequeños y con intención.


### 2026-12-16 — Setup técnico con Laravel 13, Docker y PostgreSQL

**Etapa/Milestone:** M1.3
**Contexto:** Puesta en marcha del esqueleto Laravel dockerizado con base de datos y CI.

**Concepto aprendido:**
- `rsync --exclude='.gitignore'` excluye el patrón en todas las rutas; con `--exclude='/.gitignore'` se ancla solo a la raíz.
- En zsh, `!` es expansión de historial; usar heredocs `<<'EOF'` o editar archivos directamente evita romper comandos.
- Un prompt `heredoc>` significa que un bloque no se cerró; `EOF` solo en su línea lo cierra.
- Docker + volúmenes en Linux: el contenedor PHP debe usar el mismo UID/GID (1000) que el usuario del host para escribir en `storage/` sin errores `tempnam()`.
- Separación de servicios en Compose: Nginx sirve estáticos y delega PHP a PHP-FPM vía FastCGI (`app:9000`).
- PHPUnit/Pest leen sobrescrituras desde `phpunit.xml`; si se fuerza SQLite ahí, se ignora PostgreSQL del entorno.

**Dudas abiertas:**
- Implementación multi-tenant (M1.4): `BusinessScope` global y middleware de negocio activo.
- Integración Inertia + React + TypeScript (M1.4).

**Qué practicar:**
- Comandos de Artisan dentro de Docker (`docker compose exec app ...`).
- Flujo de ramas/PRs con CI en GitHub Actions.