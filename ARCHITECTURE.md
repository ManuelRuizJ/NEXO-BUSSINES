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

## Decisiones arquitectónicas confirmadas

- **Multi-tenant N:N** con pivote `business_user`. Ver ADR 0002.
- **Alta híbrida** self-service + superadmin de plataforma. Ver ADR 0003.
- **Roles configurables** con catálogo fijo de permisos. Ver ADR 0004.
- **Precios con IVA incluido** en DB, tasa configurable por negocio. Ver ADR 0005.
- **Ventas MVP:** múltiples métodos de pago (uno por venta), descuento por línea, `sale_payments` desde día 1. Ver ADR 0006.
- **Inventario opcional por negocio** (feature flag `tracks_inventory`). Ver ADR 0007.
- **Auditoría** de operaciones críticas (no de cada venta).

## Pendiente de decidir (se resolverá en discovery)

- [ ] Librería de permisos: `spatie/laravel-permission` vs custom.
- [ ] Modelado de auditoría: `spatie/laravel-activitylog` vs custom.
- [ ] Comunicación Inertia ↔ Laravel (props por página vs API interna).
- [ ] Modelo final de productos (con espacio para variantes futuras).
- [ ] Estrategia de tests: Pest vs PHPUnit.
- [ ] Flujo detallado de onboarding (formulario, verificación email, seed inicial).