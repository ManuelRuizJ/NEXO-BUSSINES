# DEVELOPMENT — Nexo Business

Guía para levantar, operar y probar el proyecto en entorno local con DOcker.

## Requisitos del sistema

| Herramienta | Versión probada | Notas |
|---|---|---|
| PHP | 8.5.13 | Solo en necesario si se usa fuera de Docker|
| Composer | 2.11.3 | |
| Node.js | 22.x LTS | |
| npm | 10.x | |
| Docker | 29.x | |
| Docker Compose | v5.x | Plugin (`docker compose`) |
| Fedora | 44 | Compatible con otras distros Linux modernas |


## Arquitectura de contenedores

1. Clonar el repositorio:
   `git clone https://github.com/ManuelRuizJ/NEXO-BUSSINES.git && cd nexo-business`
2. Instalar dependencias PHP:
   `composer install`
3. Copiar variables de entorno:
   `cp .env.example .env`
4. Generar clave de aplicación:
   `php artisan key:generate`
5. Instalar dependencias JS:
   `npm install`
6. Construir y levantar contenedores:
   `docker compose up -d --build`
7. Verificar que la base esté sana:
   `docker compose ps` (debe decir `Up (healthy)`)
8. Correr migraciones dentro del contenedor:
   `docker compose exec app php artisan migrate`


## Comandos importantes

- Levantar stack: `docker compose up -d`
- Detener stack: `docker compose down`
- Ver logs de la app: `docker compose logs -f app`
- Ver logs de la DB: `docker compose logs -f db`
- Ejecutar Artisan: `docker compose exec app php artisan <comando>`
- Ejecutar Composer: `docker compose exec app composer <comando>`
- Frontend en caliente (Vite): `npm run dev` (en host o contenedor)
- Compilar assets: `npm run build`



## Base de datos

- Estado de migraciones: `docker compose exec app php artisan migrate:status`
- Aplicar migraciones: `docker compose exec app php artisan migrate`
- Revertir última migración: `docker compose exec app php artisan migrate:rollback`
- Entrar a psql: `docker compose exec db psql -U nexo -d nexo_business`
- Listar tablas: `docker compose exec db psql -U nexo -d nexo_business -c '\dt'`

Credenciales de desarrollo (`.env` y `docker-compose.yml`):
- Host (desde host): `127.0.0.1:5432` / Host (desde contenedor `app`): `db:5432`
- Base: `nexo_business`
- Usuario: `nexo`
- Password: `secret`

`docker compose down` conserva datos. Solo `docker compose down -v` borra el volumen.



## Tests y estilo de código

- Correr todos los tests: `docker compose exec app php artisan test`
- Correr un test específico: `docker compose exec app php artisan test --filter=NombreTest`
- Formatear PHP: `docker compose exec app ./vendor/bin/pint`
- Verificar formato PHP: `docker compose exec app ./vendor/bin/pint --test`
- Formatear JS/CSS: `npm run format`
- Verificar formato JS/CSS: `npm run format:check`


## Integración continua (CI)

GitHub Actions ejecuta en cada push/PR a `main`:
1. Pint (`--test`)
2. Prettier (`format:check`)
3. `npm run build`
4. `php artisan test` contra PostgreSQL 17


## Convenciones

- PHP: PSR-12 vía Laravel Pint.
- JS/CSS: Prettier (`.prettierrc`).
- Commits: Conventional Commits en español (`feat:`, `fix:`, `docs:`, `build:`, `style:`, etc.).



## Troubleshooting

- `tempnam(): file created in the system's temporary directory`: permisos en `storage/` y `bootstrap/cache/`. Verifica que `storage` y `bootstrap/cache` pertenezcan a `$USER` en el host y que el contenedor use UID 1000.
- `SQLSTATE[08006]`: Postgres aún no `healthy`.
- `password authentication failed`: credenciales distintas entre `.env` y `docker-compose.yml`.