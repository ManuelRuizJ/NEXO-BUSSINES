# ARCHITECTURE — Nexo Business

> **Estado:** Borrador — Fase 1 (Discovery).
> Se completa al aprobar la arquitectura

## Estilo arquitectónico confirmado

- **Monolito modular.** Regla del brief. Sin microservicios, sin Kubernetes, sin brokers en esta etapa.
- **SaaS multi-negocio (multi-tenant) desde el día 1.**
- **Auditoría como ciudadano de primera clase** (operaciones críticas registradas).

## Stack

- PHP + Laravel + Eloquent.
- React + TypeScript + Inertia + Tailwind + shadcn/ui.
- PostgreSQL.
- Docker + Docker Compose para desarrollo.
- Git + GitHub + GitHub Actions (mínimo al inicio).

## Diagrama de contexto (preliminar)

```mermaid
graph LR
    U[Dueño / Administrador / Cajero] -->|HTTPS| W[Nexo Business<br/>Laravel + Inertia + React]
    W -->|SQL| DB[(PostgreSQL)]
```

## Pendiente de decidir 
- Estrategia multi-tenant: tenant_id en cada tabla vs schema-por-tenant.
- Cómo se modela la auditoría (custom vs spatie/laravel-activitylog).
- Cómo se modelan roles y permisos (custom vs spatie/laravel-permission).
- Comunicación entre Inertia y Laravel (props por página vs API interna).
- Modelo inicial de productos (con espacio para variantes futuras).
- Estrategia de tests (Pest vs PHPUnit — se decide en M1.3).
