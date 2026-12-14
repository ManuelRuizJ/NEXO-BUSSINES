# DEVELOPMENT — Nexo Business

Guía para levantar, operar y probar el proyecto en entorno local.

## Requisitos del sistema

| Herramienta | Versión probada | Notas |
|---|---|---|
| PHP | 8.5.13 | Extensiones: pdo_pgsql, mbstring, xml, bcmath, curl, openssl, intl, zip |
| Composer | 2.11.3 | |
| Node.js | 22.x LTS | |
| npm | 10.x | |
| Docker | 29.x | |
| Docker Compose | v5.x | Plugin (docker compose, no docker-compose) |
| Fedora | 44 | Compatible con otras distros Linux modernas |

## Primer setup (una sola vez)

    git clone <url-del-repo> nexo-business && cd nexo-business
    composer install
    cp .env.example .env
    php artisan key:generate
    npm install
    docker compose up -d
    docker compose ps           # esperar "Up (healthy)"
    php artisan migrate

## Comandos del día a día

    # Desarrollo (2 terminales)
    php artisan serve           # backend en http://127.0.0.1:8000
    npm run dev                 # Vite con hot reload en http://localhost:5173

    # Detener Postgres
    docker compose down

    # Logs de Postgres
    docker compose logs -f db

## Base de datos

    php artisan migrate:status     # estado de migraciones
    php artisan migrate            # aplicar pendientes
    php artisan migrate:rollback   # revertir última

    # Inspeccionar con psql
    docker compose exec db psql -U nexo -d nexo_business
    docker compose exec db psql -U nexo -d nexo_business -c '\dt'

Credenciales de desarrollo (definidas en .env y docker-compose.yml):
- Host: 127.0.0.1:5432
- Base: nexo_business
- Usuario: nexo
- Password: secret

Los datos sobreviven a docker compose down. Solo docker compose down -v borra el volumen — evítalo salvo que quieras resetear la DB.

## Tests

    php artisan test                       # todos
    php artisan test --filter=NombreTest   # uno específico

## Convenciones de código

- PHP: Pint (vendor/bin/pint) — se configura en M1.3.6.
- JS/TS: ESLint + Prettier — se configura en M1.3.6.
- Commits: Conventional Commits en español (feat:, fix:, docs:, build:, etc.).

## Troubleshooting

- SQLSTATE[08006] could not connect → Postgres aún no listo. docker compose ps debe decir healthy.
- password authentication failed → .env y docker-compose.yml con credenciales distintas.
- php: command not found → falta sudo dnf install php-cli.
- pdo_pgsql no aparece en php -m → falta sudo dnf install php-pgsql.
